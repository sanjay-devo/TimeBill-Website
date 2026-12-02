# TimeBill Website — Hostinger Deployment

## Private configuration

The public website lives in `public_html`. Keep SMTP credentials and private logs outside that directory.

Create this file relative to the domain document root:

`private/timebill-secrets.php`

The PHP API resolves it as the sibling of `public_html` (not inside `public_html`). Use this structure:

```php
<?php
return [
    'SMTP_EMAIL' => 'your-smtp-mailbox@example.com',
    'SMTP_PASSWORD' => 'YOUR_HOSTINGER_SMTP_PASSWORD',
    'EMAIL_API_KEY' => '', // Not used by the current mobile-compatible endpoint.
];
```

Use the actual mailbox and password from Hostinger. Do not commit this file, paste credentials into GitHub, or put it under `public_html`. Restrict file permissions where the hosting plan allows (typically owner read/write only).

The API defaults to Hostinger SMTP on port 465 with SSL. Optional environment overrides:

- `TIMEBILL_SMTP_HOST`
- `TIMEBILL_SMTP_PORT`
- `TIMEBILL_SMTP_ENCRYPTION`
- `TIMEBILL_SMTP_USERNAME`
- `TIMEBILL_SMTP_PASSWORD`
- `TIMEBILL_ALLOWED_ORIGINS`
- `TIMEBILL_LOG_FILE`

The default log path is `private/logs/send-email.log`, outside the public web root.

## App and website integration contract

- Android invoice email endpoint: `https://timebill.indiacybercafe.com/api/send-email.php`.
- Method: `POST`, content type: `multipart/form-data`.
- Required text fields: `invoice_no`, `client_name`, `client_email`, `work_name`, `status`, `duration`, `rate`, `amount`, `subtotal`, `tax`, `total`, `generated_date`, `generated_time`, `business_name`, and `business_email`.
- Required file field: `invoice_pdf` (PDF, maximum 10 MB).
- Optional numeric fields: `amount_value`, `subtotal_value`, `tax_value`, `discount_value`, and `total_value`. These are dot-decimal numeric values so the server can evaluate tax/discount correctly regardless of the user's display locale.
- The endpoint returns JSON. Android must treat only HTTP 2xx with a successful API response as delivery success.

Firebase project alignment:
- Android Firebase project: `timebill-icc`.
- Website Realtime Database URL: `https://timebill-icc-default-rtdb.firebaseio.com`.
- Android app data is stored under per-installation guest nodes such as `users/{guestId}` and `profiles/{guestId}`.
- Website forms write to the separate `contact_messages` and `issue_reports` nodes. They do not read or write the Android user's private session records.

Exchange-rate provider:
- Android requests reference rates from `https://api.frankfurter.app/latest?from={BASE}&to={QUOTE}`.
- Frankfurter/ECB reference rates are informational and may not cover every ISO currency. If a currency pair is unsupported or the provider is unavailable, the app may use a cached rate or report that conversion is unavailable.

## Email API security note

The Android client must not contain a reusable server API key. The current endpoint therefore applies a per-IP limit of 10 invoice emails per hour rather than trusting a secret embedded in the APK. This is an interim abuse-control, not user authentication. Before treating the endpoint as fully production-secure, deploy Firebase App Check (or an authenticated backend token flow) and verify tokens server-side. Also review the Firebase Realtime Database rules in the Firebase Console; repository code alone cannot prove those rules are safe.

## PHP and validation

- PHP 8.2 or newer is recommended.
- Ensure outbound SMTP connections are allowed by the hosting account.
- The invoice endpoint accepts multipart form submissions with a PDF attachment up to 10 MB.
- Never report an email as sent unless the API returns a successful response.
- After deployment, send one test invoice to an address you control and confirm both delivery and the private server log.

## CI

The repository includes a GitHub Actions PHP syntax-lint workflow for pushes and pull requests to `main`. A successful lint run checks PHP syntax only; it does not prove SMTP credentials, Hostinger paths, Firebase rules, or live email delivery.
