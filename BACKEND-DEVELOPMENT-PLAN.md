# RAK Appliances – Backend Development Plan

**Project:** RAK Appliances Corporate & Manufacturing Website  
**Technology:** Core PHP 8.0, MySQL, PDO  
**Environment:** XAMPP (PHP 8.0.30, pdo_mysql confirmed)  
**Date:** 2026-12-14  
**Status:** Phase 1 – Analysis complete, ready for implementation  

---

## 1. Current Project Structure

```
Rak-2/                            (D:\xampp\htdocs\Rak-2)
├── index.php                     Homepage
├── about.php                     About page
├── products.php                  Products catalogue
├── manufacturing.php             Manufacturing & motor range
├── certifications.php            Certifications page
├── contact.php                   Contact form (uses PHP mail(), no DB)
├── register.php                  Registration form (fake success, no DB)
├── header.php                    Wraps navbar.php in <header>
├── navbar.php                    Navigation; uses $page variable for active state
├── footer.php                    Footer with Business Enquiry → contact.php
├── assets/
│   ├── css/style.css             Single shared stylesheet (v14/v15 query string)
│   └── myimage/                  All images, logos, certifications, motor photos
│       └── Rak video.mp4         Large hero video (already Git-ignored)
├── .gitignore                    Currently excludes: Rak video.mp4, .env, node_modules/, vendor/
└── .git/                         3 commits; tag v1.0-frontend-baseline created
```

### Key findings from frontend inspection

| File | Current state | Backend impact |
|---|---|---|
| `register.php` | POST sets `$submitted = true`; no DB, no validation | Must be fully replaced with real handler |
| `contact.php` | POST calls `mail()` directly; no DB storage | Must add DB save + CSRF + rate limit; replace mail() with PHPMailer |
| `footer.php` | Business Enquiry → plain `contact.php` | Add `?source=business_enquiry` |
| `manufacturing.php` | 9 motor enquiry arrows → plain `contact.php` | Add `?source=motor_enquiry&interest=<slug>` per motor |
| `manufacturing.php` | "Get in Touch" CTA → plain `contact.php` | Add `?source=get_in_touch` |
| All pages | No GA4 scripts | Add GA4 measurement ID include to every page head |
| All pages | `$page` variable set at top of each file | Preserved; shared `<head>` include added per page |
| `header.php` | Contains only `<header>…navbar.php…</header>` | No structural change needed |
| `navbar.php` | Static navigation; uses `$page` for active class | No structural change needed |

### Motor allowlist extracted from manufacturing.php

| Slug (URL param) | Display name | data-category |
|---|---|---|
| `750w-copper-motor` | 750W Copper Motor | copper |
| `bullet-hybrid-motor` | Bullet Hybrid Motor | hybrid bullet |
| `eco-hanging-motor-500w-hybrid` | Eco Hanging Motor 500W Hybrid | hybrid hanging |
| `hanging-motor-500w-hybrid` | Hanging Motor 500W Hybrid | hybrid hanging |
| `750w-hybrid-motor` | 750W Hybrid Motor | hybrid |
| `bullet-motor-with-fan` | Bullet Motor with Fan | bullet |
| `1000w-copper-motor` | 1000W Copper Motor | copper |
| `bullet-motor-copper` | Bullet Motor Copper | copper bullet |
| `800w-copper-motor` | 800W Copper Motor | copper |

---

## 2. Required Backend Modules

| Module | Priority | Description |
|---|---|---|
| Database connection | Critical | PDO singleton, UTF8MB4, exceptions |
| Security helpers | Critical | CSRF, XSS escape, rate limiter, honeypot |
| Session & auth | Critical | Admin login, session management, remember-me |
| Registration form | Critical | Save to `registrations` table, PRG pattern |
| Contact form | Critical | Save to `contact_submissions`, source routing |
| Admin authentication | Critical | Login, logout, password reset, profile |
| Admin dashboard | High | Stats cards, Chart.js charts |
| Enquiries management | High | Business + motor enquiries (source filter) |
| Registrations management | High | Full CRUD, notes, CSV export |
| Contact management | High | Messages + get-in-touch, notes, CSV export |
| Email notifications | Medium | PHPMailer SMTP, HTML templates |
| GA4 frontend tracking | Medium | Measurement ID configurable |
| GA4 admin dashboard | Lower | Data API, service account, charts |

