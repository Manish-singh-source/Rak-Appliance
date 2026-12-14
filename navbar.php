<?php if ($page === 'manufacturing'): ?>
<nav class="navbar">

                <a href="index.php" class="logo">
                    <img src="./assets/myimage/logo.png"
                        alt="RAK Appliances">
                </a>

                <ul class="nav-links" id="navLinks">

                    <li>
                        <a href="index.php">Home</a>
                    </li>

                    <li>
                        <a href="about.php"
                           class="<?php echo $page === 'about' ? 'active' : ''; ?>"
                           aria-current="<?php echo $page === 'about' ? 'page' : 'false'; ?>">
                            About
                        </a>
                    </li>

                    <li>
                        <a href="products.php">Products</a>
                    </li>

                    <li>
                        <a href="manufacturing.php"
                           class="active"
                           aria-current="page">
                            Manufacturing
                        </a>
                    </li>

                    <li>
                        <a href="partners.html">Partners</a>
                    </li>

                    <li>
                        <a href="contact.html">Contact</a>
                    </li>
                    <li>
                        <a href="register.php"
                           class="<?php echo $page === 'register' ? 'active' : ''; ?>"
                           aria-current="<?php echo $page === 'register' ? 'page' : 'false'; ?>">
                            Register
                        </a>
                    </li>

                </ul>

                <a href="contact.html" class="nav-btn">
                    Let's Talk ↗
                </a>

                <button class="menu-toggle"
                        id="menuToggle"
                        aria-label="Toggle navigation"
                        aria-controls="navLinks"
                        aria-expanded="false">
                    ☰
                </button>

            </nav>
<?php else: ?>
<nav class="navbar">
        <a href="index.php" class="logo">
          <img src="assets/myimage/logo.png" alt="RAK">
        </a>
        <span class="logo-divider"></span>

        <button class="menu-toggle" aria-label="Open menu" onclick="document.querySelector('.navbar').classList.toggle('open')">
          <span></span><span></span><span></span>
        </button>

        <ul class="nav-links">
          <li><a href="index.php" class="<?php echo $page === 'home' ? 'active' : ''; ?>">Home</a></li>
          <li><a href="about.php" class="<?php echo $page === 'about' ? 'active' : ''; ?>">About</a></li>
          <li class="has-dropdown">
            <a href="products.php" class="<?php echo $page === 'products' ? 'active' : ''; ?>">Products
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </a>
            <ul class="dropdown">
              <li><a href="#">Mixer Grinders</a></li>
              <li><a href="#">Juicers</a></li>
              <li><a href="#">Kitchen Appliances</a></li>
            </ul>
          </li>
          <li><a href="manufacturing.php" class="<?php echo $page === 'manufacturing' ? 'active' : ''; ?>">Manufacturing</a></li>
          <li><a href="#">Partners</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="register.php" class="<?php echo $page === 'register' ? 'active' : ''; ?>">Register</a></li>
        </ul>

        <div class="nav-actions">
          <span class="nav-divider"></span>
          <button class="search-btn" aria-label="Search">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </button>
          <a href="#" class="btn-talk">Let's Talk
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
          </a>
        </div>
      </nav>
<?php endif; ?>
