<?php $page = 'certifications'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <?php require __DIR__ . "/includes/favicon.php"; ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Explore RAK Appliances certifications, registrations and quality marks.">
  <title>Certifications | RAK Appliances</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=34">
  <style>
    .certifications-page {
      min-height: 100vh;
      background: #f5faf9;
      color: #173432;
      font-family: var(--font);
    }

    .certifications-page > .header {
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

    .certifications-intro {
      position: relative;
      padding: 42px 24px;
      text-align: center;
      background:
        radial-gradient(circle at 50% 0, rgba(30, 164, 154, .13), transparent 42%),
        linear-gradient(180deg, #fff 0%, #f5faf9 100%);
    }

    .certifications-intro-inner,
    .certifications-grid {
      width: 100%;
      max-width: 1220px;
      margin: 0 auto;
    }

    .certifications-kicker {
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

    .certifications-kicker::before,
    .certifications-kicker::after {
      width: 24px;
      height: 2px;
      border-radius: 2px;
      background: #2aafa5;
      content: "";
    }

    .certifications-intro h1 {
      margin: 0;
      color: #123c3a;
      font-size: clamp(34px, 4.5vw, 56px);
      font-weight: 700;
      letter-spacing: -1.5px;
      line-height: 1.12;
    }

    .certifications-intro p {
      max-width: 660px;
      margin: 14px auto 0;
      color: #617773;
      font-size: 15px;
      line-height: 1.75;
    }

    .certifications-list {
      padding: 20px 24px 92px;
    }

    .certifications-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 24px;
    }

    .certification-card {
      display: flex;
      min-height: 285px;
      flex-direction: column;
      align-items: center;
      justify-content: space-between;
      padding: 22px 22px 20px;
      overflow: hidden;
      border: 1px solid #e1eeeb;
      border-radius: 18px;
      background: #fff;
      box-shadow: 0 12px 32px rgba(20, 73, 68, .07);
      transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .certification-card:hover {
      transform: translateY(-5px);
      border-color: #b8ded8;
      box-shadow: 0 20px 42px rgba(20, 73, 68, .13);
    }

    .certification-card img {
      display: block;
      width: 100%;
      height: 205px;
      object-fit: contain;
    }

    .certification-image-trigger {
      display: grid;
      width: 100%;
      padding: 0;
      place-items: center;
      border: 0;
      background: transparent;
      cursor: zoom-in;
    }

    .certification-lightbox {
      position: fixed;
      width: min(92vw, 1100px);
      max-width: none;
      max-height: 90vh;
      padding: 22px;
      margin: auto;
      overflow: visible;
      border: 1px solid #dcebe8;
      border-radius: 20px;
      background: #fff;
      box-shadow: 0 24px 80px rgba(0, 0, 0, .3);
    }

    .certification-lightbox::backdrop { background: rgba(5, 24, 27, .78); }

    .certification-lightbox figure { margin: 0; }

    .certification-lightbox img {
      display: block;
      width: 100%;
      max-height: calc(90vh - 105px);
      object-fit: contain;
    }

    .certification-lightbox figcaption {
      padding-top: 14px;
      color: #174642;
      font-size: 15px;
      font-weight: 600;
      text-align: center;
    }

    .certification-lightbox-close {
      position: absolute;
      top: -14px;
      right: -14px;
      display: grid;
      width: 42px;
      height: 42px;
      place-items: center;
      border: 2px solid #fff;
      border-radius: 50%;
      background: #118d84;
      color: #fff;
      font-size: 26px;
      line-height: 1;
      cursor: pointer;
    }

    .certification-lightbox-nav {
      position: absolute;
      top: 50%;
      display: grid;
      width: 46px;
      height: 46px;
      place-items: center;
      transform: translateY(-50%);
      border: 1px solid rgba(255, 255, 255, .8);
      border-radius: 50%;
      background: #118d84;
      color: #fff;
      font-size: 25px;
      line-height: 1;
      cursor: pointer;
      box-shadow: 0 5px 18px rgba(0, 0, 0, .22);
    }

    .certification-lightbox-previous { left: -23px; }
    .certification-lightbox-next { right: -23px; }

    .certification-lightbox-count {
      margin: 7px 0 0;
      color: #718783;
      font-size: 12px;
      text-align: center;
    }

    .certification-image-trigger:focus-visible,
    .certification-lightbox-close:focus-visible,
    .certification-lightbox-nav:focus-visible {
      outline: 3px solid #1aa59b;
      outline-offset: 4px;
    }

    .certification-card figcaption {
      width: 100%;
      padding-top: 14px;
      border-top: 1px solid #edf3f2;
      color: #174642;
      font-size: 14px;
      font-weight: 600;
      text-align: center;
    }

    @media (max-width: 900px) {
      .certifications-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 560px) {
      .certifications-intro { padding: 30px 20px; }
      .certifications-list { padding: 12px 18px 65px; }
      .certifications-grid { grid-template-columns: 1fr; gap: 16px; }
      .certification-card { min-height: 250px; }
      .certification-card img { height: 175px; }
    }
  </style>
  <?php require_once __DIR__ . '/includes/analytics-tracking.php'; ?>
</head>
<body class="certifications-page">
  <?php require __DIR__ . '/header.php'; ?>
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <div class="breadcrumb-content">
      <a href="index.php">Home</a>
      <span>›</span>
      <strong>Certifications</strong>
    </div>
  </nav>
  <main>
    <section class="certifications-intro">
      <div class="certifications-intro-inner">
        <span class="certifications-kicker">Quality &amp; Compliance</span>
        <h1>Our Certifications</h1>
        <p>Recognitions, registrations and quality marks that support our work across products and markets.</p>
      </div>
    </section>

    <section class="certifications-list" aria-label="RAK Appliances certifications and registrations">
      <div class="certifications-grid">
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size Import-Export Code certificate">
            <img src="assets/myimage/certification-01.png" alt="RAK Appliances Import-Export Code certificate">
          </button>
          <figcaption>Import-Export Code</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size Gulf Conformity Mark">
            <img src="assets/myimage/certification-02.png" alt="Gulf Conformity Mark">
          </button>
          <figcaption>Gulf Conformity Mark</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size ISO certification mark">
            <img src="assets/myimage/certification-03.png" alt="ISO certification mark">
          </button>
          <figcaption>ISO</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size Government e-Marketplace logo">
            <img src="assets/myimage/certification-04.png" alt="Government e-Marketplace logo">
          </button>
          <figcaption>Government e-Marketplace</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size Startup India and DPIIT marks">
            <img src="assets/myimage/certification-05.png" alt="Startup India and Department for Promotion of Industry and Internal Trade marks">
          </button>
          <figcaption>Startup India &amp; DPIIT</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size ISI quality mark">
            <img src="assets/myimage/certification-06.png" alt="ISI quality mark">
          </button>
          <figcaption>ISI Mark</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size Ministry of MSME mark">
            <img src="assets/myimage/certification-07.png" alt="Ministry of Micro, Small and Medium Enterprises mark">
          </button>
          <figcaption>Ministry of MSME</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size Saudi Standards and SASO marks">
            <img src="assets/myimage/certification-08.png" alt="Saudi Standards and SASO marks">
          </button>
          <figcaption>Saudi Standards &amp; SASO</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size Bureau of Indian Standards mark">
            <img src="assets/myimage/certification-09.png" alt="Bureau of Indian Standards mark">
          </button>
          <figcaption>Bureau of Indian Standards</figcaption>
        </figure>
        <figure class="certification-card">
          <button class="certification-image-trigger" type="button" aria-label="View full-size IEC CB Test Certificate">
            <img src="assets/myimage/certificte%20IEC.png" alt="IEC CB Test Certificate, reference NL2-025025">
          </button>
          <figcaption>IEC CB Test Certificate</figcaption>
        </figure>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>

  <dialog class="certification-lightbox" aria-label="Certification image preview">
    <button class="certification-lightbox-close" type="button" aria-label="Close image preview">&times;</button>
    <button class="certification-lightbox-nav certification-lightbox-previous" type="button" aria-label="Previous certification">&#8249;</button>
    <button class="certification-lightbox-nav certification-lightbox-next" type="button" aria-label="Next certification">&#8250;</button>
    <figure>
      <img src="" alt="">
      <figcaption></figcaption>
    </figure>
    <p class="certification-lightbox-count" aria-live="polite"></p>
  </dialog>

  <script>
    const certificationDialog = document.querySelector('.certification-lightbox');
    const certificationPreview = certificationDialog.querySelector('img');
    const certificationCaption = certificationDialog.querySelector('figcaption');
    const certificationCount = certificationDialog.querySelector('.certification-lightbox-count');
    const certificationTriggers = [...document.querySelectorAll('.certification-image-trigger')];
    let activeCertificationIndex = 0;

    function showCertification(index) {
      activeCertificationIndex = (index + certificationTriggers.length) % certificationTriggers.length;
      const trigger = certificationTriggers[activeCertificationIndex];
      const image = trigger.querySelector('img');
      const title = trigger.closest('.certification-card').querySelector('figcaption').textContent;

      certificationPreview.src = image.src;
      certificationPreview.alt = image.alt;
      certificationCaption.textContent = title;
      certificationCount.textContent = `${activeCertificationIndex + 1} / ${certificationTriggers.length}`;
    }

    certificationTriggers.forEach((trigger, index) => {
      trigger.addEventListener('click', () => {
        showCertification(index);
        certificationDialog.showModal();
      });
    });

    certificationDialog.querySelector('.certification-lightbox-previous').addEventListener('click', () => {
      showCertification(activeCertificationIndex - 1);
    });

    certificationDialog.querySelector('.certification-lightbox-next').addEventListener('click', () => {
      showCertification(activeCertificationIndex + 1);
    });

    certificationDialog.querySelector('.certification-lightbox-close').addEventListener('click', () => {
      certificationDialog.close();
    });

    certificationDialog.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft') showCertification(activeCertificationIndex - 1);
      if (event.key === 'ArrowRight') showCertification(activeCertificationIndex + 1);
    });

    certificationDialog.addEventListener('click', (event) => {
      if (event.target === certificationDialog) certificationDialog.close();
    });
  </script>
</body>
</html>
