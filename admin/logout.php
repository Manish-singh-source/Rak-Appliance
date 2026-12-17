<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

// Logout must be POST with CSRF to prevent CSRF-logout attacks
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    redirect(base_url('admin/dashboard.php'));
}

Auth::instance()->logout();
flash_set('success', 'You have been signed out.');
redirect(base_url('admin/login.php'));
