<?php
$currentPage = basename($_SERVER['PHP_SELF']);

function isNavActive($pages, $currentPage)
{
    return in_array($currentPage, $pages, true);
}
?>




<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
    <style>
        /* =========================================
   VALLESOFT ADVANCED RESPONSIVE NAVBAR
========================================= */
        @font-face {
            font-family: 'DM Sans';
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url(https://fonts.gstatic.com/s/dmsans/v17/rP2Hp2ywxg089UriCZ2IHSeH.woff2) format('woff2');
        }

        body {

            font-family: "DM Sans", system-ui, sans-serif;
            overflow-x: clip;
            font-feature-settings: "kern" 1, "liga" 1, "ss01" 1;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        :root {
            --vs-primary: #f5a000;
            --vs-primary-hover: #e89400;
            --vs-dark: #101a2b;
            --vs-text: #242b36;
            --vs-muted: #727b89;
            --vs-border: #e8ebef;
            --vs-white: #ffffff;
            --vs-soft: #f8f9fb;
            --vs-shadow: 0 18px 45px rgba(16, 26, 43, .13);
            --vs-transition: .28s ease;
        }

        /* MAIN HEADER */

        .vs-header {
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 9999;
            background: var(--vs-white);
        }

        .vs-container {
            width: 100%;
            max-width: 90rem;
            margin: 0 auto;
            padding-left: 2rem !important;
            padding-right: 2rem !important;
        }


        /* TOPBAR */

        .vs-topbar {
            background: var(--vs-dark);
            color: rgba(255, 255, 255, .82);
            font-size: 12px;
        }

        .vs-topbar-inner {
            height: 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .vs-topbar-left {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .vs-topbar-item,
        .vs-topbar-phone {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .vs-topbar-item svg,
        .vs-topbar-phone svg {
            width: 14px;
            height: 14px;
            color: var(--vs-primary);
            flex-shrink: 0;
        }

        .vs-topbar-phone {
            color: inherit;
            text-decoration: none;
            font-weight: 600;
            transition: color var(--vs-transition);
        }

        .vs-topbar-phone:hover {
            color: var(--vs-primary);
        }

        /* NAVBAR */

        .vs-navbar {
            position: relative;
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--vs-border);
            transition: box-shadow var(--vs-transition);
        }

        .vs-navbar.is-scrolled {
            box-shadow: 0 8px 30px -12px rgba(16, 26, 43, .20);
        }

        .vs-navbar-inner {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
        }

        /* LOGO */

        .vs-logo {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            text-decoration: none;
        }

        .vs-logo img {
            width: 130px;
            height: auto;
            max-height: 55px;
            object-fit: contain;
        }

        /* NAVIGATION */

        .vs-navigation {
            margin-left: auto;
        }

        .vs-nav-list {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .vs-nav-item {
            position: static;
        }

        .vs-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 13px;
            background: transparent;
            border: 0;
            border-radius: 8px;
            color: var(--vs-text);
            /* font-family: inherit; */
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: color var(--vs-transition),
                background var(--vs-transition);
        }

        .vs-nav-link:hover,
        .vs-nav-item.active>.vs-nav-link {
            color: #d88b00;
        }

        .vs-nav-link:hover {
            background: rgba(245, 160, 0, .055);
        }

        .vs-active-line {
            position: absolute;
            bottom: 1px;
            left: 13px;
            right: 13px;
            height: 2px;
            background: var(--vs-primary);
            border-radius: 10px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform var(--vs-transition);
        }

        .vs-nav-link.active .vs-active-line,
        .vs-nav-item.active>.vs-nav-link .vs-active-line {
            transform: scaleX(1);
        }

        .vs-chevron {
            width: 14px;
            height: 14px;
            transition: transform var(--vs-transition);
        }

        .vs-has-mega.is-open .vs-chevron {
            transform: rotate(180deg);
        }

        /* =========================================
   DESKTOP MEGA MENU
========================================= */

        .vs-mega-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            width: min(900px, calc(100vw - 48px));
            padding: 30px;
            display: grid;
            grid-template-columns: 1.05fr 1fr 1fr;
            gap: 28px;

            background: #fff;
            border: 1px solid var(--vs-border);
            border-top: 3px solid var(--vs-primary);
            border-radius: 0 0 12px 12px;
            box-shadow: var(--vs-shadow);

            opacity: 0;
            visibility: hidden;
            pointer-events: auto;

            transform: translate(-50%, 14px);
            transition: opacity var(--vs-transition),
                transform var(--vs-transition),
                visibility var(--vs-transition);

            z-index: 100;
        }

        .vs-mega-large {
            width: min(1040px, calc(100vw - 48px));
        }

        .vs-has-mega:hover>.vs-mega-menu,
        .vs-has-mega:focus-within>.vs-mega-menu,
        .vs-has-mega.is-open>.vs-mega-menu {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate(-50%, 0);
        }

        /* MEGA MENU INTRO */

        .vs-mega-intro {
            padding: 8px 15px 8px 3px;
            border-right: 1px solid var(--vs-border);
        }

        .vs-mega-tag {
            display: inline-block;
            color: #dc9200;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .vs-mega-intro h3 {
            margin: 13px 0 12px;
            color: var(--vs-dark);
            font-size: 21px;
            font-weight: 700;
            line-height: 1.45;
        }

        .vs-mega-intro p {
            margin: 0;
            max-width: 250px;
            color: var(--vs-muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .vs-mega-explore {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 22px;
            color: #d88b00;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .vs-mega-explore svg {
            width: 15px;
            height: 15px;
            transition: transform var(--vs-transition);
        }

        .vs-mega-explore:hover svg {
            transform: translate(3px, -3px);
        }

        /* MEGA MENU COLUMNS */

        .vs-mega-column h4 {
            margin: 7px 0 15px;
            color: var(--vs-dark);
            font-size: 14px;
            font-weight: 700;
        }

        .vs-mega-column a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 9px;
            margin: 2px 0;
            border-radius: 7px;
            color: #596372;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: color var(--vs-transition),
                background var(--vs-transition),
                transform var(--vs-transition);
        }

        .vs-mega-column a svg {
            width: 17px;
            height: 17px;
            color: #d99310;
            flex-shrink: 0;
        }

        .vs-mega-column a:hover {
            color: var(--vs-dark);
            background: #fff8e9;
            transform: translateX(3px);
        }

        /* CONTACT BUTTON */

        .vs-desktop-contact,
        .vs-mobile-contact {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            min-width: 133px;
            height: 2.5rem;
            padding: 10px 19px;
            border-radius: 10px;
            background: var(--vs-primary);
            color: #171717;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            flex-shrink: 0;
            transition: background var(--vs-transition),
                transform var(--vs-transition),
                box-shadow var(--vs-transition);
        }

        .vs-desktop-contact svg,
        .vs-mobile-contact svg {
            width: 17px;
            height: 17px;
            transition: transform var(--vs-transition);
        }

        .vs-desktop-contact:hover,
        .vs-mobile-contact:hover {
            background: var(--vs-primary-hover);
            box-shadow: 0 5px 18px rgba(245, 160, 0, .23);
            transform: translateY(-2px);
        }

        .vs-desktop-contact:hover svg,
        .vs-mobile-contact:hover svg {
            transform: translateX(4px);
        }

        /* MOBILE ELEMENTS HIDDEN ON DESKTOP */

        .vs-menu-toggle,
        .vs-close-btn,
        .vs-mobile-header,
        .vs-backdrop,
        .vs-mobile-contact {
            display: none;
        }

        /* =========================================
   TABLET / MOBILE
========================================= */

        @media (max-width: 1024px) {

            .vs-container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .vs-navbar-inner {
                gap: 12px;
            }

            .vs-logo img {
                width: 115px;
            }

            .vs-nav-link {
                padding-left: 9px;
                padding-right: 9px;
                font-size: 13px;
            }

            .vs-desktop-contact {
                min-width: 110px;
                padding: 10px 13px;
            }
        }

        /* =========================================
   MOBILE DRAWER
========================================= */

        @media (max-width: 900px) {

            .vs-topbar {
                display: none;
            }

            .vs-navbar-inner {
                height: 68px;
                justify-content: space-between;
            }

            .vs-logo img {
                width: 120px;
            }

            .vs-desktop-contact {
                display: none;
            }

            /* HAMBURGER */

            .vs-menu-toggle {
                width: 42px;
                height: 42px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 5px;
                padding: 9px;
                border: 1px solid var(--vs-border);
                border-radius: 8px;
                background: #fff;
                cursor: pointer;
            }

            .vs-menu-toggle span {
                width: 21px;
                height: 2px;
                border-radius: 3px;
                background: var(--vs-dark);
                transition: transform var(--vs-transition),
                    opacity var(--vs-transition);
            }

            .vs-menu-toggle[aria-expanded="true"] span:first-child {
                transform: translateY(7px) rotate(45deg);
            }

            .vs-menu-toggle[aria-expanded="true"] span:nth-child(2) {
                opacity: 0;
            }

            .vs-menu-toggle[aria-expanded="true"] span:last-child {
                transform: translateY(-7px) rotate(-45deg);
            }

            /* BACKDROP */

            .vs-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 10000;
                background: rgba(10, 18, 32, .56);
                opacity: 0;
                visibility: hidden;
                transition: opacity .3s ease,
                    visibility .3s ease;
            }

            .vs-backdrop.is-visible {
                opacity: 1;
                visibility: visible;
                z-index: -1;
            }

            /* NAV DRAWER */

            .vs-nav-drawer {
                position: fixed;
                top: 0;
                right: 0;
                width: min(400px, 88vw);
                height: 100vh;
                height: 100dvh;
                z-index: 10001;

                display: flex;
                flex-direction: column;

                padding: 0 22px 25px;
                background: #fff;
                overflow-y: auto;
                overscroll-behavior: contain;

                transform: translateX(105%);
                visibility: hidden;

                transition: transform .35s cubic-bezier(.22, .61, .36, 1),
                    visibility .35s ease;
            }

            .vs-nav-drawer.is-open {
                transform: translateX(0);
                visibility: visible;
            }

            /* MOBILE DRAWER HEADER */

            .vs-mobile-header {
                display: flex;
                position: sticky;
                top: 0;
                z-index: 5;
                min-height: 68px;
                align-items: center;
                justify-content: space-between;
                border-bottom: 1px solid var(--vs-border);
                background: #fff;
                color: var(--vs-dark);
                font-size: 16px;
                font-weight: 700;
            }

            .vs-close-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                border: 0;
                border-radius: 50%;
                background: var(--vs-soft);
                color: var(--vs-dark);
                cursor: pointer;
            }

            .vs-close-btn svg {
                width: 20px;
                height: 20px;
            }

            /* MOBILE NAV LINKS */

            .vs-navigation {
                width: 100%;
                margin: 0;
            }

            .vs-nav-list {
                display: block;
                padding: 8px 0;
            }

            .vs-nav-item {
                display: block;
                border-bottom: 1px solid var(--vs-border);
            }

            .vs-nav-link {
                display: flex;
                justify-content: space-between;
                width: 100%;
                min-height: 52px;
                padding: 14px 5px;
                border-radius: 0;
                font-size: 15px;
                text-align: left;
            }

            .vs-active-line {
                display: none;
            }

            .vs-nav-item.active>.vs-nav-link {
                color: #d88b00;
                font-weight: 700;
            }

            /* MOBILE MEGA MENU ACCORDION */

            .vs-mega-menu,
            .vs-mega-large {
                position: static;
                width: 100%;
                display: grid;
                grid-template-columns: 1fr;
                gap: 12px;

                padding: 0 8px;
                margin: 0;
                border: 0;
                border-radius: 0;
                box-shadow: none;
                background: #fff;

                transform: none;
                opacity: 1;
                visibility: visible;
                pointer-events: auto;

                max-height: 0;
                overflow: hidden;
                transition: max-height .35s ease,
                    padding .35s ease;
            }

            .vs-has-mega:hover>.vs-mega-menu,
            .vs-has-mega:focus-within>.vs-mega-menu {
                transform: none;
            }

            .vs-has-mega.is-open>.vs-mega-menu {
                max-height: 1100px;
                padding: 8px 8px 18px;
            }

            .vs-mega-intro {
                display: none;
            }

            .vs-mega-column h4 {
                margin: 8px 0 6px;
                color: #d88b00;
                font-size: 12px;
                text-transform: uppercase;
                letter-spacing: .5px;
            }

            .vs-mega-column a {
                padding: 11px 7px;
                font-size: 13px;
            }

            .vs-mega-column a:hover {
                transform: none;
            }

            /* MOBILE CONTACT */

            .vs-mobile-contact {
                display: flex;
                width: 100%;
                margin-top: auto;
                min-height: 46px;
            }

        }

        /* SMALL MOBILE */

        @media (max-width: 480px) {

            .vs-container {
                padding-left: 15px;
                padding-right: 15px;
            }

            .vs-navbar-inner {
                height: 62px;
            }

            .vs-logo img {
                width: 108px;
            }

            .vs-nav-drawer {
                width: min(370px, 90vw);
                padding-left: 18px;
                padding-right: 18px;
            }

        }

        /* ACCESSIBILITY */

        .vs-header a:focus-visible,
        .vs-header button:focus-visible {
            outline: 3px solid rgba(245, 160, 0, .55);
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {

            .vs-header *,
            .vs-header *::before,
            .vs-header *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>



    <header class="vs-header" id="vsHeader">

        <!-- TOP INFORMATION BAR -->
        <div class="vs-topbar">
            <div class="vs-container vs-topbar-inner">

                <div class="vs-topbar-left">

                    <span class="vs-topbar-item">
                        <i data-lucide="map-pin"></i>
                        C-47, 3rd Floor, DDA Sheds, Okhla Industrial Area,
                        Phase-1, New Delhi-110020, India.
                    </span>

                    <span class="vs-topbar-item">
                        <i data-lucide="clock"></i>
                        Mon – Fri 10:00 – 7:00 | 24/7 Support
                    </span>

                </div>

                <a href="tel:011-46073938" class="vs-topbar-phone">
                    <i data-lucide="phone"></i>
                    011-46073938
                </a>

            </div>
        </div>


        <!-- MAIN NAVIGATION -->
        <div class="vs-navbar" id="vsNavbar">

            <div class="vs-container vs-navbar-inner">

                <!-- LOGO -->
                <a href="index.php" class="vs-logo">
                    <img
                        src="assets/images/logo-2.png"
                        alt="VallesSoft"
                        class="w-75">
                </a>


                <!-- DESKTOP / MOBILE NAVIGATION DRAWER -->
                <div class="vs-nav-drawer" id="vsNavDrawer">

                    <!-- MOBILE DRAWER HEADER -->
                    <div class="vs-mobile-header">

                        <span>Navigation Menu</span>

                        <button
                            type="button"
                            class="vs-close-btn"
                            id="vsCloseBtn"
                            aria-label="Close navigation">
                            <i data-lucide="x"></i>
                        </button>

                    </div>


                    <nav class="vs-navigation" aria-label="Main Navigation">

                        <ul class="vs-nav-list">

                            <!-- HOME -->
                            <li class="vs-nav-item">

                                <a href="index.php"
                                    class="vs-nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">

                                    Home
                                    <span class="vs-active-line"></span>

                                </a>

                            </li>


                            <!-- COMPANY MEGA MENU -->
                            <li class="vs-nav-item vs-has-mega <?= isNavActive([
                                                                    'about_us.php',
                                                                    'strategy.php',
                                                                    'our-bank-detail.php'
                                                                ], $currentPage) ? 'active' : '' ?>">

                                <button
                                    type="button"
                                    class="vs-nav-link vs-mega-trigger"
                                    aria-expanded="false">

                                    Company
                                    <i data-lucide="chevron-down" class="vs-chevron"></i>

                                    <span class="vs-active-line"></span>

                                </button>


                                <div class="vs-mega-menu">

                                    <div class="vs-mega-intro">

                                        <span class="vs-mega-tag">ABOUT VALLESOFT</span>

                                        <h3>Get to Know Our Company</h3>

                                        <p>
                                            Discover our company, business strategy
                                            and organizational information.
                                        </p>

                                        <a href="about_us.php" class="vs-mega-explore">
                                            Explore Company
                                            <i data-lucide="arrow-up-right"></i>
                                        </a>

                                    </div>


                                    <div class="vs-mega-column">

                                        <h4>Company</h4>

                                        <a href="about_us.php">
                                            <i data-lucide="building-2"></i>
                                            <span>About Us</span>
                                        </a>

                                        <a href="strategy.php">
                                            <i data-lucide="target"></i>
                                            <span>Strategy</span>
                                        </a>

                                    </div>


                                    <div class="vs-mega-column">

                                        <h4>Information</h4>

                                        <a href="our-bank-detail.php">
                                            <i data-lucide="landmark"></i>
                                            <span>Our Bank Details</span>
                                        </a>

                                    </div>

                                </div>

                            </li>


                            <!-- SERVICES MEGA MENU -->
                            <li class="vs-nav-item vs-has-mega <?= isNavActive([
                                                                    'software-development-service.php',
                                                                    'mobile-app-development.php',
                                                                    'custom-web-application.php',
                                                                    'eCommerce-solution.php',
                                                                    'web-design-development-services.php',
                                                                    'business-intelligence.php',
                                                                    'digital-marketing.php',
                                                                    'maintenance-support.php'
                                                                ], $currentPage) ? 'active' : '' ?>">

                                <button
                                    type="button"
                                    class="vs-nav-link vs-mega-trigger"
                                    aria-expanded="false">

                                    Services
                                    <i data-lucide="chevron-down" class="vs-chevron"></i>

                                    <span class="vs-active-line"></span>

                                </button>


                                <div class="vs-mega-menu vs-mega-large">

                                    <div class="vs-mega-intro">

                                        <span class="vs-mega-tag">OUR SERVICES</span>

                                        <h3>Technology Solutions for Your Business</h3>

                                        <p>
                                            Explore our software development,
                                            digital services and technology solutions.
                                        </p>

                                        <a href="software-development-service.php"
                                            class="vs-mega-explore">
                                            Explore Services
                                            <i data-lucide="arrow-up-right"></i>
                                        </a>

                                    </div>


                                    <div class="vs-mega-column">

                                        <h4>Development Services</h4>

                                        <a href="software-development-service.php">
                                            <i data-lucide="code-2"></i>
                                            <span>Software Development</span>
                                        </a>

                                        <a href="mobile-app-development.php">
                                            <i data-lucide="smartphone"></i>
                                            <span>Mobile App Development</span>
                                        </a>

                                        <a href="custom-web-application.php">
                                            <i data-lucide="panels-top-left"></i>
                                            <span>Custom Web Applications</span>
                                        </a>

                                        <a href="eCommerce-solution.php">
                                            <i data-lucide="shopping-cart"></i>
                                            <span>E-commerce Solution</span>
                                        </a>

                                    </div>


                                    <div class="vs-mega-column">

                                        <h4>Business & Digital Services</h4>

                                        <a href="web-design-development-services.php">
                                            <i data-lucide="globe"></i>
                                            <span>Web Services & Development</span>
                                        </a>

                                        <a href="business-intelligence.php">
                                            <i data-lucide="chart-no-axes-combined"></i>
                                            <span>Business Intelligence</span>
                                        </a>

                                        <a href="digital-marketing.php">
                                            <i data-lucide="megaphone"></i>
                                            <span>Digital Marketing</span>
                                        </a>

                                        <a href="maintenance-support.php">
                                            <i data-lucide="headset"></i>
                                            <span>Maintenance & Support</span>
                                        </a>

                                    </div>

                                </div>

                            </li>


                            <!-- PRODUCTS MEGA MENU -->
                            <li class="vs-nav-item vs-has-mega <?= isNavActive([
                                                                    'erp-solution.php',
                                                                    'crm-software.php',
                                                                    'inventory-system-pos.php',
                                                                    'lead-management.php',
                                                                    'ehrms-solution.php',
                                                                    'school-management-system.php',
                                                                    'donor-management-software.php',
                                                                    'elearning-management.php'
                                                                ], $currentPage) ? 'active' : '' ?>">

                                <button
                                    type="button"
                                    class="vs-nav-link vs-mega-trigger"
                                    aria-expanded="false">

                                    Products
                                    <i data-lucide="chevron-down" class="vs-chevron"></i>

                                    <span class="vs-active-line"></span>

                                </button>


                                <div class="vs-mega-menu vs-mega-large">

                                    <div class="vs-mega-intro">

                                        <span class="vs-mega-tag">OUR PRODUCTS</span>

                                        <h3>Smart Business Management Solutions</h3>

                                        <p>
                                            Discover software solutions designed
                                            to manage and simplify business operations.
                                        </p>

                                        <a href="erp-solution.php"
                                            class="vs-mega-explore">
                                            Explore Products
                                            <i data-lucide="arrow-up-right"></i>
                                        </a>

                                    </div>


                                    <div class="vs-mega-column">

                                        <h4>Business Management</h4>

                                        <a href="erp-solution.php">
                                            <i data-lucide="workflow"></i>
                                            <span>ERP Solution</span>
                                        </a>

                                        <a href="crm-software.php">
                                            <i data-lucide="users"></i>
                                            <span>VSCRM</span>
                                        </a>

                                        <a href="inventory-system-pos.php">
                                            <i data-lucide="package"></i>
                                            <span>Inventory Management System</span>
                                        </a>

                                        <a href="lead-management.php">
                                            <i data-lucide="user-round-search"></i>
                                            <span>Lead Management System</span>
                                        </a>

                                    </div>


                                    <div class="vs-mega-column">

                                        <h4>Specialized Solutions</h4>

                                        <a href="ehrms-solution.php">
                                            <i data-lucide="users-round"></i>
                                            <span>E-HRMS Solution</span>
                                        </a>

                                        <a href="school-management-system.php">
                                            <i data-lucide="graduation-cap"></i>
                                            <span>E-School Management System</span>
                                        </a>

                                        <a href="donor-management-software.php">
                                            <i data-lucide="heart-handshake"></i>
                                            <span>Donor Management Software</span>
                                        </a>

                                        <a href="elearning-management.php">
                                            <i data-lucide="book-open"></i>
                                            <span>E-learning Management</span>
                                        </a>

                                    </div>

                                </div>

                            </li>


                            <!-- CAREERS -->
                            <li class="vs-nav-item">

                                <a href="career.php"
                                    class="vs-nav-link <?= $currentPage === 'career.php' ? 'active' : '' ?>">

                                    Careers
                                    <span class="vs-active-line"></span>

                                </a>

                            </li>


                            <!-- CERTIFICATION -->
                            <li class="vs-nav-item">

                                <a href="certification.php"
                                    class="vs-nav-link <?= $currentPage === 'certification.php' ? 'active' : '' ?>">

                                    Certification
                                    <span class="vs-active-line"></span>

                                </a>

                            </li>

                        </ul>

                    </nav>


                    <!-- MOBILE CONTACT -->
                    <a href="contact-us.php" class="vs-mobile-contact">
                        Contact Us
                        <i data-lucide="arrow-right"></i>
                    </a>

                </div>


                <!-- DESKTOP CONTACT -->
                <a href="contact-us.php" class="vs-desktop-contact">

                    Contact

                    <i data-lucide="arrow-right"></i>

                </a>


                <!-- MOBILE HAMBURGER -->
                <button
                    type="button"
                    class="vs-menu-toggle"
                    id="vsMenuToggle"
                    aria-label="Open navigation"
                    aria-controls="vsNavDrawer"
                    aria-expanded="false">

                    <span></span>
                    <span></span>
                    <span></span>

                </button>


            </div>

        </div>


        <!-- MOBILE BACKDROP -->
        <div class="vs-backdrop" id="vsBackdrop"></div>

    </header>


    <main></main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const header = document.getElementById("vsHeader");
            const navbar = document.getElementById("vsNavbar");
            const drawer = document.getElementById("vsNavDrawer");
            const toggle = document.getElementById("vsMenuToggle");
            const close = document.getElementById("vsCloseBtn");
            const backdrop = document.getElementById("vsBackdrop");

            if (!header || !navbar || !drawer || !toggle || !backdrop) {
                return;
            }

            const breakpoint = window.matchMedia("(max-width: 900px)");
            const megaItems = drawer.querySelectorAll(".vs-has-mega");
            const megaButtons = drawer.querySelectorAll(".vs-mega-trigger");

            let previousFocus = null;
            let scrollFrame = false;

            // OPEN MOBILE DRAWER
            function openDrawer() {

                previousFocus = document.activeElement;

                drawer.classList.add("is-open");
                backdrop.classList.add("is-visible");

                toggle.setAttribute("aria-expanded", "true");
                toggle.setAttribute("aria-label", "Close navigation");

                document.body.style.overflow = "hidden";

                close?.focus();
            }

            // CLOSE MOBILE DRAWER
            function closeDrawer() {

                drawer.classList.remove("is-open");
                backdrop.classList.remove("is-visible");

                toggle.setAttribute("aria-expanded", "false");
                toggle.setAttribute("aria-label", "Open navigation");

                document.body.style.overflow = "";

                closeAllMegaMenus();

                if (previousFocus && previousFocus.isConnected) {
                    previousFocus.focus();
                }
            }

            // CLOSE ALL MEGA MENUS
            function closeAllMegaMenus(except = null) {

                megaItems.forEach(item => {

                    if (item === except) return;

                    item.classList.remove("is-open");

                    const button = item.querySelector(".vs-mega-trigger");

                    button?.setAttribute("aria-expanded", "false");

                });
            }

            // OPEN / CLOSE MEGA MENU
            megaButtons.forEach(button => {

                button.addEventListener("click", function() {

                    const parent = this.closest(".vs-has-mega");
                    const isOpen = parent.classList.contains("is-open");

                    // Only one open menu at a time
                    closeAllMegaMenus(parent);

                    parent.classList.toggle("is-open", !isOpen);

                    this.setAttribute("aria-expanded", String(!isOpen));

                });

            });

            // MOBILE HAMBURGER
            toggle.addEventListener("click", function() {

                if (drawer.classList.contains("is-open")) {
                    closeDrawer();
                } else {
                    openDrawer();
                }

            });

            // CLOSE BUTTON
            close?.addEventListener("click", closeDrawer);

            // BACKDROP CLICK
            backdrop.addEventListener("click", closeDrawer);

            // CLOSE AFTER CLICKING NAVIGATION LINK
            drawer.querySelectorAll("a").forEach(link => {

                link.addEventListener("click", function() {

                    if (breakpoint.matches) {
                        closeDrawer();
                    }

                });

            });

            // CLICK OUTSIDE TO CLOSE DESKTOP MEGA MENU
            document.addEventListener("click", function(event) {

                if (!event.target.closest(".vs-has-mega")) {
                    closeAllMegaMenus();
                }

            });

            // KEYBOARD ESCAPE
            document.addEventListener("keydown", function(event) {

                if (event.key === "Escape") {

                    if (drawer.classList.contains("is-open")) {
                        closeDrawer();
                    } else {
                        closeAllMegaMenus();
                    }

                }

                // FOCUS TRAP FOR MOBILE DRAWER
                if (
                    event.key === "Tab" &&
                    breakpoint.matches &&
                    drawer.classList.contains("is-open")
                ) {

                    const focusable = [
                        ...drawer.querySelectorAll(
                            'a[href], button:not([disabled])'
                        )
                    ].filter(element => element.getClientRects().length > 0);

                    if (!focusable.length) return;

                    const first = focusable[0];
                    const last = focusable[focusable.length - 1];

                    if (
                        event.shiftKey &&
                        document.activeElement === first
                    ) {
                        event.preventDefault();
                        last.focus();
                    } else if (
                        !event.shiftKey &&
                        document.activeElement === last
                    ) {
                        event.preventDefault();
                        first.focus();
                    }

                }

            });

            // CLOSE ON SCREEN SIZE CHANGE
            breakpoint.addEventListener("change", function() {

                closeDrawer();
                closeAllMegaMenus();

            });

            // STICKY NAVBAR SHADOW
            window.addEventListener("scroll", function() {

                if (scrollFrame) return;

                scrollFrame = true;

                requestAnimationFrame(function() {

                    navbar.classList.toggle(
                        "is-scrolled",
                        window.scrollY > 20
                    );

                    scrollFrame = false;

                });

            }, {
                passive: true
            });

        });
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>




























  <header class="sticky top-0 z-50 w-full">
    <div class="hidden md:block bg-secondary text-secondary-foreground/80 text-xs">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-9">
        <div class="flex items-center gap-5">
          <span class="flex items-center gap-1.5">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-map-pin w-3.5 h-3.5 text-primary">
              <path
                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
              </path>
              <circle cx="12" cy="10" r="3"></circle>
            </svg>
            C-47, 3rd Floor, DDA Sheds, Okhla Industrial Area, Phase-1, New
            Delhi-110020, India.
          </span>
          <span class="flex items-center gap-1.5">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-clock w-3.5 h-3.5 text-primary">
              <circle cx="12" cy="12" r="10"></circle>
              <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            Mon – Fri 10:00 – 7:00 24/7 Support
          </span>
        </div>
        <a href="tel:011-46073938"
          class="flex items-center gap-1.5 hover:text-primary transition-colors font-medium"><svg
            width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-phone w-3.5 h-3.5 text-primary">
            <path
              d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
            </path>
          </svg>
          011-46073938</a>
      </div>
    </div>
    <div class="w-full border-b transition-all duration-300 bg-background/60 backdrop-blur border-transparent border-border  shadow-[0_8px_30px_-12px_hsl(222_47%_11%/0.15)]" style="border-color: #e5e7eb;">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-[68px] items-center justify-between gap-6">

          <div class="flex  gap-2.5 group">
            <a href="index.php">
              <img class="w-75" src="assets/images/logo-2.png" alt="" />
            </a>
          </div>

          <nav class="hidden md:flex items-center gap-1">
            <a class="nav-link relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-foreground"
              href="index.php">Home
              <span class="active-line absolute left-3.5 right-3.5 -bottom-0.5 h-[2px] rounded-full bg-primary"></span>
            </a>


            <div class="dropdown">
              <a class="nav-link   dropdown-toggle relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground" type="button">
                Company
                <span class="caret"></span>
                <span class="active-line hidden absolute left-3.5 right-3.5 -bottom-0.5 h-[2px] rounded-full bg-primary"></span>
              </a>
              <ul class="dropdown-menu">
                <li>
                  <a class="nav-link relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="about_us.php" href="#">
                    About US
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="strategy.php">
                    Strategy
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="our-bank-detail.php" href="#">
                    Our Bank Details
                  </a>
                </li>
              </ul>
            </div>
            <div class="dropdown">
              <a
                class="nav-link    dropdown-toggle relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                type="button">
                Services
                <span class="caret">
                  <span class="active-line hidden absolute left-3.5 right-3.5 -bottom-0.5 h-[2px] rounded-full bg-primary"></span>
              </a>
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="software-development-service.php">
                    Software Development
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="mobile-app-development.php">
                    Mobile App Development
                  </a>
                </li>
                <li>
                  <a class="company-menu relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="custom-web-application.php">
                    Custom Web Applications
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="eCommerce-solution.php">
                    E-commerce Solution
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground" href="web-design-development-services.php">
                    Web Services & Development
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground" href="business-intelligence.php">
                    Business Intelligence
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="digital-marketing.php">
                    Digital Marketing
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="maintenance-support.php">
                    Maintenance & Support
                  </a>
                </li>
              </ul>
            </div>
            <div class="dropdown">
              <a class="nav-link   dropdown-toggle relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                type="button">
                Products
                <span class="caret"></span>
                <span class="active-line hidden absolute left-3.5 right-3.5 -bottom-0.5 h-[2px] rounded-full bg-primary"></span>
              </a>
              <ul class="dropdown-menu">
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="erp-solution.php">
                    ERP Solution
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="crm-software.php">
                    VSCRM
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="inventory-system-pos.php">
                    Inventory Management System
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="lead-management.php">
                    Lead Management System
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="ehrms-solution.php">
                    E-HRMS Solution
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="school-management-system.php">
                    E-School Management System
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="donor-management-software.php">
                    Donor Management Software
                  </a>
                </li>
                <li>
                  <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                    href="elearning-management.php">
                    E-learning Management
                  </a>
                </li>

              </ul>
            </div>

            <!-- <a class="nav-link relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
              href="our-clients.php">Our Clients
              <span class="active-line hidden absolute left-3.5 right-3.5 -bottom-0.5 h-[2px] rounded-full bg-primary"></span>
            </a> -->
            <a class="nav-link relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
              href="career.php">Careers
              <span class="active-line hidden absolute left-3.5 right-3.5 -bottom-0.5 h-[2px] rounded-full bg-primary"></span>
            </a>
            <a class="nav-link relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
              href="certification.php">Certification
              <span class="active-line hidden absolute left-3.5 right-3.5 -bottom-0.5 h-[2px] rounded-full bg-primary"></span>
            </a>
            <!-- <a class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-muted-foreground hover:text-foreground"
                href="#contact">Contact
              </a> -->
          </nav>
          <div class="hidden md:flex items-center gap-2">
            <!-- <a href="tel:+15551234567"
                class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-foreground hover:bg-muted transition-colors"><svg
                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="lucide lucide-phone w-4 h-4 text-primary">
                  <path
                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                  </path>
                </svg>
                <span class="hidden lg:inline">(555) 123-4567</span>
              </a> -->
            <a href="contact-us.php">
              <button
                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 shadow py-2 h-10 px-4 font-semibold bg-primary text-primary-foreground hover:bg-primary/90 ring-glow active:scale-[0.98]">
                Contact
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                  class="lucide lucide-arrow-right ml-1.5 w-4 h-4">
                  <path d="M5 12h14"></path>
                  <path d="m12 5 7 7-7 7"></path>
                </svg>
              </button>
            </a>
          </div>
          <button
            class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border bg-background shadow-sm hover:bg-accent hover:text-accent-foreground h-9 w-9 md:hidden border-border"
            id="mobile-menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-menu h-5 w-5">
              <line x1="4" x2="20" y1="12" y2="12"></line>
              <line x1="4" x2="20" y1="6" y2="6"></line>
              <line x1="4" x2="20" y1="18" y2="18"></line>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </header>