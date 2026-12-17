<?php
declare(strict_types=1);

// ── CLI-only guard ────────────────────────────────────────────
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.' . PHP_EOL);
}

define('ROOT', dirname(__DIR__));
require ROOT . '/classes/Database.php';

$pdo = Database::getInstance();

echo PHP_EOL . '=== RAK Appliances – Create Admin ===' . PHP_EOL . PHP_EOL;

// Name
echo 'Full name: ';
$name = trim(fgets(STDIN));
if ($name === '') {
    exit('Name cannot be empty.' . PHP_EOL);
}

// Email
echo 'Email address: ';
$email = strtolower(trim(fgets(STDIN)));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Invalid email address.' . PHP_EOL);
}

// Check duplicate
$stmt = $pdo->prepare('SELECT id FROM admins WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    exit("An admin with email {$email} already exists." . PHP_EOL);
}

// Password (hidden input not supported in all terminals; just prompt twice)
echo 'Password (min 8 chars): ';
$password = trim(fgets(STDIN));
if (strlen($password) < 8) {
    exit('Password must be at least 8 characters.' . PHP_EOL);
}

echo 'Confirm password: ';
$confirm = trim(fgets(STDIN));
if ($password !== $confirm) {
    exit('Passwords do not match.' . PHP_EOL);
}

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

$stmt = $pdo->prepare(
    'INSERT INTO admins (name, email, password, status) VALUES (?, ?, ?, ?)'
);
$stmt->execute([$name, $email, $hash, 'active']);

echo PHP_EOL . "✓ Admin created successfully!" . PHP_EOL;
echo "  ID:    " . $pdo->lastInsertId() . PHP_EOL;
echo "  Name:  $name" . PHP_EOL;
echo "  Email: $email" . PHP_EOL . PHP_EOL;
echo "Login at: http://localhost/Rak-2/admin/login.php" . PHP_EOL . PHP_EOL;
