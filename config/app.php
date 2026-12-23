<?php
// Application-wide configuration.
// Safe to commit — contains no credentials.

return [
    'name'     => 'RAK Appliances',
    // Local XAMPP uses localhost; anywhere else uses the live site address.
    'base_url' => in_array(strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]), ['localhost', '127.0.0.1'], true)
        ? 'http://localhost/Rak-Appliance'
        : 'https://healthy-palegoldenrod-woodcock-76.hostingersite.com',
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
    'products' => ['Mixer Grinder', 'Mixer Motor', 'Other'],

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
