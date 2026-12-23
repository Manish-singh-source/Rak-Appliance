<?php
$page = 'products';

// name (alt text only), image, accent colour, wide?
$products = [
  ['Classic Black & White', '2mixer.png',   '#7f9a96'],
  ['Aqua Series',           '3mixer.png',   '#43c0c4'],
  ['Phantom Series',        's1.png',       '#6f8a92'],
  ['Wine Series',           's4.png',       '#b02a46'],
  ['Aqua Edge',             'mixer1.webp',  '#4dc7c9'],
  ['Green Series',          'mixer2.webp',  '#58b85c'],
  ['Orange Series',         'mixer3.webp',  '#f08a24'],
  ['Emerald Series',        'mixer4.webp',  '#25a06a'],
  ['Ruby Series',           'mixer5.webp',  '#c92d36'],
  ['Classic White Series',  'mixer6.webp',  '#8fa0aa'],
  ['Violet Series',         'mixer7.webp',  '#7e55d8'],
  ['Pink Series',           'mixer8.webp',  '#ee6fa8'],
  ['Lavender Series',       'mixer9.webp',  '#a283e0'],
  ['Silver Series',         'mixer10.webp', '#9aa6af'],
  ['Pink Noir Series',      'mixer11.webp', '#dc5390'],
  ['Black & Gold Series',   'mixer12.webp', '#c9a24a'],
  ['Croma Series',          'mixer13.webp', '#64737d'],
  ['Classic Black Series',  'mixer14.webp', '#55616b'],
  ['Croma Style Series',    'mixer15.webp', '#64737d'],
];
$total = count($products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <?php require __DIR__ . "/includes/favicon.php"; ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Explore RAK Appliances mixer grinders, designed for reliable everyday performance.">
  <title>Mixers &amp; Grinders | RAK Appliances</title>
  <link rel="stylesheet" href="assets/css/style.css?v=34">
  <style>
    .catalog-page { background: #f4f9f8; color: #143b38; }
    .catalog-page > .header { position: relative; top: 0; z-index: 10; padding: 18px 20px; background: #087f7b; }
    .breadcrumb { background: #087f7b; border-bottom: 1px solid rgba(255,255,255,.12); padding: 22px 20px; }
    .breadcrumb-content { width: 100%; max-width: 1320px; min-height: 60px; margin: 0 auto; display: flex; align-items: center; justify-content: center; gap: 12px; color: rgba(255,255,255,.78); font-size: 15px; line-height: 1; text-align: center; }
    .breadcrumb-content a { color: #fff; }
    .breadcrumb-content a:hover { color: #d8f3ef; }
    .breadcrumb-content strong { color: #fff; font-weight: 600; }

    .catalog-main { width: 100%; max-width: 1320px; margin: 0 auto; padding: 38px 20px 76px; }
    .catalog-intro { display: flex; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 26px; }
    .catalog-intro h2 { font-size: clamp(22px, 3vw, 32px); font-weight: 500; letter-spacing: -.6px; }
    .catalog-intro p { margin-top: 8px; color: #667c79; font-size: 14px; line-height: 1.7; }
    .catalog-count { flex: 0 0 auto; padding: 10px 15px; border: 1px solid #d2e5e2; border-radius: 30px; color: #15766e; font-size: 12px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; background: #fff; }

    /* ───────── Hero stage ───────── */
    .stage { --accent: #1b8a8a; position: relative; overflow: hidden; border-radius: 28px; background:
        radial-gradient(circle at 50% 58%, color-mix(in srgb, var(--accent) 30%, #fff) 0%, color-mix(in srgb, var(--accent) 10%, #f4faf9) 46%, #eef6f5 78%);
      box-shadow: 0 30px 70px rgba(19,81,76,.14), inset 0 0 0 1px rgba(255,255,255,.7); transition: background .6s ease; scroll-margin-top: 16px; touch-action: pan-y; }
    .stage::before, .stage::after { position: absolute; border-radius: 50%; content: ''; pointer-events: none; }
    .stage::before { left: 50%; top: 56%; width: min(62vw, 640px); aspect-ratio: 1; border: 1.5px solid color-mix(in srgb, var(--accent) 40%, transparent); transform: translate(-50%, -50%); }
    .stage::after { left: 50%; top: 56%; width: min(46vw, 470px); aspect-ratio: 1; background: color-mix(in srgb, var(--accent) 22%, transparent); filter: blur(2px); transform: translate(-50%, -50%); transition: background .6s ease; }
    .stage-track { position: relative; z-index: 1; height: clamp(380px, 46vw, 590px); }
    .slide { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transform: translateX(0) scale(.7); transition: transform .7s cubic-bezier(.22,.8,.24,1), opacity .6s ease, filter .6s ease; will-change: transform; }
    .slide img { max-width: min(54%, 560px); max-height: 86%; object-fit: contain; mix-blend-mode: multiply; filter: drop-shadow(0 28px 26px rgba(20,50,48,.18)); animation: float 6s ease-in-out infinite; }
    .slide.is-wide img { max-width: min(80%, 900px); max-height: 88%; border-radius: 18px; mix-blend-mode: normal; filter: none; box-shadow: 0 30px 60px rgba(20,60,56,.22); animation: none; }
    .slide.is-current { z-index: 3; opacity: 1; pointer-events: auto; transform: translateX(0) scale(1); }
    .slide.is-prev, .slide.is-next { z-index: 2; opacity: .32; filter: blur(1.5px); cursor: pointer; pointer-events: auto; }
    .slide.is-prev { transform: translateX(-62%) scale(.62); }
    .slide.is-next { transform: translateX(62%) scale(.62); }
    .slide.is-prev img, .slide.is-next img { animation: none; }
    @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-9px); } }

    .arrow { position: absolute; z-index: 5; top: 50%; display: grid; width: 54px; height: 54px; place-items: center; border: 0; border-radius: 50%; background: rgba(255,255,255,.9); color: #087f7b; box-shadow: 0 10px 26px rgba(10,60,55,.16); cursor: pointer; backdrop-filter: blur(6px); transform: translateY(-50%); transition: background .25s, color .25s, transform .25s; }
    .arrow:hover { background: #087f7b; color: #fff; transform: translateY(-50%) scale(1.08); }
    .arrow.prev { left: 24px; }
    .arrow.next { right: 24px; }

    .dots { position: relative; z-index: 5; display: flex; justify-content: center; gap: 7px; padding: 4px 20px 26px; }
    .dot { position: relative; width: 9px; height: 9px; overflow: hidden; border: 0; border-radius: 9px; background: color-mix(in srgb, var(--accent) 35%, #cfe0dd); cursor: pointer; transition: width .4s ease, background .4s ease; }
    .dot.is-active { width: 44px; }
    .dot.is-active::after { position: absolute; inset: 0; border-radius: 9px; background: var(--accent); transform-origin: left; content: ''; animation: fill var(--dur, 5s) linear forwards; }
    .stage.is-paused .dot.is-active::after { animation-play-state: paused; }
    @keyframes fill { from { transform: scaleX(0); } to { transform: scaleX(1); } }

    /* ───────── Gallery ───────── */
    .gallery-title { display: flex; align-items: center; gap: 18px; margin: 64px 0 26px; }
    .gallery-title::before, .gallery-title::after { height: 1px; flex: 1; background: linear-gradient(90deg, transparent, #bcd7d3); content: ''; }
    .gallery-title::after { background: linear-gradient(270deg, transparent, #bcd7d3); }
    .gallery-title i { width: 10px; height: 10px; border-radius: 50%; background: #11968f; box-shadow: 0 0 0 6px rgba(17,150,143,.16); }

    .gallery { display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-flow: dense; gap: 22px; }
    .tile { --accent: #1b8a8a; position: relative; aspect-ratio: 1 / 1; overflow: hidden; border: 0; border-radius: 26px; padding: 0; cursor: pointer;
      background: radial-gradient(circle at 50% 55%, color-mix(in srgb, var(--accent) 20%, #fff) 0%, color-mix(in srgb, var(--accent) 9%, #f6fbfa) 70%);
      box-shadow: 0 10px 26px rgba(19,81,76,.07); opacity: 0; transform: translateY(26px); transition: opacity .6s ease, transform .6s ease, box-shadow .35s ease; }
    .tile.is-in { opacity: 1; transform: translateY(0); }
    .tile.is-in:hover { transform: translateY(-8px); box-shadow: 0 26px 44px color-mix(in srgb, var(--accent) 30%, transparent); }
    .tile img { position: absolute; inset: 7%; width: 86%; height: 86%; object-fit: contain; mix-blend-mode: multiply; transition: transform .5s cubic-bezier(.22,.8,.24,1); }
    .tile:hover img { transform: scale(1.09) rotate(-1.5deg); }
    .tile.is-wide { grid-column: span 2; aspect-ratio: auto; }
    .tile.is-wide img { inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 75% center; mix-blend-mode: normal; }
    .tile.is-wide:hover img { transform: scale(1.05); }
    .tile::after { position: absolute; right: 14px; bottom: 14px; width: 40px; height: 40px; border-radius: 50%; background: var(--accent) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7'/%3E%3C/svg%3E") center / 18px no-repeat; opacity: 0; transform: scale(.6); transition: opacity .3s, transform .3s; content: ''; }
    .tile:hover::after, .tile:focus-visible::after { opacity: 1; transform: scale(1); }
    .tile.is-active { outline: 3px solid var(--accent); outline-offset: -3px; }
    .tile:focus-visible { outline: 3px solid #087f7b; outline-offset: 2px; }

    .catalog-note { display: flex; justify-content: center; gap: 9px; align-items: center; margin-top: 52px; color: #5e7471; font-size: 12px; }
    .catalog-note b { color: #087f7b; font-weight: 600; }

    @media (max-width: 1100px) { .gallery { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 760px) {
      .catalog-main { padding: 28px 14px 54px; }
      .catalog-intro { align-items: flex-start; flex-direction: column; margin-bottom: 16px; }
      .catalog-count { display: none; }
      .stage { border-radius: 20px; }
      .stage-track { height: 360px; }
      .slide img { max-width: 78%; }
      .slide.is-wide img { max-width: 94%; }
      .slide.is-prev { transform: translateX(-78%) scale(.55); }
      .slide.is-next { transform: translateX(78%) scale(.55); }
      .arrow { width: 40px; height: 40px; }
      .arrow.prev { left: 10px; }
      .arrow.next { right: 10px; }
      .dot.is-active { width: 28px; }
      .dots { gap: 5px; padding-bottom: 20px; }
      .gallery-title { margin: 44px 0 20px; }
      .gallery { grid-template-columns: repeat(2, 1fr); gap: 12px; }
      .tile { border-radius: 18px; }
      .tile::after { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
      .slide, .tile, .tile img, .stage { transition: none; }
      .slide img { animation: none; }
      .dot.is-active::after { animation: none; transform: none; }
    }
  </style>
  <?php require_once __DIR__ . '/includes/analytics-tracking.php'; ?>
</head>
<body class="catalog-page">
  <?php require __DIR__ . '/header.php'; ?>
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <div class="breadcrumb-content">
      <a href="index.php">Home</a>
      <span>›</span>
      <strong>Products</strong>
    </div>
  </nav>

  <main class="catalog-main">
    <div class="catalog-intro">
      <div>
        <h2>Made for everyday moments</h2>
        <p>Explore our mixer grinder collection, crafted for dependable performance in every kitchen.</p>
      </div>
      <span class="catalog-count">Our collection · <?= $total ?> models</span>
    </div>

    <section class="stage" id="stage" tabindex="0" aria-roledescription="carousel" aria-label="Mixer grinder collection">
      <div class="stage-track" aria-live="polite">
        <?php foreach ($products as $i => $p): $wide = !empty($p[3]); ?>
          <figure class="slide<?= $wide ? ' is-wide' : '' ?>" data-accent="<?= $p[2] ?>">
            <img src="assets/myimage/<?= htmlspecialchars($p[1]) ?>" alt="<?= htmlspecialchars($p[0]) ?> RAK mixer grinder"<?= $i > 2 ? ' loading="lazy"' : '' ?> draggable="false">
          </figure>
        <?php endforeach; ?>
      </div>
      <button class="arrow prev" type="button" aria-label="Previous product"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
      <button class="arrow next" type="button" aria-label="Next product"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
      <div class="dots" role="tablist" aria-label="Choose a product">
        <?php foreach ($products as $i => $p): ?>
          <button class="dot" type="button" role="tab" aria-label="Show <?= htmlspecialchars($p[0]) ?>"></button>
        <?php endforeach; ?>
      </div>
    </section>

    <div class="gallery-title" aria-hidden="true"><i></i></div>

    <div class="gallery" id="gallery">
      <?php foreach ($products as $i => $p): $wide = !empty($p[3]); ?>
        <button class="tile<?= $wide ? ' is-wide' : '' ?>" type="button" style="--accent: <?= $p[2] ?>" aria-label="View <?= htmlspecialchars($p[0]) ?>">
          <img src="assets/myimage/<?= htmlspecialchars($p[1]) ?>" alt="<?= htmlspecialchars($p[0]) ?> RAK mixer grinder" loading="lazy">
        </button>
      <?php endforeach; ?>
    </div>

    <p class="catalog-note"><b>RAK</b> &nbsp; Designed for daily use <span>•</span> Made to perform</p>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
  <script>
    (() => {
      const stage = document.getElementById('stage');
      const slides = [...stage.querySelectorAll('.slide')];
      const dots = [...stage.querySelectorAll('.dot')];
      const tiles = [...document.querySelectorAll('.tile')];
      const DURATION = 5000;
      const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
      let active = 0, timer = null;

      function show(index) {
        active = (index + slides.length) % slides.length;
        const prev = (active - 1 + slides.length) % slides.length;
        const next = (active + 1) % slides.length;
        slides.forEach((s, i) => {
          s.classList.toggle('is-current', i === active);
          s.classList.toggle('is-prev', i === prev);
          s.classList.toggle('is-next', i === next);
        });
        dots.forEach((d, i) => {
          d.classList.toggle('is-active', i === active);
          d.setAttribute('aria-selected', i === active ? 'true' : 'false');
        });
        tiles.forEach((t, i) => t.classList.toggle('is-active', i === active));
        stage.style.setProperty('--accent', slides[active].dataset.accent);
        restart();
      }

      function restart() {
        clearTimeout(timer);
        const d = dots[active];
        d.style.setProperty('--dur', DURATION + 'ms');
        d.classList.remove('is-active'); void d.offsetWidth; d.classList.add('is-active');
        if (reduced || stage.classList.contains('is-paused')) return;
        timer = setTimeout(() => show(active + 1), DURATION);
      }

      function pause() { stage.classList.add('is-paused'); clearTimeout(timer); }
      function resume() {
        stage.classList.remove('is-paused');
        clearTimeout(timer);
        if (!reduced) timer = setTimeout(() => show(active + 1), DURATION);
      }

      stage.querySelector('.arrow.prev').addEventListener('click', () => show(active - 1));
      stage.querySelector('.arrow.next').addEventListener('click', () => show(active + 1));
      dots.forEach((d, i) => d.addEventListener('click', () => show(i)));
      slides.forEach((s, i) => s.addEventListener('click', () => { if (i !== active) show(i); }));
      stage.addEventListener('mouseenter', pause);
      stage.addEventListener('mouseleave', resume);
      stage.addEventListener('focusin', pause);
      stage.addEventListener('focusout', e => { if (!stage.contains(e.relatedTarget)) resume(); });
      stage.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft') show(active - 1);
        if (e.key === 'ArrowRight') show(active + 1);
      });
      document.addEventListener('visibilitychange', () => document.hidden ? pause() : resume());

      // swipe
      let startX = null;
      stage.addEventListener('pointerdown', e => { startX = e.clientX; });
      stage.addEventListener('pointerup', e => {
        if (startX === null) return;
        const dx = e.clientX - startX; startX = null;
        if (Math.abs(dx) > 50) show(active + (dx < 0 ? 1 : -1));
      });
      stage.addEventListener('pointercancel', () => { startX = null; });

      // gallery: click → show in stage
      tiles.forEach((t, i) => t.addEventListener('click', () => {
        show(i);
        const r = stage.getBoundingClientRect();
        if (r.top < 0 || r.bottom > innerHeight) stage.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
      }));

      // gallery reveal
      if ('IntersectionObserver' in window && !reduced) {
        const io = new IntersectionObserver(entries => entries.forEach(en => {
          if (!en.isIntersecting) return;
          const t = en.target;
          t.style.transitionDelay = (tiles.indexOf(t) % 4) * 80 + 'ms';
          t.classList.add('is-in');
          setTimeout(() => { t.style.transitionDelay = ''; }, 1000);
          io.unobserve(t);
        }), { threshold: .12 });
        tiles.forEach(t => io.observe(t));
      } else tiles.forEach(t => t.classList.add('is-in'));

      show(0);
    })();
  </script>
</body>
</html>
