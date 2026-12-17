# Google Analytics 4 Setup Guide

This project uses GA4 in two ways:

1. **Frontend tracking** — `gtag.js` on all public pages (page views, events)
2. **Admin analytics dashboard** — GA4 Data API via service account (reports in admin panel)

---

## Part 1: Frontend Tracking (gtag.js)

### Step 1 — Create a GA4 property

1. Go to [analytics.google.com](https://analytics.google.com)
2. Admin → Create Property → choose **Web**
3. Enter your website URL and time zone
4. Copy the **Measurement ID** (format: `G-XXXXXXXXXX`)

### Step 2 — Configure the Measurement ID

Edit `config/analytics.php` and set:

```php
'measurement_id' => 'G-XXXXXXXXXX',  // your real Measurement ID
```

The tracking snippet is included automatically on all public pages via `includes/analytics-tracking.php`. No other changes needed.

### Step 3 — Verify frontend tracking

1. Open your website in a browser
2. In GA4, go to **Reports → Realtime**
3. You should see your own visit appear within 30 seconds

---

## Part 2: Admin Analytics Dashboard (Data API)

The admin analytics page (`/admin/analytics/`) shows metrics pulled from the GA4 Data API using a **service account** (server-to-server, no OAuth browser flow).

### Step 1 — Enable the GA4 Data API

1. Go to [console.cloud.google.com](https://console.cloud.google.com)
2. Create a new project (or select an existing one)
3. Search for **Google Analytics Data API** in the API Library
4. Click **Enable**

### Step 2 — Create a service account

1. In Google Cloud Console → **IAM & Admin → Service Accounts**
2. Click **Create Service Account**
3. Give it a name (e.g. `rak-analytics-reader`)
4. Click **Create and Continue**
5. Skip role assignment (roles are granted in GA4 directly)
6. Click **Done**

### Step 3 — Download the service account key

1. Click the service account you just created
2. Go to the **Keys** tab
3. **Add Key → Create new key → JSON**
4. Download the JSON file

**Security:** Place this file **outside** your web root or inside `storage/` which is blocked from public access. Example path:

```
D:\xampp\htdocs\Rak-2\storage\google-service-account.json
```

This path is already in `.gitignore` and blocked by `.htaccess`.

### Step 4 — Grant the service account access to GA4

1. In Google Analytics, go to **Admin → Property → Property Access Management**
2. Click the **+** button to add a user
3. Enter the service account email address (found in the JSON file or on the service account page — it ends with `@<project>.iam.gserviceaccount.com`)
4. Set role to **Viewer**
5. Click **Add**

### Step 5 — Find your GA4 Property ID

1. In Google Analytics → **Admin → Property Settings**
2. Copy the **Property ID** (a numeric ID like `123456789` — not the Measurement ID)

### Step 6 — Configure analytics.php

Edit `config/analytics.php`:

```php
return [
    'measurement_id'       => 'G-XXXXXXXXXX',       // from Part 1
    'property_id'          => '123456789',           // numeric GA4 property ID
    'service_account_json' => __DIR__ . '/../storage/google-service-account.json',
];
```

### Step 7 — Verify the Data API connection

1. Log into the admin panel
2. Go to **Analytics** in the sidebar
3. If configured correctly you will see metrics for the last 7 days
4. If there is an error, the page shows the error message to help diagnose

---

## Caching

API responses are cached for **1 hour** in `storage/cache/`. Each unique date range gets its own cache file. Cache files are automatically expired; delete them manually if you need fresh data immediately:

```bash
del D:\xampp\htdocs\Rak-2\storage\cache\analytics_*.json
```

---

## Troubleshooting

| Symptom | Likely cause |
|---------|-------------|
| "Analytics not configured" banner | `config/analytics.php` missing or Measurement ID is placeholder |
| "Failed to fetch analytics data" | Service account JSON path wrong, or API not enabled |
| Numbers show 0 | Service account not granted GA4 Viewer access, or Property ID wrong |
| Data is stale | Cache not expired — delete `storage/cache/analytics_*.json` |

---

## Security Notes

- **Never commit** the service account JSON file to Git (it is in `.gitignore`)
- **Never commit** `config/analytics.php` (also in `.gitignore`)
- The `storage/` directory is blocked from public HTTP access via `.htaccess`
- The service account has read-only Viewer access — it cannot modify your GA4 property
