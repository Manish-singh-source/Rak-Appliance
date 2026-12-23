<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/rate-limit.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('register.php'));
}

// CSRF
csrf_enforce();

// Rate limit
$rl = new RateLimit();
$ip = get_client_ip();
if ($rl->isBlocked($ip, 'register')) {
    flash_set('error', 'Too many submissions. Please try again later.');
    redirect(base_url('register.php'));
}

// Honeypot (hidden field that should remain empty)
if (!empty($_POST['website'])) {
    // Silently discard spam bots
    flash_set('success', 'Registration submitted.');
    redirect(base_url('register.php'));
}

$cfg = app_config();

// Validate
$v = (new Validator($_POST))
    ->required('full_name', 'Full Name')
    ->maxLength('full_name', 'Full Name', 120)
    ->maxLength('company_name', 'Company Name', 120)
    ->required('mobile', 'Mobile Number')
    ->phone('mobile', 'Mobile Number')
    ->required('email', 'Email Address')
    ->email('email', 'Email Address')
    ->required('state', 'State')
    ->maxLength('state', 'State', 80)
    ->required('city', 'City')
    ->maxLength('city', 'City', 80)
    ->required('address', 'Address')
    ->required('product', 'Product')
    ->inList('product', 'Product', $cfg['products'])
    ->required('quantity', 'Quantity Required')
    ->positiveInt('quantity', 'Quantity Required')
    ->required('purchase_type', 'Purchase Type')
    ->inList('purchase_type', 'Purchase Type', $cfg['purchase_types'])
    ->maxLength('message', 'Message', 2000);

if (!$v->passes()) {
    flash_set('error', $v->firstError());
    // Preserve submitted values for repopulation
    flash_set('form_data', $_POST);
    redirect(base_url('register.php'));
}

// Record rate limit attempt
$rl->check($ip, 'register');

// Retrieve or generate idempotency key
$idempotencyKey = trim($_POST['_idem'] ?? '');
if ($idempotencyKey === '' || strlen($idempotencyKey) !== 32) {
    $idempotencyKey = generate_idempotency_key();
}

try {
    $result = Registration::create([
        'full_name'       => $v->value('full_name'),
        'company_name'    => $v->value('company_name'),
        'mobile'          => $v->value('mobile'),
        'email'           => $v->value('email'),
        'state'           => $v->value('state'),
        'city'            => $v->value('city'),
        'address'         => $v->value('address'),
        'product'         => $v->value('product'),
        'quantity'        => $v->intValue('quantity'),
        'purchase_type'   => $v->value('purchase_type'),
        'message'         => $v->value('message'),
        'idempotency_key' => $idempotencyKey,
    ]);

    // Thank-you email to the client + notification to admin (never blocks the form)
    try {
        (new MailService())->registrationSubmitted($result['id']);
    } catch (\Throwable $e) {
        error_log('Registration emails failed: ' . $e->getMessage());
    }

    flash_set('reg_success', [
        'reference' => $result['reference_number'],
        'name'      => $v->value('full_name'),
    ]);

} catch (\Throwable $e) {
    error_log('Registration save error: ' . $e->getMessage());
    flash_set('error', 'An error occurred. Please try again.');
}

redirect(base_url('register.php'));
