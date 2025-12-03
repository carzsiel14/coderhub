# Secure SMTP Setup for CoderHub

This file documents recommended, secure ways to configure SMTP credentials for the CoderHub app running on XAMPP/Apache (Windows). Do NOT store passwords in `config/config.php` in production.

## Overview
- The app reads SMTP configuration from environment variables:
  - `MAIL_HOST` (default: `smtp.gmail.com`)
  - `MAIL_PORT` (default: `587`)
  - `MAIL_ENCRYPTION` (default: `tls`)
  - `MAIL_USERNAME` (required)
  - `MAIL_PASSWORD` (required)
  - `MAIL_FROM_ADDRESS` (default: `coderhub.agent@gmail.com`)
  - `ADMIN_EMAIL` (default: `jcrlelis@gmail.com`)

- `config/config.php` will fall back to these defaults when environment variables are not set; passwords must be provided via environment variables.

## Recommended: Set environment variables for Apache only (preferred)
1. Open Apache's main config or your virtual host file. Example paths:
   - `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
   - or your vhost file under `C:\xampp\apache\conf\extra\`
2. Inside the appropriate `<VirtualHost>` block (or globally), add:

```
SetEnv MAIL_USERNAME "coderhub.agent@gmail.com"
SetEnv MAIL_PASSWORD "<your-app-password-here>"
SetEnv APP_ENV "production"
```

3. Save the file and restart Apache using the XAMPP Control Panel.

Notes:
- `SetEnv` keeps secrets scoped to Apache, avoiding system-wide exposure.
- If Apache runs as a Windows service, it will inherit these settings on restart.

## Alternative: Use Windows user/system environment variables (setx)
- Open PowerShell as Administrator (for system-wide vars) or normal (for user-level vars):

```powershell
setx MAIL_USERNAME "coderhub.agent@gmail.com"
setx MAIL_PASSWORD "qhgrpnrauiyzpkvo"
setx APP_ENV "production"
```

- After `setx`, restart Apache (XAMPP Control Panel) so the service picks up the new values.
- `setx` persists variables but does not update the current shell session.

## Quick temporary testing (NOT for production)
If you cannot set env vars immediately, you may temporarily add `putenv()` lines at the top of `config/config.php` for quick testing (remove them afterwards):

```php
putenv('MAIL_USERNAME=coderhub.agent@gmail.com');
putenv('MAIL_PASSWORD=qhgrpnrauiyzpkvo');
putenv('APP_ENV=development');
```

Restart Apache after changes.

## Verify configuration
- CLI helper (from project root):

```powershell
php .\scripts\check_mail_config.php
```

- Web API: `GET http://localhost/coderhub/api.php/mail_status` will return JSON with masked username and a `mail_configured` boolean.

## Test sending
- Use the test script (project root):

```powershell
php .\scripts\send_test_mail.php jcrlelis@gmail.com
```

- Or use the admin UI Reply button to send a real message to a client and verify delivery.

## Security recommendations
- Use an App Password (Google) if your account has 2FA. Do not use your main account password.
- Store secrets in the server environment or a secret manager — do not commit passwords to the repo.
- After verifying mail works, remove any temporary `putenv()` lines from `config/config.php`.

## Troubleshooting
- If sending fails, temporarily set `APP_ENV=development` to enable PHPMailer debug output in `c:\xampp\apache\logs\error.log`.
- Check `c:\xampp\apache\logs\error.log` for SMTP traces.

If you want, I can add instructions to automatically load `SetEnv` into your Apache service or help you add the `SetEnv` lines to a specific vhost file — tell me which method you prefer.
