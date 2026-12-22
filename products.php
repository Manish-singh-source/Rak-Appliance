<?php $page = 'products'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Explore RAK Appliances mixer grinders, designed for reliable everyday performance.">
  <title>Mixers &amp; Grinders | RAK Appliances</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .catalog-page { background: #f5f9f8; color: #143b38; }
    .catalog-page > .header { position: relative; top: 0; z-index: 10; padding: 18px 20px 18px; background: #087f7b; }
    .breadcrumb { background: #087f7b; border-bottom: 1px solid rgba(255,255,255,.12); padding: 22px 20px; }
    .breadcrumb-content { width: 100%; max-width: 1320px; min-height: 60px; margin: 0 auto; display: flex; align-items: center; justify-content: center; gap: 12px; color: rgba(255,255,255,.78); font-size: 15px; line-height: 1; text-align: center; }
    .breadcrumb-content a { color: #fff; }
    .breadcrumb-content a:hover { color: #d8f3ef; }
    .breadcrumb-content strong { color: #fff; font-weight: 600; }
    .catalog-main { width: 100%; max-width: 1200px; margin: 0 auto; padding: 38px 20px 76px; box-sizing: border-box; }
    .catalog-intro { display: flex; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 22px; }
    .catalog-intro h2 { font-size: clamp(22px, 3vw, 32px); font-weight: 500; letter-spacing: -.6px; }
    .catalog-intro p { margin-top: 8px; color: #667c79; font-size: 14px; line-height: 1.7; }
    .catalog-count { flex: 0 0 auto; padding: 10px 15px; border: 1px solid #d2e5e2; border-radius: 30px; color: #15766e; font-size: 12px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }
    .showcase { --active: 0; position: relative; overflow: hidden; padding: 20px 0 16px; border-radius: 22px; background: #d9eeeb; box-shadow: 0 20px 50px rgba(19, 81, 76, .11); }
    .showcase::before { position: absolute; inset: 0; background: radial-gradient(ellipse at 50% 42%, rgba(255,255,255,.95), rgba(255,255,255,.62) 46%, rgba(16,137,127,.08) 100%); content: ''; }
    .showcase-stage { position: relative; z-index: 1; display: flex; align-items: center; justify-content: center; height: clamp(360px, 42vw, 520px); }
    .showcase-slide { position: absolute; display: flex; align-items: center; justify-content: center; width: min(62%, 720px); height: 100%; opacity: 0; transform: translateX(22% ) scale(.78); transition: transform .55s ease, opacity .55s ease; pointer-events: none; }
    .showcase-slide img { width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 18px 16px rgba(20,50,48,.14)); }
    .showcase-slide--wide img { object-fit: cover; object-position: 72% center; }
    .showcase-slide.has-rak::after { position: absolute; z-index: 2; top: var(--rak-y, 59%); left: var(--rak-x, 50%); color: var(--rak-color, #fff); content: "rak"; font-family: var(--font); font-size: clamp(14px, 1.4vw, 21px); font-weight: 700; letter-spacing: -1.4px; line-height: 1; text-shadow: 0 1px 3px rgba(0,0,0,.72); transform: translate(-50%, -50%); pointer-events: none; }
    .showcase-slide--wide.has-rak::after { top: var(--rak-y, 56%); left: var(--rak-x, 70%); }
    .showcase-slide.is-current { z-index: 2; opacity: 1; transform: translateX(0) scale(1); }
    .showcase-slide.is-prev { opacity: .28; transform: translateX(-112%) scale(.72); }
    .showcase-slide.is-next { opacity: .28; transform: translateX(112%) scale(.72); }
    .showcase-arrow { position: absolute; z-index: 3; top: 50%; display: grid; width: 48px; height: 48px; place-items: center; border: 1px solid rgba(255,255,255,.8); border-radius: 50%; background: rgba(255,255,255,.88); color: #087f7b; box-shadow: 0 6px 18px rgba(10,60,55,.12); cursor: pointer; transform: translateY(-50%); transition: background .2s, color .2s; }
    .showcase-arrow:hover { background: #087f7b; color: #fff; }
    .showcase-arrow.prev { left: 22px; }
    .showcase-arrow.next { right: 22px; }
    .showcase-caption { position: relative; z-index: 2; display: flex; align-items: center; justify-content: center; gap: 14px; min-height: 48px; color: #16433e; }
    .showcase-caption strong { font-size: 16px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }
    .showcase-caption span { color: #65817d; font-size: 13px; }
    .catalog-thumbs { display: flex; justify-content: center; gap: 12px; overflow-x: auto; padding: 17px 20px 8px; scrollbar-width: thin; scrollbar-color: #54b6aa transparent; }
    .catalog-thumb { flex: 0 0 112px; height: 96px; overflow: hidden; border: 2px solid transparent; border-radius: 12px; background: #fff; cursor: pointer; opacity: .72; transition: opacity .2s, border-color .2s, transform .2s; }
    .catalog-thumb { position: relative; }
    .catalog-thumb.has-rak::after { position: absolute; z-index: 2; top: var(--rak-y, 59%); left: var(--rak-x, 50%); color: var(--rak-color, #fff); content: "rak"; font-family: var(--font); font-size: 9px; font-weight: 700; letter-spacing: -.7px; line-height: 1; text-shadow: 0 1px 3px rgba(0,0,0,.78); transform: translate(-50%, -50%); pointer-events: none; }
    .catalog-thumb--wide.has-rak::after { top: var(--rak-y, 56%); left: var(--rak-x, 70%); }
    .catalog-thumb:hover { transform: translateY(-2px); opacity: 1; }
    .catalog-thumb[aria-current="true"] { border-color: #087f7b; opacity: 1; box-shadow: 0 4px 12px rgba(8,127,123,.2); }
    .catalog-thumb img { width: 100%; height: 100%; object-fit: contain; }
    .catalog-thumb--wide img { object-fit: cover; object-position: 72% center; }
    .catalog-note { display: flex; justify-content: center; gap: 9px; align-items: center; margin-top: 17px; color: #5e7471; font-size: 12px; }
    .catalog-note b { color: #087f7b; font-weight: 600; }
    @media(max-width: 700px) {
      .catalog-main { padding: 28px 15px 54px; }
      .catalog-intro { align-items: flex-start; flex-direction: column; margin-bottom: 16px; }
      .catalog-count { display: none; }
      .showcase { border-radius: 15px; }
      .showcase-stage { height: 330px; }
      .showcase-slide { width: 82%; }
      .showcase-slide img[src$="mixer1.webp"] {
        width: 100%;
        height: 100%;
        max-width: 280px;
        max-height: 300px;
        margin: 0 auto;
        object-fit: contain;
        object-position: center;
      }
      .showcase-slide.is-prev { transform: translateX(-95%) scale(.7); }
      .showcase-slide.is-next { transform: translateX(95%) scale(.7); }
      .showcase-arrow { width: 38px; height: 38px; }
      .showcase-arrow.prev { left: 9px; }
      .showcase-arrow.next { right: 9px; }
      .showcase-caption { flex-direction: column; gap: 4px; padding: 4px 0 8px; }
      .catalog-thumb { flex-basis: 78px; height: 74px; }
    }
    @media(prefers-reduced-motion: reduce) { .showcase-slide, .catalog-thumb, .showcase-arrow { transition: none; } }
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
      <div><h2>Made for everyday moments</h2><p>Explore our mixer grinder collection, crafted for dependable performance in every kitchen.</p></div>
      <span class="catalog-count">Our collection · 20 models</span>
    </div>

    <section class="showcase" aria-label="Mixer grinder collection">
      <div class="showcase-stage" aria-live="polite">
        <figure class="showcase-slide is-current" data-name="Classic Mixer Grinder" data-detail="Versatile everyday performance"><img src="assets/myimage/2mixer.png" alt="White and black RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="Aqua Series" data-detail="A fresh pop of colour for your kitchen"><img src="assets/myimage/3mixer.png" alt="Aqua blue RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="Phantom Series" data-detail="Confident performance with a refined finish"><img src="assets/myimage/s1.png" alt="RAK mixer grinder product"></figure>
        <figure class="showcase-slide" data-name="Compact Series" data-detail="Thoughtful design for versatile kitchens"><img src="assets/myimage/s4.png" alt="RAK mixer grinder product"></figure>
        <figure class="showcase-slide showcase-slide--wide" data-name="Signature Series" data-detail="Everyday performance with a modern look"><img src="assets/myimage/m1.png" alt="RAK mixer grinder collection"></figure>
        <figure class="showcase-slide" data-name="Aqua Mixer Grinder" data-detail="Versatile everyday performance"><img src="assets/myimage/mixer1.webp" alt="Aqua blue RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="Green Series" data-detail="Versatile everyday performance"><img src="assets/myimage/mixer2.webp" alt="Green RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="Orange Series" data-detail="Versatile everyday performance"><img src="assets/myimage/mixer3.webp" alt="Orange RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="Green Mixer Grinder" data-detail="Versatile everyday performance"><img src="assets/myimage/mixer4.webp" alt="Green RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="Ruby Series" data-detail="Versatile everyday performance"><img src="assets/myimage/mixer5.webp" alt="Ruby red RAK mixer grinder"></figure>
        <figure class="showcase-slide" data-name="Classic White Series" data-detail="Dependable performance for everyday use"><img src="assets/myimage/mixer6.webp" alt="White RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="Violet Series" data-detail="A bold finish for your kitchen"><img src="assets/myimage/mixer7.webp" alt="Violet and white RAK mixer grinder"></figure>
        <figure class="showcase-slide" data-name="Pink Series" data-detail="Colourful design with everyday versatility"><img src="assets/myimage/mixer8.webp" alt="Pink and white RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="Violet Mixer Grinder" data-detail="Versatile everyday performance"><img src="assets/myimage/mixer9.webp" alt="White and violet RAK mixer grinder"></figure>
        <figure class="showcase-slide" data-name="Silver Series" data-detail="A sleek look for everyday preparation"><img src="assets/myimage/mixer10.webp" alt="Silver and black RAK mixer grinder with three jars"></figure>
        <figure class="showcase-slide" data-name="16. Pink Series" data-detail="Everyday performance in a vibrant finish"><img src="assets/myimage/mixer11.webp" alt="Pink and black RAK mixer grinder with three jars" loading="eager"></figure>
        <figure class="showcase-slide" data-name="17. Black and Gold Series" data-detail="Reliable performance with a bold finish"><img src="assets/myimage/mixer12.webp" alt="Black and gold RAK mixer grinder with jars" loading="eager"></figure>
        <figure class="showcase-slide" data-name="18. Croma Series" data-detail="Dependable performance for everyday use"><img src="assets/myimage/mixer13.webp" alt="Black and steel RAK mixer grinder with jars" loading="eager"></figure>
        <figure class="showcase-slide" data-name="19. Classic Black Series" data-detail="Versatile everyday performance"><img src="assets/myimage/mixer14.webp" alt="White and black RAK mixer grinder with three jars" loading="eager"></figure>
        <figure class="showcase-slide" data-name="20. Croma Style Series" data-detail="A versatile setup for everyday kitchens"><img src="assets/myimage/mixer15.webp" alt="Black and steel mixer grinder with multiple jars" loading="eager"></figure>
      </div>
      <button class="showcase-arrow prev" type="button" aria-label="Previous product"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
      <button class="showcase-arrow next" type="button" aria-label="Next product"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
      <div class="showcase-caption"><strong id="productName">Classic Mixer Grinder</strong><span id="productDetail">Versatile everyday performance</span></div>
      <div class="catalog-thumbs" role="list" aria-label="Choose a product">
        <button class="catalog-thumb" type="button" aria-label="Classic Mixer Grinder" aria-current="true"><img src="assets/myimage/2mixer.png" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Aqua Series"><img src="assets/myimage/3mixer.png" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Phantom Series"><img src="assets/myimage/s1.png" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Compact Series"><img src="assets/myimage/s4.png" alt=""></button>
        <button class="catalog-thumb catalog-thumb--wide" type="button" aria-label="Signature Series"><img src="assets/myimage/m1.png" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Aqua Mixer Grinder"><img src="assets/myimage/mixer1.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Green Series"><img src="assets/myimage/mixer2.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Orange Series"><img src="assets/myimage/mixer3.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Green Mixer Grinder"><img src="assets/myimage/mixer4.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Ruby Series"><img src="assets/myimage/mixer5.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Classic White Series"><img src="assets/myimage/mixer6.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Violet Series"><img src="assets/myimage/mixer7.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Pink Series"><img src="assets/myimage/mixer8.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Violet Mixer Grinder"><img src="assets/myimage/mixer9.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="Silver Series"><img src="assets/myimage/mixer10.webp" alt=""></button>
        <button class="catalog-thumb" type="button" aria-label="16. Pink Series"><img src="assets/myimage/mixer11.webp" alt="" loading="eager"></button>
        <button class="catalog-thumb" type="button" aria-label="17. Black and Gold Series"><img src="assets/myimage/mixer12.webp" alt="" loading="eager"></button>
        <button class="catalog-thumb" type="button" aria-label="18. Croma Series"><img src="assets/myimage/mixer13.webp" alt="" loading="eager"></button>
        <button class="catalog-thumb" type="button" aria-label="19. Classic Black Series"><img src="assets/myimage/mixer14.webp" alt="" loading="eager"></button>
        <button class="catalog-thumb" type="button" aria-label="20. Croma Style Series"><img src="assets/myimage/mixer15.webp" alt="" loading="eager"></button>
      </div>
    </section>
    <p class="catalog-note"><b>RAK</b> &nbsp; Designed for daily use <span>•</span> Made to perform</p>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
  <script>
    (() => {
      const slides = [...document.querySelectorAll('.showcase-slide')];
      const thumbs = [...document.querySelectorAll('.catalog-thumb')];
      const boundsCache = new Map();
      let active = 0;
      function getImageBounds(img) {
        if (boundsCache.has(img.currentSrc || img.src)) return boundsCache.get(img.currentSrc || img.src);
        const canvas = document.createElement('canvas');
        canvas.width = img.naturalWidth;
        canvas.height = img.naturalHeight;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(img, 0, 0);
        const pixels = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        let left = canvas.width, top = canvas.height, right = 0, bottom = 0;
        for (let y = 0; y < canvas.height; y += 2) {
          for (let x = 0; x < canvas.width; x += 2) {
            const p = (y * canvas.width + x) * 4;
            if (Math.min(pixels[p], pixels[p + 1], pixels[p + 2]) < 238) {
              if (x < left) left = x;
              if (x > right) right = x;
              if (y < top) top = y;
              if (y > bottom) bottom = y;
            }
          }
        }
        const bounds = { left, top, right: right + 1, bottom: bottom + 1 };
        boundsCache.set(img.currentSrc || img.src, bounds);
        return bounds;
      }
      function normalizeImageGroup(containers, referenceImage) {
        if (!referenceImage.complete || !referenceImage.naturalWidth) return;
        const referenceContainer = referenceImage.parentElement;
        const referenceBounds = getImageBounds(referenceImage);
        const referenceFit = Math.min(referenceImage.clientWidth / referenceImage.naturalWidth, referenceImage.clientHeight / referenceImage.naturalHeight);
        const targetHeight = (referenceBounds.bottom - referenceBounds.top) * referenceFit;

        containers.forEach(container => {
          const img = container.querySelector('img');
          if (!img || img === referenceImage || !img.complete || !img.naturalWidth || container.classList.contains('showcase-slide--wide') || container.classList.contains('catalog-thumb--wide')) return;
          const bounds = getImageBounds(img);
          const fit = Math.min(img.clientWidth / img.naturalWidth, img.clientHeight / img.naturalHeight);
          const contentWidth = (bounds.right - bounds.left) * fit;
          const contentHeight = (bounds.bottom - bounds.top) * fit;
          const frame = container.getBoundingClientRect();
          const maxScale = Math.min(frame.width * .94 / contentWidth, frame.height * .94 / contentHeight);
          const scale = Math.min(targetHeight / contentHeight, maxScale);
          const centerX = ((bounds.left + bounds.right) / 2 - img.naturalWidth / 2) * fit;
          const centerY = ((bounds.top + bounds.bottom) / 2 - img.naturalHeight / 2) * fit;
          img.style.transformOrigin = 'center';
          img.style.transform = `translate(${-centerX * scale}px, ${-centerY * scale}px) scale(${scale})`;
        });
      }
      function normalizeProducts() {
        const mainReference = document.querySelector('.showcase-slide img[src$="3mixer.png"]');
        const thumbReference = document.querySelector('.catalog-thumb img[src$="3mixer.png"]');
        if (mainReference) normalizeImageGroup(slides, mainReference);
        if (thumbReference) normalizeImageGroup(thumbs, thumbReference);
      }
      function show(index) {
        active = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
          slide.classList.toggle('is-current', i === active);
          slide.classList.toggle('is-prev', i === (active - 1 + slides.length) % slides.length);
          slide.classList.toggle('is-next', i === (active + 1) % slides.length);
        });
        thumbs.forEach((thumb, i) => {
          if (i === active) thumb.setAttribute('aria-current', 'true');
          else thumb.removeAttribute('aria-current');
        });
        document.getElementById('productName').textContent = slides[active].dataset.name;
        document.getElementById('productDetail').textContent = slides[active].dataset.detail;
        thumbs[active].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
      }
      document.querySelector('.showcase-arrow.prev').addEventListener('click', () => show(active - 1));
      document.querySelector('.showcase-arrow.next').addEventListener('click', () => show(active + 1));
      thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => show(i)));
      const showcase = document.querySelector('.showcase');
      let autoAdvanceTimer = null;
      function startAutoAdvance() {
        if (autoAdvanceTimer) return;
        autoAdvanceTimer = window.setInterval(() => show(active + 1), 4000);
      }
      function stopAutoAdvance() {
        window.clearInterval(autoAdvanceTimer);
        autoAdvanceTimer = null;
      }
      showcase.addEventListener('mouseenter', stopAutoAdvance);
      showcase.addEventListener('mouseleave', startAutoAdvance);
      showcase.addEventListener('focusin', stopAutoAdvance);
      showcase.addEventListener('focusout', event => {
        if (!showcase.contains(event.relatedTarget)) startAutoAdvance();
      });
      document.addEventListener('visibilitychange', () => {
        if (document.hidden) stopAutoAdvance();
        else if (!showcase.matches(':hover') && !showcase.contains(document.activeElement)) startAutoAdvance();
      });
      document.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft') show(active - 1);
        if (e.key === 'ArrowRight') show(active + 1);
      });
      Promise.all([...document.querySelectorAll('.showcase-slide img, .catalog-thumb img')].map(img => img.decode().catch(() => {}))).then(normalizeProducts);
      window.addEventListener('resize', normalizeProducts);
      show(0);
      startAutoAdvance();
    })();
  </script>
</body>
</html>
