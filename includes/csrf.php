<?php
declare(strict_types=1);

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $submitted = $_POST['csrf_token'] ?? '';
    $expected  = $_SESSION['csrf_token'] ?? '';

    if ($submitted === '' || $expected === '') {
        return false;
    }

    return hash_equals($expected, $submitted);
}

function csrf_enforce(): void
{
    if (!csrf_verify()) {
        http_response_code(403);
        exit('Invalid security token. Please go back and try again.');
    }
    // Rotate after each verified use
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
