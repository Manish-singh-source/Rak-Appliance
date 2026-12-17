# Deployment Guide

## Local Development (XAMPP)

### Prerequisites

- XAMPP with PHP 8.0+ and MySQL
- Composer installed globally
- Apache `AllowOverride All` set for the htdocs directory

### Setup Steps

```bash
# 1. Clone or copy the project
cd D:\xampp\htdocs\Rak-2

# 2. Install PHP dependencies
composer install

# 3. Create the database
# Open phpMyAdmin or MySQL CLI and run:
# CREATE DATABASE rak_appliances CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
mysql -u root rak_appliances < database/schema.sql

# 4. Create config files from templates
copy config\database.sample.php config\database.php
copy config\mail.sample.php config\mail.php
copy config\analytics.sample.php config\analytics.php

# 5. Edit config/database.php with your DB credentials
# Edit config/mail.php with your SMTP credentials
# Edit config/analytics.php with your GA4 Measurement ID

# 6. Create the first admin user
php scripts/create-admin.php

# 7. Set directory permissions (storage must be writable)
# Windows: usually writable by default under XAMPP
# Linux: chmod -R 755 storage/
```

---

## Production Deployment (Linux/cPanel/VPS)

### Server Requirements

- PHP 8.0 or higher
- Extensions: `pdo_mysql`, `openssl`, `mbstring`, `json`
- MySQL 5.7+ or MariaDB 10.3+
- Apache with `mod_rewrite` enabled
- Composer

### File Transfer

Upload all project files **except**:
- `config/database.php` (create on server)
- `config/mail.php` (create on server)
- `config/analytics.php` (create on server)
- `storage/google-service-account.json` (upload separately via SFTP)
- `vendor/` (run `composer install` on server)
- `.git/` (not needed on production)

### On the Server

```bash
# 1. Upload project files (via SFTP, rsync, or git pull)
cd /var/www/html/rak-appliances

# 2. Install dependencies (production mode — no dev packages)
composer install --no-dev --optimize-autoloader

# 3. Create database
mysql -u dbuser -p rak_appliances < database/schema.sql

# 4. Create config files
cp config/database.sample.php config/database.php
cp config/mail.sample.php config/mail.php
cp config/analytics.sample.php config/analytics.php
# Edit each with production credentials

# 5. Set storage permissions
chmod -R 755 storage/
chown -R www-data:www-data storage/

# 6. Create admin user
php scripts/create-admin.php
```

### Apache Virtual Host

```apache
<VirtualHost *:443>
    ServerName yourdomain.com
    DocumentRoot /var/www/html/rak-appliances
    
    <Directory /var/www/html/rak-appliances>
        AllowOverride All
        Require all granted
    </Directory>
    
    # SSL config here
</VirtualHost>
```

The `.htaccess` file handles:
- Private directory blocking (config/, classes/, includes/, etc.)
- URL rewriting (if needed)
- Security headers (X-Frame-Options, X-Content-Type-Options, etc.)
- Directory listing disabled

### Environment Hardening

In `config/app.php`, set:

```php
'debug' => false,  // Never true in production
```

In `includes/init.php`, when `APP_DEBUG` is false, errors are logged but not displayed.

---

## Git Workflow

### What is committed

- All PHP source files (`classes/`, `includes/`, `actions/`, `admin/`)
- All config **sample** files (`config/*.sample.php`)
- Database schema (`database/schema.sql`)
- Frontend assets and public pages
- `.htaccess`, `composer.json`, `composer.lock`

### What is NOT committed (see .gitignore)

```
config/database.php
config/mail.php
config/analytics.php
storage/google-service-account.json
storage/logs/
storage/cache/
vendor/
```

### Deploying a new version

```bash
# On production server
git pull origin main
composer install --no-dev --optimize-autoloader

# If there are new DB migrations, apply them manually
# (no migration runner — apply schema changes by hand)
```

---

## Database Migrations

There is no automated migration system. When the schema changes:

1. Add `ALTER TABLE` statements to `database/schema.sql` as comments at the bottom
2. Run them manually on each environment
3. Document the change in your commit message

---

## Backup Checklist

Before deploying:
- [ ] Back up the production database
- [ ] Back up `config/database.php`, `config/mail.php`, `config/analytics.php`
- [ ] Back up `storage/google-service-account.json`
- [ ] Test on staging/local first

---

## Troubleshooting

### 500 Internal Server Error on entire site
Check Apache error log. Common cause: `.htaccess` syntax error.

```bash
apache2ctl configtest
tail -n 50 /var/log/apache2/error.log
```

### "Class not found" errors
Run `composer dump-autoload` to rebuild the autoloader.

### "config/database.php not found"
The file is Git-ignored and must be created manually on each environment from `config/database.sample.php`.

### Private directories returning 200 instead of 403
Confirm `AllowOverride All` is set in your Apache config and `mod_rewrite` is enabled.

### Emails not sending
Check `config/mail.php` SMTP credentials. Test with:

```bash
php -r "require 'vendor/autoload.php'; // minimal SMTP test"
```

Also check `notification_logs` table for `status = 'failed'` rows with `error_message`.
