<?php $page = 'home'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="assets/myimage/favicon2.png">
  <title>RAK Appliances – Built to Perform, Designed to Last</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=15">
  <?php require_once __DIR__ . '/includes/analytics-tracking.php'; ?>
</head>
<body>

  <section class="hero">
    <!-- Header -->
    <?php require __DIR__ . '/header.php'; ?>

    <!-- Hero content -->
    <div class="hero-content">
      <div class="badge">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8"/><path d="M12 17v4"/><path d="M7 4h10v5a5 5 0 0 1-10 0V4z"/><path d="M17 5h3v2a3 3 0 0 1-3 3"/><path d="M7 5H4v2a3 3 0 0 0 3 3"/></svg>
        Welcome to RAK Appliances
      </div>

      <h1>Built to Perform,<br>Designed to Last</h1>
      <span class="title-line"></span>

      <p class="hero-text">Delivering dependable home appliance solutions with modern design, trusted quality, and performance for everyday living.</p>

      <ul class="features">
        <li><span class="check"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Premium Build Quality</li>
        <li><span class="check"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Reliable Performance</li>
        <li><span class="check"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>Modern Appliance Solutions</li>
      </ul>

      <div class="hero-buttons">
        <a href="products.php" class="btn btn-primary">Explore Products
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>
        <a href="contact.php" class="btn btn-outline">Let's Talk
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ================= ABOUT ================= -->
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

        <a href="about.php" class="btn-discover">Discover More
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ================= PRODUCT CATEGORIES ================= -->
  <section class="categories">
    <div class="categories-container">
      <div class="cat-card cat-mixer">
        <div class="cat-content">
          <span class="cat-line"></span>
          <h3>Mixers &amp;<br>Grinders</h3>
          <p>Built to Perform,<br>Designed to Last</p>
          <a href="products.php" class="cat-btn">Explore Range
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
          </a>
        </div>
      </div>

      <div class="cat-card cat-motor">
        <div class="cat-content">
          <span class="cat-line"></span>
          <h3>Mixer<br>Motors</h3>
          <p>Engineered for<br>Performance</p>
          <a href="manufacturing.php" class="cat-btn">Explore Motors
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= TRUSTED PARTNERS ================= -->
  <section class="partners">
    <div class="partners-container">
      <div class="partners-head">
        <div class="partners-tag"><span></span>RAK Appliances<span></span></div>
        <span class="partners-line"></span>
        <h2>Trusted Partners</h2>
        <p>In collaboration with leading home appliance brands to drive innovation, reliability, and high-quality solutions in the home appliance industry.</p>
      </div>

      <div class="partners-slider">
        <div class="partners-grid">
          <div class="partner-card"><img src="assets/myimage/crologo.webp" alt="Croma"></div>
          <div class="partner-card"><img src="assets/myimage/panasonic.png" alt="Panasonic"></div>
          <div class="partner-card"><img src="assets/myimage/nestologo.png" alt="Nesto"></div>
          <div class="partner-card"><img src="assets/myimage/sowbaghya.png" alt="Sowbhagya"></div>
          <div class="partner-card"><img src="assets/myimage/isonic.png" alt="iSonic"></div>
          <div class="partner-card partner-card-copy" aria-hidden="true"><img src="assets/myimage/crologo.webp" alt=""></div>
          <div class="partner-card partner-card-copy" aria-hidden="true"><img src="assets/myimage/panasonic.png" alt=""></div>
          <div class="partner-card partner-card-copy" aria-hidden="true"><img src="assets/myimage/nestologo.png" alt=""></div>
          <div class="partner-card partner-card-copy" aria-hidden="true"><img src="assets/myimage/sowbaghya.png" alt=""></div>
          <div class="partner-card partner-card-copy" aria-hidden="true"><img src="assets/myimage/isonic.png" alt=""></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= OUR PRODUCTS ================= -->
  <section class="products">
    <div class="products-container">
      <h2 class="products-title">Our Products</h2>

      <div class="products-bar">
        <ul class="products-tabs">
          <li><button class="tab active" data-filter="all">All</button></li>
          <li><button class="tab" data-filter="mixer">Mixers &amp; Grinders</button></li>
          <li><button class="tab" data-filter="motor">Motors</button></li>
        </ul>

        <div class="products-arrows">
          <button class="arrow arrow-prev" aria-label="Previous">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 4 7 12 15 20"/></svg>
          </button>
          <button class="arrow arrow-next" aria-label="Next">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 4 17 12 9 20"/></svg>
          </button>
        </div>
      </div>
    </div>

    <div class="products-track">
      <a href="products.php" class="product-card" data-cat="mixer">
        <div class="product-img"><img src="assets/myimage/s1.png" alt="Mixer Grinder"></div>
        <h4>Mixer Grinder</h4>
      </a>
      <a href="products.php" class="product-card" data-cat="mixer">
        <div class="product-img"><img src="assets/myimage/2mixer.png"Mixer Grinder"></div>
        <h4>Mixer Grinder</h4>
      </a>
      <a href="products.php" class="product-card" data-cat="mixer">
        <div class="product-img"><img src="assets/myimage/3mixer.png" alt="Mixer Grinder"></div>
        <h4>Mixer Grinder</h4>
      </a>
      <a href="manufacturing.php" class="product-card" data-cat="motor">
        <div class="product-img"><img src="assets/myimage/about1.png" alt="Mixer Motor"></div>
        <h4>Mixer Motor</h4>
      </a>
      <a href="products.php" class="product-card" data-cat="mixer">
        <div class="product-img"><img src="assets/myimage/s4.png" alt="Mixer Grinder"></div>
        <h4>Mixer Grinder</h4>
      </a>
      <a href="manufacturing.php" class="product-card" data-cat="motor">
        <div class="product-img"><img src="assets/myimage/motor.png" alt="Mixer Motor" style="object-position: 72% center;"></div>
        <h4>Mixer Motor</h4>
      </a>
    </div>

    <div class="products-progress"><span></span></div>
  </section>

  <!-- ================= MANUFACTURING ================= -->
  <section class="manufacturing">
    <svg class="mfg-wave" viewBox="0 0 600 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40 C120 0 220 10 320 50 S500 120 600 120 L0 120 Z" fill="#e3f3f1"/></svg>

    <div class="mfg-container">
      <div class="mfg-content">
        <div class="mfg-badge">
          <svg width="26" height="22" viewBox="0 0 26 22" fill="#1f8f86" aria-hidden="true"><path d="M1 21V10l5-3v3l5-3v3l5-3V3h2v-2h2v2h2v-2h2v20H1z"/><rect x="4" y="14" width="3" height="3" fill="#fff"/><rect x="10" y="14" width="3" height="3" fill="#fff"/><rect x="16" y="14" width="3" height="3" fill="#fff"/></svg>
          Our Manufacturing Capabilities
        </div>

        <h2>Engineering Quality.<br>Building Performance.</h2>
        <span class="mfg-line"></span>

        <p>Our focus on quality and innovation<br>drives our approach to home appliances.</p>

        <a href="manufacturing.php" class="mfg-btn">Explore Our Manufacturing
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>
      </div>

      <div class="mfg-gallery">
        <div class="mfg-item mfg-big">
          <img src="assets/myimage/c1.png" alt="Mixer grinder production line">
          <span class="mfg-pill">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1f8f86" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2h6l-1 9H9L8 2z"/><path d="M14 4h2a1 1 0 0 1 1 1v3a2 2 0 0 1-2 2h-1"/><rect x="6" y="11" width="10" height="11" rx="2" fill="#1f8f86"/><circle cx="11" cy="16.5" r="1.6" fill="#fff" stroke="none"/></svg>
            Mixer Grinder Production
          </span>
        </div>             

        <div class="mfg-item">
          <img src="assets/myimage/c2.png" alt="Motor engineering">
          <span class="mfg-pill">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1f8f86" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            Motor Engineering
          </span>
        </div>

        <div class="mfg-item">
          <img src="assets/myimage/c3.png" alt="Quality and innovation">
          <span class="mfg-pill">
            <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.4 9.3-8 11-4.6-1.7-8-6-8-11V5l8-3z" fill="#1f8f86"/><polyline points="8.5 12 11 14.5 15.5 9.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Quality &amp; Innovation
          </span>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FOOTER ================= -->
  <?php require __DIR__ . '/footer.php'; ?>

  <script>
    document.documentElement.classList.add('rak-reveal-ready');

    (function () {
      const selectors = [
        '.about-image', '.about-content',
        '.cat-card', '.partners-head', '.partner-card',
        '.products-title', '.products-bar', '.product-card',
        '.mfg-content', '.mfg-gallery', '.mfg-item'
      ];

      document.querySelectorAll(selectors.join(',')).forEach((element, index) => {
        if (!element.hasAttribute('data-rak-reveal')) {
          let type = 'up';
          if (element.classList.contains('about-image') || element.classList.contains('mfg-gallery')) type = 'left';
          if (element.classList.contains('mfg-item')) type = 'scale';
          element.setAttribute('data-rak-reveal', type);
        }
        element.setAttribute('data-rak-delay', String((index % 5) + 1));
      });

      if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('[data-rak-reveal]').forEach(element => element.classList.add('rak-visible'));
        return;
      }

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('rak-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

      document.querySelectorAll('[data-rak-reveal]').forEach(element => observer.observe(element));
    })();
  </script>

  <script>
    (function () {
      const track = document.querySelector('.products-track');
      const bar = document.querySelector('.products-progress span');
      const tabs = document.querySelectorAll('.products-tabs .tab');
      const cards = track.querySelectorAll('.product-card');

      function step() {
        const card = [...cards].find(c => c.style.display !== 'none');
        return card ? card.offsetWidth + 14 : 300;
      }

      function updateBar() {
        const max = track.scrollWidth - track.clientWidth;
        const visible = track.clientWidth / track.scrollWidth;
        const width = Math.min(100, visible * 100);
        const left = max > 0 ? (track.scrollLeft / max) * (100 - width) : 0;
        bar.style.width = width + '%';
        bar.style.left = left + '%';
      }

      document.querySelector('.arrow-next').addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
      document.querySelector('.arrow-prev').addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
      track.addEventListener('scroll', updateBar);
      window.addEventListener('resize', updateBar);

      tabs.forEach(tab => tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const f = tab.dataset.filter;
        cards.forEach(c => c.style.display = (f === 'all' || c.dataset.cat === f) ? '' : 'none');
        track.scrollLeft = 0;
        updateBar();
      }));

      /* drag to scroll on desktop */
      let down = false, startX = 0, startLeft = 0, moved = false;
      track.addEventListener('mousedown', e => { down = true; moved = false; startX = e.pageX; startLeft = track.scrollLeft; track.classList.add('dragging'); });
      window.addEventListener('mouseup', () => { down = false; track.classList.remove('dragging'); });
      track.addEventListener('mousemove', e => {
        if (!down) return;
        const dx = e.pageX - startX;
        if (Math.abs(dx) > 5) moved = true;
        track.scrollLeft = startLeft - dx;
      });
      track.addEventListener('click', e => { if (moved) e.preventDefault(); }, true);
      track.addEventListener('dragstart', e => e.preventDefault());

      updateBar();
    })();
  </script>

</body>
</html>
