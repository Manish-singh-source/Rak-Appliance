# RAK Appliances — Backend System

A secure Core PHP + MySQL backend integrated into the RAK Appliances manufacturing/corporate website.

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Language | PHP 8.0+ (Core PHP, no frameworks) |
| Database | MySQL via PDO (prepared statements throughout) |
| Email | PHPMailer 7.5.0 via Composer |
| Analytics | Google Analytics 4 (frontend tracking + Data API) |
| Admin UI | Bootstrap 5 + Chart.js |

## Directory Structure

```
Rak-2/
├── actions/                  # Form POST handlers (PRG pattern)
│   ├── submit-registration.php
│   └── submit-contact.php
├── admin/                    # Admin panel (requires authentication)
│   ├── login.php
│   ├── logout.php
│   ├── forgot-password.php
│   ├── reset-password.php
│   ├── dashboard.php
│   ├── registrations/        # Registration management
│   ├── enquiries/            # Business & motor enquiries
│   ├── contacts/             # Contact form & get-in-touch
│   ├── analytics/            # GA4 analytics dashboard
│   ├── profile/              # Admin profile & password
│   ├── assets/css/admin.css
│   └── assets/js/admin.js
├── classes/                  # PHP classes (auto-loaded)
│   ├── Database.php          # PDO singleton
│   ├── Auth.php              # Admin authentication
│   ├── Registration.php      # Registration data layer
│   ├── ContactSubmission.php # Contact/enquiry data layer
│   ├── MailService.php       # PHPMailer wrapper
│   └── AnalyticsService.php  # GA4 Data API
├── config/                   # Configuration (mostly Git-ignored)
│   ├── app.php               # App constants, allowlists
│   ├── database.php          # DB credentials (Git-ignored)
│   ├── mail.php              # SMTP credentials (Git-ignored)
│   ├── analytics.php         # GA4 config (Git-ignored)
│   ├── database.sample.php   # Template (committed)
│   ├── mail.sample.php       # Template (committed)
│   └── analytics.sample.php  # Template (committed)
├── database/
│   └── schema.sql            # Full database schema
├── includes/                 # Shared PHP helpers
│   ├── init.php              # Bootstrap (session, autoload, helpers)
│   ├── functions.php         # Utility functions
│   ├── csrf.php              # CSRF token helpers
│   ├── validation.php        # Validator class
│   ├── rate-limit.php        # Rate limiting
│   └── analytics-tracking.php # GA4 gtag.js snippet
├── scripts/
│   └── create-admin.php      # CLI-only admin creation
├── storage/
│   ├── logs/                 # Application logs (Git-ignored)
│   └── cache/                # Analytics cache (Git-ignored)
├── vendor/                   # Composer packages (Git-ignored)
├── .htaccess                 # Security rules, mod_rewrite
├── .gitignore
└── composer.json
```

## First-Time Setup

### 1. Install Composer dependencies

```bash
cd D:\xampp\htdocs\Rak-2
composer install
```

### 2. Create configuration files

Copy the sample files and fill in real values:

```bash
copy config\database.sample.php config\database.php
copy config\mail.sample.php config\mail.php
copy config\analytics.sample.php config\analytics.php
```

Edit each file with your credentials. See individual sample files for field descriptions.

### 3. Create the database

```sql
CREATE DATABASE rak_appliances CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then import the schema:

```bash
mysql -u root rak_appliances < database/schema.sql
```

### 4. Create the first admin account

Run this from a terminal (CLI only — will not work in a browser):

```bash
php scripts/create-admin.php
```

You will be prompted for name, email, and password interactively.

### 5. Verify Apache is running with mod_rewrite

The `.htaccess` file requires `AllowOverride All` in your Apache config. On XAMPP this is usually already set for `htdocs/`.

## Admin Panel

Access at: `http://localhost/Rak-2/admin/login.php`

### Modules

| Module | URL | Description |
|--------|-----|-------------|
| Dashboard | `/admin/dashboard.php` | Stat cards + Chart.js charts |
| Registrations | `/admin/registrations/` | Dealer/distributor registrations |
| Enquiries | `/admin/enquiries/` | Business + motor enquiries |
| Contacts | `/admin/contacts/` | General contact + get-in-touch |
| Analytics | `/admin/analytics/` | GA4 metrics (requires setup) |
| Profile | `/admin/profile/` | Update name/email, change password |

## Form Sources

The `contact_submissions` table stores all inbound contact with a `source` column:

| Source | Triggered by |
|--------|-------------|
| `contact_form` | Contact page general form |
| `business_enquiry` | "Business Enquiry" buttons in footer/pages |
| `motor_enquiry` | Motor cards on Manufacturing page (9 motors) |
| `get_in_touch` | "Get in Touch" CTA on Manufacturing page |

## Security Features

- PDO prepared statements (no raw SQL)
- CSRF tokens on all forms (`hash_equals()` comparison)
- Idempotency keys (prevent duplicate submissions)
- Honeypot spam field on all public forms
- Rate limiting via database (`rate_limits` table)
- bcrypt password hashing (cost 12)
- Split remember-me tokens (selector + hashed verifier)
- Session regeneration on login
- Allowlist-based sort columns/directions
- CSV formula injection prevention
- Private directories blocked via mod_rewrite (403)
- No SQL errors exposed to visitors

## Git Security

The following files are **never committed**:

- `config/database.php` — DB credentials
- `config/mail.php` — SMTP credentials
- `config/analytics.php` — GA4 service account path
- `storage/google-service-account.json` — GA4 service account key
- `vendor/` — Composer packages
- `storage/logs/` — Runtime logs
- `storage/cache/` — Analytics cache

Use the `.sample.php` files as templates when setting up a new environment.

## Environment Variables (optional)

As an alternative to editing `config/database.php`, you can set:

```
RAK_DB_HOST, RAK_DB_NAME, RAK_DB_USER, RAK_DB_PASS
```

These are read in `config/database.php` via `$_ENV` if the config file supports it.

## Mail Configuration

PHPMailer is used for all outgoing email. Configure `config/mail.php` with your SMTP provider. See `config/mail.sample.php` for all options. HTML templates are embedded in `classes/MailService.php`.

Notifications sent:
- New registration → admin email
- New contact/enquiry → admin email
- Password reset link → admin email

## Analytics

Frontend GA4 tracking is included on all public pages via `includes/analytics-tracking.php`. Set your Measurement ID in `config/analytics.php`.

The admin analytics dashboard calls the GA4 Data API using a service account. See `GOOGLE-ANALYTICS-SETUP.md` for full setup instructions.