---

## 3. Proposed Backend Folder Structure

```
Rak-2/
│
├── [all existing frontend files – unchanged]
│
├── config/
│   ├── database.php              DB credentials (Git-ignored via .gitignore)
│   ├── database.sample.php       Template with placeholders (committed)
│   ├── app.php                   Base URL, app name, timezone, allowed sources/motors
│   ├── mail.php                  SMTP credentials (Git-ignored)
│   ├── mail.sample.php           Template (committed)
│   └── analytics.php             GA4 credentials (Git-ignored)
│   └── analytics.sample.php      Template (committed)
│
├── includes/
│   ├── init.php                  Session start, timezone, error reporting, autoload
│   ├── functions.php             Reusable helpers (escape, redirect, paginate, etc.)
│   ├── csrf.php                  Token generation and verification
│   ├── validation.php            Shared field validators
│   ├── rate-limit.php            DB-backed rate limiter
│   └── analytics-tracking.php   GA4 head snippet (configurable measurement ID)
│
├── classes/
│   ├── Database.php              PDO singleton
│   ├── Auth.php                  Admin login, session, remember-me, rate limit
│   ├── Registration.php          Save, fetch, update registrations
│   ├── ContactSubmission.php     Save, fetch, update contact_submissions
│   ├── MailService.php           PHPMailer wrapper, HTML templates, retry queue
│   └── AnalyticsService.php      GA4 Data API wrapper with caching
│
├── actions/
│   ├── submit-registration.php   POST endpoint for register.php (PRG)
│   └── submit-contact.php        POST endpoint for contact.php (PRG)
│
├── admin/
│   ├── index.php                 Redirect to login or dashboard
│   ├── login.php                 Admin login
│   ├── logout.php                POST-only secure logout
│   ├── dashboard.php             Stats + charts
│   ├── forgot-password.php       Request reset link
│   ├── reset-password.php        Process token + new password
│   │
│   ├── includes/
│   │   ├── auth-check.php        Included at top of every admin page
│   │   ├── header.php            Admin HTML head + navbar
│   │   ├── sidebar.php           Collapsible sidebar
│   │   └── footer.php            Admin HTML close
│   │
│   ├── enquiries/
│   │   ├── index.php             List (search, filter, paginate)
│   │   ├── view.php              Detail view
│   │   ├── update-status.php     POST: update status
│   │   ├── add-note.php          POST: add follow-up note
│   │   └── export.php            CSV download (filtered)
│   │
│   ├── registrations/
│   │   ├── index.php
│   │   ├── view.php
│   │   ├── update-status.php
│   │   ├── add-note.php
│   │   └── export.php
│   │
│   ├── contacts/
│   │   ├── index.php
│   │   ├── view.php
│   │   ├── update-status.php
│   │   ├── add-note.php
│   │   └── export.php
│   │
│   ├── analytics/
│   │   └── index.php             GA4 Data API reports + Chart.js
│   │
│   ├── profile/
│   │   ├── index.php             Update name/email
│   │   └── change-password.php   Change password (requires current password)
│   │
│   └── assets/
│       ├── css/admin.css         Admin panel styles (Bootstrap 5 + RAK brand)
│       └── js/admin.js           Admin panel scripts (toasts, confirmations, etc.)
│
├── database/
│   └── schema.sql                All CREATE TABLE statements; safe to re-import
│
├── storage/
│   ├── logs/                     PHP error logs, mail failure logs (Git-ignored)
│   └── cache/                    GA4 API response cache (Git-ignored)
│
├── scripts/
│   └── create-admin.php          CLI-only script to create first admin
│
├── vendor/                       Composer packages (PHPMailer, GA PHP client)
│                                 (Git-ignored; install via composer install)
│
├── .htaccess                     Updated: block config/, storage/, scripts/, database/ from HTTP
├── .gitignore                    Updated: add config/*.php (not *.sample.php), storage/, vendor/
├── BACKEND-DEVELOPMENT-PLAN.md   This file
├── DATABASE-STRUCTURE.md         Schema reference
├── GOOGLE-ANALYTICS-SETUP.md     GA4 & service account setup guide
├── DEPLOYMENT-GUIDE.md           cPanel deployment instructions
├── TESTING-REPORT.md             Test results per phase
└── README.md                     Project overview and quickstart
```

