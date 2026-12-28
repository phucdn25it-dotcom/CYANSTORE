<?php

function settings(PDO $db): array
{
    $settings = $db->query('SELECT storeName, freeShipThreshold, promoCode FROM settings')->fetch();
    if (in_array(strtoupper(trim($settings['storeName'])), ['LUMINA', 'PHUCTECH'], true)) {
        $settings['storeName'] = 'CYANSTORE';
    }
    $settings['freeShipThreshold'] = (int) $settings['freeShipThreshold'];
    return $settings;
}

function bankTransferDetails(string $orderId, int $total, string $expiresAt): array
{
    $account = '0795742134';
    $recipient = 'DANG NGOC PHUC';
    $reference = ltrim($orderId, '#');
    $tag = static fn(string $id, string $value): string => $id . sprintf('%02d', strlen($value)) . $value;
    $beneficiary = $tag('00', '970422') . $tag('01', $account);
    $merchant = $tag('00', 'A000000727') . $tag('01', $beneficiary) . $tag('02', 'QRIBFTTA');
    $payload = $tag('00', '01') . $tag('01', '12') . $tag('38', $merchant) . $tag('53', '704')
        . $tag('54', (string) $total) . $tag('58', 'VN') . $tag('62', $tag('08', $reference)) . '6304';
    // VietQR uses CRC-16/CCITT-FALSE over the payload through the checksum field header.
    $crc = 0xFFFF;
    foreach (str_split($payload) as $char) {
        $crc ^= ord($char) << 8;
        for ($bit = 0; $bit < 8; $bit++) {
            $crc = (($crc << 1) ^ (($crc & 0x8000) ? 0x1021 : 0)) & 0xFFFF;
        }
    }
    return [
        'bank' => 'MB Bank', 'account' => $account, 'recipient' => $recipient,
        'amount' => $total, 'reference' => $reference,
        'expiresAt' => str_replace(' ', 'T', $expiresAt) . 'Z',
        'qrPayload' => $payload . sprintf('%04X', $crc),
    ];
}

