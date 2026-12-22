<?php
// Copy this file to config/analytics.php and fill in your GA4 credentials.
// config/analytics.php is Git-ignored and must NEVER be committed.
// The service account JSON file must also be kept outside the public web root.

return [
    // GA4 Measurement ID – used for frontend tracking (gtag.js)
    // Format: G-XXXXXXXXXX
    'measurement_id' => 'G-XXXXXXXXXX',

    // GA4 Property ID – used for Data API (admin analytics dashboard)
    // Format: numeric only, e.g. 123456789
    'property_id'    => '',

    // Absolute path to your Google Cloud service account JSON key file.
    // Keep this file OUTSIDE the web root if possible.
    // Example: 'C:/xampp/private/rak-analytics-sa.json'
    'service_account_json' => '',

    // Cache duration in seconds for GA4 API responses
    'cache_ttl' => 3600,

    // OAuth sign-in (alternative to the service account): client JSON from Google Cloud,
    // and where the refresh token is stored after "Connect Google Analytics".
    'oauth_client_json' => __DIR__ . '/../storage/google-oauth-client.json',
    'oauth_token_file'  => __DIR__ . '/../storage/google-oauth-token.json',
];