---

## 4. Existing Frontend Functionality Mapping

### Pages to preserve untouched
- `index.php` – hero, about snippet, product slider (JS), manufacturing snippet, partners
- `about.php` – full about page
- `products.php` – mixer grinder showcase carousel
- `certifications.php` – certification image gallery/lightbox
- `header.php` – unchanged
- `navbar.php` – unchanged
- `assets/css/style.css` – unchanged
- `assets/myimage/*` – unchanged

### Pages requiring backend integration (minimal changes)
| Page | Change | Preservation |
|---|---|---|
| `register.php` | Add CSRF hidden field; change `action` to `actions/submit-registration.php`; show flash success/error from session | Form layout, all fields, all CSS, PRG pattern |
| `contact.php` | Add CSRF hidden field; add hidden `source` input from URL; change `action` to `actions/submit-contact.php`; show session flash messages | Form layout, all fields, all CSS |
| `footer.php` | Update Business Enquiry link to `contact.php?source=business_enquiry` | All HTML/CSS unchanged |
| `manufacturing.php` | Update 9 motor arrows to `contact.php?source=motor_enquiry&interest=<slug>`; update "Get in Touch" to `contact.php?source=get_in_touch` | All HTML/CSS/JS unchanged |
| All pages | Add GA4 head snippet (1 line `require`); add `includes/init.php` | No visual change |

---

## 5. Database Architecture

### Database name: `rak_appliances`
### Character set: utf8mb4 / utf8mb4_unicode_ci

#### `admins`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| name | VARCHAR(120) NOT NULL | |
| email | VARCHAR(180) UNIQUE NOT NULL | Login identifier |
| password | VARCHAR(255) NOT NULL | password_hash() bcrypt |
| status | ENUM('active','inactive') DEFAULT 'active' | |
| last_login_at | DATETIME NULL | |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | |

#### `admin_password_resets`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| admin_id | INT UNSIGNED FK(admins.id) | |
| token_hash | VARCHAR(64) NOT NULL | hash('sha256', token) |
| expires_at | DATETIME NOT NULL | 1 hour expiry |
| used_at | DATETIME NULL | Single-use: set on redemption |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |

#### `admin_remember_tokens`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| admin_id | INT UNSIGNED FK(admins.id) | |
| selector | VARCHAR(24) NOT NULL UNIQUE | First 12 bytes of token, base64 |
| token_hash | VARCHAR(64) NOT NULL | hash('sha256', remainder) |
| expires_at | DATETIME NOT NULL | 30-day expiry |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |

#### `registrations`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| reference_number | VARCHAR(20) UNIQUE NOT NULL | REG-YYYYMMDD-NNNN |
| full_name | VARCHAR(120) NOT NULL | |
| company_name | VARCHAR(120) NULL | Optional |
| mobile | VARCHAR(20) NOT NULL | Stored as string |
| email | VARCHAR(180) NOT NULL | |
| state | VARCHAR(80) NOT NULL | |
| city | VARCHAR(80) NOT NULL | |
| address | TEXT NOT NULL | |
| product | ENUM('Mixer Grinder','Mixer Motor','Home Appliances','Other') NOT NULL | |
| quantity | INT UNSIGNED NOT NULL | Positive integer only |
| purchase_type | ENUM('Personal','Wholesale','Retail') NOT NULL | |
| message | TEXT NULL | Optional |
| status | ENUM('New','Contacted','In Progress','Closed','Spam') DEFAULT 'New' | |
| archived_at | DATETIME NULL | Soft archive |
| idempotency_key | VARCHAR(64) NULL UNIQUE | Duplicate submission guard |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | |

