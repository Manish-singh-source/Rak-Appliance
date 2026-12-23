<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/rate-limit.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('enquiry.php'));
}

csrf_enforce();

$ip = get_client_ip();
$rl = new RateLimit();

if ($rl->isBlocked($ip, 'contact')) {
    flash_set('error', 'Too many submissions. Please try again later.');
    redirect(base_url('enquiry.php'));
}

// Honeypot
if (!empty($_POST['website'])) {
    flash_set('enquiry_success', true);
    redirect(base_url('enquiry.php'));
}

// Validate product_interest against allowed products
$cfg     = app_config();
$validProducts = $cfg['products'];
$productInterest = trim($_POST['product_interest'] ?? '');
if (!in_array($productInterest, $validProducts, true)) {
    $productInterest = '';
}

// Validate purchase_type
$validPurchaseTypes = $cfg['purchase_types_enquiry'];
$purchaseType = trim($_POST['purchase_type'] ?? '');
if (!in_array($purchaseType, $validPurchaseTypes, true)) {
    $purchaseType = '';
}

// Validate fields
$v = (new Validator($_POST))
    ->required('name', 'Full Name')
    ->maxLength('name', 'Full Name', 120)
    ->required('company', 'Company Name')
    ->maxLength('company', 'Company Name', 255)
    ->required('email', 'Email')
    ->email('email', 'Email')
    ->required('phone', 'Phone Number')
    ->maxLength('phone', 'Phone Number', 20)
    ->maxLength('quantity', 'Estimated Quantity', 100)
    ->required('message', 'Requirements / Message')
    ->maxLength('message', 'Requirements / Message', 3000);

if (!$v->passes()) {
    flash_set('error', $v->firstError());
    flash_set('form_data', $_POST);
    redirect(base_url('enquiry.php'));
}

$rl->check($ip, 'contact');

$idempotencyKey = trim($_POST['_idem'] ?? '');
if ($idempotencyKey === '' || strlen($idempotencyKey) !== 32) {
    $idempotencyKey = generate_idempotency_key();
}

// Build full message combining structured info with user's message
$messageParts = [];
if ($purchaseType !== '') {
    $messageParts[] = 'Purchase Type: ' . $purchaseType;
}
$quantity = trim($_POST['quantity'] ?? '');
if ($quantity !== '') {
    $messageParts[] = 'Estimated Quantity: ' . $quantity;
}
if ($v->value('message') !== '') {
    $messageParts[] = $v->value('message');
}
$fullMessage = implode("\n\n", $messageParts);

try {
    $result = ContactSubmission::create([
        'name'             => $v->value('name'),
        'email'            => $v->value('email'),
        'phone'            => $v->value('phone'),
        'subject'          => $v->value('company'),
        'message'          => $fullMessage,
        'source'           => 'business_enquiry',
        'product_interest' => $productInterest,
        'idempotency_key'  => $idempotencyKey,
    ]);

    // Thank-you email to the client + notification to admin (never blocks the form)
    try {
        (new MailService())->contactSubmitted($result['id']);
    } catch (\Throwable $e) {
        error_log('Enquiry emails failed: ' . $e->getMessage());
    }

    flash_set('enquiry_success', [
        'reference' => $result['reference_number'],
    ]);

} catch (\Throwable $e) {
    error_log('Enquiry submission error: ' . $e->getMessage());
    flash_set('error', 'An error occurred. Please try again.');
}

redirect(base_url('enquiry.php'));
