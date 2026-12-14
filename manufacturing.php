<?php $page = 'manufacturing'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Explore RAK Appliances motor manufacturing,
          precision engineering and quality testing.">

    <title>Manufacturing & Testing | RAK Appliances</title>

    <link rel="stylesheet" href="assets/css/style.css?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        /* ===================================
           GLOBAL CSS
        =================================== */

        :root {
            --primary: #108587;
            --primary-light: #63A596;
            --dark: #10282D;
            --light: #EDF7F5;
            --white: #FFFFFF;
            --text: #536568;
            --border: #E0ECEA;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background: #ffffff;
            color: var(--dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        button {
            font-family: inherit;
            cursor: pointer;
        }

        .container {
            width: 90%;
            max-width: 1320px;
            margin: auto;
        }

        section[id] {
            scroll-margin-top: 120px;
        }


        /* ===================================
           HEADER
        =================================== */

        .header {
            position: absolute;
            top: 20px;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar {
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--primary);
            padding: 15px 30px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 12px;
            gap: 25px;
        }

        .logo {
            display: flex;
            align-items: center;
            color: #ffffff;
        }

        .logo img {
            width: 80px;
            height: auto;
            object-fit: contain;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            position: relative;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            padding: 8px 0;
        }

        .nav-links a::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: white;
            border-radius: 10px;
            transition: 0.3s;
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }

        .nav-btn {
            padding: 14px 23px;
            background: white;
            color: var(--dark);
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            transition: 0.3s;
        }

        .nav-btn:hover {
            background: var(--light);
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            background: transparent;
            border: 0;
            font-size: 30px;
            color: white;
        }


        /* ===================================
           HERO SECTION
        =================================== */

        .manufacturing-hero {
            position: relative;
            min-height: 700px;
            display: flex;
            align-items: center;
            padding: 160px 0 80px;
            overflow: hidden;
            background:
                linear-gradient(
                    120deg,
                    rgba(9, 30, 36, .95) 0%,
                    rgba(18, 56, 61, .82) 52%,
                    rgba(34, 101, 104, .35) 100%
                ),
                url("assets/myimage/Futuristic Precision Engineering Banner (1).png")
                center center / cover no-repeat;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0;
            align-items: center;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #3C9294;
            border-radius: 50px;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #D5F4F0;
            margin-bottom: 25px;
        }

        .hero-content h1 {
            font-size: clamp(42px, 5vw, 76px);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -2px;
            margin-bottom: 25px;
        }

        .hero-content h1 span {
            color: #83D3CA;
        }

        .hero-line {
            width: 85px;
            height: 4px;
            background: #28A9A5;
            border-radius: 20px;
            margin-bottom: 25px;
        }

        .hero-content p {
            max-width: 560px;
            font-size: 17px;
            line-height: 1.9;
            color: #D9E7E8;
            margin-bottom: 30px;
        }

        .hero-features {
            display: inline-flex;
            flex-direction: column;
            gap: 15px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 12px;
            padding: 20px;
            background: rgba(255,255,255,.04);
            margin-bottom: 30px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .check-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            border: 1px solid #63A596;
            border-radius: 50%;
            color: #A5E9DF;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .primary-btn,
        .outline-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            padding: 17px 30px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
        }

        .primary-btn {
            background: var(--primary);
            color: white;
        }

        .outline-btn {
            border: 1px solid #63A596;
            color: white;
        }

        .primary-btn:hover,
        .outline-btn:hover {
            background: #149D9B;
            transform: translateY(-4px);
        }

        .hero-image {
            display: none;
        }

        .hero-image img {
            width: 100%;
            max-width: 650px;
            height: auto;
            object-fit: contain;
            object-position: center;
            border-radius: 22px;
        }


        /* ===================================
           BREADCRUMB
        =================================== */

        .breadcrumb {
            background: #F2F8F7;
            border-bottom: 1px solid var(--border);
            padding: 20px 0;
        }

        .breadcrumb-content {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: var(--text);
        }

        .breadcrumb-content a:hover {
            color: var(--primary);
        }

        .breadcrumb-content strong {
            color: var(--primary);
        }


        /* ===================================
           COMMON SECTION HEADING
        =================================== */

        .section-heading {
            text-align: center;
            max-width: 850px;
            margin: 0 auto 45px;
        }

        .section-label {
            display: inline-block;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-size: clamp(30px, 3.5vw, 46px);
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--dark);
            margin-bottom: 20px;
        }

        .section-heading h2 span {
            color: var(--primary);
        }

        .section-heading p {
            max-width: 750px;
            margin: auto;
            font-size: 16px;
            line-height: 1.8;
            color: var(--text);
        }


        /* ===================================
           MOTOR PRODUCTS SECTION
        =================================== */

        .motor-section {
            padding: 90px 0;
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 45px;
        }

        .filter-btn {
            border: 1px solid #D6E5E2;
            background: white;
            color: var(--dark);
            font-size: 14px;
            font-weight: 600;
            border-radius: 50px;
            padding: 12px 24px;
            transition: 0.3s;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .motor-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 28px;
        }

        .motor-card {
            min-width: 0;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: white;
            transition: 0.4s ease;
        }

        .motor-card:hover {
            transform: translateY(-8px);
            border-color: #85C2BB;
            box-shadow: 0 20px 45px rgba(16,133,135,.13);
        }

        .motor-card.hide {
            display: none;
        }

        .motor-image {
            position: relative;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F6F9F8;
            padding: 35px;
            overflow: hidden;
        }

        .motor-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            transition: 0.5s ease;
        }

        .motor-card:hover .motor-image img {
            transform: scale(1.08);
        }

        .motor-badge {
            position: absolute;
            top: 17px;
            left: 17px;
            background: white;
            color: var(--primary);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 7px 13px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            z-index: 2;
        }

        .motor-content {
            padding: 25px;
            border-top: 1px solid var(--border);
            flex: 1;
        }

        .motor-category {
            display: block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .motor-content h3 {
            font-size: 21px;
            line-height: 1.4;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .motor-content p {
            font-size: 14px;
            line-height: 1.7;
            color: var(--text);
        }

        .motor-bottom {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .motor-bottom span {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
        }

        .motor-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            border: 1px solid var(--border);
            color: var(--primary);
            font-size: 20px;
            transition: 0.3s;
        }

        .motor-card:hover .motor-arrow {
            background: var(--primary);
            color: white;
        }


        /* ===================================
           MANUFACTURING EXCELLENCE
        =================================== */

        .manufacturing-excellence {
            padding: 90px 0;
            background: #F0F7F5;
        }

        .excellence-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
        }

        .excellence-image {
            position: relative;
        }

        .excellence-image img {
            width: 100%;
            height: 460px;
            object-fit: cover;
            object-position: center;
            border-radius: 20px;
        }

        .excellence-content h2 {
            font-size: clamp(30px, 3.5vw, 44px);
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 22px;
            letter-spacing: -1px;
        }

        .excellence-content h2 span {
            color: var(--primary);
        }

        .excellence-content p {
            color: var(--text);
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .excellence-list {
            display: grid;
            gap: 15px;
        }

        .excellence-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 16px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
        }

        .excellence-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            color: var(--primary);
            background: var(--light);
            border-radius: 50%;
        }


        /* ===================================
           QUALITY AND TESTING
        =================================== */

        .quality-section {
            padding: 90px 0;
            background: white;
        }

        .quality-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 28px;
        }

        .quality-card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: white;
            padding: 35px;
            transition: 0.4s;
        }

        .quality-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(16,133,135,.12);
            border-color: #85C2BB;
        }

        .quality-number {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 65px;
            font-weight: 800;
            color: #EDF5F3;
            line-height: 1;
        }

        .quality-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            background: var(--light);
            color: var(--primary);
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .quality-icon svg {
            width: 32px;
            height: 32px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .quality-card h3 {
            position: relative;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .quality-card p {
            position: relative;
            font-size: 14px;
            line-height: 1.9;
            color: var(--text);
        }


        /* ===================================
           CONTACT CTA
        =================================== */

        .contact-cta {
            padding: 75px 0;
            background: linear-gradient(
                120deg,
                #075B60,
                #108587
            );
            color: white;
        }

        .cta-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .cta-content {
            max-width: 780px;
        }

        .cta-content h2 {
            font-size: clamp(28px,3.2vw,43px);
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .cta-content p {
            font-size: 15px;
            line-height: 1.8;
            color: #D5ECEA;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            flex-shrink: 0;
            background: white;
            color: var(--primary);
            padding: 18px 35px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 14px;
            transition: 0.3s;
        }

        .cta-button:hover {
            background: #E2F4F0;
            transform: translateY(-4px);
        }


        /* ===================================
           FOOTER
        =================================== */

        .footer {
            padding: 65px 0 20px;
            background: #0B2026;
            color: white;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 50px;
            padding-bottom: 40px;
        }

        .footer-logo {
            width: 100px;
            margin-bottom: 25px;
        }

        .footer-about p {
            max-width: 380px;
            color: #B5C6C8;
            font-size: 14px;
            line-height: 1.9;
        }

        .footer-column h3 {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column li {
            margin-bottom: 15px;
        }

        .footer-column a {
            color: #B5C6C8;
            font-size: 14px;
            transition: 0.3s;
        }

        .footer-column a:hover {
            color: #83D3CA;
        }

        .footer-bottom {
            text-align: center;
            border-top: 1px solid rgba(255,255,255,.15);
            padding-top: 22px;
            font-size: 13px;
            color: #A7BCBF;
        }


        /* ===================================
           BACK TO TOP
        =================================== */

        .back-to-top {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 45px;
            height: 45px;
            border: 0;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            font-size: 22px;
            box-shadow: 0 5px 20px rgba(0,0,0,.15);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }


        /* ===================================
           ANIMATION
        =================================== */

        .reveal {
            transition: opacity 0.7s ease,
                        transform 0.7s ease;
        }

        .js-ready .reveal:not(.show) {
            opacity: 0;
            transform: translateY(30px);
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }


        /* ===================================
           TABLET RESPONSIVE
        =================================== */

        @media (max-width: 1100px) {

            .nav-links {
                gap: 18px;
            }

            .nav-links a {
                font-size: 13px;
            }

            .navbar {
                padding: 15px 22px;
            }

            .hero-grid {
                gap: 30px;
            }

            .motor-image {
                height: 260px;
                padding: 25px;
            }

        }

        @media (max-width: 991px) {

            .menu-toggle {
                display: block;
            }

            .navbar {
                position: relative;
                flex-wrap: wrap;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: calc(100% + 12px);
                left: 0;
                width: 100%;
                padding: 25px;
                background: var(--primary);
                border-radius: 12px;
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-links.open {
                display: flex;
            }

            .nav-links a {
                font-size: 15px;
            }

            .nav-btn {
                margin-left: auto;
            }

            .motor-grid,
            .quality-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .excellence-grid {
                gap: 30px;
            }

            .excellence-image img {
                height: 400px;
            }

            .manufacturing-hero {
                min-height: auto;
                padding: 150px 0 65px;
            }

            .footer-grid {
                gap: 25px;
            }

        }


        /* ===================================
           MOBILE RESPONSIVE
        =================================== */

        @media (max-width: 600px) {

            .container {
                width: 92%;
            }

            .header {
                top: 12px;
            }

            .navbar {
                padding: 12px 15px;
                gap: 15px;
            }

            .logo img {
                width: 65px;
            }

            .nav-btn {
                padding: 10px 15px;
                font-size: 12px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .manufacturing-hero {
                padding: 125px 0 50px;
            }

            .hero-content {
                text-align: center;
            }

            .hero-label {
                font-size: 10px;
                padding: 10px 15px;
                letter-spacing: 1.5px;
            }

            .hero-content h1 {
                font-size: 42px;
                letter-spacing: -1px;
            }

            .hero-content p {
                font-size: 14px;
            }

            .hero-line {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-features {
                text-align: left;
            }

            .hero-buttons {
                justify-content: center;
            }

            .primary-btn,
            .outline-btn {
                padding: 15px 22px;
                font-size: 13px;
            }

            .hero-image img {
                max-width: 400px;
            }

            .motor-section,
            .quality-section,
            .manufacturing-excellence {
                padding: 55px 0;
            }

            .section-heading {
                margin-bottom: 30px;
            }

            .section-heading h2 {
                font-size: 30px;
            }

            .section-heading p {
                font-size: 14px;
            }

            .filter-buttons {
                gap: 8px;
                margin-bottom: 25px;
            }

            .filter-btn {
                font-size: 12px;
                padding: 10px 15px;
            }

            .motor-grid,
            .quality-grid,
            .excellence-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .motor-image {
                height: 260px;
                padding: 30px;
            }

            .motor-content {
                padding: 22px;
            }

            .motor-content h3 {
                font-size: 20px;
            }

            .excellence-image img {
                height: 300px;
            }

            .quality-card {
                padding: 28px;
            }

            .cta-wrapper {
                flex-direction: column;
                text-align: center;
            }

            .contact-cta {
                padding: 50px 0;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer {
                padding-top: 45px;
            }

        }

        @media (prefers-reduced-motion: reduce) {

            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }

            .js-ready .reveal:not(.show) {
                opacity: 1;
                transform: none;
            }

        }

    </style>

</head>

<body>


    <!-- ===================================
         HEADER
    =================================== -->

    <?php require __DIR__ . '/header.php'; ?>


    <main>


        <!-- ===================================
             SECTION 01: HERO
        =================================== -->

        <section class="manufacturing-hero">

            <div class="container hero-grid">

                <div class="hero-content">

                    <div class="hero-label">
                        ⚙ PRECISION ENGINEERING
                    </div>

                    <h1>
                        Manufacturing<br>
                        <span>& Testing</span>
                    </h1>

                    <div class="hero-line"></div>

                    <p>
                        Engineered for performance, built for
                        reliability. Discover our range of motors
                        designed for modern home appliance
                        applications.
                    </p>

                    <div class="hero-features">

                        <div class="feature">
                            <span class="check-icon">✓</span>
                            Precision Engineering
                        </div>

                        <div class="feature">
                            <span class="check-icon">✓</span>
                            Quality-Focused Manufacturing
                        </div>

                        <div class="feature">
                            <span class="check-icon">✓</span>
                            Reliable Motor Solutions
                        </div>

                    </div>

                    <div class="hero-buttons">

                        <a href="#motor-range"
                           class="primary-btn">
                            Explore Our Motors ↗
                        </a>

                        <a href="contact.html"
                           class="outline-btn">
                            Contact Us ↗
                        </a>

                    </div>

                </div>

                <div class="hero-image">

                    <img src="assets/myimage/Futuristic Precision Engineering Banner (1).png"
                         alt="RAK Appliances Motor"
                         fetchpriority="high">

                </div>

            </div>

        </section>


        <!-- BREADCRUMB -->

        <div class="breadcrumb">

            <div class="container breadcrumb-content">

                <a href="index.php">Home</a>

                <span>›</span>

                <strong>Manufacturing & Testing</strong>

            </div>

        </div>


        <!-- ===================================
             SECTION 02: MOTOR RANGE
        =================================== -->

        <section class="motor-section" id="motor-range">

            <div class="container">

                <div class="section-heading reveal">

                    <span class="section-label">
                        OUR MOTOR RANGE
                    </span>

                    <h2>
                        Powering Performance
                        <span>with Precision</span>
                    </h2>

                    <p>
                        Explore our range of motors manufactured
                        for home appliance applications, combining
                        engineering expertise and functional design.
                    </p>

                </div>


                <!-- FILTER BUTTONS -->

                <div class="filter-buttons">

                    <button type="button"
                            class="filter-btn active"
                            data-filter="all"
                            aria-pressed="true">
                        All Motors
                    </button>

                    <button type="button"
                            class="filter-btn"
                            data-filter="copper"
                            aria-pressed="false">
                        Copper Motors
                    </button>

                    <button type="button"
                            class="filter-btn"
                            data-filter="hybrid"
                            aria-pressed="false">
                        Hybrid Motors
                    </button>

                    <button type="button"
                            class="filter-btn"
                            data-filter="bullet"
                            aria-pressed="false">
                        Bullet Motors
                    </button>

                    <button type="button"
                            class="filter-btn"
                            data-filter="hanging"
                            aria-pressed="false">
                        Hanging Motors
                    </button>

                </div>


                <div class="motor-grid">


                    <!-- MOTOR 01 -->

                    <article class="motor-card reveal"
                             data-category="copper">

                        <div class="motor-image">

                            <span class="motor-badge">
                                750W
                            </span>

                            <img src="./assets/myimage/manu1.webp"
                                 alt="750W Copper Motor"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Copper Motor
                            </span>

                            <h3>750W Copper Motor</h3>

                            <p>
                                Copper motor solution for
                                home appliance applications.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about 750W Copper Motor">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- MOTOR 02 -->

                    <article class="motor-card reveal"
                             data-category="hybrid bullet">

                        <div class="motor-image">

                            <span class="motor-badge">
                                HYBRID
                            </span>

                            <img src="./assets/myimage/manu2.webp"
                                 alt="Bullet Hybrid Motor"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Hybrid Motor
                            </span>

                            <h3>Bullet Hybrid Motor</h3>

                            <p>
                                A bullet-style hybrid motor
                                for appliance requirements.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about Bullet Hybrid Motor">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- MOTOR 03 -->

                    <article class="motor-card reveal"
                             data-category="hybrid hanging">

                        <div class="motor-image">

                            <span class="motor-badge">
                                500W
                            </span>

                            <img src="./assets/myimage/manu3.webp"
                                 alt="Eco Hanging Motor 500W Hybrid"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Hanging Motor
                            </span>

                            <h3>
                                Eco Hanging Motor 500W Hybrid
                            </h3>

                            <p>
                                A 500W hybrid motor featuring
                                a hanging motor configuration.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about Eco Hanging Motor">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- MOTOR 04 -->

                    <article class="motor-card reveal"
                             data-category="hybrid hanging">

                        <div class="motor-image">

                            <span class="motor-badge">
                                500W
                            </span>

                            <img src="./assets/myimage/manu4.webp"
                                 alt="Hanging Motor 500W Hybrid"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Hybrid Motor
                            </span>

                            <h3>
                                Hanging Motor 500W Hybrid
                            </h3>

                            <p>
                                Hybrid motor configuration
                                for home appliance applications.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about Hanging Motor">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- MOTOR 05 -->

                    <article class="motor-card reveal"
                             data-category="hybrid">

                        <div class="motor-image">

                            <span class="motor-badge">
                                750W
                            </span>

                            <img src="./assets/myimage/manu5.webp"
                                 alt="750W Hybrid Motor"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Hybrid Motor
                            </span>

                            <h3>750W Hybrid Motor</h3>

                            <p>
                                A 750W hybrid motor designed
                                for appliance applications.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about 750W Hybrid Motor">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- MOTOR 06 -->

                    <article class="motor-card reveal"
                             data-category="bullet">

                        <div class="motor-image">

                            <span class="motor-badge">
                                WITH FAN
                            </span>

                            <img src="./assets/myimage/manu6.webp"
                                 alt="Bullet Motor with Fan"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Bullet Motor
                            </span>

                            <h3>Bullet Motor with Fan</h3>

                            <p>
                                Bullet motor configuration
                                featuring an integrated fan.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about Bullet Motor with Fan">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- MOTOR 07 -->

                    <article class="motor-card reveal"
                             data-category="copper">

                        <div class="motor-image">

                            <span class="motor-badge">
                                1000W
                            </span>

                            <img src="./assets/myimage/manu7.webp"
                                 alt="1000W Copper Motor"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Copper Motor
                            </span>

                            <h3>1000W Copper Motor</h3>

                            <p>
                                A 1000W copper motor for
                                appliance power requirements.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about 1000W Copper Motor">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- MOTOR 08 -->

                    <article class="motor-card reveal"
                             data-category="copper bullet">

                        <div class="motor-image">

                            <span class="motor-badge">
                                COPPER
                            </span>

                            <img src="./assets/myimage/manu8.webp"
                                 alt="Bullet Motor Copper"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Bullet Motor
                            </span>

                            <h3>Bullet Motor Copper</h3>

                            <p>
                                Copper motor with a compact
                                bullet-style configuration.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about Bullet Motor Copper">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                    <!-- MOTOR 09 -->

                    <article class="motor-card reveal"
                             data-category="copper">

                        <div class="motor-image">

                            <span class="motor-badge">
                                800W
                            </span>

                            <img src="./assets/myimage/manu9.webp"
                                 alt="800W Copper Motor"
                                 loading="lazy">

                        </div>

                        <div class="motor-content">

                            <span class="motor-category">
                                Copper Motor
                            </span>

                            <h3>800W Copper Motor</h3>

                            <p>
                                An 800W copper motor for
                                modern appliance applications.
                            </p>

                            <div class="motor-bottom">

                                <span>Appliance Motor</span>

                                <a href="contact.html"
                                   class="motor-arrow"
                                   aria-label="Enquire about 800W Copper Motor">
                                    ↗
                                </a>

                            </div>

                        </div>

                    </article>


                </div>

            </div>

        </section>


        <!-- ===================================
             SECTION 03: MANUFACTURING EXCELLENCE
        =================================== -->



            <div class="container excellence-grid">

                <div class="excellence-image reveal">

                    <img src="./assets/myimage/excellenceimg.webp"
                         alt="Motor manufacturing facility"
                         loading="lazy">

                </div>

                <div class="excellence-content reveal">

                    <span class="section-label">
                        ENGINEERED FOR EXCELLENCE
                    </span>

                    <h2>
                        Manufacturing Excellence
                        <span>at Every Stage.</span>
                    </h2>

                    <p>
                        At RAK Appliances, our manufacturing
                        approach focuses on precision engineering,
                        component quality and dependable motor
                        solutions for modern home appliances.
                    </p>

                    <div class="excellence-list">

                        <div class="excellence-item">
                            <span class="excellence-icon">✓</span>
                            Precision Motor Engineering
                        </div>

                        <div class="excellence-item">
                            <span class="excellence-icon">✓</span>
                            Quality-Focused Manufacturing
                        </div>

                        <div class="excellence-item">
                            <span class="excellence-icon">✓</span>
                            Copper & Hybrid Motor Solutions
                        </div>

                        <div class="excellence-item">
                            <span class="excellence-icon">✓</span>
                            Product Reliability & Performance
                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ===================================
             SECTION 04: QUALITY & TESTING
        =================================== -->

        <section class="quality-section">

            <div class="container">

                <div class="section-heading reveal">

                    <span class="section-label">
                        OUR QUALITY COMMITMENT
                    </span>

                    <h2>
                        Quality & <span>Testing</span>
                    </h2>

                    <p>
                        Our approach combines engineering expertise
                        with a commitment to product quality,
                        functionality and dependable performance.
                    </p>

                </div>

                <div class="quality-grid">


                    <!-- QUALITY CARD 01 -->

                    <div class="quality-card reveal">

                        <span class="quality-number">01</span>

                        <div class="quality-icon">

                            <svg viewBox="0 0 24 24"
                                 aria-hidden="true">

                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"></path>

                                <path d="m9 12 2 2 4-4"></path>

                            </svg>

                        </div>

                        <h3>Quality Inspection</h3>

                        <p>
                            A focus on component quality,
                            workmanship and product reliability
                            throughout manufacturing.
                        </p>

                    </div>


                    <!-- QUALITY CARD 02 -->

                    <div class="quality-card reveal">

                        <span class="quality-number">02</span>

                        <div class="quality-icon">

                            <svg viewBox="0 0 24 24"
                                 aria-hidden="true">

                                <path d="M3 19a10 10 0 1 1 18 0"></path>

                                <path d="m12 14 4-4"></path>

                                <circle cx="12" cy="14" r="2"></circle>

                            </svg>

                        </div>

                        <h3>Performance Testing</h3>

                        <p>
                            A commitment to motor performance,
                            functionality and consistent operation
                            for appliance requirements.
                        </p>

                    </div>


                    <!-- QUALITY CARD 03 -->

                    <div class="quality-card reveal">

                        <span class="quality-number">03</span>

                        <div class="quality-icon">

                            <svg viewBox="0 0 24 24"
                                 aria-hidden="true">

                                <circle cx="12" cy="12" r="3"></circle>

                                <circle cx="12" cy="12" r="8"></circle>

                                <path d="M12 1v3M12 20v3M1 12h3M20 12h3"></path>

                                <path d="m4 4 2 2m12 12 2 2M4 20l2-2M18 6l2-2"></path>

                            </svg>

                        </div>

                        <h3>Precision Engineering</h3>

                        <p>
                            Engineering solutions developed
                            around modern appliance design
                            and functional requirements.
                        </p>

                    </div>

                </div>

            </div>

        </section>


        <!-- ===================================
             SECTION 05: CONTACT CTA
        =================================== -->

        <section class="contact-cta">

            <div class="container cta-wrapper">

                <div class="cta-content">

                    <h2>
                        Let's Build Better Appliances Together.
                    </h2>

                    <p>
                        Connect with our team to discuss your
                        motor manufacturing and appliance
                        requirements.
                    </p>

                </div>

                <a href="contact.html" class="cta-button">
                    Get in Touch ↗
                </a>

            </div>

        </section>


    </main>


    <!-- ===================================
         FOOTER
    =================================== -->

    <?php require __DIR__ . '/footer.php'; ?>


    <!-- BACK TO TOP -->

    <button class="back-to-top"
            id="backToTop"
            aria-label="Back to top">
        ↑
    </button>


    <!-- ===================================
         JAVASCRIPT
    =================================== -->

    <script>

        // MOBILE NAVIGATION

        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function () {

            const isOpen = navLinks.classList.toggle('open');

            menuToggle.textContent = isOpen ? '×' : '☰';

            menuToggle.setAttribute(
                'aria-expanded',
                String(isOpen)
            );

        });

        document.querySelectorAll('.nav-links a')
            .forEach(function (link) {

                link.addEventListener('click', function () {

                    navLinks.classList.remove('open');

                    menuToggle.textContent = '☰';

                    menuToggle.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                });

            });


        // MOTOR CATEGORY FILTER

        const filterButtons =
            document.querySelectorAll('.filter-btn');

        const motorCards =
            document.querySelectorAll('.motor-card');

        filterButtons.forEach(function (button) {

            button.addEventListener('click', function () {

                filterButtons.forEach(function (btn) {

                    btn.classList.remove('active');

                    btn.setAttribute(
                        'aria-pressed',
                        'false'
                    );

                });

                button.classList.add('active');

                button.setAttribute(
                    'aria-pressed',
                    'true'
                );

                const filter =
                    button.getAttribute('data-filter');

                motorCards.forEach(function (card) {

                    const categories =
                        card.getAttribute('data-category')
                            .split(' ');

                    const isMatch =
                        filter === 'all' ||
                        categories.includes(filter);

                    card.classList.toggle('hide', !isMatch);

                    if (isMatch) {
                        card.classList.add('show');
                    }

                });

            });

        });


        // SCROLL REVEAL ANIMATION

        const revealElements =
            document.querySelectorAll('.reveal');

        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if ('IntersectionObserver' in window && !reduceMotion) {

            const observer = new IntersectionObserver(

                function (entries, observer) {

                    entries.forEach(function (entry) {

                        if (entry.isIntersecting) {

                            entry.target.classList.add('show');

                            observer.unobserve(entry.target);

                        }

                    });

                },

                {
                    threshold: 0.08
                }

            );

            document.documentElement.classList.add('js-ready');

            revealElements.forEach(function (element) {

                observer.observe(element);

            });

        } else {

            revealElements.forEach(function (element) {

                element.classList.add('show');

            });

        }


        // BACK TO TOP

        const backToTop =
            document.getElementById('backToTop');

        window.addEventListener('scroll', function () {

            backToTop.classList.toggle(
                'visible',
                window.scrollY > 500
            );

        }, { passive: true });

        backToTop.addEventListener('click', function () {

            window.scrollTo({

                top: 0,

                behavior: reduceMotion ? 'auto' : 'smooth'

            });

        });


        // AUTOMATIC FOOTER YEAR

        document.getElementById('currentYear').textContent =
            new Date().getFullYear();

    </script>

</body>

</html>