**Indexes:** email, mobile, status, created_at, product, purchase_type, archived_at

#### `contact_submissions`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| reference_number | VARCHAR(20) UNIQUE NOT NULL | ENQ-YYYYMMDD-NNNN |
| name | VARCHAR(120) NOT NULL | |
| email | VARCHAR(180) NOT NULL | |
| phone | VARCHAR(20) NULL | Optional |
| subject | VARCHAR(255) NULL | Optional; auto-filled for motor enquiries |
| message | TEXT NOT NULL | |
| source | ENUM('contact_form','business_enquiry','motor_enquiry','get_in_touch') NOT NULL | |
| product_interest | VARCHAR(120) NULL | Motor slug, validated against allowlist |
| status | ENUM('New','Contacted','In Progress','Resolved','Closed','Spam') DEFAULT 'New' | |
| read_at | DATETIME NULL | Marks as read |
| archived_at | DATETIME NULL | Soft archive |
| idempotency_key | VARCHAR(64) NULL UNIQUE | Duplicate submission guard |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | |

**Indexes:** email, source, status, created_at, product_interest, archived_at

#### `registration_notes`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| registration_id | INT UNSIGNED FK(registrations.id) | |
| admin_id | INT UNSIGNED FK(admins.id) | |
| note | TEXT NOT NULL | |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | |

#### `contact_notes`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| contact_submission_id | INT UNSIGNED FK(contact_submissions.id) | |
| admin_id | INT UNSIGNED FK(admins.id) | |
| note | TEXT NOT NULL | |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | |

#### `notification_logs`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| submission_type | ENUM('registration','contact_submission') NOT NULL | |
| submission_id | INT UNSIGNED NOT NULL | |
| notification_type | VARCHAR(60) NOT NULL | e.g. 'admin_new_registration' |
| delivery_status | ENUM('pending','sent','failed') DEFAULT 'pending' | |
| attempt_count | TINYINT UNSIGNED DEFAULT 0 | |
| error_message | TEXT NULL | SMTP failure reason (no credentials) |
| sent_at | DATETIME NULL | |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| updated_at | DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | |

#### `rate_limits`
| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT PK | |
| identifier | VARCHAR(255) NOT NULL | IP or email hash |
| action | VARCHAR(60) NOT NULL | 'login', 'contact', 'register' |
| attempts | TINYINT UNSIGNED DEFAULT 1 | |
| first_attempt_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |
| blocked_until | DATETIME NULL | |
| INDEX | (identifier, action) | |

---

## 6. Files to Create (New)

### Configuration
- `config/database.php` – DB credentials (Git-ignored)
- `config/database.sample.php` – Placeholder template
- `config/app.php` – APP_NAME, BASE_URL, timezone, motor allowlist, source allowlist
- `config/mail.php` – SMTP credentials (Git-ignored)
- `config/mail.sample.php`
- `config/analytics.php` – GA4 Measurement ID, Property ID, service account path
- `config/analytics.sample.php`

### Includes
- `includes/init.php`
- `includes/functions.php`
- `includes/csrf.php`
- `includes/validation.php`
- `includes/rate-limit.php`
- `includes/analytics-tracking.php`

### Classes
- `classes/Database.php`
- `classes/Auth.php`
- `classes/Registration.php`
- `classes/ContactSubmission.php`
- `classes/MailService.php`
- `classes/AnalyticsService.php`

### Form actions
- `actions/submit-registration.php`
- `actions/submit-contact.php`

### Admin panel (22 files)
- `admin/index.php`, `admin/login.php`, `admin/logout.php`
- `admin/dashboard.php`
- `admin/forgot-password.php`, `admin/reset-password.php`
- `admin/includes/auth-check.php`, `admin/includes/header.php`, `admin/includes/sidebar.php`, `admin/includes/footer.php`
- `admin/enquiries/index.php`, `admin/enquiries/view.php`, `admin/enquiries/update-status.php`, `admin/enquiries/add-note.php`, `admin/enquiries/export.php`
- `admin/registrations/index.php`, `admin/registrations/view.php`, `admin/registrations/update-status.php`, `admin/registrations/add-note.php`, `admin/registrations/export.php`
- `admin/contacts/index.php`, `admin/contacts/view.php`, `admin/contacts/update-status.php`, `admin/contacts/add-note.php`, `admin/contacts/export.php`
- `admin/analytics/index.php`
- `admin/profile/index.php`, `admin/profile/change-password.php`
- `admin/assets/css/admin.css`
- `admin/assets/js/admin.js`

