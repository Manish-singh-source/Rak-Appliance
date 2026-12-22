<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth-check.php';

// Starts "Sign in with Google" so the dashboard can read GA4 as that account.
$ga  = new AnalyticsService();
$state = bin2hex(random_bytes(16));
$_SESSION['ga_oauth_state'] = $state;

$url = $ga->getAuthUrl(base_url('admin/analytics/oauth-callback.php'), $state);
if ($url === null) {
    flash_set('error', 'OAuth client file storage/google-oauth-client.json is missing or invalid.');
    redirect(base_url('admin/analytics/index.php'));
}

header('Location: ' . $url, true, 302);
exit;
