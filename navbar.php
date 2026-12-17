<nav class="navbar">
  <a href="index.php" class="logo">
    <img src="assets/myimage/logo.png" alt="RAK">
  </a>
  <span class="logo-divider"></span>

  <button
    class="menu-toggle"
    id="menuToggle"
    type="button"
    aria-label="Toggle navigation"
    aria-controls="navLinks"
    aria-expanded="false"
    onclick="const open = this.closest('.navbar').classList.toggle('open'); this.setAttribute('aria-expanded', open);">
    <span></span><span></span><span></span>
  </button>

  <ul
    class="nav-links"
    id="navLinks"
    onclick="if (event.target.closest('a')) { this.closest('.navbar').classList.remove('open'); this.closest('.navbar').querySelector('.menu-toggle').setAttribute('aria-expanded', 'false'); }">
    <li><a href="index.php"<?= $page === 'home' ? ' class="active" aria-current="page"' : '' ?>>Home</a></li>
    <li><a href="about.php"<?= $page === 'about' ? ' class="active" aria-current="page"' : '' ?>>About</a></li>
    <li><a href="products.php"<?= $page === 'products' ? ' class="active" aria-current="page"' : '' ?>>Products</a></li>
    <li><a href="manufacturing.php"<?= $page === 'manufacturing' ? ' class="active" aria-current="page"' : '' ?>>Manufacturing</a></li>
    <li><a href="certifications.php"<?= $page === 'certifications' ? ' class="active" aria-current="page"' : '' ?>>Certifications</a></li>
    <li><a href="enquiry.php"<?= $page === 'enquiry' ? ' class="active" aria-current="page"' : '' ?>>Business Enquiry</a></li>
    <li><a href="register.php"<?= $page === 'register' ? ' class="active" aria-current="page"' : '' ?>>Vendor To Us</a></li>
  </ul>

  <div class="nav-actions">
    <span class="nav-divider"></span>
    <!-- <button class="search-btn" type="button" aria-label="Search">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    </button> -->
    <a href="contact.php" class="btn-talk">Let's Talk
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
    </a>
  </div>
</nav>