### Database & scripts
- `database/schema.sql`
- `scripts/create-admin.php` (CLI-only)

### Storage (empty directories with .gitkeep)
- `storage/logs/.gitkeep`
- `storage/cache/.gitkeep`

### Documentation
- `README.md`
- `DATABASE-STRUCTURE.md`
- `GOOGLE-ANALYTICS-SETUP.md`
- `DEPLOYMENT-GUIDE.md`
- `TESTING-REPORT.md`

---

## 7. Files to Modify (Existing)

| File | Changes |
|---|---|
| `.gitignore` | Add: `config/*.php` (not `*.sample.php`), `config/analytics*.json`, `storage/`, `composer.lock` optional |
| `.htaccess` | Create/update: deny HTTP access to `config/`, `storage/`, `scripts/`, `database/` |
| `register.php` | Add `includes/init.php` require; add CSRF field; change form action; show session flash |
| `contact.php` | Add `includes/init.php` require; add CSRF field; add hidden source input; change form action; show session flash; remove PHP mail() handler at top |
| `footer.php` | Update Business Enquiry link to `contact.php?source=business_enquiry` |
| `manufacturing.php` | Update 9 motor `href` values + "Get in Touch" link |
| `index.php` | Add `includes/init.php`; add GA4 analytics head include |
| `about.php` | Add `includes/init.php`; add GA4 head include |
| `products.php` | Add `includes/init.php`; add GA4 head include |
| `certifications.php` | Add `includes/init.php`; add GA4 head include |
| `header.php` or each page `<head>` | GA4 snippet added via `includes/analytics-tracking.php` |

---

## 8. Backend Workflow

### Registration workflow
```
Visitor → register.php (GET) → renders form with CSRF token + idempotency token
Visitor submits → POST → actions/submit-registration.php
  → verify CSRF
  → rate limit check (IP)
  → honeypot check
  → server-side validation
  → check idempotency key (prevent duplicate)
  → INSERT into registrations (transaction)
  → queue notification_log entry
  → attempt PHPMailer SMTP notification
  → if SMTP fails: log to notification_logs (delivery_status=failed), record does NOT roll back
  → set session flash (success + reference number)
  → redirect to register.php (PRG)
register.php (GET) → show flash message → clear flash
```

### Contact/Enquiry workflow (all sources)
```
Visitor → contact.php?source=<source>[&interest=<motor-slug>] (GET)
  → source validated against allowlist (default: contact_form)
  → motor slug validated against allowlist if present
  → source/interest stored in session (not hidden field — prevents tampering)
  → form rendered with CSRF token + pre-filled subject for motor enquiries
Visitor submits → POST → actions/submit-contact.php
  → verify CSRF
  → retrieve source/interest from session (not POST)
  → rate limit check
  → honeypot check
  → server-side validation
  → check idempotency key
  → INSERT into contact_submissions (transaction)
  → mark as read_at=NULL (new)
  → queue + attempt SMTP notification
  → set session flash
  → redirect to contact.php (PRG)
contact.php (GET) → show flash → clear session source/interest
```

### Admin authentication workflow
```
Admin → /admin/login.php
  → rate limit: 5 attempts per IP per 15 min; lockout 30 min
  → password_verify() check
  → session_regenerate_id(true) on success
  → optional remember-me: generate selector+token, hash token, store in DB, set cookie
  → redirect to dashboard
Every admin page: includes auth-check.php
  → checks $_SESSION['admin_id']
  → if missing, checks remember-me cookie → selector lookup → hash_equals() verify
  → if cookie expired or invalid: clear and redirect to login
  → valid: regenerate session, update last_login_at
```

---

