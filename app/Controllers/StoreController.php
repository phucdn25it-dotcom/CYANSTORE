<?php

final class StoreController
{
    public function handle(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        session_start([
            'use_strict_mode' => 1,
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        $_SESSION['cart'] ??= bin2hex(random_bytes(24));

        try {
            $db = database();
            expireBankTransfers($db);
            $cartId = $_SESSION['cart'];
            $local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
            $demo = $local && getenv('PHUCTECH_DEMO') !== '0';
            $user = empty($_SESSION['email']) ? null
                : findSessionUser($db, $_SESSION['email']);
            if ($user && (int) $user['authVersion'] !== (int) ($_SESSION['auth_version'] ?? 0)) {
                unset($_SESSION['email'], $_SESSION['auth_version']);
                $user = null;
            }
            if (($user['role'] ?? '') === 'user') {
                $accountCart = findCustomerCartId($db, $user['email']);
                if ($accountCart === null) {
                    $accountCart = attachCustomerCart($db, $user['email'], $cartId);
                    $_SESSION['cart'] = bin2hex(random_bytes(24));
                }
                $cartId = $accountCart;
            }
            $method = $_SERVER['REQUEST_METHOD'];
            if ($method === 'GET' && ($_GET['profile-cover'] ?? '') === '1') {
                requireCondition(($user['role'] ?? '') === 'user', 'Vui lòng đăng nhập tài khoản khách hàng.', 403);
                $image = findCustomerCover($db, $user['email']);
                requireCondition($image !== null, 'Chưa có ảnh bìa.', 404);
                header('Content-Type: image/jpeg');
                header('X-Content-Type-Options: nosniff');
                echo $image;
                return;
            }
            $orderId = null;
            $notes = null;
            if ($method === 'POST') {
                requireCondition(hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''), 'Phiên làm việc hết hạn. Vui lòng tải lại trang.', 403);
                $multipart = str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data;');
                $input = $multipart ? $_POST : json_decode(file_get_contents('php://input', false, null, 0, 16385), true);
                requireCondition(is_array($input), 'Dữ liệu gửi lên không hợp lệ.', 400);
                $action = field($input, 'action');
                requireCondition(!$multipart || $action === 'update-profile', 'Dữ liệu tải lên không hợp lệ.', 400);
                if ($action === 'login') {
                    $account = findLoginAccount($db, field($input, 'email'));
                    $password = is_string($input['password'] ?? null) ? $input['password'] : '';
                    if (($input['demo'] ?? false) === true) {
                        requireCondition($demo, 'Đăng nhập mẫu chỉ khả dụng trên máy cục bộ.', 403);
                        $password = '123456';
                    }
                    $defaultPassword = $account && $account['password_hash'] && password_verify('123456', $account['password_hash']);
                    requireCondition($account && $account['password_hash'] && ($local || !$defaultPassword)
                        && password_verify($password, $account['password_hash']), 'Email hoặc mật khẩu không đúng.', 401);
                    $user = findSessionUser($db, $account['email']);
                    $cartId = $_SESSION['cart'];
                    if ($user['role'] === 'user') {
                        $cartId = attachCustomerCart($db, $user['email'], $cartId);
                        $_SESSION['cart'] = bin2hex(random_bytes(24));
                    }
                    if (in_array($user['role'], ['admin', 'staff'], true)) {
                        recordActivity($db, $user, 'login');
                    }
                    session_regenerate_id(true);
                    $_SESSION['email'] = $account['email'];
                    $_SESSION['auth_version'] = $user['authVersion'];
                } elseif ($action === 'register') {
                    registerAccount($db, $input);
                    http_response_code(201);
                } elseif ($action === 'forgot-password') {
                    requestPasswordReset($db, field($input, 'email'));
                } elseif ($action === 'reset-password') {
                    resetAccountPassword($db, $input);
                    unset($_SESSION['email'], $_SESSION['auth_version']);
                    session_regenerate_id(true);
                    $user = null;
                    $cartId = $_SESSION['cart'];
                } elseif ($action === 'logout') {
                    unset($_SESSION['email'], $_SESSION['auth_version']);
                    session_regenerate_id(true);
                    $user = null;
                    $cartId = $_SESSION['cart'];
                } elseif ($action === 'update-profile') {
                    $user = updateCustomerProfile($db, $user, $input, $_FILES['cover'] ?? null);
                } else {
                    $adminActions = ['save-product', 'delete-product', 'settings', 'cancel-transfer', 'create-staff'];
                    if (in_array($action, $adminActions, true)) {
                        requireCondition(($user['role'] ?? '') === 'admin', 'Bạn cần đăng nhập với quyền quản trị.', 403);
                    }
                    if (in_array($action, ['order-status', 'confirm-transfer', 'confirm-goods', 'order-notes', 'add-order-note', 'stock-move'], true)) {
                        requireCondition(in_array($user['role'] ?? '', ['admin', 'staff'], true), 'Bạn không có quyền thực hiện thao tác này.', 403);
                    }
                    $db->beginTransaction();
                    try {
                        switch ($action) {
                            case 'cart-add':
                            case 'cart-change':
                            case 'cart-remove':
                            case 'promo':
                                changeCart($db, $cartId, $action, $input);
                                break;
                            case 'checkout':
                                $orderId = placeOrder($db, $cartId, $user, $input);
                                break;
                            case 'change-payment-method':
                                $orderId = changePaymentMethod($db, $user, $input);
                                break;
                            case 'save-product':
                                saveProduct($db, $input);
                                break;
                            case 'delete-product':
                                deleteProduct($db, integerField($input, 'id', 1, PHP_INT_MAX));
                                break;
                            case 'order-status':
                                changeOrderStatus($db, $input, $user['role'] === 'staff');
                                break;
                            case 'confirm-goods':
                                confirmOrderGoods($db, field($input, 'id'), $user['email']);
                                break;
                            case 'add-order-note':
                            case 'order-notes':
                                $id = field($input, 'id');
                                if ($action === 'add-order-note') addOrderNote($db, $id, $user, field($input, 'body'));
                                $notes = readOrderNotes($db, $id);
                                break;
                            case 'create-staff':
                                registerAccount($db, $input, 'staff');
                                break;
                            case 'stock-move':
                                recordStockMovement($db, $user, $input);
                                break;
                            case 'confirm-transfer':
                            case 'cancel-transfer':
                                resolveBankTransfer($db, field($input, 'id'), $action === 'confirm-transfer', $user['email']);
                                break;
                            case 'settings':
                                saveSettings($db, $input);
                                break;
                            default:
                                throw new DomainException('Không tìm thấy thao tác.', 404);
                        }
                        $activity = match ($action) {
                            'save-product' => [
                                $input['id'] === 0 ? 'create-product' : 'update-product',
                                '#' . ($input['id'] ?: $db->lastInsertId()), '',
                            ],
                            'delete-product' => [$action, '#' . $input['id'], ''],
                            'order-status' => [$action, field($input, 'id'), field($input, 'status')],
                            'confirm-goods', 'confirm-transfer', 'cancel-transfer', 'add-order-note' => [$action, field($input, 'id'), ''],
                            'create-staff' => [$action, strtolower(field($input, 'email')), ''],
                            'stock-move' => [$action, '#' . $input['productId'], ($input['direction'] === 'in' ? 'Nhập +' : 'Xuất −') . $input['quantity']],
                            'settings' => [$action, '', ''],
                            default => null,
                        };
                        if ($activity !== null) recordActivity($db, $user, ...$activity);
                        $db->commit();
                    } catch (Throwable $error) {
                        if ($db->inTransaction()) $db->rollBack();
                        throw $error;
                    }
                }
            } else {
                requireCondition($method === 'GET', 'Phương thức không được hỗ trợ.', 405);
            }

            $db->beginTransaction();
            if ($user) unset($user['authVersion']);
            $state = storeState($db, $cartId, $user, $demo, $_SESSION['csrf']);
            $transfer = $orderId === null ? null : findOrderTransfer($db, $orderId);
            $db->commit();
            echo json_encode(['state' => $state, 'orderId' => $orderId, 'transfer' => $transfer, 'notes' => $notes], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (DomainException $error) {
            http_response_code($error->getCode());
            echo json_encode(['error' => $error->getMessage()], JSON_UNESCAPED_UNICODE);
        } catch (PDOException $error) {
            error_log($error);
            http_response_code(500);
            $driverCode = $error->errorInfo[1] ?? null;
            $message = in_array($driverCode, [1045, 1049, 1146, 2002, 2003], true)
                ? 'Không kết nối được CSDL CYANSTORE. Hãy kiểm tra MySQL trong XAMPP, cấu hình kết nối và tệp database/phuctech.sql.'
                : 'Không thể xử lý yêu cầu cơ sở dữ liệu.';
            echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $error) {
            error_log($error);
            http_response_code(500);
            echo json_encode(['error' => 'Không thể xử lý yêu cầu cơ sở dữ liệu.']);
        }
    }
}
