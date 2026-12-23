<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/rate-limit.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('contact.php'));
}

csrf_enforce();

$ip = get_client_ip();
$rl = new RateLimit();

if ($rl->isBlocked($ip, 'contact')) {
    flash_set('error', 'Too many submissions. Please try again later.');
    redirect(base_url('contact.php'));
}

// Honeypot
if (!empty($_POST['website'])) {
    flash_set('contact_success', true);
    redirect(base_url('contact.php'));
}

// Validate source — only contact_form and get_in_touch accepted here
$cfg    = app_config();
$source = $_POST['source'] ?? 'contact_form';
if (!in_array($source, ['contact_form', 'get_in_touch'], true)) {
    $source = 'contact_form';
}
$productInterest = '';

// Validate fields
$v = (new Validator($_POST))
    ->required('name', 'Name')
    ->maxLength('name', 'Name', 120)
    ->required('email', 'Email')
    ->email('email', 'Email')
    ->maxLength('phone', 'Phone', 20)
    ->maxLength('subject', 'Subject', 255)
    ->required('message', 'Message')
    ->maxLength('message', 'Message', 3000);

if (!$v->passes()) {
    flash_set('error', $v->firstError());
    flash_set('form_data', $_POST);
    redirect(base_url('contact.php'));
}

$rl->check($ip, 'contact');

$idempotencyKey = trim($_POST['_idem'] ?? '');
if ($idempotencyKey === '' || strlen($idempotencyKey) !== 32) {
    $idempotencyKey = generate_idempotency_key();
}

try {
    $result = ContactSubmission::create([
        'name'             => $v->value('name'),
        'email'            => $v->value('email'),
        'phone'            => $v->value('phone'),
        'subject'          => $v->value('subject'),
        'message'          => $v->value('message'),
        'source'           => $source,
        'product_interest' => $productInterest,
        'idempotency_key'  => $idempotencyKey,
    ]);

    // Thank-you email to the client + notification to admin (never blocks the form)
    try {
        (new MailService())->contactSubmitted($result['id']);
    } catch (\Throwable $e) {
        error_log('Contact emails failed: ' . $e->getMessage());
    }

    flash_set('contact_success', [
        'reference' => $result['reference_number'],
        'source'    => $source,
    ]);

} catch (\Throwable $e) {
    error_log('Contact submission error: ' . $e->getMessage());
    flash_set('error', 'An error occurred. Please try again.');
}

redirect(base_url('contact.php'));
