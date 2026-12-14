<?php $page = 'products'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products | RAK Appliances</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=2">
  <style>
    body { background: #f5f8f7; }
    body > .header { position: relative; top: 0; z-index: 10; padding: 18px 20px; background: #087f7b; }
    .breadcrumb { background: #087f7b; border-bottom: 1px solid rgba(255,255,255,.12); padding: 22px 20px; }
    .breadcrumb-content { width: 100%; max-width: 1220px; min-height: 60px; margin: 0 auto; display: flex; align-items: center; justify-content: center; gap: 12px; color: rgba(255,255,255,.78); font-size: 15px; line-height: 1; text-align: center; }
    .breadcrumb-content a { color: #fff; }
    .breadcrumb-content a:hover { color: #d8f3ef; }
    .breadcrumb-content strong { color: #fff; font-weight: 600; }
    .products-hero {
      min-height: 360px;
      display: flex;
      align-items: flex-end;
      background: linear-gradient(90deg, rgba(9, 35, 39, .88), rgba(9, 35, 39, .25)), url("assets/myimage/banner1.png") center/cover no-repeat;
      padding: 150px 20px 70px;
    }
    .products-hero-inner { width: 100%; max-width: 1220px; margin: 0 auto; }
    .products-hero h1 { font-size: clamp(38px, 5vw, 64px); line-height: 1.05; }
    .products-hero p { max-width: 620px; margin-top: 16px; color: rgba(255,255,255,.88); }
    .products-page { background: #f5f8f7; color: #173136; padding: 70px 20px 90px; }
    .products-page-inner { max-width: 1220px; margin: 0 auto; }
    .products-heading { text-align: center; margin-bottom: 38px; }
    .products-heading span { color: #11968f; font-weight: 600; }
    .products-heading h2 { margin-top: 8px; font-size: 38px; }
    .product-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
    .product-page-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(20, 70, 68, .08); }
    .product-page-card img { width: 100%; height: 280px; object-fit: contain; background: #edf5f3; }
    .product-card-content { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 20px; }
    .product-card-content h3 { font-size: 18px; }
    .product-card-content a { color: #11968f; font-weight: 600; }
    @media (max-width: 900px) {
      .products-hero { min-height: 300px; padding-top: 60px; }
      .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 600px) {
      .product-grid { grid-template-columns: 1fr; }
      .products-page { padding: 50px 14px 60px; }
      .products-heading h2 { font-size: 30px; }
    }
  </style>
</head>
<body>

  <?php require __DIR__ . '/header.php'; ?>

  <main>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <div class="breadcrumb-content">
        <a href="index.php">Home</a>
        <span>›</span>
        <strong>Products</strong>
      </div>
    </nav>
    <section class="products-hero">
      <div class="products-hero-inner">
        <h1>Our Products</h1>
        <p>Explore dependable mixer grinders, motors and home appliance solutions engineered for lasting performance.</p>
      </div>
    </section>

    <section class="products-page">
      <div class="products-page-inner">
        <div class="products-heading">
          <span>RAK Appliances</span>
          <h2>Built for Everyday Performance</h2>
        </div>

        <div class="product-grid">
          <article class="product-page-card">
            <img src="assets/myimage/s1.png" alt="Mixer Grinder">
            <div class="product-card-content"><h3>Mixer Grinder</h3><a href="#">Explore &rarr;</a></div>
          </article>
          <article class="product-page-card">
            <img src="assets/myimage/2mixer.png" alt="Mixer Grinder">
            <div class="product-card-content"><h3>2 Jar Mixer Grinder</h3><a href="#">Explore &rarr;</a></div>
          </article>
          <article class="product-page-card">
            <img src="assets/myimage/3mixer.png" alt="Mixer Grinder">
            <div class="product-card-content"><h3>3 Jar Mixer Grinder</h3><a href="#">Explore &rarr;</a></div>
          </article>
          <article class="product-page-card">
            <img src="assets/myimage/motor.png" alt="Mixer Motor">
            <div class="product-card-content"><h3>Mixer Motor</h3><a href="#">Explore &rarr;</a></div>
          </article>
          <article class="product-page-card">
            <img src="assets/myimage/s4.png" alt="Mixer Grinder">
            <div class="product-card-content"><h3>Premium Mixer Grinder</h3><a href="#">Explore &rarr;</a></div>
          </article>
          <article class="product-page-card">
            <img src="assets/myimage/about1.png" alt="Motor Engineering">
            <div class="product-card-content"><h3>Motor Solutions</h3><a href="#">Explore &rarr;</a></div>
          </article>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
