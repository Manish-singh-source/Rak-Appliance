<?php $page = 'about'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <?php require __DIR__ . "/includes/favicon.php"; ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Learn about RAK Appliances, our story, our values and our focus on dependable home appliance solutions.">
  <title>About Us | RAK Appliances</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=10">
  <style>
    @keyframes aboutPageFade {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes aboutHeroRise {
      from { opacity: 0; transform: translateY(24px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes aboutImageReveal {
      from { opacity: 0; transform: scale(.96) translateX(20px); }
      to { opacity: 1; transform: scale(1) translateX(0); }
    }

    .about-page { animation: aboutPageFade .55s ease-out both; }
    .about-hero h1 { opacity: 0; animation: aboutHeroRise .75s cubic-bezier(.22,.61,.36,1) .12s forwards; }
    .about-hero-visual { opacity: 0; animation: aboutImageReveal .95s cubic-bezier(.22,.61,.36,1) .22s forwards; }
    .about-stats-wrap { opacity: 0; animation: aboutHeroRise .75s cubic-bezier(.22,.61,.36,1) .48s forwards; }

    .about-reveal-ready [data-about-reveal] {
      opacity: 0;
      transform: translateY(26px);
      transition: opacity .75s cubic-bezier(.22,.61,.36,1), transform .75s cubic-bezier(.22,.61,.36,1);
    }
    .about-reveal-ready [data-about-reveal="left"] { transform: translateX(-30px); }
    .about-reveal-ready [data-about-reveal="right"] { transform: translateX(30px); }
    .about-reveal-ready [data-about-reveal="scale"] { transform: scale(.94); }
    .about-reveal-ready [data-about-reveal].about-visible { opacity: 1; transform: none; }
    .about-reveal-ready [data-about-delay="1"] { transition-delay: .08s; }
    .about-reveal-ready [data-about-delay="2"] { transition-delay: .16s; }
    .about-reveal-ready [data-about-delay="3"] { transition-delay: .24s; }

    @media (prefers-reduced-motion: reduce) {
      .about-page,
      .about-hero h1,
      .about-hero-visual,
      .about-stats-wrap { animation: none; opacity: 1; }
      .about-reveal-ready [data-about-reveal] { opacity: 1; transform: none; transition: none; }
    }

    .about-page {
      background: #f7fbfa;
      color: #173432;
      font-family: var(--font);
    }

    .about-hero > .header {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
    }

    .about-hero {
      position: relative;
      overflow: hidden;
      min-height: 700px;
      display: flex;
      align-items: center;
      padding: 160px 24px 80px;
      color: #fff;
      background:
        radial-gradient(circle at 85% 20%, rgba(32, 173, 160, .38), transparent 32%),
        linear-gradient(120deg, #0d292e 0%, #124b4a 58%, #147c73 100%);
    }

    .about-hero::before {
      position: absolute;
      inset: 0;
      z-index: 1;
      background: linear-gradient(120deg, rgba(9,30,36,.78), rgba(18,56,61,.62) 60%, rgba(34,101,104,.58));
      content: "";
      pointer-events: none;
    }

    .about-hero-video {
      position: absolute;
      inset: 0;
      z-index: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    .about-hero::after {
      position: absolute;
      right: -120px;
      bottom: -240px;
      width: 520px;
      height: 520px;
      border: 1px solid rgba(255,255,255,.12);
      border-radius: 50%;
      content: "";
      pointer-events: none;
    }

    .about-hero-inner,
    .about-section-inner,
    .about-stats,
    .about-cta-inner {
      width: 100%;
      max-width: 1220px;
      margin: 0 auto;
    }

    .about-hero-inner {
      position: relative;
      z-index: 2;
      display: grid;
      grid-template-columns: 1fr;
      align-items: center;
      gap: 0;
      text-align: center;
    }

    .about-hero-copy-block { order: 1; text-align: center; }
    .about-hero-visual { display: none; }

    .about-kicker {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 22px;
      color: #a9e8df;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    .about-kicker::before {
      width: 28px;
      height: 2px;
      background: #36c2b2;
      content: "";
    }

    .about-kicker::before { display: none; }

    .about-hero h1 {
      max-width: none;
      margin: 0;
      font-size: clamp(42px, 5vw, 76px);
      font-weight: 800;
      line-height: 1.12;
      letter-spacing: -2px;
    }

    .about-hero h1 span { color: #fff; }

    .about-hero-copy {
      max-width: 570px;
      color: rgba(255,255,255,.82);
      font-size: 17px;
      line-height: 1.8;
    }

    .about-hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      margin-top: 32px;
    }

    .about-action {
      display: inline-flex;
      min-height: 48px;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 0 22px;
      border: 1px solid #27a99e;
      border-radius: 30px;
      background: #15968b;
      color: #fff;
      font-size: 14px;
      font-weight: 500;
      transition: transform .2s ease, background .2s ease;
    }

    .about-action:hover {
      transform: translateY(-2px);
      background: #117d75;
    }

    .about-action-secondary {
      border-color: rgba(255,255,255,.45);
      background: transparent;
    }

    .about-action-secondary:hover { background: rgba(255,255,255,.1); }

    .about-hero-visual {
      position: relative;
      padding: 13px;
      border: 1px solid rgba(255,255,255,.28);
      border-radius: 25px;
      background: rgba(255,255,255,.1);
      box-shadow: 0 28px 70px rgba(0,0,0,.24);
      transform: none;
    }

    .about-hero-visual img {
      width: 100%;
      aspect-ratio: 1.6;
      border-radius: 16px;
      background: #e9f4f2;
      object-fit: cover;
      object-position: center;
    }

    .about-image-note {
      position: absolute;
      right: -22px;
      bottom: 28px;
      max-width: 220px;
      padding: 15px 19px;
      border: 1px solid rgba(20,120,112,.12);
      border-radius: 14px;
      background: #fff;
      box-shadow: 0 14px 35px rgba(0,0,0,.16);
      color: #173432;
      font-size: 13px;
      line-height: 1.5;
      transform: rotate(-1deg);
    }

    .about-image-note strong {
      display: block;
      color: #138b82;
      font-size: 19px;
    }

    .about-stats-wrap {
      position: relative;
      z-index: 2;
      padding: 0 24px;
      margin-top: -36px;
    }

    .about-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      overflow: hidden;
      border: 1px solid #e1ecea;
      border-radius: 18px;
      background: #fff;
      box-shadow: 0 16px 45px rgba(16, 70, 67, .1);
    }

    .about-stat {
      padding: 25px 30px;
      text-align: center;
    }

    .about-stat + .about-stat { border-left: 1px solid #e6efee; }

    .about-stat strong {
      display: block;
      margin-bottom: 5px;
      color: #138b82;
      font-size: 25px;
      font-weight: 600;
    }

    .about-stat span {
      color: #627976;
      font-size: 13px;
    }

    /* animated stats */
    .about-stat { position: relative; overflow: hidden; transition: background .35s ease; }
    .about-stat::after {
      content: '';
      position: absolute;
      left: 50%;
      bottom: 0;
      width: 0;
      height: 3px;
      border-radius: 3px 3px 0 0;
      background: linear-gradient(90deg, #11968f, #6fd6cc);
      transform: translateX(-50%);
      transition: width .45s ease;
    }
    .about-stat:hover { background: #f5fbfa; }
    .about-stat:hover::after { width: 56%; }
    .about-stat-icon {
      display: grid;
      width: 52px;
      height: 52px;
      margin: 0 auto 12px;
      place-items: center;
      border-radius: 16px;
      background: linear-gradient(145deg, #e4f5f2, #cdece7);
      color: #0f8a82;
      transition: transform .4s cubic-bezier(.22,.8,.24,1), background .3s, color .3s;
    }
    .about-stat:hover .about-stat-icon { background: linear-gradient(145deg, #11968f, #0d7f79); color: #fff; transform: translateY(-4px) rotate(-6deg); }
    .about-stat strong { min-height: 1.3em; font-variant-numeric: tabular-nums; }
    .about-stat strong.is-typing::after {
      content: '';
      display: inline-block;
      width: 2px;
      height: .9em;
      margin-left: 3px;
      vertical-align: -.1em;
      background: #138b82;
      animation: statCaret .7s steps(1) infinite;
    }
    @keyframes statCaret { 50% { opacity: 0; } }
    .stats-ready .about-stat { opacity: 0; transform: translateY(18px); }
    .stats-ready.stats-in .about-stat { opacity: 1; transform: none; transition: opacity .6s ease, transform .6s cubic-bezier(.22,.8,.24,1), background .35s ease; }
    .stats-ready.stats-in .about-stat:nth-child(2) { transition-delay: .15s, .15s, 0s; }
    .stats-ready.stats-in .about-stat:nth-child(3) { transition-delay: .3s, .3s, 0s; }
    @media (prefers-reduced-motion: reduce) {
      .stats-ready .about-stat { opacity: 1; transform: none; }
      .about-stat, .about-stat-icon, .about-stat::after { transition: none; }
    }

    .about-story {
      padding: 110px 24px 90px;
    }

    .about-story-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      align-items: center;
      gap: 78px;
    }

    .about-story-visual {
      position: relative;
      min-height: 430px;
    }

    .about-story-visual img {
      width: 100%;
      height: 430px;
      border-radius: 22px;
      object-fit: cover;
      box-shadow: 0 20px 50px rgba(16, 70, 67, .14);
    }

    .about-story-tag {
      position: absolute;
      bottom: -18px;
      left: 24px;
      padding: 13px 18px;
      border: 1px solid #dcebe8;
      border-radius: 12px;
      background: #fff;
      color: #56716d;
      font-size: 13px;
      box-shadow: 0 10px 24px rgba(16,70,67,.1);
    }

    .about-story-tag strong { color: #138b82; }

    .about-section-label {
      display: block;
      margin-bottom: 14px;
      color: #138b82;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    .about-story h2,
    .about-values h2 {
      margin: 0 0 18px;
      color: #163a37;
      font-size: clamp(30px, 3.5vw, 43px);
      font-weight: 600;
      line-height: 1.2;
      letter-spacing: -1px;
    }

    .about-story p {
      margin: 0 0 17px;
      color: #617673;
      font-size: 15px;
      line-height: 1.85;
    }

    .about-story-list {
      display: grid;
      gap: 12px;
      margin-top: 24px;
    }

    .about-story-list li {
      display: flex;
      align-items: center;
      gap: 12px;
      color: #294c48;
      font-size: 14px;
      font-weight: 500;
    }

    .about-story-list li::before {
      display: grid;
      width: 23px;
      height: 23px;
      flex: 0 0 23px;
      place-items: center;
      border-radius: 50%;
      background: #e1f4f1;
      color: #138b82;
      content: "✓";
      font-size: 13px;
      font-weight: 700;
    }

    .about-values {
      padding: 82px 24px 92px;
      background: #edf6f4;
    }

    .about-values-heading {
      max-width: 690px;
      margin: 0 auto 42px;
      text-align: center;
    }

    .about-values-heading p {
      margin: 0;
      color: #627976;
      font-size: 15px;
      line-height: 1.8;
    }

    .about-values-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }

    .about-value-card {
      min-height: 245px;
      padding: 30px;
      border: 1px solid #deebe8;
      border-radius: 17px;
      background: #fff;
      box-shadow: 0 10px 28px rgba(16,70,67,.04);
      transition: transform .25s ease, box-shadow .25s ease;
    }

    .about-value-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 18px 38px rgba(16,70,67,.1);
    }

    .about-value-icon {
      display: grid;
      width: 52px;
      height: 52px;
      margin-bottom: 22px;
      place-items: center;
      border-radius: 14px;
      background: #e4f4f1;
      color: #138b82;
    }

    .about-value-icon svg {
      width: 26px;
      height: 26px;
      fill: none;
      stroke: currentColor;
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-width: 1.7;
    }

    .about-value-card h3 {
      margin: 0 0 10px;
      color: #173d39;
      font-size: 18px;
      font-weight: 600;
    }

    .about-value-card p {
      margin: 0;
      color: #687d79;
      font-size: 14px;
      line-height: 1.75;
    }

    .about-cta-wrap { padding: 0 24px 78px; background: #edf6f4; }

    .about-cta {
      position: relative;
      overflow: hidden;
      padding: 48px 54px;
      border-radius: 22px;
      background:
        radial-gradient(circle at 90% 15%, rgba(100,220,204,.28), transparent 30%),
        linear-gradient(115deg, #0d4948, #138b82);
      color: #fff;
    }

    .about-cta-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
    }

    .about-cta h2 {
      margin: 0 0 10px;
      font-size: clamp(25px, 3vw, 36px);
      font-weight: 500;
      line-height: 1.25;
      text-transform: uppercase;
      letter-spacing: .5px;
    }

    .about-cta p {
      margin: 0;
      color: rgba(255,255,255,.8);
      font-size: 14px;
      line-height: 1.7;
    }

    .about-cta .about-action {
      flex: 0 0 auto;
      border-color: #fff;
      background: #fff;
      color: #117b73;
    }

    .about-cta .about-action:hover { background: #e7f6f3; }

    @media (max-width: 900px) {
      .about-hero-inner { grid-template-columns: 1fr  .85fr; gap: 36px; }
      .about-story-grid { gap: 42px; }
      .about-values-grid { gap: 15px; }
      .about-value-card { padding: 24px; }
    }

    @media (max-width: 700px) {
      .about-hero { min-height: 560px; padding: 125px 20px 50px; }
      .about-hero-inner,
      .about-story-grid { grid-template-columns: 1fr; }
      .about-hero-inner { gap: 38px; }
      .about-hero-copy-block { text-align: left; }
      .about-hero h1 { font-size: 43px; letter-spacing: -1.3px; }
      .about-hero-copy { font-size: 15px; }
      .about-hero-visual { width: 100%; max-width: 520px; margin: 0 auto; }
      .about-hero-visual img { aspect-ratio: 4 / 3; height: auto; min-height: 220px; object-position: center; }
      .about-image-note { right: 8px; bottom: 12px; max-width: 190px; }
      .about-stats-wrap { padding: 0 16px; }
      .about-stat { padding: 20px 10px; }
      .about-stat strong { font-size: 20px; }
      .about-stat span { font-size: 11px; }
      .about-story { padding: 78px 20px 70px; }
      .about-story-grid { gap: 48px; }
      .about-story-visual { min-height: 260px; }
      .about-story-visual img { height: 300px; object-fit: cover; object-position: center; }
      .about-values { padding: 68px 20px; }
      .about-values-grid { grid-template-columns: 1fr; }
      .about-value-card { min-height: 0; }
      .about-cta-wrap { padding: 0 16px 55px; }
      .about-cta { padding: 34px 25px; }
      .about-cta-inner { align-items: flex-start; flex-direction: column; }
    }

    @media (max-width: 420px) {
      .about-stats { grid-template-columns: 1fr; }
      .about-stat + .about-stat { border-top: 1px solid #e6efee; border-left: 0; }
      .about-hero h1 { font-size: 37px; }
      .about-hero-actions { flex-direction: column; align-items: stretch; }
    }
  </style>
  <?php require_once __DIR__ . '/includes/analytics-tracking.php'; ?>
</head>
<body class="about-page">
  <main>
    <section class="about-hero">
      <video class="about-hero-video" autoplay muted loop playsinline aria-hidden="true">
        <source src="assets/myimage/rakaboutvideo.mp4" type="video/mp4">
      </video>
      <?php require __DIR__ . '/header.php'; ?>
      <div class="about-hero-inner">
        <div class="about-hero-copy-block">
          <h1>ABOUT RAK</h1>
        </div>
      </div>
    </section>

    <div class="about-stats-wrap" aria-label="RAK Appliances at a glance">
      <div class="about-stats">
        <div class="about-stat">
          <i class="about-stat-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16" rx="3"/><path d="M8 2.5v4M16 2.5v4M3 10h18"/></svg></i>
          <strong data-count-to="2018" data-count-from="1990">2018</strong><span>Established</span>
        </div>
        <div class="about-stat">
          <i class="about-stat-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4 6.8 19.1l1-5.8L3.5 9.2l5.9-.9z"/></svg></i>
          <strong data-type>Quality First</strong><span>In every product decision</span>
        </div>
        <div class="about-stat">
          <i class="about-stat-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.6 3.9 5.6 3.9 9S14.600 18.400 12 21c-2.600-2.600-3.900-5.600-3.900-9S9.400 5.600 12 3z"/></svg></i>
          <strong data-type>Across Markets</strong><span>India, Asia and the Gulf</span>
        </div>
      </div>
    </div>

    <section class="about-story">
      <div class="about-section-inner about-story-grid">
        <div class="about-story-visual">
          <img src="assets/myimage/about-press.png" alt="RAK Appliances worker testing a motor on a press machine">
          <div class="about-story-tag"><strong>People. Process. Performance.</strong> &nbsp;Our work, every day.</div>
        </div>
        <div class="about-story-copy">
          <span class="about-section-label">Our story</span>
          <h2>Practical innovation, made with care.</h2>
          <p>
            RAK Appliances was built around a simple idea: everyday appliances
            should be reliable, thoughtfully designed and ready for real life.
            We bring together product development and manufacturing experience
            to create solutions for homes and the businesses that serve them.
          </p>
          <p>
            From mixer grinders to motors, we keep performance, consistency and
            customer needs at the centre of our work. We continue to serve
            customers across India, Asia and the Gulf.
          </p>
          <ul class="about-story-list">
            <li>Quality-focused manufacturing</li>
            <li>Dependable appliance and motor solutions</li>
            <li>Continuous focus on product improvement</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="about-values">
      <div class="about-section-inner">
        <div class="about-values-heading">
          <span class="about-section-label">What guides us</span>
          <h2>Good products begin with good principles.</h2>
          <p>Every detail matters—from how a product is designed to how it performs in a customer's home.</p>
        </div>
        <div class="about-values-grid">
          <article class="about-value-card">
            <div class="about-value-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M12 3 20 6v5c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-3Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>
            </div>
            <h3>Quality with purpose</h3>
            <p>We focus on careful manufacturing and practical quality at every stage of creating dependable appliances.</p>
          </article>
          <article class="about-value-card">
            <div class="about-value-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M4 19V9l4-3v3l4-3v3l4-3v3l4-3v16H4Z"/><path d="M8 19v-4h3v4M15 13h2"/></svg>
            </div>
            <h3>Engineering that performs</h3>
            <p>Our product and motor solutions are developed around useful performance and the demands of everyday use.</p>
          </article>
          <article class="about-value-card">
            <div class="about-value-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M4 12h16M12 4v16"/><circle cx="12" cy="12" r="9"/></svg>
            </div>
            <h3>Progress through partnership</h3>
            <p>We work with trusted partners and customers to keep improving the solutions we bring to the market.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="about-cta-wrap">
      <div class="about-cta">
        <div class="about-cta-inner">
          <div>
            <h2>Get to know how we build performance.</h2>
            <p>Explore our manufacturing capabilities and the care behind our products.</p>
          </div>
          <a class="about-action" href="manufacturing.php">Explore Manufacturing <span aria-hidden="true">↗</span></a>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
  <script>
    document.documentElement.classList.add('about-reveal-ready');

    (function () {
      const groups = [
        { selector: '.about-story-visual', type: 'left' },
        { selector: '.about-story-copy', type: 'right' },
        { selector: '.about-values-heading', type: 'up' },
        { selector: '.about-value-card', type: 'scale' },
        { selector: '.about-cta', type: 'up' }
      ];

      groups.forEach((group) => {
        document.querySelectorAll(group.selector).forEach((element, index) => {
          element.setAttribute('data-about-reveal', group.type);
          element.setAttribute('data-about-delay', String((index % 3) + 1));
        });
      });

      if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('[data-about-reveal]').forEach(element => element.classList.add('about-visible'));
        return;
      }

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('about-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

      document.querySelectorAll('[data-about-reveal]').forEach(element => observer.observe(element));
    })();

    // Stats: count-up for the year, typing for the words
    (function () {
      const stats = document.querySelector('.about-stats');
      if (!stats) return;
      const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reduced || !('IntersectionObserver' in window)) return;

      const counters = [...stats.querySelectorAll('[data-count-to]')];
      const typers = [...stats.querySelectorAll('[data-type]')];
      typers.forEach(el => { el.dataset.full = el.textContent; el.textContent = ''; });
      counters.forEach(el => { el.textContent = el.dataset.countFrom; });
      stats.classList.add('stats-ready');

      function countUp(el, delay) {
        const from = +el.dataset.countFrom, to = +el.dataset.countTo, dur = 1600;
        setTimeout(() => {
          const t0 = performance.now();
          (function tick(now) {
            const p = Math.min((now - t0) / dur, 1);
            el.textContent = Math.round(from + (to - from) * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(tick);
          })(t0);
        }, delay);
      }

      function typeIn(el, delay) {
        const text = el.dataset.full;
        setTimeout(() => {
          el.classList.add('is-typing');
          let i = 0;
          const iv = setInterval(() => {
            el.textContent = text.slice(0, ++i);
            if (i >= text.length) { clearInterval(iv); setTimeout(() => el.classList.remove('is-typing'), 900); }
          }, 55);
        }, delay);
      }

      new IntersectionObserver((entries, obs) => {
        if (!entries[0].isIntersecting) return;
        obs.disconnect();
        stats.classList.add('stats-in');
        counters.forEach(el => countUp(el, 300));
        typers.forEach((el, i) => typeIn(el, 600 + i * 350));
      }, { threshold: .35 }).observe(stats);
    })();
  </script>
</body>
</html>
