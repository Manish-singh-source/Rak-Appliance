<?php
$page = 'products';

// name (alt text only), image, accent colour, wide?
$mixerAccents = ['#168f88', '#43a876', '#4da9b5', '#7f9a96', '#c7804e', '#8c78b8', '#b95f70', '#6684a2'];
$products = [];
for ($i = 1; $i <= 40; $i++) {
  $number = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
  $products[] = [
    "RAK Mixer $number",
    "rak-mixer-$number.jpg",
    $mixerAccents[($i - 1) % count($mixerAccents)],
  ];
}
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
        radial-gradient(ellipse at 50% 82%, color-mix(in srgb, var(--accent) 24%, transparent) 0%, transparent 48%),
        radial-gradient(circle at 14% 16%, rgba(255,255,255,.95) 0%, transparent 35%),
        radial-gradient(circle at 88% 22%, color-mix(in srgb, var(--accent) 13%, white) 0%, transparent 38%),
        linear-gradient(135deg, #f8fcfb 0%, color-mix(in srgb, var(--accent) 9%, #f4faf9) 52%, #e6f1ef 100%);
      box-shadow: 0 30px 70px rgba(19,81,76,.14), inset 0 0 0 1px rgba(255,255,255,.7); transition: background .6s ease; scroll-margin-top: 16px; touch-action: pan-y; }
    .stage::before, .stage::after { position: absolute; border-radius: 50%; content: ''; pointer-events: none; }
    .stage::before { left: 50%; top: 56%; width: min(62vw, 640px); aspect-ratio: 1; border: 1.5px solid color-mix(in srgb, var(--accent) 40%, transparent); transform: translate(-50%, -50%); }
    .stage::after { left: 50%; top: 56%; width: min(46vw, 470px); aspect-ratio: 1; background: color-mix(in srgb, var(--accent) 22%, transparent); filter: blur(2px); transform: translate(-50%, -50%); transition: background .6s ease; }
    .stage-track { position: relative; z-index: 1; height: clamp(380px, 46vw, 590px); }
    .slide { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transform: translateX(0) scale(.7); transition: transform .7s cubic-bezier(.22,.8,.24,1), opacity .6s ease, filter .6s ease; will-change: transform; }
    .slide img { max-width: min(68%, 760px); max-height: 91%; object-fit: contain; mix-blend-mode: multiply; filter: drop-shadow(0 28px 30px rgba(20,50,48,.2)); animation: float 6s ease-in-out infinite; }
    .slide:nth-child(17) img { max-width: min(78%, 880px); max-height: 94%; }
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

    .product-showcase { margin: 76px calc(50% - 50vw) 0; padding: 76px max(20px, calc((100vw - 1320px) / 2)) 88px; background: #e8f1ef; }
    .product-showcase-heading { display: flex; align-items: center; justify-content: center; gap: 24px; margin-bottom: 34px; text-align: center; }
    .product-showcase-eyebrow { display: inline-block; margin-bottom: 10px; color: #138a81; font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; }
    .product-showcase-heading h2 { margin: 0; color: #153f3c; font-size: clamp(28px, 4vw, 44px); font-weight: 600; letter-spacing: -1.4px; }
    .product-showcase-heading p { max-width: 560px; margin: 10px 0 0; color: #647b77; font-size: 14px; line-height: 1.7; }
    .product-showcase-count { flex: 0 0 auto; padding: 11px 16px; border: 1px solid #c8dfda; border-radius: 30px; background: rgba(255,255,255,.7); color: #167c73; font-size: 12px; font-weight: 700; letter-spacing: .7px; }
    .product-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 18px; }
    .product-card { --product-accent: #138f85; position: relative; min-width: 0; overflow: hidden; padding: 14px; border: 1px solid rgba(255,255,255,.9); border-radius: 20px; background: linear-gradient(150deg, #fff 0%, #f6faf9 100%); box-shadow: 0 8px 24px rgba(25,75,70,.07); opacity: 1; transform: translateY(0); transition: opacity .55s ease, transform .55s cubic-bezier(.2,.75,.25,1), box-shadow .3s ease; }
    button.product-card { width: 100%; color: inherit; font: inherit; text-align: left; cursor: zoom-in; }
    .product-grid.is-animated .product-card { opacity: 0; transform: translateY(24px) scale(.98); }
    .product-grid.is-animated .product-card.is-visible { opacity: 1; transform: translateY(0) scale(1); }
    .product-card:hover { transform: translateY(-6px); box-shadow: 0 18px 34px rgba(25,75,70,.14); }
    .product-card::before { position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: var(--product-accent); content: ''; }
    .product-card-label { display: flex; align-items: center; justify-content: space-between; gap: 8px; color: #64807b; font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
    .product-card-label span:last-child { display: grid; width: 26px; height: 26px; place-items: center; border-radius: 50%; background: color-mix(in srgb, var(--product-accent) 12%, white); color: var(--product-accent); font-size: 11px; letter-spacing: 0; }
    .product-card-media { display: grid; min-height: 190px; margin-top: 10px; place-items: center; overflow: hidden; border-radius: 14px; background: radial-gradient(circle at 50% 48%, color-mix(in srgb, var(--product-accent) 12%, white), #f5f8f7 72%); }
    .product-card-media img { display: block; width: 100%; height: 190px; padding: 8px; object-fit: contain; mix-blend-mode: multiply; transition: transform .45s cubic-bezier(.2,.75,.25,1); }
    .product-card:hover .product-card-media img { transform: scale(1.07) rotate(-1deg); }
    .product-card-name { margin: 13px 2px 2px; color: #214b47; font-size: 13px; font-weight: 600; }
    .product-pagination { display: flex; align-items: center; justify-content: center; gap: 18px; margin-top: 30px; }
    .product-pagination button { min-width: 104px; padding: 11px 16px; border: 1px solid #c9dfdb; border-radius: 30px; background: #fff; color: #167c73; font: inherit; font-size: 13px; font-weight: 600; cursor: pointer; transition: background .2s ease, color .2s ease, transform .2s ease; }
    .product-pagination button:hover:not(:disabled) { transform: translateY(-2px); background: #138a81; color: #fff; }
    .product-pagination button:disabled { opacity: .45; cursor: not-allowed; }
    .product-pagination-status { min-width: 95px; color: #58736f; font-size: 13px; font-weight: 600; text-align: center; }
    .product-preview { position: fixed; width: min(92vw, 1080px); max-width: none; max-height: 92vh; padding: 24px; margin: auto; overflow: visible; border: 1px solid #d7e8e4; border-radius: 22px; background: #f8fbfa; box-shadow: 0 24px 90px rgba(0,0,0,.34); }
    .product-preview::backdrop { background: rgba(8,27,29,.82); backdrop-filter: blur(5px); }
    .product-preview-figure { margin: 0; }
    .product-preview img { display: block; width: 100%; height: min(72vh, 720px); object-fit: contain; }
    .product-preview figcaption { padding-top: 14px; color: #204a46; font-size: 15px; font-weight: 600; text-align: center; }
    .product-preview-close, .product-preview-nav { position: absolute; display: grid; place-items: center; border: 0; border-radius: 50%; background: #118d84; color: #fff; cursor: pointer; box-shadow: 0 5px 18px rgba(0,0,0,.2); }
    .product-preview-close { top: -14px; right: -14px; width: 42px; height: 42px; border: 2px solid white; font-size: 26px; line-height: 1; }
    .product-preview-nav { top: 50%; width: 48px; height: 48px; transform: translateY(-50%); font-size: 28px; line-height: 1; }
    .product-preview-previous { left: -24px; }
    .product-preview-next { right: -24px; }
    .product-preview-count { margin: 8px 0 0; color: #718783; font-size: 12px; text-align: center; }
    .product-preview-close:focus-visible, .product-preview-nav:focus-visible { outline: 3px solid #1aa59b; outline-offset: 4px; }

    @media (max-width: 1100px) { .gallery { grid-template-columns: repeat(3, 1fr); } .product-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    @media (max-width: 760px) {
      .catalog-main { padding: 28px 14px 54px; }
      .catalog-intro { align-items: flex-start; flex-direction: column; margin-bottom: 16px; }
      .catalog-count { display: none; }
      .stage { border-radius: 20px; }
      .stage-track { height: 360px; }
      .slide img { max-width: 84%; }
      .slide:nth-child(17) img { max-width: 90%; }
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
      .product-showcase { margin-top: 50px; padding: 48px 14px 58px; }
      .product-showcase-heading { align-items: flex-start; flex-direction: column; gap: 16px; margin-bottom: 22px; }
      .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 11px; }
      .product-card { padding: 10px; border-radius: 15px; }
      .product-card-media, .product-card-media img { min-height: 145px; height: 145px; }
      .product-card-name { font-size: 12px; }
      .product-preview { width: calc(100vw - 42px); padding: 16px; }
      .product-preview img { height: 68vh; }
      .product-preview-nav { width: 40px; height: 40px; }
      .product-preview-previous { left: -14px; }
      .product-preview-next { right: -14px; }
    }
    @media (prefers-reduced-motion: reduce) {
      .slide, .tile, .tile img, .stage { transition: none; }
      .slide img { animation: none; }
      .dot.is-active::after { animation: none; transform: none; }
      .product-card, .product-card-media img { transition: none; }
      .product-grid.is-animated .product-card { opacity: 1; transform: none; }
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
        <h2>From Concept to Production – We Build Your Vision</h2>
        <p>Discover RAK's comprehensive range of mixer grinders, engineered to meet evolving market demands. From product development to large-scale manufacturing, we deliver reliable appliance solutions for businesses worldwide..</p>
      </div>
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

    <section class="product-showcase" aria-labelledby="product-showcase-title">
      <div class="product-showcase-heading">
        <h2 id="product-showcase-title">Product Range</h2>
      </div>
      <div class="product-grid" id="product-grid">
        <?php
          $productAccents = ['#168f88', '#43a876', '#4da9b5', '#7f9a96', '#c7804e', '#8c78b8', '#b95f70', '#6684a2'];
          for ($i = 1; $i <= 45; $i++):
            $number = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $accent = $productAccents[($i - 1) % count($productAccents)];
        ?>
          <button class="product-card" type="button" aria-label="View Product <?= $number ?> larger" style="--product-accent: <?= htmlspecialchars($accent) ?>">
            <div class="product-card-label"><span>RAK PRODUCT</span><span><?= $number ?></span></div>
            <div class="product-card-media">
              <img src="assets/myimage/rak-product-<?= $number ?>.jpg" alt="RAK home appliance product <?= $number ?>" loading="lazy">
            </div>
            <h3 class="product-card-name">Product <?= $number ?></h3>
          </button>
        <?php endfor; ?>
      </div>
      <nav class="product-pagination" aria-label="Product pages">
        <button id="product-page-previous" type="button" aria-label="Previous product page">Previous</button>
        <span class="product-pagination-status" id="product-page-status" aria-live="polite"></span>
        <button id="product-page-next" type="button" aria-label="Next product page">Next</button>
      </nav>
    </section>

  </main>

  <dialog class="product-preview" aria-label="Product image preview">
    <button class="product-preview-close" type="button" aria-label="Close product preview">&times;</button>
    <button class="product-preview-nav product-preview-previous" type="button" aria-label="Previous product">&#8249;</button>
    <button class="product-preview-nav product-preview-next" type="button" aria-label="Next product">&#8250;</button>
    <figure class="product-preview-figure">
      <img src="" alt="">
      <figcaption></figcaption>
    </figure>
    <p class="product-preview-count" aria-live="polite"></p>
  </dialog>

  <?php require __DIR__ . '/footer.php'; ?>
  <script>
    (() => {
      const stage = document.getElementById('stage');
      const slides = [...stage.querySelectorAll('.slide')];
      const dots = [...stage.querySelectorAll('.dot')];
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

      show(0);
    })();

    const productGrid = document.getElementById('product-grid');
    const productCards = [...productGrid.querySelectorAll('.product-card')];
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const productPagePrevious = document.getElementById('product-page-previous');
    const productPageNext = document.getElementById('product-page-next');
    const productPageStatus = document.getElementById('product-page-status');
    let currentProductPage = 0;
    function getProductPageSize() {
      return 15;
    }
    function showProductPage(page) {
      const pageSize = getProductPageSize();
      const pageCount = Math.ceil(productCards.length / pageSize);
      currentProductPage = Math.max(0, Math.min(page, pageCount - 1));
      const firstCard = currentProductPage * pageSize;
      productCards.forEach((card, index) => {
        card.hidden = index < firstCard || index >= firstCard + pageSize;
      });
      productPageStatus.textContent = `Page ${currentProductPage + 1} of ${pageCount}`;
      productPagePrevious.disabled = currentProductPage === 0;
      productPageNext.disabled = currentProductPage === pageCount - 1;
    }
    productPagePrevious.addEventListener('click', () => showProductPage(currentProductPage - 1));
    productPageNext.addEventListener('click', () => showProductPage(currentProductPage + 1));
    window.addEventListener('resize', () => showProductPage(currentProductPage));
    showProductPage(0);
    if ('IntersectionObserver' in window && !reducedMotion) {
      productGrid.classList.add('is-animated');
      const productObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          productObserver.unobserve(entry.target);
        });
      }, { threshold: .12 });
      productCards.forEach(card => productObserver.observe(card));
    }

    const productPreview = document.querySelector('.product-preview');
    const productPreviewImage = productPreview.querySelector('img');
    const productPreviewCaption = productPreview.querySelector('figcaption');
    const productPreviewCount = productPreview.querySelector('.product-preview-count');
    let activeProduct = 0;
    function showProduct(index) {
      activeProduct = (index + productCards.length) % productCards.length;
      const card = productCards[activeProduct];
      const image = card.querySelector('img');
      productPreviewImage.src = image.src;
      productPreviewImage.alt = image.alt;
      productPreviewCaption.textContent = `Product ${String(activeProduct + 1).padStart(2, '0')}`;
      productPreviewCount.textContent = `${activeProduct + 1} / ${productCards.length}`;
    }
    productCards.forEach((card, index) => card.addEventListener('click', () => {
      showProduct(index);
      productPreview.showModal();
    }));
    productPreview.querySelector('.product-preview-close').addEventListener('click', () => productPreview.close());
    productPreview.querySelector('.product-preview-previous').addEventListener('click', () => showProduct(activeProduct - 1));
    productPreview.querySelector('.product-preview-next').addEventListener('click', () => showProduct(activeProduct + 1));
    productPreview.addEventListener('click', event => {
      if (event.target === productPreview) productPreview.close();
    });
    productPreview.addEventListener('keydown', event => {
      if (event.key === 'ArrowLeft') showProduct(activeProduct - 1);
      if (event.key === 'ArrowRight') showProduct(activeProduct + 1);
    });
  </script>
</body>
</html>
