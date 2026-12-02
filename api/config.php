<?php
/**
 * TimeBill email API configuration.
 * Secrets are loaded from Hostinger's private/timebill-secrets.php,
 * which must remain outside version control and public web access.
 */

date_default_timezone_set('Asia/Kolkata');

$privateSecretsFile = dirname(dirname(__DIR__)) . '/private/timebill-secrets.php';
$privateSecrets = [];

if (is_file($privateSecretsFile)) {
    $loadedSecrets = require $privateSecretsFile;
    if (is_array($loadedSecrets)) {
        $privateSecrets = $loadedSecrets;
    }
}

$smtpUsername = (string) ($privateSecrets['SMTP_EMAIL'] ?? getenv('TIMEBILL_SMTP_USERNAME') ?: '');
$smtpPassword = (string) ($privateSecrets['SMTP_PASSWORD'] ?? getenv('TIMEBILL_SMTP_PASSWORD') ?: '');
$apiKey = (string) ($privateSecrets['EMAIL_API_KEY'] ?? getenv('TIMEBILL_API_KEY') ?: '');

return [
    'smtp' => [
        'host' => getenv('TIMEBILL_SMTP_HOST') ?: 'smtp.hostinger.com',
        'port' => (int) (getenv('TIMEBILL_SMTP_PORT') ?: 465),
        'encryption' => getenv('TIMEBILL_SMTP_ENCRYPTION') ?: 'ssl',
        'username' => $smtpUsername,
        'password' => $smtpPassword,
        'from_name' => 'TimeBill',
        'from_email' => $smtpUsername,
    ],
    'api' => [
        'key' => $apiKey,
        'allowed_origins' => array_values(array_filter(array_map(
            'trim',
            explode(',', getenv('TIMEBILL_ALLOWED_ORIGINS') ?: 'https://timebill.indiacybercafe.com,https://www.timebill.indiacybercafe.com')
        ))),
    ],
    'logging' => [
        'file' => getenv('TIMEBILL_LOG_FILE') ?: dirname(dirname(__DIR__)) . '/private/logs/send-email.log',
    ],
];
