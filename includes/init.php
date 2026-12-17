<?php
declare(strict_types=1);

// ── Timezone ─────────────────────────────────────────────────
$_app = require __DIR__ . '/../config/app.php';
date_default_timezone_set($_app['timezone'] ?? 'Asia/Kolkata');

// ── Error reporting ──────────────────────────────────────────
$_isProduction = ($_app['env'] ?? 'development') === 'production';

if ($_isProduction) {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL);
    ini_set('log_errors', '1');
    ini_set('error_log', __DIR__ . '/../storage/logs/php-errors.log');
} else {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}

// ── Session ───────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    $secure   = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
    $lifetime = 0; // browser session; admin remember-me handled separately

    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ── Autoload classes ──────────────────────────────────────────
// ── Composer autoloader (PHPMailer etc.) ─────────────────────
$composerAutoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}
unset($composerAutoload);

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// ── Load shared functions ─────────────────────────────────────
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/rate-limit.php';

unset($_app, $_isProduction, $secure, $lifetime);
