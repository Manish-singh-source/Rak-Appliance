<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth-check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/analytics/index.php'));
}
csrf_enforce();

(new AnalyticsService())->disconnectOAuth();
flash_set('success', 'Google account disconnected.');
redirect(base_url('admin/analytics/index.php'));
