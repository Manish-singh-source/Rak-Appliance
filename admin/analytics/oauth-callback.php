<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth-check.php';

// Google redirects here after sign-in. This URL must be listed under
// "Authorized redirect URIs" in the OAuth client in Google Cloud.
$expected = $_SESSION['ga_oauth_state'] ?? '';
unset($_SESSION['ga_oauth_state']);

$state = (string) ($_GET['state'] ?? '');
$code  = (string) ($_GET['code'] ?? '');
$back  = base_url('admin/analytics/index.php');

if ($expected === '' || !hash_equals($expected, $state)) {
    flash_set('error', 'Google sign-in could not be verified. Please try again.');
    redirect($back);
}
if (!empty($_GET['error']) || $code === '') {
    flash_set('error', 'Google sign-in was cancelled: ' . (string) ($_GET['error'] ?? 'no code returned'));
    redirect($back);
}

$err = (new AnalyticsService())->completeOAuth($code, base_url('admin/analytics/oauth-callback.php'));
if ($err !== null) {
    flash_set('error', $err);
} else {
    flash_set('success', 'Google Analytics connected.');
}
redirect($back);
