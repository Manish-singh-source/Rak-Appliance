<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/init.php';

$auth = Auth::instance();

// Add the deleted_at column if this database does not have it yet
SoftDelete::ensureSchema();

if (!$auth->check()) {
    // Store intended URL so we can redirect after login
    $_SESSION['admin_redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '/admin/';
    header('Location: ' . base_url('admin/login.php'), true, 302);
    exit;
}
