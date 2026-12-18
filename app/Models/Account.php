<?php

function findSessionUser(PDO $db, string $email): ?array
{
    $user = query($db, 'SELECT email, role, name, shortName, initials, tier, phone, address,
        (cover_image IS NOT NULL) AS hasCover, auth_version AS authVersion FROM users WHERE email = ?',
        [$email])->fetch() ?: null;
    if ($user) {
        $user['hasCover'] = (bool) $user['hasCover'];
        if ($user['role'] === 'user') {
            $spent = query($db, "SELECT COALESCE(SUM(total), 0) FROM orders WHERE email = ? AND status = 'Hoàn thành'", [$email])->fetchColumn();
            $user['tier'] = membershipTier((int) $spent);
        }
    }
    return $user;
}

function membershipTier(int $spent): string
{
    return match (true) {
        $spent >= 20000000 => 'Platinum',
        $spent >= 10000000 => 'Gold',
        $spent >= 5000000 => 'Silver',
        default => 'Thành viên',
    };
}

function findLoginAccount(PDO $db, string $email): ?array
{
    return query($db, 'SELECT email, password_hash FROM users WHERE email = ?', [$email])->fetch() ?: null;
}

function listStaffAccounts(PDO $db): array
{
    return $db->query("SELECT name, email FROM users WHERE role = 'staff' ORDER BY name, email")->fetchAll();
}

function findCustomerCartId(PDO $db, string $email): ?string
{
    $id = query($db, 'SELECT cart_id FROM users WHERE email = ?', [$email])->fetchColumn();
    return is_string($id) ? $id : null;
}

