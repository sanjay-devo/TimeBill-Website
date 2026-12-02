<?php
/**
 * Configuration for the TimeBill email API.
 *
 * All credentials must be configured as Hostinger environment variables.
 * No secret may have a source-code fallback.
 */

date_default_timezone_set('Asia/Kolkata');

$smtpUsername = getenv('TIMEBILL_SMTP_USERNAME') ?: '';
$smtpPassword = getenv('TIMEBILL_SMTP_PASSWORD') ?: '';
$apiKey = getenv('TIMEBILL_API_KEY') ?: '';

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
        'file' => getenv('TIMEBILL_LOG_FILE') ?: __DIR__ . '/../logs/send-email.log',
    ],
];
