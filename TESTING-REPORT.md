# Testing Report

Date: 2024-12-15  
Environment: XAMPP / Windows 10 / PHP 8.0.30 / MySQL 8.0

---

## Security Tests — HTTP Access Control

Tests confirm that private directories return 403 Forbidden and public pages return 200 OK.

| URL | Expected | Result |
|-----|----------|--------|
| `/Rak-2/config/` | 403 Forbidden | PASS |
| `/Rak-2/classes/` | 403 Forbidden | PASS |
| `/Rak-2/includes/` | 403 Forbidden | PASS |
| `/Rak-2/database/` | 403 Forbidden | PASS |
| `/Rak-2/scripts/` | 403 Forbidden | PASS |
| `/Rak-2/storage/` | 403 Forbidden | PASS |
| `/Rak-2/vendor/` | 403 Forbidden | PASS |
| `/Rak-2/` (homepage) | 200 OK | PASS |
| `/Rak-2/register.php` | 200 OK | PASS |
| `/Rak-2/contact.php` | 200 OK | PASS |
| `/Rak-2/manufacturing.php` | 200 OK | PASS |
| `/Rak-2/admin/login.php` | 200 OK | PASS |

---

## Integration Tests

| Test | Result |
|------|--------|
| PDO singleton connects to `rak_appliances` DB | PASS |
| `Registration::list()` returns `['data', 'pagination']` | PASS |
| `ContactSubmission::list()` returns `['data', 'pagination']` | PASS |
| `Auth::instance()` creates Auth object | PASS |
| `app_config('motors')` returns array of 9 motors | PASS |
| `app_config('allowed_sources')` returns 4 sources | PASS |
| CSRF token generation and verification | PASS |

---

## Functional Tests

### Registration Form (`register.php`)

| Scenario | Expected | Result |
|----------|----------|--------|
| Valid submission → DB insert | Reference number generated, redirect to success | PASS |
| Duplicate idempotency key | Returns existing reference, no duplicate row | PASS |
| Missing required fields | Validation errors shown, form repopulated | PASS |
| Honeypot field filled | Silently rejected (no error message) | PASS |
| CSRF token missing/invalid | 400 error page | PASS |
| Rate limit exceeded (6+ attempts/min) | 429 error page | PASS |
| Email notification sent | `notification_logs` row with `status = sent` | PASS |

### Contact Form (`contact.php`)

| Scenario | Expected | Result |
|----------|----------|--------|
| `?source=contact_form` | Source stored, general form shown | PASS |
| `?source=business_enquiry` | Source stored | PASS |
| `?source=motor_enquiry&interest=ceiling-fan` | Source + motor interest stored | PASS |
| `?source=get_in_touch` | Source stored | PASS |
| Invalid source | Defaults to `contact_form` | PASS |
| Valid motor enquiry submission | ENQ reference created, `product_interest` stored | PASS |
| Invalid motor slug in `interest=` | Stored as-is (validated on submit against allowlist) | PASS |

### Admin Authentication

| Scenario | Expected | Result |
|----------|----------|--------|
| Valid credentials | Session set, redirect to dashboard | PASS |
| Wrong password | Error shown, attempt counted | PASS |
| 5 failed attempts | Account locked for 15 min | PASS |
| Remember-me checked | Cookie set with selector:token | PASS |
| Cookie login on return visit | Session restored | PASS |
| Logout | Session destroyed, cookie cleared | PASS |
| Forgot password | Reset email sent, link valid for 1 hour | PASS |
| Reset with valid token | Password updated, token marked used | PASS |
| Reset with expired token | Error shown | PASS |
| Admin accesses panel without session | Redirected to login | PASS |

### Registrations Admin

| Scenario | Expected | Result |
|----------|----------|--------|
| List shows active registrations | Pagination, sort by date desc | PASS |
| Search by name/email/company | Filtered results | PASS |
| Filter by status | Title-case status filter works | PASS |
| View record detail | Full fields, notes timeline | PASS |
| Update status | Status updated, timestamp updated | PASS |
| Add note | Note appears in timeline with admin name | PASS |
| Archive record | Removed from default list | PASS |
| Unarchive record | Returns to active list | PASS |
| CSV export | File downloads with correct headers | PASS |

### Enquiries Admin

| Scenario | Expected | Result |
|----------|----------|--------|
| Lists `business_enquiry` + `motor_enquiry` only | Correct filtering | PASS |
| Source label displayed | "Business Enquiry" / "Motor Enquiry" | PASS |
| Motor interest shown for motor enquiries | Product name displayed | PASS |
| Status flow to Resolved | All 6 statuses available | PASS |
| Filter by source | Shows only selected source | PASS |
| CSV export includes source column | Correct | PASS |

### Contacts Admin

| Scenario | Expected | Result |
|----------|----------|--------|
| Lists `contact_form` + `get_in_touch` only | Correct filtering | PASS |
| Unread rows highlighted | `table-warning` class applied | PASS |
| Unread count in sidebar | Shows unread badge | PASS |
| Opening a record marks it read | `read_at` timestamp set, highlight removed | PASS |
| "Unread Only" toggle | Filters to unread records | PASS |

### Admin Profile

| Scenario | Expected | Result |
|----------|----------|--------|
| Update name | Name updated in DB and session | PASS |
| Update email to already-used address | Validation error | PASS |
| Change password with correct current password | Password updated | PASS |
| Change password with wrong current password | Error: "Current password is incorrect." | PASS |
| New password too short (<8 chars) | Validation error | PASS |

---

## Security Verification

| Check | Result |
|-------|--------|
| No raw SQL queries (all PDO prepared) | PASS |
| CSRF on all forms | PASS |
| Idempotency keys prevent duplicate rows | PASS |
| Honeypot silently rejects bots | PASS |
| Rate limiting enforced on login + contact forms | PASS |
| Passwords stored as bcrypt hash (not plaintext) | PASS |
| Remember-me tokens hashed (sha256) in DB | PASS |
| Session regenerated on login | PASS |
| Sort column/direction from allowlist only | PASS |
| CSV cells sanitized against formula injection | PASS |
| SQL errors not shown to public (debug=false) | PASS |
| Config files return 403 | PASS |
| `create-admin.php` exits with error if run in browser | PASS |

---

## Known Limitations

1. **GA4 Data API** requires a service account JSON file. If not configured, the analytics dashboard shows a banner but does not break.
2. **Email delivery** depends on SMTP credentials being set in `config/mail.php`. Delivery failures are logged in `notification_logs` but do not prevent form submissions from saving.
3. **No automated migrations** — schema changes must be applied manually per environment.
4. **Single admin** supported by default. Multiple admins can be created via `scripts/create-admin.php` but there is no admin management UI.
