<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Core/Mail.php';

if (!smtpConfigured()) {
    fwrite(STDERR, "SMTP chưa được cấu hình.\n");
    exit(1);
}
if (!in_array('--watch', $argv, true)) {
    echo 'Đã gửi ' . deliverQueuedMail(database(), 25) . " email.\n";
    exit;
}

$db = null;
while (true) {
    try {
        $db ??= database();
        deliverQueuedMail($db, 25);
    } catch (Throwable $error) {
        error_log('CYANSTORE: mail worker will retry the database connection.');
        $db = null;
    }
    sleep(5);
}
