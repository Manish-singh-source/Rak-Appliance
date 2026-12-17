<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

$page = 'enquiry';
$cfg  = app_config();

$success  = flash_get('enquiry_success');
$errorMsg = flash_get('error', '');
$formData = flash_get('form_data', []);

function bv(string $key, $default = '') {
    global $formData;
    return $formData[$key] ?? $default;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Submit a business enquiry to RAK Appliances for wholesale, retail, OEM or distribution partnerships.">
  <title>Business Enquiry | RAK Appliances</title>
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
    .form-field select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23617773' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 38px;
    }
    .purchase-options {
      display: grid;
      grid-template-columns: repeat(2, minmax(0,1fr));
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
      text-align: center;
      padding: 8px 10px;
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
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 0 32px 20px;
      padding: 14px 16px;
      border: 1px solid #bbe5dc;
      border-radius: 10px;
      background: #edf8f5;
      color: #146e66;
      font-size: 14px;
    }

    @keyframes registerLeft {
      from { opacity: 0; transform: translateX(-28px); }
      to { opacity: 1; transform: translateX(0); }
    }
    @keyframes registerRight {
      from { opacity: 0; transform: translateX(28px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @media (max-width: 900px) {
      .register-layout { grid-template-columns: 1fr; }
      .register-aside { position: relative; top: 0; }
    }
    @media (max-width: 600px) {
      .register-page > .header { padding: 12px 14px; }
      .breadcrumb { padding: 16px 14px; }
      .breadcrumb-content { min-height: 44px; }
      .register-content { padding: 38px 14px 58px; }
      .register-layout { gap: 18px; }
      .register-aside { padding: 26px 22px; }
      .register-form-head { padding: 22px 18px 18px; }
      .register-form-head h2 { font-size: 22px; }
      .registration-form { padding: 22px 18px 24px; }
      .registration-success { margin: 0 18px 18px; }
      .form-grid { grid-template-columns: 1fr; gap: 16px; }
      .form-field.full { grid-column: auto; }
      .purchase-options { grid-template-columns: 1fr 1fr; }
      .form-actions { align-items: stretch; flex-direction: column-reverse; }
      .register-submit { width: 100%; }
      .required-note { text-align: center; }
    }
    @media (prefers-reduced-motion: reduce) {
      .register-aside,
      .register-form-card { animation: none; }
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
      <strong>Business Enquiry</strong>
    </div>
  </nav>

  <main>
    <section class="register-content">
      <div class="register-layout">
        <aside class="register-aside">
          <div class="register-aside-icon" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/></svg>
          </div>
          <h2>Partner with RAK</h2>
          <p>Share your business requirements and our team will reach out within 1–2 business days with a tailored proposal.</p>
          <ul class="register-benefits">
            <li>Wholesale &amp; retail pricing</li>
            <li>OEM / white-label options</li>
            <li>Distribution partnerships</li>
            <li>Custom product requirements</li>
          </ul>
        </aside>

        <div class="register-form-card">
          <div class="register-form-head">
            <span>Business Enquiry Form</span>
            <h2>Tell us about your requirements</h2>
          </div>

          <?php if ($success): ?>
            <div class="registration-success" role="status">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
              <?php if (is_array($success) && !empty($success['reference'])): ?>
                Thank you for your enquiry. We&rsquo;ll get back to you shortly. Reference: <strong><?= e($success['reference']) ?></strong>
              <?php else: ?>
                Your enquiry has been submitted successfully. We&rsquo;ll get back to you shortly.
              <?php endif; ?>
            </div>
          <?php else: ?>

          <?php if ($errorMsg !== ''): ?>
            <div class="registration-success" style="background:#fff4f3;border-color:#f0c0bb;color:#8b2a22;" role="alert">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>
              <?= e($errorMsg) ?>
            </div>
          <?php endif; ?>

          <form class="registration-form" method="post" action="actions/submit-enquiry.php">
            <?= csrf_field() ?>
            <input type="hidden" name="_idem" value="<?= e(generate_idempotency_key()) ?>">
            <!-- Honeypot -->
            <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">

            <div class="form-grid">
              <div class="form-field">
                <label for="enqName">Full Name *</label>
                <input id="enqName" name="name" type="text" autocomplete="name"
                       value="<?= e(bv('name')) ?>" required>
              </div>
              <div class="form-field">
                <label for="enqCompany">Company / Organization *</label>
                <input id="enqCompany" name="company" type="text" autocomplete="organization"
                       value="<?= e(bv('company')) ?>" required>
              </div>
              <div class="form-field">
                <label for="enqPhone">Phone Number *</label>
                <input id="enqPhone" name="phone" type="tel" autocomplete="tel"
                       pattern="[0-9+() -]{8,20}" value="<?= e(bv('phone')) ?>" required>
              </div>
              <div class="form-field">
                <label for="enqEmail">Business Email *</label>
                <input id="enqEmail" name="email" type="email" autocomplete="email"
                       value="<?= e(bv('email')) ?>" required>
              </div>
              <div class="form-field">
                <label for="enqProduct">Product of Interest *</label>
                <select id="enqProduct" name="product_interest" required>
                  <option value="" disabled <?= bv('product_interest') === '' ? 'selected' : '' ?>>Select a product</option>
                  <?php foreach ($cfg['products'] as $prod): ?>
                    <option value="<?= e($prod) ?>" <?= bv('product_interest') === $prod ? 'selected' : '' ?>>
                      <?= e($prod) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-field">
                <label for="enqQuantity">Estimated Quantity <span class="optional">(Optional)</span></label>
                <input id="enqQuantity" name="quantity" type="text"
                       value="<?= e(bv('quantity')) ?>"
                       placeholder="e.g. 500 units/month">
              </div>
              <div class="form-field full">
                <span class="purchase-label">Purchase Type *</span>
                <div class="purchase-options">
                  <?php
                  $purchaseTypes = $cfg['purchase_types_enquiry'];
                  $selectedPT    = bv('purchase_type');
                  foreach ($purchaseTypes as $pt):
                      $ptId = 'pt_' . preg_replace('/[^a-z0-9]/', '_', strtolower($pt));
                  ?>
                  <div class="purchase-option">
                    <input id="<?= $ptId ?>" name="purchase_type" type="radio"
                           value="<?= e($pt) ?>" <?= $selectedPT === $pt ? 'checked' : '' ?> required>
                    <label for="<?= $ptId ?>"><?= e($pt) ?></label>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <div class="form-field full">
                <label for="enqMessage">Requirements / Message *</label>
                <textarea id="enqMessage" name="message" required
                          placeholder="Describe your requirements, product specifications, target market, or any other details…"><?= e(bv('message')) ?></textarea>
              </div>
            </div>

            <div class="form-actions">
              <span class="required-note">Fields marked * are required</span>
              <button class="register-submit" type="submit">
                Submit Enquiry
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