## 9. Testing Strategy

### Environment
- Local: `http://localhost/Rak-2/`
- Local admin: `http://localhost/Rak-2/admin/`
- Database: `rak_appliances` (separate `rak_appliances_test` for automated tests)
- SMTP: Mailpit (local mail catcher) or Mailtrap during development

### PHP syntax check (run after each phase)
```
D:\xampp\php\php.exe -l <file>
```

### Functional tests per module
1. **Frontend preservation:** All 7 pages load; CSS/JS/images intact; product slider works; motor filter works; certification gallery works
2. **Admin login:** Valid credentials succeed; invalid fails; rate limit triggers after 5 attempts; remember-me persists across browser restart
3. **Registration:** Validation rejects empty required fields; successful save inserts DB row; reference number generated; PRG redirect; duplicate idempotency key rejected; admin panel shows new record
4. **Contact form:** All 4 sources route correctly; motor interest auto-fills subject; DB row saved with correct source; SMTP failure does not lose record
5. **Admin CRUD:** Search, filter, paginate, view, status update, add note, export CSV all function
6. **Security:** CSRF rejected on forged POST; rate limit blocks after threshold; SQL injection attempts rejected; XSS output encoded; direct access to config/ blocked (HTTP 403)
7. **Email:** Admin notification arrives in Mailpit; HTML template renders; failed SMTP logged
8. **Analytics:** GA4 snippet present on all public pages; not present on admin pages; Analytics admin shows "configuration required" when credentials absent

---

## 10. Deployment Instructions (Summary)

Full instructions in `DEPLOYMENT-GUIDE.md`.

### Local (XAMPP)
1. Create database: `CREATE DATABASE rak_appliances CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
2. Import: `D:\xampp\mysql\bin\mysql.exe -u root rak_appliances < database/schema.sql`
3. Copy `config/database.sample.php` → `config/database.php`; fill credentials
4. Copy `config/mail.sample.php` → `config/mail.php`; fill SMTP (or use Mailpit)
5. Install PHPMailer: `D:\xampp\php\php.exe composer.phar install`
6. Create admin: `D:\xampp\php\php.exe scripts/create-admin.php`
7. Visit `http://localhost/Rak-2/admin/`

### Production (cPanel)
1. Upload all files except `config/*.php` (private), `storage/logs/*`, `vendor/` (reinstall)
2. Create MySQL DB via cPanel, import schema.sql
3. Create `config/database.php` via cPanel file manager or SSH; fill production credentials
4. Configure SMTP: use production SMTP or cPanel mail relay
5. Set file permissions: `storage/logs/ 755`, `config/ 750`
6. Enable HTTPS; verify `.htaccess` protection rules
7. Configure GA4 service account JSON path (outside public root if possible)
8. Test admin login, registration, contact form

---

## Development Phases and Checklist

| Phase | Description | Status |
|---|---|---|
| 1 | Frontend analysis and development plan | ✅ Complete |
| 2 | Backup/checkpoint, folder structure, .htaccess, .gitignore | Pending |
| 3 | MySQL schema + PDO database connection | Pending |
| 4 | Security helpers: CSRF, validation, rate limit, functions | Pending |
| 5 | Admin authentication (login, session, remember-me, password reset) | Pending |
| 6 | Admin panel layout (Bootstrap 5, sidebar, dashboard) | Pending |
| 7 | Registration form integration (PRG, DB save, flash messages) | Pending |
| 8 | Registration admin management (list, view, notes, export) | Pending |
| 9 | Contact form integration (all 4 sources, PRG, DB save) | Pending |
| 10 | Motor enquiry + Business Enquiry + Get in Touch frontend links | Pending |
| 11 | Enquiry & contact admin management | Pending |
| 12 | PHPMailer SMTP notifications + HTML email templates | Pending |
| 13 | GA4 frontend tracking integration | Pending |
| 14 | GA4 admin dashboard (Data API + Chart.js) | Pending |
| 15 | Security audit, performance review, functional testing | Pending |
| 16 | Documentation: README, DEPLOYMENT-GUIDE, TESTING-REPORT | Pending |