function attachCustomerCart(PDO $db, string $email, string $guestCartId): string
{
    $db->beginTransaction();
    try {
        $cartId = query($db, "SELECT cart_id FROM users WHERE email = ? AND role = 'user' FOR UPDATE", [$email])->fetchColumn();
        if ($cartId === null) {
            $cartId = $guestCartId;
            query($db, 'UPDATE users SET cart_id = ? WHERE email = ?', [$cartId, $email]);
        } elseif ($cartId !== $guestCartId) {
            $guestPromo = query($db, 'SELECT promo FROM carts WHERE id = ? FOR UPDATE', [$guestCartId])->fetchColumn();
            if ($guestPromo !== false) {
                query($db, "INSERT INTO carts (id, promo) VALUES (?, ?)
                    ON DUPLICATE KEY UPDATE promo = IF(promo = '', VALUES(promo), promo)", [$cartId, $guestPromo]);
                query($db, 'INSERT INTO cart_items (cart_id, product_id, color, size, quantity)
                    SELECT ?, guest.product_id, guest.color, guest.size, guest.quantity FROM cart_items AS guest WHERE guest.cart_id = ?
                    ON DUPLICATE KEY UPDATE quantity = cart_items.quantity + VALUES(quantity)', [$cartId, $guestCartId]);
                query($db, 'DELETE FROM carts WHERE id = ?', [$guestCartId]);
            }
        }
        $db->commit();
        return $cartId;
    } catch (Throwable $error) {
        if ($db->inTransaction()) $db->rollBack();
        throw $error;
    }
}

function findCustomerCover(PDO $db, string $email): ?string
{
    $image = query($db, "SELECT cover_image FROM users WHERE email = ? AND role = 'user'", [$email])->fetchColumn();
    return is_string($image) ? $image : null;
}

function updateCustomerProfile(PDO $db, ?array $user, array $input, ?array $file): array
{
    requireCondition(($user['role'] ?? '') === 'user', 'Vui lòng đăng nhập tài khoản khách hàng.', 403);
    $phone = field($input, 'phone');
    $address = field($input, 'address');
    $digits = preg_replace('/\D/', '', $phone);
    requireCondition($phone === '' || (preg_match('/^[+0-9 ().-]{7,25}$/D', $phone) && strlen($digits) >= 7),
        'Số điện thoại không hợp lệ.');
    requireCondition(mb_strlen($address) <= 300, 'Địa chỉ không được vượt quá 300 ký tự.');

    $changes = 'phone = ?, address = ?';
    $values = [$phone, $address];
    if ($file !== null && ($file['error'] ?? null) !== UPLOAD_ERR_NO_FILE) {
        requireCondition(($file['error'] ?? null) === UPLOAD_ERR_OK && ($file['size'] ?? 0) > 0
            && $file['size'] <= 512 * 1024 && is_uploaded_file($file['tmp_name']), 'Ảnh bìa không hợp lệ hoặc vượt quá 512 KB.');
        $image = file_get_contents($file['tmp_name']);
        $dimensions = is_string($image) ? @getimagesizefromstring($image) : false;
        requireCondition($dimensions && $dimensions[2] === IMAGETYPE_JPEG && $dimensions[0] <= 1280 && $dimensions[1] <= 640,
            'Ảnh bìa phải là JPEG hợp lệ và không vượt quá 1280 × 640 px.');
        $changes .= ', cover_image = ?';
        $values[] = $image;
    } elseif (field($input, 'removeCover') === '1') {
        $changes .= ', cover_image = NULL';
    }
    query($db, "UPDATE users SET $changes WHERE email = ? AND role = 'user'", [...$values, $user['email']]);
    return findSessionUser($db, $user['email']);
}

function registerAccount(PDO $db, array $input, string $role = 'user'): void
{
    $name = field($input, 'name');
    $email = strtolower(field($input, 'email'));
    requireCondition($name !== '' && mb_strlen($name) <= 120, 'Họ tên phải có từ 1 đến 120 ký tự.');
    requireCondition(strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false, 'Email không hợp lệ.');
    $password = validatedNewPassword($input);

    $parts = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY);
    requireCondition(!empty($parts), 'Vui lòng nhập họ tên.');
    $parts = array_slice($parts, -2);
    $initials = mb_strtoupper(implode('', array_map(fn($part) => mb_substr($part, 0, 1), $parts)));
    try {
        query($db, "INSERT INTO users (email, role, name, shortName, initials, tier, phone, address, password_hash)
            VALUES (?, ?, ?, ?, ?, ?, '', '', ?)",
            [$email, $role, $name, implode(' ', $parts), $initials, $role === 'staff' ? 'Nhân viên' : 'Thành viên',
                password_hash($password, PASSWORD_DEFAULT)]);
    } catch (PDOException $error) {
        if ((int) ($error->errorInfo[1] ?? 0) === 1062) {
            throw new DomainException('Email này đã được đăng ký.', 409);
        }
        throw $error;
    }
}

function validatedNewPassword(array $input): string
{
    $password = is_string($input['password'] ?? null) ? $input['password'] : '';
    requireCondition(mb_strlen($password) >= 8 && strlen($password) <= 72 && !str_contains($password, "\0")
        && trim($password) !== '', 'Mật khẩu phải có ít nhất 8 ký tự và tối đa 72 byte.');
    requireCondition($password === ($input['confirmation'] ?? null), 'Mật khẩu xác nhận chưa khớp.');
    return $password;
}

function requestPasswordReset(PDO $db, string $email): void
{
    $email = strtolower($email);
    requireCondition(smtpConfigured(), 'Dịch vụ gửi mã OTP chưa được cấu hình.', 503);
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) return;

    $db->beginTransaction();
    try {
        $account = query($db, 'SELECT email FROM users WHERE email = ? AND password_hash IS NOT NULL FOR UPDATE', [$email])->fetchColumn();
        $recent = $account && query($db, 'SELECT 1 FROM password_resets
            WHERE email = ? AND requested_at > UTC_TIMESTAMP() - INTERVAL 1 MINUTE', [$account])->fetchColumn();
        if (!$account || $recent) {
            $db->commit();
            return;
        }
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $hash = password_hash($otp, PASSWORD_BCRYPT);
        query($db, 'INSERT INTO password_resets (email, token_hash, requested_at, expires_at, attempts)
            VALUES (?, ?, UTC_TIMESTAMP(), UTC_TIMESTAMP() + INTERVAL 10 MINUTE, 0)
            ON DUPLICATE KEY UPDATE token_hash = VALUES(token_hash), requested_at = VALUES(requested_at),
            expires_at = VALUES(expires_at), attempts = 0',
            [$account, $hash]);
        $db->commit();
    } catch (Throwable $error) {
        if ($db->inTransaction()) $db->rollBack();
        throw $error;
    }

    try {
        sendStoreMail($account, 'CYANSTORE - Mã OTP đặt lại mật khẩu',
            "Mã OTP của bạn: $otp\n\nNhập mã này trên CYANSTORE trong vòng 10 phút. Không chia sẻ mã với người khác.\nNếu bạn không yêu cầu, hãy bỏ qua email này.");
    } catch (Throwable $error) {
        query($db, 'UPDATE password_resets SET expires_at = UTC_TIMESTAMP() WHERE email = ? AND token_hash = ?', [$account, $hash]);
        error_log('CYANSTORE: password reset SMTP delivery failed.');
    }
}

function resetAccountPassword(PDO $db, array $input): void
{
    $email = strtolower(field($input, 'email'));
    $otp = field($input, 'otp');
    requireCondition(strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL)
        && preg_match('/^[0-9]{6}$/D', $otp), 'Email hoặc mã OTP không hợp lệ.');
    $password = validatedNewPassword($input);
    $db->beginTransaction();
    try {
        query($db, 'SELECT email FROM users WHERE email = ? FOR UPDATE', [$email])->fetchColumn();
        $reset = query($db, 'SELECT token_hash, attempts FROM password_resets WHERE email = ?
            AND expires_at > UTC_TIMESTAMP() FOR UPDATE', [$email])->fetch();
        requireCondition((bool) $reset, 'Mã OTP không hợp lệ, đã hết hạn hoặc đã được dùng.');
        requireCondition((int) $reset['attempts'] < 5, 'Bạn đã nhập sai quá nhiều lần. Hãy yêu cầu mã OTP mới.', 429);
        if (!password_verify($otp, $reset['token_hash'])) {
            query($db, 'UPDATE password_resets SET attempts = attempts + 1 WHERE email = ?', [$email]);
            $db->commit();
            throw new DomainException('Mã OTP không đúng.', 422);
        }
        query($db, 'UPDATE users SET password_hash = ?, auth_version = auth_version + 1 WHERE email = ?',
            [password_hash($password, PASSWORD_DEFAULT), $email]);
        query($db, 'DELETE FROM password_resets WHERE email = ?', [$email]);
        $db->commit();
    } catch (Throwable $error) {
        if ($db->inTransaction()) $db->rollBack();
        throw $error;
    }
}
