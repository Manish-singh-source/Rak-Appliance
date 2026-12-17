<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

$page = 'register';

// Flash data
$regSuccess = flash_get('reg_success');
$errorMsg   = flash_get('error', '');
$formData   = flash_get('form_data', []);

function rv(string $key, $default = '') {
    global $formData;
    return $formData[$key] ?? $default;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Vendor To Us - Register with RAK Appliances for product enquiries and wholesale registrations.">
  <title>Vendor To Us | RAK Appliances</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=15">
  <style>
    .register-page {
      background: #f5faf9;
      color: #173432;
      font-family: var(--font);
    }

    .register-page > .header {
      position: relative;
      z-index: 10;
      padding: 18px 20px;
      background: #087f7b;
    }

    .breadcrumb {
      background: #087f7b;
      border-bottom: 1px solid rgba(255,255,255,.12);
      padding: 22px 20px;
    }
    .breadcrumb-content {
      width: 100%;
      max-width: 1220px;
      min-height: 60px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      color: rgba(255,255,255,.78);
      font-size: 15px;
      line-height: 1;
      text-align: center;
    }
    .breadcrumb-content a { color: #fff; }
    .breadcrumb-content strong { color: #fff; font-weight: 600; }

    .register-content { padding: 68px 20px 90px; }
    .register-layout {
      width: 100%;
      max-width: 1180px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 300px 1fr;
      gap: 28px;
      align-items: start;
    }
    .register-aside {
      position: sticky;
      top: 24px;
      overflow: hidden;
      padding: 34px 30px;
      border-radius: 20px;
      background: linear-gradient(145deg, #123f3e, #10877e);
      color: #fff;
      box-shadow: 0 18px 44px rgba(21,91,84,.16);
      animation: registerLeft .85s cubic-bezier(.22,.61,.36,1) .28s both;
    }
    .register-aside::after {
      position: absolute;
      right: -70px;
      bottom: -85px;
      width: 190px;
      height: 190px;
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 50%;
      content: "";
    }
    .register-aside-icon {
      display: grid;
      width: 54px;
      height: 54px;
      margin-bottom: 22px;
      place-items: center;
      border: 1px solid rgba(255,255,255,.24);
      border-radius: 50%;
      background: rgba(255,255,255,.1);
    }
    .register-aside h2 {
      margin: 0 0 12px;
      font-size: 24px;
      line-height: 1.25;
    }
    .register-aside p {
      margin: 0;
      color: rgba(255,255,255,.78);
      font-size: 14px;
      line-height: 1.75;
    }
    .register-benefits {
      display: grid;
      gap: 12px;
      margin: 25px 0 0;
      padding: 0;
      list-style: none;
    }
    .register-benefits li {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      color: rgba(255,255,255,.92);
    }
    .register-benefits li::before {
      width: 7px;
      height: 7px;
      flex: 0 0 auto;
      border-radius: 50%;
      background: #70d9cd;
      content: "";
    }

    .register-form-card {
      overflow: hidden;
      border: 1px solid #dfebe8;
      border-radius: 20px;
      background: #fff;
      box-shadow: 0 18px 48px rgba(20,73,68,.09);
      animation: registerRight .85s cubic-bezier(.22,.61,.36,1) .38s both;
    }
    .register-form-head {
      padding: 26px 32px 22px;
      border-bottom: 1px solid #edf2f1;
    }
    .register-form-head span {
      display: block;
      margin-bottom: 7px;
      color: #16877e;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
    }
    .register-form-head h2 {
      margin: 0;
      color: #153f3c;
      font-size: 26px;
      line-height: 1.2;
    }
    .registration-form { padding: 28px 32px 32px; }
    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0,1fr));
      gap: 19px 18px;
    }
    .form-field { display: grid; gap: 8px; }
    .form-field.full { grid-column: 1 / -1; }
    .form-field label,
    .purchase-label {
      color: #294640;
      font-size: 13px;
      font-weight: 600;
    }
    .optional { color: #849893; font-weight: 400; }
    .form-field input,
    .form-field select,
    .form-field textarea {
      width: 100%;
      border: 1px solid #d6e4e1;
      border-radius: 10px;
      background: #fbfdfd;
      color: #173432;
      font: inherit;
      font-size: 14px;
      outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .form-field input,
    .form-field select { height: 48px; padding: 0 14px; }
    .form-field textarea { min-height: 112px; resize: vertical; padding: 13px 14px; }
    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus {
      border-color: #1b978d;
      background: #fff;
      box-shadow: 0 0 0 3px rgba(27,151,141,.10);
    }
    .purchase-options {
      display: grid;
      grid-template-columns: repeat(3, minmax(0,1fr));
      gap: 10px;
    }
    .purchase-option { position: relative; }
    .purchase-option input {
      position: absolute;
      opacity: 0;
      pointer-events: none;
    }
    .purchase-option label {
      display: flex;
      min-height: 48px;
      align-items: center;
      justify-content: center;
      border: 1px solid #d6e4e1;
      border-radius: 10px;
      background: #fbfdfd;
      color: #52706b;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all .2s;
    }
    .purchase-option input:checked + label {
      border-color: #16877e;
      background: #edf8f6;
      color: #11766e;
      box-shadow: 0 4px 14px rgba(22,135,126,.10);
    }
    .form-actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-top: 24px;
    }
    .register-submit {
      display: inline-flex;
      min-height: 50px;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 0 24px;
      border: 0;
      border-radius: 30px;
      background: linear-gradient(135deg, #16877e, #0e6963);
      color: #fff;
      font: inherit;
      font-size: 14px;
      font-weight: 600;
      box-shadow: 0 10px 24px rgba(15,121,113,.19);
      cursor: pointer;
      transition: transform .2s, box-shadow .2s;
    }
    .register-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(15,121,113,.24);
    }
    .required-note {
      color: #849893;
      font-size: 12px;
    }
    .registration-success {
      display: <?= $regSuccess ? 'flex' : 'none' ?>;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
      padding: 14px 16px;
      border: 1px solid #bbe5dc;
      border-radius: 10px;
      background: #edf8f5;
      color: #146e66;
      font-size: 14px;
    }

    @keyframes registerUp {
      from { opacity: 0; transform: translateY(22px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes registerLeft {
      from { opacity: 0; transform: translateX(-28px); }
      to { opacity: 1; transform: translateX(0); }
    }
    @keyframes registerRight {
      from { opacity: 0; transform: translateX(28px); }
      to { opacity: 1; transform: translateX(0); }
    }
    @keyframes registerFloat {
      0%,100% { transform: translateY(0); }
      50% { transform: translateY(12px); }
    }

    @media (max-width: 900px) {
      .register-layout { grid-template-columns: 1fr; }
      .register-aside { position: relative; top: 0; }
    }
    @media (max-width: 600px) {
      .register-page > .header { padding: 12px 14px; }
      .breadcrumb { padding: 16px 14px; }
      .breadcrumb-content { min-height: 44px; }
      .register-hero { min-height: 250px; padding: 48px 18px; }
      .register-hero h1 { font-size: 38px; }
      .register-hero p { font-size: 14px; }
      .register-kicker { font-size: 10px; letter-spacing: 1.4px; }
      .register-kicker::before,
      .register-kicker::after { width: 18px; }
      .register-content { padding: 38px 14px 58px; }
      .register-layout { gap: 18px; }
      .register-aside { padding: 26px 22px; }
      .register-form-head { padding: 22px 18px 18px; }
      .register-form-head h2 { font-size: 22px; }
      .registration-form { padding: 22px 18px 24px; }
      .form-grid { grid-template-columns: 1fr; gap: 16px; }
      .form-field.full { grid-column: auto; }
      .purchase-options { grid-template-columns: 1fr; }
      .form-actions { align-items: stretch; flex-direction: column-reverse; }
      .register-submit { width: 100%; }
      .required-note { text-align: center; }
    }
    @media (prefers-reduced-motion: reduce) {
      .register-kicker,
      .register-hero h1,
      .register-hero p,
      .register-aside,
      .register-form-card { animation: none; }
      .register-hero::before,
      .register-hero::after { animation: none; }
    }
  </style>
  <?php require_once __DIR__ . '/includes/analytics-tracking.php'; ?>
</head>
<body class="register-page">
  <?php require __DIR__ . '/header.php'; ?>

  <nav class="breadcrumb" aria-label="Breadcrumb">
    <div class="breadcrumb-content">
      <a href="index.php">Home</a>
      <span>›</span>
      <strong>Vendor To Us</strong>
    </div>
  </nav>

  <main>
    <section class="register-content">
      <div class="register-layout">
        <aside class="register-aside">
          <div class="register-aside-icon" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
          </div>
          <h2>Grow with RAK</h2>
          <p>Register your interest and discover dependable products, reliable support and long-term partnership opportunities.</p>
          <ul class="register-benefits">
            <li>Product guidance</li>
            <li>Wholesale support</li>
            <li>Business assistance</li>
          </ul>
        </aside>

        <div class="register-form-card">
          <div class="register-form-head">
            <span>Vendor To Us</span>
            <h2>Tell us about your requirements</h2>
          </div>

          <?php if ($regSuccess): ?>
            <div class="registration-success" style="display:flex;" role="status">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
              Thank you, <?= e($regSuccess['name']) ?>. Your registration has been submitted. Reference: <strong><?= e($regSuccess['reference']) ?></strong>
            </div>
          <?php else: ?>
          <?php if ($errorMsg !== ''): ?>
            <div class="registration-success" style="display:flex;background:#fff4f3;border-color:#f0c0bb;color:#8b2a22;" role="alert">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>
              <?= e($errorMsg) ?>
            </div>
          <?php endif; ?>
          <form class="registration-form" method="post" action="actions/submit-registration.php" id="registrationForm">
            <?= csrf_field() ?>
            <input type="hidden" name="_idem" value="<?= e(generate_idempotency_key()) ?>">
            <!-- Honeypot -->
            <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">

            <div class="form-grid">
              <div class="form-field">
                <label for="fullName">Full Name *</label>
                <input id="fullName" name="full_name" type="text" autocomplete="name" value="<?= e(rv('full_name')) ?>" required>
              </div>
              <div class="form-field">
                <label for="companyName">Company / Shop Name <span class="optional">(Optional)</span></label>
                <input id="companyName" name="company_name" type="text" autocomplete="organization" value="<?= e(rv('company_name')) ?>">
              </div>
              <div class="form-field">
                <label for="mobile">Mobile Number *</label>
                <input id="mobile" name="mobile" type="tel" autocomplete="tel" pattern="[0-9+() -]{8,20}" value="<?= e(rv('mobile')) ?>" required>
              </div>
              <div class="form-field">
                <label for="email">Email Address *</label>
                <input id="email" name="email" type="email" autocomplete="email" value="<?= e(rv('email')) ?>" required>
              </div>
              <div class="form-field">
                <label for="state">State *</label>
                <input id="state" name="state" type="text" autocomplete="address-level1" value="<?= e(rv('state')) ?>" required>
              </div>
              <div class="form-field">
                <label for="city">City *</label>
                <input id="city" name="city" type="text" autocomplete="address-level2" value="<?= e(rv('city')) ?>" required>
              </div>
              <div class="form-field full">
                <label for="address">Full Address *</label>
                <textarea id="address" name="address" autocomplete="street-address" required></textarea>
              </div>
              <div class="form-field">
                <label for="product">Product Interested In *</label>
                <select id="product" name="product" required>
                  <option value="">Select a product</option>
                  <option>Mixer Grinder</option>
                  <option>Mixer Motor</option>
                  <option>Home Appliances</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="form-field">
                <label for="quantity">Quantity Required *</label>
                <input id="quantity" name="quantity" type="number" min="1" step="1" value="<?= e(rv('quantity')) ?>" required>
              </div>
              <div class="form-field full">
                <span class="purchase-label">Purchase Type *</span>
                <div class="purchase-options">
                  <div class="purchase-option">
                    <input id="personal" name="purchase_type" type="radio" value="Personal" required>
                    <label for="personal">Personal</label>
                  </div>
                  <div class="purchase-option">
                    <input id="wholesale" name="purchase_type" type="radio" value="Wholesale">
                    <label for="wholesale">Wholesale</label>
                  </div>
                  <div class="purchase-option">
                    <input id="retail" name="purchase_type" type="radio" value="Retail">
                    <label for="retail">Retail</label>
                  </div>
                </div>
              </div>
              <div class="form-field full">
                <label for="message">Message <span class="optional">(Optional)</span></label>
                <textarea id="message" name="message"></textarea>
              </div>
            </div>

            <div class="form-actions">
              <span class="required-note">Fields marked * are required</span>
              <button class="register-submit" type="submit">
                Submit Registration
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </button>
            </div>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
