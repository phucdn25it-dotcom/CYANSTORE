<?php

use PHPMailer\PHPMailer\PHPMailer;

function storeMailConfig(): array
{
    static $settings;
    if ($settings !== null) return $settings;

    $settings = ['host' => '', 'port' => 587, 'encryption' => 'tls', 'username' => '', 'password' => '', 'from' => ''];
    $phpIni = php_ini_loaded_file();
    $file = getenv('PHUCTECH_MAIL_CONFIG') ?: ($phpIni ? dirname($phpIni, 2) . '/cyanstore-private/mail.json' : '');
    if ($file !== '' && is_readable($file)) {
        $local = json_decode(file_get_contents($file), true);
        if (is_array($local)) $settings = array_replace($settings, array_intersect_key($local, $settings));
    }

    foreach ([
        'host' => 'PHUCTECH_SMTP_HOST', 'port' => 'PHUCTECH_SMTP_PORT', 'encryption' => 'PHUCTECH_SMTP_ENCRYPTION',
        'username' => 'PHUCTECH_SMTP_USER', 'password' => 'PHUCTECH_SMTP_PASSWORD', 'from' => 'PHUCTECH_SMTP_FROM',
    ] as $key => $variable) {
        $value = getenv($variable);
        if ($value !== false) $settings[$key] = $value;
    }
    return $settings;
}

function smtpConfigured(): bool
{
    $config = storeMailConfig();
    return (bool) $config['host'] && filter_var($config['from'], FILTER_VALIDATE_EMAIL) !== false;
}

function createStoreMailer(): PHPMailer
{
    require_once __DIR__ . '/../Support/PHPMailer/src/Exception.php';
    require_once __DIR__ . '/../Support/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/../Support/PHPMailer/src/SMTP.php';
    $config = storeMailConfig();
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->CharSet = 'UTF-8';
    $mail->Host = $config['host'];
    $mail->Port = (int) $config['port'];
    $mail->Timeout = 5;
    $encryption = $config['encryption'];
    if (!in_array($encryption, ['tls', 'ssl', 'none'], true)) throw new RuntimeException('Invalid SMTP encryption configuration.');
    if ($encryption === 'none' && !in_array($mail->Host, ['localhost', '127.0.0.1', '::1'], true)) {
        throw new RuntimeException('Unencrypted SMTP is allowed only on localhost.');
    }
    $mail->SMTPSecure = $encryption === 'none' ? '' : $encryption;
    $mail->SMTPAutoTLS = $encryption !== 'none';
    $mail->Username = $config['username'];
    $mail->SMTPAuth = $mail->Username !== '';
    $mail->Password = $config['password'];
    $mail->setFrom($config['from'], 'CYANSTORE');
    return $mail;
}

function sendStoreMail(string $recipient, string $subject, string $body, ?PHPMailer $mail = null): void
{
    $mail ??= createStoreMailer();
    $mail->clearAddresses();
    $mail->addAddress($recipient);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->send();
}

function deliverQueuedMail(PDO $db, int $limit): int
{
    if (!smtpConfigured()) return 0;
    $lock = 'cyanstore.mail.' . substr(hash('sha256', $db->query('SELECT DATABASE()')->fetchColumn()), 0, 24);
    if (!(int) query($db, 'SELECT GET_LOCK(?, 0)', [$lock])->fetchColumn()) return 0;
    $sent = 0;
    $mailer = null;
    try {
        $batch = $db->query('SELECT id, recipient, subject, body FROM mail_outbox
            WHERE sent_at IS NULL AND next_attempt_at <= UTC_TIMESTAMP()
            ORDER BY id LIMIT ' . max(1, min(25, $limit)))->fetchAll();
        foreach ($batch as $message) {
            try {
                if ($mailer === null) {
                    $mailer = createStoreMailer();
                    $mailer->SMTPKeepAlive = true;
                }
                sendStoreMail($message['recipient'], $message['subject'], $message['body'], $mailer);
            } catch (Throwable $error) {
                $mailer?->smtpClose();
                $mailer = null;
                query($db, 'UPDATE mail_outbox SET attempts = attempts + 1,
                    next_attempt_at = UTC_TIMESTAMP() + INTERVAL 5 MINUTE WHERE id = ?', [$message['id']]);
                error_log('CYANSTORE: SMTP delivery failed for queue item ' . (int) $message['id']);
                continue;
            }
            query($db, 'UPDATE mail_outbox SET sent_at = UTC_TIMESTAMP(), attempts = attempts + 1 WHERE id = ?', [$message['id']]);
            $sent++;
        }
    } finally {
        $mailer?->smtpClose();
        query($db, 'SELECT RELEASE_LOCK(?)', [$lock])->closeCursor();
    }
    return $sent;
}
