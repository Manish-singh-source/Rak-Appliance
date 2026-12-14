<?php
$page = 'contact';
$contactStatus = '';
$contactName = '';
$contactEmail = '';
$contactPhone = '';
$contactSubject = '';
$contactMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contactName = trim($_POST['name'] ?? '');
    $contactEmail = trim($_POST['email'] ?? '');
    $contactPhone = trim($_POST['phone'] ?? '');
    $contactSubject = trim($_POST['subject'] ?? '');
    $contactMessage = trim($_POST['message'] ?? '');

    if ($contactName === '' || !filter_var($contactEmail, FILTER_VALIDATE_EMAIL) || $contactMessage === '') {
        $contactStatus = 'error';
    } else {
        $safeSubject = str_replace(["\r", "\n"], ' ', $contactSubject);
        $subject = 'Website enquiry' . ($safeSubject !== '' ? ': ' . $safeSubject : '');
        $body = "Name: {$contactName}\nEmail: {$contactEmail}\nPhone: {$contactPhone}\nSubject: {$safeSubject}\n\nMessage:\n{$contactMessage}";
        $headers = "From: RAK Appliances Website <no-reply@rakappliances.com>\r\n";
        $headers .= "Reply-To: {$contactEmail}\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8";

        if (mail('info@rakappliances.com', $subject, $body, $headers)) {
            $contactStatus = 'success';
            $contactName = $contactEmail = $contactPhone = $contactSubject = $contactMessage = '';
        } else {
            $contactStatus = 'unavailable';
        }
    }
}

function contactEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Contact RAK Appliances for product, motor manufacturing and business enquiries.">
  <title>Contact Us | RAK Appliances</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .contact-page {
      min-height: 100vh;
      background: #f5faf9;
      color: #173432;
      font-family: var(--font);
    }

    .contact-page > .header {
      position: relative;
      top: 0;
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
    .breadcrumb-content a:hover { color: #d8f3ef; }
    .breadcrumb-content strong { color: #fff; font-weight: 600; }

    .contact-intro {
      position: relative;
      padding: 46px 24px;
      text-align: center;
      background:
        radial-gradient(circle at 50% 0, rgba(30, 164, 154, .14), transparent 42%),
        linear-gradient(180deg, #fff 0%, #f5faf9 100%);
    }

    .contact-intro-inner,
    .contact-layout {
      width: 100%;
      max-width: 1220px;
      margin: 0 auto;
    }

    .contact-kicker {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 12px;
      color: #138b82;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    .contact-kicker::before,
    .contact-kicker::after {
      width: 24px;
      height: 2px;
      border-radius: 2px;
      background: #2aafa5;
      content: "";
    }

    .contact-intro h1 {
      margin: 0;
      color: #123c3a;
      font-size: clamp(36px, 4.5vw, 58px);
      font-weight: 700;
      letter-spacing: -1.6px;
      line-height: 1.12;
    }

    .contact-intro p {
      max-width: 660px;
      margin: 14px auto 0;
      color: #617773;
      font-size: 15px;
      line-height: 1.75;
    }

    .contact-content { padding: 8px 24px 94px; }

    .contact-layout {
      display: grid;
      grid-template-columns: .88fr 1.12fr;
      gap: 26px;
      align-items: stretch;
    }

    .contact-info,
    .contact-form-card {
      border: 1px solid #e1eeeb;
      border-radius: 22px;
      box-shadow: 0 18px 48px rgba(20, 73, 68, .08);
    }

    .contact-info {
      position: relative;
      display: flex;
      flex-direction: column;
      padding: 36px;
      overflow: hidden;
      background: linear-gradient(145deg, #0d4545 0%, #108e85 100%);
      color: #fff;
    }

    .contact-info::after {
      position: absolute;
      right: -115px;
      bottom: -145px;
      width: 320px;
      height: 320px;
      border: 1px solid rgba(255,255,255,.17);
      border-radius: 50%;
      content: "";
      pointer-events: none;
    }

    .contact-info h2,
    .contact-form-card h2 {
      margin: 0;
      font-size: 27px;
      font-weight: 600;
      letter-spacing: -.5px;
    }

    .contact-info > p {
      margin: 12px 0 30px;
      color: rgba(255,255,255,.82);
      font-size: 14px;
      line-height: 1.75;
    }

    .contact-details {
      position: relative;
      z-index: 1;
      display: grid;
      gap: 22px;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .contact-detail {
      display: grid;
      grid-template-columns: 42px 1fr;
      gap: 14px;
      align-items: start;
    }

    .contact-detail-icon {
      display: grid;
      width: 42px;
      height: 42px;
      place-items: center;
      border: 1px solid rgba(255,255,255,.24);
      border-radius: 13px;
      background: rgba(255,255,255,.1);
      color: #baf0e8;
    }

    .contact-detail-label {
      display: block;
      margin: 1px 0 5px;
      color: #baf0e8;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: .7px;
      text-transform: uppercase;
    }

    .contact-detail a,
    .contact-detail address {
      color: #fff;
      font-size: 14px;
      font-style: normal;
      line-height: 1.7;
      overflow-wrap: anywhere;
    }

    .contact-map-link {
      position: relative;
      z-index: 1;
      display: inline-flex;
      width: fit-content;
      min-height: 44px;
      align-items: center;
      gap: 9px;
      margin-top: auto;
      padding: 0 17px;
      border: 1px solid rgba(255,255,255,.46);
      border-radius: 24px;
      color: #fff;
      font-size: 13px;
      font-weight: 600;
      transition: background .2s ease, transform .2s ease;
    }

    .contact-map-link:hover {
      transform: translateY(-2px);
      background: rgba(255,255,255,.12);
    }

    .contact-form-card {
      padding: 36px;
      background: #fff;
    }

    .contact-form-card > p {
      margin: 8px 0 24px;
      color: #71827f;
      font-size: 14px;
      line-height: 1.65;
    }

    .contact-form {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 17px 16px;
    }

    .contact-field { display: grid; gap: 8px; }
    .contact-field-full { grid-column: 1 / -1; }

    .contact-field label {
      color: #244743;
      font-size: 13px;
      font-weight: 600;
    }

    .contact-field input,
    .contact-field textarea {
      width: 100%;
      border: 1px solid #dce9e6;
      border-radius: 11px;
      background: #fbfdfd;
      color: #173432;
      font: inherit;
      font-size: 14px;
      outline: 0;
      transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .contact-field input { height: 48px; padding: 0 14px; }
    .contact-field textarea { min-height: 135px; padding: 13px 14px; resize: vertical; }

    .contact-field input:focus,
    .contact-field textarea:focus {
      border-color: #15968b;
      background: #fff;
      box-shadow: 0 0 0 3px rgba(21,150,139,.12);
    }

    .contact-submit {
      display: inline-flex;
      min-height: 50px;
      align-items: center;
      justify-content: center;
      gap: 10px;
      grid-column: 1 / -1;
      padding: 0 23px;
      border: 0;
      border-radius: 26px;
      background: #138f85;
      color: #fff;
      font: inherit;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: background .18s ease, transform .18s ease;
    }

    .contact-submit:hover { transform: translateY(-2px); background: #0d766e; }

    .contact-status {
      margin: 0 0 18px;
      padding: 13px 15px;
      border-radius: 11px;
      font-size: 13px;
      line-height: 1.55;
    }

    .contact-status-success { border: 1px solid #b9e4d2; background: #effaf4; color: #17673f; }
    .contact-status-error { border: 1px solid #f0c9c5; background: #fff5f4; color: #963f38; }
    .contact-status-unavailable { border: 1px solid #f0d9a9; background: #fffaf0; color: #765619; }

    @media (max-width: 850px) {
      .contact-layout { grid-template-columns: 1fr; }
      .contact-info { min-height: 430px; }
    }

    @media (max-width: 560px) {
      .contact-intro { padding: 30px 20px; }
      .contact-content { padding: 10px 16px 65px; }
      .contact-info,
      .contact-form-card { padding: 25px 21px; border-radius: 17px; }
      .contact-info { min-height: 0; }
      .contact-map-link { margin-top: 28px; }
      .contact-form { grid-template-columns: 1fr; }
      .contact-field-full,
      .contact-submit { grid-column: auto; }
    }
  </style>
</head>
<body class="contact-page">
  <?php require __DIR__ . '/header.php'; ?>
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <div class="breadcrumb-content">
      <a href="index.php">Home</a>
      <span>›</span>
      <strong>Contact</strong>
    </div>
  </nav>
  <main>
    <section class="contact-intro">
      <div class="contact-intro-inner">
        <span class="contact-kicker">Contact RAK Appliances</span>
        <h1>Get in touch</h1>
        <p>Looking for something special? Have a question? Let us know, and we’ll get back to you soon.</p>
      </div>
    </section>

    <section class="contact-content" aria-label="Contact RAK Appliances">
      <div class="contact-layout">
        <aside class="contact-info">
          <h2>RAK Appliances</h2>
          <p>Connect with our team about home appliances, motors, manufacturing or business enquiries.</p>

          <ul class="contact-details">
            <li class="contact-detail">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
              </span>
              <div>
                <span class="contact-detail-label">Visit us</span>
                <address>Unit No-B, Plot No-1, 36, Chandivali Farm Road, opposite Shree Ram Darshan Apartment, Yadav Nagar, Chandivali, Powai, Andheri, Mumbai, Maharashtra 400072</address>
              </div>
            </li>
            <li class="contact-detail">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
              </span>
              <div>
                <span class="contact-detail-label">Email us</span>
                <a href="mailto:info@rakappliances.com">info@rakappliances.com</a>
              </div>
            </li>
            <li class="contact-detail">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/></svg>
              </span>
              <div>
                <span class="contact-detail-label">Call us</span>
                <a href="tel:+912266916700">+91 22 6691 6700</a>
              </div>
            </li>
          </ul>

          <a class="contact-map-link" href="https://www.google.com/maps/search/?api=1&amp;query=Unit+No-B%2C+Plot+No-1%2C+36+Chandivali+Farm+Road%2C+Mumbai+400072" target="_blank" rel="noopener noreferrer">
            Get directions <span aria-hidden="true">↗</span>
          </a>
        </aside>

        <section class="contact-form-card" aria-labelledby="contact-form-title">
          <h2 id="contact-form-title">Send us a message</h2>
          <p>Share a few details and our team will get back to you.</p>

          <?php if ($contactStatus === 'success'): ?>
            <p class="contact-status contact-status-success" role="status">Thanks for reaching out. Your message has been sent.</p>
          <?php elseif ($contactStatus === 'error'): ?>
            <p class="contact-status contact-status-error" role="alert">Please enter your name, a valid email address and a message.</p>
          <?php elseif ($contactStatus === 'unavailable'): ?>
            <p class="contact-status contact-status-unavailable" role="status">The message could not be sent right now. Please email <a href="mailto:info@rakappliances.com">info@rakappliances.com</a> or call us.</p>
          <?php endif; ?>

          <form class="contact-form" method="post" action="contact.php">
            <div class="contact-field">
              <label for="contact-name">Name *</label>
              <input id="contact-name" name="name" type="text" autocomplete="name" value="<?= contactEscape($contactName) ?>" required>
            </div>
            <div class="contact-field">
              <label for="contact-email">Email *</label>
              <input id="contact-email" name="email" type="email" autocomplete="email" value="<?= contactEscape($contactEmail) ?>" required>
            </div>
            <div class="contact-field">
              <label for="contact-phone">Phone</label>
              <input id="contact-phone" name="phone" type="tel" autocomplete="tel" value="<?= contactEscape($contactPhone) ?>">
            </div>
            <div class="contact-field">
              <label for="contact-subject">Subject</label>
              <input id="contact-subject" name="subject" type="text" value="<?= contactEscape($contactSubject) ?>">
            </div>
            <div class="contact-field contact-field-full">
              <label for="contact-message">Message *</label>
              <textarea id="contact-message" name="message" required><?= contactEscape($contactMessage) ?></textarea>
            </div>
            <button class="contact-submit" type="submit">Send message <span aria-hidden="true">↗</span></button>
          </form>
        </section>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
