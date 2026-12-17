# Database Structure

Database: `rak_appliances`  
Character set: `utf8mb4_unicode_ci`

## Tables

### `admins`

Stores admin user accounts.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `name` | varchar(100) | Display name |
| `email` | varchar(255) UNIQUE | Login identifier |
| `password_hash` | varchar(255) | bcrypt cost 12 |
| `is_active` | tinyint(1) | 1 = active, 0 = disabled |
| `last_login_at` | datetime NULL | |
| `created_at` | datetime | |
| `updated_at` | datetime | |

---

### `admin_password_resets`

One-time password reset tokens.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `admin_id` | int(11) FK → admins.id | |
| `token_hash` | varchar(255) | sha256 of raw token |
| `expires_at` | datetime | 1 hour from creation |
| `used_at` | datetime NULL | Set when consumed |
| `created_at` | datetime | |

---

### `admin_remember_tokens`

Remember-me persistent login tokens.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `admin_id` | int(11) FK → admins.id | |
| `selector` | varchar(64) UNIQUE | Public part sent in cookie |
| `token_hash` | varchar(255) | sha256 of private token |
| `expires_at` | datetime | 30 days from creation |
| `created_at` | datetime | |

The cookie stores `selector:rawToken`. On lookup, the selector is used to find the row, then `hash('sha256', rawToken)` is compared to `token_hash` with `hash_equals()`.

---

### `registrations`

Dealer/distributor registration form submissions from `register.php`.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `reference_number` | varchar(30) UNIQUE | REG-YYYYMMDD-6HEX |
| `company_name` | varchar(255) | |
| `contact_person` | varchar(255) | |
| `email` | varchar(255) | |
| `phone` | varchar(50) | |
| `city` | varchar(100) | |
| `state` | varchar(100) | |
| `business_type` | varchar(100) | Dealer / Distributor / etc. |
| `message` | text NULL | Optional |
| `status` | enum | New, Contacted, In Progress, Closed, Spam |
| `idempotency_key` | varchar(64) UNIQUE NULL | Prevents duplicate submissions |
| `ip_address` | varchar(45) NULL | For spam analysis |
| `archived_at` | datetime NULL | NULL = active |
| `created_at` | datetime | |
| `updated_at` | datetime | |

**Indexes:** `reference_number`, `status`, `created_at`, `archived_at`

---

### `contact_submissions`

All contact form submissions from all 4 sources.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `reference_number` | varchar(30) UNIQUE | ENQ-YYYYMMDD-6HEX |
| `source` | varchar(50) | contact_form / business_enquiry / motor_enquiry / get_in_touch |
| `name` | varchar(255) | |
| `email` | varchar(255) | |
| `phone` | varchar(50) NULL | |
| `company` | varchar(255) NULL | |
| `subject` | varchar(255) NULL | |
| `message` | text | |
| `product_interest` | varchar(255) NULL | Motor slug for motor_enquiry |
| `purchase_type` | varchar(100) NULL | |
| `status` | enum | New, Contacted, In Progress, Resolved, Closed, Spam |
| `is_read` | tinyint(1) | 0 = unread (highlighted in contacts list) |
| `read_at` | datetime NULL | Set when admin first opens the record |
| `idempotency_key` | varchar(64) UNIQUE NULL | |
| `ip_address` | varchar(45) NULL | |
| `archived_at` | datetime NULL | NULL = active |
| `created_at` | datetime | |
| `updated_at` | datetime | |

**Indexes:** `reference_number`, `source`, `status`, `is_read`, `created_at`, `archived_at`

**Source routing:** The admin panel routes records to separate sections:
- `contact_form`, `get_in_touch` → **Contacts** section
- `business_enquiry`, `motor_enquiry` → **Enquiries** section

---

### `registration_notes`

Internal follow-up notes on registrations (admin only).

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `registration_id` | int(11) FK → registrations.id ON DELETE CASCADE | |
| `admin_id` | int(11) FK → admins.id | |
| `note` | text | |
| `created_at` | datetime | |

---

### `contact_notes`

Internal follow-up notes on contact submissions (admin only).

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `contact_submission_id` | int(11) FK → contact_submissions.id ON DELETE CASCADE | |
| `admin_id` | int(11) FK → admins.id | |
| `note` | text | |
| `created_at` | datetime | |

---

### `notification_logs`

Log of all outgoing emails sent by MailService.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `type` | varchar(100) | new_registration / new_contact / password_reset |
| `recipient_email` | varchar(255) | |
| `subject` | varchar(500) | |
| `reference_id` | int(11) NULL | registrations.id or contact_submissions.id |
| `reference_type` | varchar(50) NULL | registration / contact |
| `status` | enum | sent, failed |
| `error_message` | text NULL | PHPMailer error if failed |
| `created_at` | datetime | |

---

### `rate_limits`

Tracks request counts per key for rate limiting.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int(11) PK AUTO_INCREMENT | |
| `key` | varchar(255) UNIQUE | action:ip format |
| `attempts` | int(11) | Current attempt count |
| `last_attempt_at` | datetime | |
| `window_start_at` | datetime | Rolling window start |

**Unique index** on `key`.

## Status Enumerations

### `registrations.status`
`New` → `Contacted` → `In Progress` → `Closed` or `Spam`

### `contact_submissions.status`
`New` → `Contacted` → `In Progress` → `Resolved` → `Closed` or `Spam`

> Note: Status values use **Title Case** in the database ENUM to match the display labels.

## Soft Archiving

Both `registrations` and `contact_submissions` use soft archiving via `archived_at`:
- `archived_at IS NULL` — active record (shown in default list)
- `archived_at IS NOT NULL` — archived (hidden by default, can be filtered in)

## Reference Number Format

| Table | Format | Example |
|-------|--------|---------|
| registrations | `REG-YYYYMMDD-6HEX` | `REG-20241215-A3F9C2` |
| contact_submissions | `ENQ-YYYYMMDD-6HEX` | `ENQ-20241215-B7E4A1` |

Generated by `generate_reference()` in `includes/functions.php` using `random_bytes(3)`.