function findOrderTransfer(PDO $db, string $orderId): ?array
{
    $order = query($db, "SELECT total, payment_expires_at FROM orders WHERE id = ?
        AND status = 'Chờ thanh toán' AND payment_expires_at > UTC_TIMESTAMP()", [$orderId])->fetch();
    return $order ? bankTransferDetails($orderId, (int) $order['total'], $order['payment_expires_at']) : null;
}

function expireBankTransfers(PDO $db): void
{
    if ($db->query("SELECT 1 FROM orders WHERE status = 'Chờ thanh toán' AND payment_expires_at <= UTC_TIMESTAMP() LIMIT 1")->fetchColumn()) {
        $db->query('CALL expire_pending_transfers()')->closeCursor();
    }
}

function saveSettings(PDO $db, array $input): void
{
    $name = field($input, 'storeName');
    $promo = strtoupper(field($input, 'promoCode'));
    $threshold = integerField($input, 'freeShipThreshold', 1, 1000000000);
    requireCondition($name !== '' && mb_strlen($name) <= 80 && preg_match('/^[A-Z0-9_-]{1,30}$/D', $promo),
        'Vui lòng nhập tên cửa hàng và mã giảm giá hợp lệ.');
    query($db, 'UPDATE settings SET storeName=?, freeShipThreshold=?, promoCode=? WHERE id=1', [$name, $threshold, $promo]);
}

function deleteProduct(PDO $db, int $id): void
{
    requireCondition(query($db, 'DELETE FROM products WHERE id = ?', [$id])->rowCount() === 1, 'Không tìm thấy sản phẩm.', 404);
}

function cartItems(PDO $db, string $cartId, bool $lock = false): array
{
    $items = query($db, 'SELECT p.id AS productId, p.name, p.price, p.image,
        c.color, c.size, c.quantity FROM cart_items c JOIN products p ON p.id = c.product_id
        WHERE c.cart_id = ? ORDER BY c.seq' . ($lock ? ' FOR UPDATE' : ''), [$cartId])->fetchAll();
    return array_map(fn($item) => array_replace($item, [
        'productId' => (int) $item['productId'], 'price' => (int) $item['price'], 'quantity' => (int) $item['quantity'],
    ]), $items);
}

function storeState(PDO $db, string $cartId, ?array $user, bool $demo, string $csrf): array
{
    $admin = ($user['role'] ?? '') === 'admin';
    $staff = ($user['role'] ?? '') === 'staff';
    $products = $db->query('SELECT * FROM products ORDER BY CASE WHEN id <= 8 THEN 1 ELSE 0 END,
        CASE WHEN id <= 8 THEN id ELSE -id END')->fetchAll();
    foreach ($products as &$product) {
        $product['id'] = (int) $product['id'];
        $product['price'] = (int) $product['price'];
        $product['stock'] = (int) $product['stock'];
        $product['originalPrice'] = $product['originalPrice'] === null ? null : (int) $product['originalPrice'];
        $product['colors'] = json_decode($product['colors'], true);
        $product['sizes'] = json_decode($product['sizes'], true);
        $product['specs'] = $product['specs'] === null ? [] : json_decode($product['specs'], true);
    }
    unset($product);
    $orders = [];
    $reportItemsByOrder = [];
    $columns = "id, customer, email, phone, address, items, total, status, ordered_at, payment_method AS paymentMethod,
        payment_confirmed_at AS paymentConfirmedAt, payment_confirmed_by AS paymentConfirmedBy, payment_expires_at AS paymentExpiresAt,
        goods_checked_at AS goodsCheckedAt, goods_checked_by AS goodsCheckedBy,
        TIME_FORMAT(ordered_time, '%H:%i:%s') AS orderTime,
        CONCAT_WS(' ', DATE_FORMAT(ordered_at, '%d/%m/%Y'), TIME_FORMAT(ordered_time, '%H:%i:%s')) AS date";
    if ($admin || $staff) {
        $orders = $db->query("SELECT $columns FROM orders ORDER BY seq DESC")->fetchAll();
        if ($admin) {
            $reportOrders = array_values(array_filter($orders, static fn($order) =>
                in_array($order['status'], ['Hoàn thành', 'Đang giao'], true)));
            $reportOrderIds = array_fill_keys(array_column($reportOrders, 'id'), true);
            foreach (array_chunk(array_column($reportOrders, 'id'), 300) as $orderIds) {
                if (!$orderIds) continue;
                $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
                foreach (query($db, "SELECT order_id, product_id AS productId, name, color, size, quantity FROM order_items WHERE order_id IN ($placeholders)", $orderIds)->fetchAll() as $reportItem) {
                    $reportItemsByOrder[$reportItem['order_id']][] = [
                        'productId' => (int) $reportItem['productId'], 'name' => $reportItem['name'],
                        'color' => $reportItem['color'], 'size' => $reportItem['size'], 'quantity' => (int) $reportItem['quantity'],
                    ];
                }
            }
            foreach ($orders as &$reportOrder) {
                if (isset($reportOrderIds[$reportOrder['id']])) {
                    $reportOrder['items'] = $reportItemsByOrder[$reportOrder['id']] ?? [];
                }
            }
            unset($reportOrder);
        }
    } elseif ($user) {
        $orders = query($db, "SELECT $columns FROM orders WHERE email = ? ORDER BY seq DESC", [$user['email']])->fetchAll();
    }
    foreach ($orders as &$order) {
        $order['total'] = (int) $order['total'];
        if (!$admin && !$staff && $order['paymentMethod'] === 'bank_transfer' && $order['status'] === 'Chờ thanh toán') {
            $order['transfer'] = bankTransferDetails($order['id'], $order['total'], $order['paymentExpiresAt']);
        }
    }
    unset($order);
    $pendingTransfers = ($admin || $staff) ? array_values(array_filter($orders, fn($order) => $order['status'] === 'Chờ thanh toán')) : [];
    $itemsToCheck = [];
    if ($admin || $staff) {
        $orders = array_values(array_filter($orders, fn($order) => !in_array($order['status'], ['Chờ thanh toán', 'Đã hủy thanh toán'], true)));
        foreach ($db->query("SELECT i.order_id, i.name, i.color, i.size, i.quantity
            FROM order_items i JOIN orders o ON o.id = i.order_id
            WHERE o.status = 'Chờ xác nhận' AND o.goods_checked_at IS NULL") as $item) {
            $itemsToCheck[$item['order_id']][] = $item;
        }
    } else {
        foreach ($orders as &$order) unset($order['goodsCheckedBy'], $order['paymentConfirmedBy']);
        unset($order);
    }
    $customers = $admin ? $db->query("SELECT u.name, u.email, u.phone,
        COUNT(o.id) AS orders, COALESCE(SUM(CASE WHEN o.status = 'Hoàn thành' THEN o.total ELSE 0 END), 0) AS spent
        FROM users u LEFT JOIN orders o ON u.email = o.email AND o.status NOT IN ('Chờ thanh toán', 'Đã hủy thanh toán')
        WHERE u.role = 'user'
        GROUP BY u.email, u.name, u.phone ORDER BY u.name")->fetchAll() : [];
    $customers = array_map(fn($customer) => array_replace($customer, [
        'orders' => (int) $customer['orders'], 'spent' => (int) $customer['spent'],
        'tier' => membershipTier((int) $customer['spent']),
    ]), $customers);
    $topProductIds = $admin ? $db->query("SELECT i.product_id FROM order_items i
        JOIN orders o ON o.id = i.order_id JOIN products p ON p.id = i.product_id
        WHERE o.status = 'Hoàn thành' GROUP BY i.product_id
        ORDER BY SUM(i.quantity) DESC, i.product_id LIMIT 4")->fetchAll(PDO::FETCH_COLUMN) : [];
    $settings = settings($db);
    $promo = query($db, 'SELECT promo FROM carts WHERE id = ?', [$cartId])->fetchColumn();
    return [
        'csrf' => $csrf,
        'demo' => $demo,
        'today' => (new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d'),
        'categories' => $db->query("SELECT code, label FROM categories
            ORDER BY FIELD(code, 'ao', 'quan', 'phukien', 'giaydep', 'tech_audio', 'tech_wearable', 'tech_home', 'tech_accessories')")->fetchAll(PDO::FETCH_KEY_PAIR),
        'categoryDepartments' => $db->query('SELECT code, department FROM categories')->fetchAll(PDO::FETCH_KEY_PAIR),
        'currentUser' => $user,
        'settings' => $settings,
        'products' => $products,
        'orders' => $orders,
        'pendingTransfers' => $pendingTransfers,
        'itemsToCheck' => $itemsToCheck,
        'customers' => $customers,
        'staffDirectory' => ($admin || $staff) ? listStaffAccounts($db) : [],
        'stockMovements' => ($admin || $staff) ? recentStockMovements($db) : [],
        'activityLogs' => $admin ? recentActivityLogs($db) : [],
        'topProductIds' => array_map('intval', $topProductIds),
        'cart' => cartItems($db, $cartId),
        'promoApplied' => $promo === $settings['promoCode'],
    ];
}

function recordActivity(PDO $db, array $actor, string $action, string $target = '', string $detail = ''): void
{
    $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
    query($db, 'INSERT INTO activity_logs (actor_email, actor_name, actor_role, action, target, detail, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?)',
        [$actor['email'], $actor['name'], $actor['role'], $action, $target, $detail, $now->format('Y-m-d H:i:s')]);
}

function recentActivityLogs(PDO $db): array
{
    return $db->query('SELECT actor_email AS email, actor_name AS name, actor_role AS role, action, target, detail,
        created_at AS createdAt FROM activity_logs ORDER BY id DESC LIMIT 100')->fetchAll();
}

function recentStockMovements(PDO $db): array
{
    return $db->query('SELECT product_name AS productName, direction, quantity, stock_before AS stockBefore,
        stock_after AS stockAfter, reason, actor_name AS actor, created_at AS createdAt
        FROM stock_movements ORDER BY id DESC LIMIT 50')->fetchAll();
}

function recordStockMovement(PDO $db, array $user, array $input): void
{
    $id = integerField($input, 'productId', 1, PHP_INT_MAX);
    $quantity = integerField($input, 'quantity', 1, 1000000);
    $direction = field($input, 'direction');
    $reason = field($input, 'reason');
    requireCondition(in_array($direction, ['in', 'out'], true), 'Chọn nhập kho hoặc xuất kho.');
    requireCondition($reason !== '' && mb_strlen($reason) <= 250, 'Nhập lý do từ 1 đến 250 ký tự.');
    $product = query($db, 'SELECT name, stock FROM products WHERE id = ? FOR UPDATE', [$id])->fetch();
    requireCondition((bool) $product, 'Không tìm thấy sản phẩm.', 404);
    $before = (int) $product['stock'];
    $after = $before + ($direction === 'in' ? $quantity : -$quantity);
    requireCondition($after >= 0, 'Số lượng xuất vượt quá tồn kho.', 409);
    requireCondition($after <= 1000000, 'Tồn kho vượt quá giới hạn.', 409);
    query($db, 'UPDATE products SET stock = ? WHERE id = ?', [$after, $id]);
    $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
    query($db, 'INSERT INTO stock_movements (product_id, product_name, direction, quantity, stock_before, stock_after,
        reason, actor_email, actor_name, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$id, $product['name'], $direction, $quantity, $before, $after, $reason, $user['email'], $user['name'], $now->format('Y-m-d H:i:s')]);
}

function changeCart(PDO $db, string $cartId, string $action, array $input): void
{
    query($db, 'INSERT INTO carts (id) VALUES (?) ON DUPLICATE KEY UPDATE id = VALUES(id)', [$cartId]);
    if ($action === 'promo') {
        $code = strtoupper(field($input, 'code'));
        requireCondition($code === settings($db)['promoCode'], 'Mã giảm giá không hợp lệ.');
        query($db, 'UPDATE carts SET promo = ? WHERE id = ?', [$code, $cartId]);
        return;
    }

    $id = integerField($input, 'productId', 1, PHP_INT_MAX);
    $color = field($input, 'color');
    $size = field($input, 'size');
    $key = [$cartId, $id, $color, $size];
    if ($action === 'cart-remove') {
        query($db, 'DELETE FROM cart_items WHERE cart_id = ? AND product_id = ? AND color = ? AND size = ?', $key);
        return;
    }
    $product = query($db, 'SELECT stock, colors, sizes FROM products WHERE id = ? FOR UPDATE', [$id])->fetch();
    requireCondition((bool) $product, 'Sản phẩm không còn trong cửa hàng.', 404);
    requireCondition(in_array($color, array_column(json_decode($product['colors'], true), 'name'), true)
        && in_array($size, json_decode($product['sizes'], true), true), 'Màu hoặc kích cỡ không hợp lệ.');
    $current = (int) query($db, 'SELECT quantity FROM cart_items WHERE cart_id = ? AND product_id = ?
        AND color = ? AND size = ?', $key)->fetchColumn();
    $delta = integerField($input, 'delta', $action === 'cart-add' ? 1 : -1, $action === 'cart-add' ? 1000 : 1);
    $quantity = $current + $delta;
    if ($quantity <= 0) {
        query($db, 'DELETE FROM cart_items WHERE cart_id = ? AND product_id = ? AND color = ? AND size = ?', $key);
        return;
    }
    if ($delta > 0) {
        $inCart = (int) query($db, 'SELECT SUM(quantity) FROM cart_items WHERE cart_id = ? AND product_id = ?', [$cartId, $id])->fetchColumn();
        requireCondition($inCart + $delta <= $product['stock'], 'Số lượng vượt quá tồn kho.');
    }
    query($db, 'INSERT INTO cart_items (cart_id, product_id, color, size, quantity) VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE quantity = VALUES(quantity)', [...$key, $quantity]);
}

function placeOrder(PDO $db, string $cartId, ?array $user, array $input): string
{
    $paymentMethod = field($input + ['paymentMethod' => 'cod'], 'paymentMethod');
    requireCondition(in_array($paymentMethod, ['cod', 'bank_transfer'], true), 'Phương thức thanh toán chưa được hỗ trợ.');
    query($db, 'SELECT id FROM carts WHERE id = ? FOR UPDATE', [$cartId]);
    $cart = cartItems($db, $cartId, true);
    requireCondition((bool) $cart, 'Giỏ hàng đang trống.');
    $name = field($input, 'name');
    $phone = field($input, 'phone');
    $address = field($input, 'address');
    $notificationEmail = ($user['email'] ?? '') ?: field($input, 'email');
    requireCondition($notificationEmail === '' || (strlen($notificationEmail) <= 254 && filter_var($notificationEmail, FILTER_VALIDATE_EMAIL)),
        'Email nhận thông báo không hợp lệ.');
    requireCondition($name !== '' && mb_strlen($name) <= 120 && $address !== '' && mb_strlen($address) <= 300
        && preg_match('/^[+0-9 ().-]{7,25}$/D', $phone) && preg_match('/\d{7}/', preg_replace('/\D/', '', $phone)),
        'Vui lòng nhập họ tên, số điện thoại và địa chỉ giao hàng hợp lệ.');

    $subtotal = 0;
    $summary = [];
    foreach ($cart as $item) {
        $update = query($db, 'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
            [$item['quantity'], $item['productId'], $item['quantity']]);
        requireCondition($update->rowCount() === 1, 'Không đủ tồn kho cho ' . $item['name'] . '.', 409);
        $subtotal += $item['price'] * $item['quantity'];
        $variant = $item['size'] === 'Tiêu chuẩn' ? '' : $item['size'] . ' ';
        $summary[] = sprintf('%s (%sx%d)', $item['name'], $variant, $item['quantity']);
    }
    $settings = settings($db);
    $promo = query($db, 'SELECT promo FROM carts WHERE id = ?', [$cartId])->fetchColumn();
    $afterDiscount = $subtotal - ($promo === $settings['promoCode'] ? (int) round($subtotal * 0.1) : 0);
    $total = $afterDiscount + ($afterDiscount >= $settings['freeShipThreshold'] ? 0 : 30000);
    requireCondition($paymentMethod !== 'bank_transfer' || ($total > 0 && $total <= 9999999999999),
        'Số tiền không phù hợp với phương thức VietQR.');
    $id = '#PT' . strtoupper(bin2hex(random_bytes(6)));
    $orderedAt = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
    query($db, 'INSERT INTO orders (id, customer, email, notification_email, phone, address, items, total, status, ordered_at, ordered_time, payment_method, payment_expires_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, IF(?, UTC_TIMESTAMP() + INTERVAL 5 MINUTE, NULL))', [
        $id, $name, $user['email'] ?? '', $notificationEmail ?: null, $phone, $address, implode(', ', $summary), $total,
        $paymentMethod === 'bank_transfer' ? 'Chờ thanh toán' : 'Chờ xác nhận',
        $orderedAt->format('Y-m-d'), $orderedAt->format('H:i:s'), $paymentMethod, (int) ($paymentMethod === 'bank_transfer'),
    ]);
    foreach ($cart as $item) {
        query($db, 'INSERT INTO order_items VALUES (?, ?, ?, ?, ?, ?, ?)', [
            $id, $item['productId'], $item['name'], $item['color'], $item['size'], $item['quantity'], $item['price'],
        ]);
    }
    query($db, 'DELETE FROM carts WHERE id = ?', [$cartId]);
    return $id;
}

function saveProduct(PDO $db, array $input): void
{
    $id = integerField($input, 'id', 0, PHP_INT_MAX);
    $name = field($input, 'name');
    $category = field($input, 'category');
    $price = integerField($input, 'price', 0, 1000000000);
    $stock = integerField($input, 'stock', 0, 1000000);
    $badge = field($input, 'badge');
    $image = field($input, 'image');
    $description = field($input, 'description');
    $specText = field($input, 'specs');
    requireCondition(mb_strlen($specText) <= 400, 'Thông số sản phẩm quá dài.');
    $specs = preg_split('/\R/u', $specText, -1, PREG_SPLIT_NO_EMPTY);
    $specs = json_encode(array_values(array_filter(array_map('trim', $specs))), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    requireCondition($name !== '' && mb_strlen($name) <= 250 && mb_strlen($description) <= 4000
        && in_array($badge, ['none', 'sale', 'new'], true), 'Thông tin sản phẩm không hợp lệ.');
    $department = query($db, 'SELECT department FROM categories WHERE code = ?', [$category])->fetchColumn();
    requireCondition($department !== false, 'Danh mục không hợp lệ.');
    requireCondition($image === '' || (strlen($image) <= 2048 && filter_var($image, FILTER_VALIDATE_URL)
        && in_array(strtolower(parse_url($image, PHP_URL_SCHEME)), ['http', 'https'], true)), 'Đường dẫn ảnh không hợp lệ.');
    $fields = [$name, $category, $price, $stock, $badge, $image, $description, $specs];
    if ($id) {
        $previous = query($db, 'SELECT badge, originalPrice, stock FROM products WHERE id = ? FOR UPDATE', [$id])->fetch();
        requireCondition((bool) $previous, 'Sản phẩm không tồn tại.', 404);
        if (array_key_exists('expectedStock', $input)) {
            $expected = integerField($input, 'expectedStock', 0, PHP_INT_MAX);
            $current = (int) $previous['stock'];
            requireCondition($stock === $expected || $expected === $current, 'Tồn kho đã thay đổi. Hãy mở lại sản phẩm để cập nhật.', 409);
            $fields[3] = $stock === $expected ? $current : $stock;
        }
        $original = $badge !== 'sale' ? null : ($previous['badge'] === 'sale' && $previous['originalPrice'] > $price
            ? $previous['originalPrice'] : (int) round($price * 1.25));
        query($db, 'UPDATE products SET name=?, category=?, price=?, stock=?, badge=?, image=?, description=?, specs=?,
            originalPrice=? WHERE id=?', [...$fields, $original, $id]);
        return;
    }
    query($db, 'INSERT INTO products (name, category, price, stock, badge, image, description, specs, originalPrice, colors, sizes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
        ...$fields, $badge === 'sale' ? (int) round($price * 1.25) : null,
        '[{"name":"Đen Tuyền","hex":"#111111"},{"name":"Trắng Ngà","hex":"#F5F5F0"}]',
        $department === 'tech' ? '["Tiêu chuẩn"]' : '["S","M","L","XL"]',
    ]);
}

function changeOrderStatus(PDO $db, array $input, bool $staff = false): void
{
    $id = field($input, 'id');
    $status = field($input, 'status');
    requireCondition(in_array($status, ['Chờ xác nhận', 'Đang giao', 'Hoàn thành', 'Đã hủy'], true), 'Trạng thái không hợp lệ.');
    $order = query($db, 'SELECT status, goods_checked_at FROM orders WHERE id = ? FOR UPDATE', [$id])->fetch();
    requireCondition((bool) $order, 'Không tìm thấy đơn hàng.', 404);
    $previous = $order['status'];
    if ($staff) {
        requireCondition(($previous === 'Chờ xác nhận' && $status === 'Đang giao')
            || ($previous === 'Đang giao' && $status === 'Hoàn thành'),
            'Nhân viên chỉ có thể chuyển đơn sang Đang giao hoặc Hoàn thành theo đúng trình tự.', 403);
    }
    requireCondition(!in_array($previous, ['Chờ thanh toán', 'Đã hủy thanh toán'], true),
        'Hãy xử lý yêu cầu trong mục Chuyển khoản chờ xác nhận.', 409);
    if (!in_array($previous, ['Đang giao', 'Hoàn thành'], true) && in_array($status, ['Đang giao', 'Hoàn thành'], true)) {
        requireCondition($previous === 'Chờ xác nhận' && $order['goods_checked_at'] !== null,
            'Cần xác nhận đã kiểm tra hàng hóa trước khi giao.', 409);
    }
    if ($status !== $previous && ($status === 'Đã hủy' || $previous === 'Đã hủy')) {
        $items = query($db, 'SELECT product_id, SUM(quantity) AS quantity FROM order_items WHERE order_id = ?
            GROUP BY product_id', [$id])->fetchAll();
        foreach ($items as $item) {
            if ($status === 'Đã hủy') {
                query($db, 'UPDATE products SET stock = stock + ? WHERE id = ?', [$item['quantity'], $item['product_id']]);
            } else {
                $update = query($db, 'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
                    [$item['quantity'], $item['product_id'], $item['quantity']]);
                requireCondition($update->rowCount() === 1, 'Không đủ tồn kho để mở lại đơn hàng.', 409);
            }
        }
    }
    if ($previous === 'Đã hủy' && $status === 'Chờ xác nhận') {
        query($db, 'UPDATE orders SET status = ?, goods_checked_at = NULL, goods_checked_by = NULL WHERE id = ?', [$status, $id]);
    } else {
        query($db, 'UPDATE orders SET status = ? WHERE id = ?', [$status, $id]);
    }
}

function confirmOrderGoods(PDO $db, string $id, string $actor): void
{
    $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
    $updated = query($db, "UPDATE orders SET goods_checked_at = ?, goods_checked_by = ?
        WHERE id = ? AND status = 'Chờ xác nhận' AND goods_checked_at IS NULL", [$now->format('Y-m-d H:i:s'), $actor, $id]);
    requireCondition($updated->rowCount() === 1, 'Đơn đã được kiểm tra hoặc chưa sẵn sàng kiểm tra.', 409);
}

function readOrderNotes(PDO $db, string $id): array
{
    requireCondition((bool) query($db, "SELECT 1 FROM orders WHERE id = ?
        AND status NOT IN ('Chờ thanh toán', 'Đã hủy thanh toán')", [$id])->fetchColumn(), 'Không tìm thấy đơn hàng.', 404);
    return query($db, 'SELECT author_name AS author, body, created_at AS createdAt
        FROM order_notes WHERE order_id = ? ORDER BY id DESC', [$id])->fetchAll();
}

function addOrderNote(PDO $db, string $id, array $user, string $body): void
{
    requireCondition($body !== '' && mb_strlen($body) <= 500, 'Ghi chú phải có từ 1 đến 500 ký tự.');
    $order = query($db, "SELECT id FROM orders WHERE id = ? AND status NOT IN ('Chờ thanh toán', 'Đã hủy thanh toán') FOR UPDATE", [$id])->fetchColumn();
    requireCondition($order !== false, 'Không tìm thấy đơn hàng.', 404);
    $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
    query($db, 'INSERT INTO order_notes (order_id, author_email, author_name, body, created_at) VALUES (?, ?, ?, ?, ?)',
        [$id, $user['email'], $user['name'], $body, $now->format('Y-m-d H:i:s')]);
}

function resolveBankTransfer(PDO $db, string $id, bool $confirmed, string $actor): void
{
    $pending = query($db, "SELECT id FROM orders WHERE id = ? AND payment_method = 'bank_transfer'
        AND status = 'Chờ thanh toán' AND payment_expires_at > UTC_TIMESTAMP() FOR UPDATE", [$id])->fetchColumn();
    requireCondition($pending !== false, 'Yêu cầu chuyển khoản đã được xử lý hoặc không tồn tại.', 409);
    if ($confirmed) {
        $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
        $updated = query($db, "UPDATE orders SET status = 'Chờ xác nhận', payment_confirmed_at = ?, payment_confirmed_by = ?
            WHERE id = ? AND payment_expires_at > UTC_TIMESTAMP()", [$now->format('Y-m-d H:i:s'), $actor, $id]);
        requireCondition($updated->rowCount() === 1, 'Yêu cầu chuyển khoản đã hết hạn.', 409);
        return;
    }
    query($db, 'UPDATE products p JOIN (SELECT product_id, SUM(quantity) AS quantity
        FROM order_items WHERE order_id = ? GROUP BY product_id) i ON i.product_id = p.id
        SET p.stock = p.stock + i.quantity', [$id]);
    query($db, "UPDATE orders SET status = 'Đã hủy thanh toán' WHERE id = ?", [$id]);
}

function changePaymentMethod(PDO $db, ?array $user, array $input): string
{
    requireCondition(($user['role'] ?? '') === 'user', 'Vui lòng đăng nhập để đổi phương thức thanh toán.', 403);
    $id = field($input, 'id');
    $method = field($input, 'paymentMethod');
    requireCondition(in_array($method, ['cod', 'bank_transfer'], true), 'Phương thức thanh toán không hợp lệ.');
    $order = query($db, "SELECT payment_method, payment_confirmed_at, total, status,
        payment_expires_at > UTC_TIMESTAMP() AS active FROM orders WHERE id = ? AND email = ? FOR UPDATE",
        [$id, $user['email']])->fetch();
    requireCondition((bool) $order, 'Không tìm thấy đơn hàng.', 404);
    requireCondition(!$order['payment_confirmed_at'] && (
        ($order['payment_method'] === 'cod' && $order['status'] === 'Chờ xác nhận')
        || ($order['payment_method'] === 'bank_transfer' && $order['status'] === 'Chờ thanh toán' && $order['active'])
    ), 'Đơn đã được xử lý hoặc hết hạn đổi phương thức.', 409);
    if ($order['payment_method'] === $method) return $id;
    $isTransfer = $method === 'bank_transfer';
    requireCondition(!$isTransfer || ($order['total'] > 0 && $order['total'] <= 9999999999999), 'Số tiền không phù hợp với chuyển khoản.');
    query($db, 'UPDATE orders SET payment_method = ?, status = ?,
        payment_expires_at = IF(?, UTC_TIMESTAMP() + INTERVAL 5 MINUTE, NULL) WHERE id = ?',
        [$method, $isTransfer ? 'Chờ thanh toán' : 'Chờ xác nhận', (int) $isTransfer, $id]);
    return $id;
}
