<?php
$currentPage = basename($_SERVER['PHP_SELF']);

function isNavActive($pages, $currentPage)
{
    return in_array($currentPage, $pages, true);
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap-icons.min.css">
    <title>ValleSoft</title>
    <link rel="stylesheet" href="assets/css/custom.css">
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
    <main>