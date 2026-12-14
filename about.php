<?php $page = 'about'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | RAK Appliances</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=2">
  <style>
    body { background: #fbfcfc; }
    body > .header { position: relative; top: 0; z-index: 10; padding: 18px 20px; background: #087f7b; }
    .breadcrumb { background: #087f7b; border-bottom: 1px solid rgba(255,255,255,.12); padding: 22px 20px; }
    .breadcrumb-content { width: 100%; max-width: 1220px; min-height: 60px; margin: 0 auto; display: flex; align-items: center; justify-content: center; gap: 12px; color: rgba(255,255,255,.78); font-size: 15px; line-height: 1; text-align: center; }
    .breadcrumb-content a { color: #fff; }
    .breadcrumb-content a:hover { color: #d8f3ef; }
    .breadcrumb-content strong { color: #fff; font-weight: 600; }
  </style>
</head>
<body>
  <?php require __DIR__ . '/header.php'; ?>

  <main>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <div class="breadcrumb-content">
        <a href="index.php">Home</a>
        <span>›</span>
        <strong>About</strong>
      </div>
    </nav>

    <section class="about">
      <div class="about-container">
        <div class="about-image">
          <img src="assets/myimage/about.png" alt="RAK Appliances – motor and mixer grinder">
        </div>

        <div class="about-content">
          <div class="about-badge">
            <span class="about-badge-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h9l-1 9H8L7 3z"/><path d="M16 5h2a1 1 0 0 1 1 1v3a2 2 0 0 1-2 2h-1.5"/><rect x="6" y="12" width="11" height="9" rx="2"/><circle cx="11.5" cy="16.5" r="1.5"/></svg>
            </span>
            About Us
          </div>

          <h2>Built to Perform,<br>Designed to Last</h2>
          <span class="about-line"></span>
          <p class="about-text">Established in 2018, RAK Appliances focuses on quality and innovation in home appliances, serving markets across India, Asia and the Gulf.</p>

          <div class="about-row">
            <ul class="about-list">
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Quality-focused manufacturing</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Mixer grinder solutions</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Motor technology</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Product innovation</li>
            </ul>

            <div class="about-thumb">
              <img src="assets/myimage/about1.png" alt="RAK motor technology">
            </div>
          </div>

          <a href="#" class="btn-discover">Discover More
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
          </a>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
