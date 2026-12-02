<?php

date_default_timezone_set('Asia/Kolkata');

$privateSecretsFile = dirname(dirname(__DIR__)) . '/private/timebill-secrets.php';
if (!is_file($privateSecretsFile) || !is_readable($privateSecretsFile)) {
    error_log('TimeBill: private/timebill-secrets.php is missing or unreadable.');
    throw new RuntimeException('TimeBill email configuration is unavailable.');
}

$privateSecrets = require $privateSecretsFile;
if (!is_array($privateSecrets)) {
    throw new RuntimeException('TimeBill private secrets must return an array.');
}

$smtpEmail = trim((string) ($privateSecrets['SMTP_EMAIL'] ?? getenv('TIMEBILL_SMTP_USERNAME') ?: ''));
$smtpPassword = (string) ($privateSecrets['SMTP_PASSWORD'] ?? getenv('TIMEBILL_SMTP_PASSWORD') ?: '');
$apiKey = (string) ($privateSecrets['EMAIL_API_KEY'] ?? getenv('TIMEBILL_API_KEY') ?: '');

if ($smtpEmail === '' || !filter_var($smtpEmail, FILTER_VALIDATE_EMAIL) || $smtpPassword === '') {
    error_log('TimeBill: SMTP_EMAIL or SMTP_PASSWORD is missing or invalid.');
    throw new RuntimeException('TimeBill SMTP credentials are incomplete.');
}

$privateLogDirectory = dirname(dirname(__DIR__)) . '/private/logs';

return [
    'smtp' => [
        'host' => getenv('TIMEBILL_SMTP_HOST') ?: 'smtp.hostinger.com',
        'port' => (int) (getenv('TIMEBILL_SMTP_PORT') ?: 465),
        'encryption' => getenv('TIMEBILL_SMTP_ENCRYPTION') ?: 'ssl',
        'username' => $smtpEmail,
        'password' => $smtpPassword,
        'from_name' => 'TimeBill',
        'from_email' => $smtpEmail,
    ],
    'api' => [
        'key' => $apiKey,
        'allowed_origins' => array_values(array_filter(array_map(
            'trim',
            explode(',', getenv('TIMEBILL_ALLOWED_ORIGINS') ?: 'https://timebill.indiacybercafe.com,https://www.timebill.indiacybercafe.com')
        ))),
    ],
    'logging' => [
        'file' => getenv('TIMEBILL_LOG_FILE') ?: $privateLogDirectory . '/send-email.log',
    ],
];
