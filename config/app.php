<?php
// Application-wide configuration.
// Safe to commit — contains no credentials.

return [
    'name'     => 'RAK Appliances',
    'base_url' => 'https://healthy-palegoldenrod-woodcock-76.hostingersite.com/',   // No trailing slash. Override on production.
    'timezone' => 'Asia/Kolkata',
    'env'      => 'development',              // 'development' | 'production'

    // ── Allowed form sources ────────────────────────────────────
    'allowed_sources' => [
        'contact_form',
        'business_enquiry',
        'get_in_touch',
    ],

    // ── Business enquiry purchase types ───────────────────────
    'purchase_types_enquiry' => ['Wholesale', 'Retail', 'OEM / White-Label', 'Distribution Partner', 'Other'],

    // ── Registration product options ───────────────────────────
    'products' => ['Mixer Grinder', 'Mixer Motor', 'Home Appliances', 'Other'],

    // ── Registration purchase types ────────────────────────────
    'purchase_types' => ['Personal', 'Wholesale', 'Retail'],

    // ── Pagination ─────────────────────────────────────────────
    'per_page' => 20,

    // ── Rate limiting ──────────────────────────────────────────
    'rate_limit' => [
        'login'    => ['max' => 5,  'window' => 900,  'lockout' => 1800], // 5/15min, 30min lockout
        'contact'  => ['max' => 5,  'window' => 3600, 'lockout' => 3600], // 5/hour
        'register' => ['max' => 3,  'window' => 3600, 'lockout' => 3600], // 3/hour
    ],
];
