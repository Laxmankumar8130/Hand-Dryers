<?php
require_once __DIR__ . '/config/db.php';

// Default fallback values if database is offline
$hero = [
    'tag_badge' => 'Next-Gen Commercial Hygiene Solutions',
    'headline_prefix' => 'Smart Automatic Hand Dryers for',
    'highlight_text' => 'Modern Hygiene.',
    'subtext' => 'Nature Hygiene offering a range of premium world class Hand Dryers with high quality, ecofriendly and innovative technology.',
    'badge_1' => 'Touch-Free IR Sensor',
    'badge_2' => '7-10s Ultra-Fast Drying',
    'badge_3' => '90% Cost & Waste Cut',
    'btn1_text' => 'Explore Products',
    'btn1_link' => '#products',
    'btn2_text' => 'Request for a Quote',
    'btn2_link' => '#contact',
    'image_path' => 'images/hero-hand-dryer.jpg'
];

// Default fallback values for About Our Solutions
$about = [
    'tag_badge' => 'About Our Solutions',
    'title' => 'Revolutionizing Commercial Restroom Hygiene & Efficiency',
    'description' => 'At Smart Automatic Hand Dryers, we deliver advanced touch-free hand-drying solutions designed for modern commercial spaces. From busy airports and corporate offices to hospitals and healthcare facilities, our high-speed dryers ensure superior hygiene, rapid drying, energy efficiency, and reliable performance—helping businesses reduce operational costs while creating cleaner, smarter, and more sustainable washroom environments.',
    'btn_text' => 'View Hand Dryer Models',
    'btn_link' => '#products',
    'image_path' => 'images/about-hand-dryer.jpg'
];

$aboutFeatures = [
    ['icon_class' => 'images/icons/user-friendly.svg', 'title' => 'User Friendly', 'description' => 'Intuitive touchless operation designed for effortless everyday use.'],
    ['icon_class' => 'images/icons/green-building.svg', 'title' => 'Green Building', 'description' => 'Supports LEED and green building sustainability standards.'],
    ['icon_class' => 'images/icons/infrared-sensor.svg', 'title' => 'Infrared Sensor', 'description' => 'Instant 0.2s automatic IR activation with auto safety shutoff.'],
    ['icon_class' => 'images/icons/handicap-friendly.svg', 'title' => 'Handicap Friendly', 'description' => 'Accessible, ergonomic design suitable for all washroom users.'],
    ['icon_class' => 'images/icons/energy-saving.svg', 'title' => 'Energy Saving', 'description' => 'Uses up to 85% less energy than conventional warm air dryers.'],
    ['icon_class' => 'images/icons/reduce-carbon-footprint.svg', 'title' => 'Reduce Carbon Footprint', 'description' => 'Cuts CO2 emissions by eliminating continuous paper towel manufacturing.'],
    ['icon_class' => 'images/icons/bacteria-free.svg', 'title' => 'Bacteria Free', 'description' => 'Contactless drying minimizes cross-contamination and airborne germs.'],
    ['icon_class' => 'images/icons/save-environment.svg', 'title' => 'Save Environment', 'description' => 'Eliminates paper towel waste and prevents washroom landfill clutter.'],
    ['icon_class' => 'images/icons/hepa-filter.svg', 'title' => 'Hepa Filter', 'description' => 'Captures 99.97% of airborne particles before air reaches your hands.'],
    ['icon_class' => 'images/icons/save-time.svg', 'title' => 'Save Time', 'description' => 'Rapid 7-10s high-speed drying keeps high-traffic restrooms moving.'],
];

// Default fallback values for Products Section Header
$productsSection = [
    'explore_tag' => 'EXPLORE',
    'title' => 'OUR HAND DRYER RANGE',
    'subtitle' => 'Choose The Right Series For Your Facility'
];
$dynamicProductsForJs = null;

// Default fallback values for Why Choose Us & ROI Calculator
$whySection = [
    'tag_badge' => 'The Smart Hand Dryer Advantage',
    'title' => 'Why Commercial Facilities Choose Our Hand Dryers',
    'description' => 'Investing in our automatic hand dryers yields immediate operational savings, eliminates plumbing clogs caused by paper towels, and supports corporate sustainability goals.',
    'calc_title' => 'ROI & Savings Calculator',
    'calc_badge' => 'Paper vs Dryer',
    'calc_subtitle' => 'Slide to see how much your building saves annually by replacing paper towels with our Smart Automatic Hand Dryers.',
    'calc_users_label' => 'Daily Washroom Users',
    'calc_days_label' => 'Operating Days Per Year',
    'calc_default_users' => 250,
    'calc_default_days' => 300,
    'calc_result_label' => 'Estimated Annual Savings (INR)',
    'calc_btn_text' => 'Request Custom Facility ROI Audit',
    'calc_btn_link' => '#contact',
];
$whyPillars = [
    ['icon_class' => 'bi bi-shield-check', 'title' => 'Modern Engineering & Proven Longevity', 'description' => 'High-efficiency brushless motors tested for over 500,000 continuous cycles backed by up to 5-year warranty protection.'],
    ['icon_class' => 'bi bi-currency-dollar', 'title' => '90%+ Cost Reduction', 'description' => 'Replaces constant recurring purchases of paper towels, waste bin liners, and manual trash clearing labor.'],
    ['icon_class' => 'bi bi-tools', 'title' => 'Hassle-Free Installation & Support', 'description' => 'Supplied with universal mounting plates, tamper-proof hardware, and rapid Pan-National after-sales spare support.'],
];

// Default fallback values for Gallery Section
$gallerySection = [
    'tag_badge' => 'Real World Installations',
    'title' => 'Product Gallery & Restroom Showcase',
    'subtitle' => 'See how our automatic hand dryers integrate seamlessly into prestigious commercial washrooms around the globe. Click any image to view details.'
];
$galleryItems = [
    ['image_path' => 'images/gallery-1.jpg', 'overlay_title' => 'Automatic Hand Dryer', 'overlay_location' => 'Corporate Tech Park', 'modal_title' => 'Automatic Hand Dryer in Corporate Tech Park', 'category' => 'Corporate', 'description' => 'Touchless automatic hand dryer installation delivering rapid, hygienic, and eco-friendly drying in a corporate washroom.'],
    ['image_path' => 'images/gallery-2.jpg', 'overlay_title' => 'Stainless Steel Dryer', 'overlay_location' => 'Luxury Hotel Restroom', 'modal_title' => 'Stainless Steel Hand Dryer in Luxury Hotel', 'category' => 'Hospitality', 'description' => 'Polished stainless steel finish blending harmoniously with modern marble tiles and commercial restroom vanities.'],
    ['image_path' => 'images/gallery-3.jpg', 'overlay_title' => 'Executive Matte Black', 'overlay_location' => 'VIP Airport Lounge', 'modal_title' => 'Executive Matte Black Series in VIP Airport Lounge', 'category' => 'Airports', 'description' => 'Architectural matte black edition with UV-C air sterilization installed across international terminal restrooms.'],
    ['image_path' => 'images/gallery-4.jpg', 'overlay_title' => 'TitanForce Industrial', 'overlay_location' => 'International Rail Terminal', 'modal_title' => 'TitanForce Heavy Duty in International Transit Hub', 'category' => 'Transit', 'description' => 'Robust vandal-proof hand dryer setup capable of servicing over 15,000 travelers per day.'],
    ['image_path' => 'images/gallery-5.jpg', 'overlay_title' => 'PureTouch IR Sensor', 'overlay_location' => 'Specialty Medical Center', 'modal_title' => 'PureTouch Contactless Dryer in Medical Facility', 'category' => 'Healthcare', 'description' => 'Zero-touch HEPA-purified hand drying adhering to hospital contagion control guidelines.'],
    ['image_path' => 'images/gallery-6.jpg', 'overlay_title' => 'SlimLine ADA Compliant', 'overlay_location' => 'University Campus', 'modal_title' => 'SlimLine ADA Low-Profile Dryer in University Complex', 'category' => 'Education', 'description' => 'Ultra-compact wall mount adhering to ADA barrier-free corridor regulations.'],
];
$dynamicGalleryForJs = null;

// Default fallback values for Direct B2B Procurement & Sales Sidebar
$contactSection = [
    'tag_badge' => 'Direct B2B Procurement',
    'title' => 'Request a Commercial Quotation',
    'subtitle' => 'Submit your requirements for institutional pricing, bulk project supply, architectural submittals, or dealership opportunities. Our engineering team responds within 2 business hours.',
    'sidebar_title' => 'Hygiene Sales Division',
    'sidebar_desc' => 'Connect directly with our commercial washroom product specialists for customized quotations, tenders, and technical site audits.',
    'phone_label' => 'Sales & Support Desk',
    'phone_value' => '+91 9205920583',
    'whatsapp_label' => 'WhatsApp Commercial Desk',
    'whatsapp_value' => '+91 8130817304',
    'email_label' => 'Email Quotations',
    'email_value' => 'info@naturehygieneindia.com',
    'address_label' => 'Corporate Office & Works',
    'address_value' => '580/1, Link Road, Sahibabad Industrial Area, Site-IV, Ghaziabad, Uttar Pradesh - 201010',
    'hours_label' => 'Business Hours',
    'hours_value' => 'Mon - Sat: 10:00 AM - 6:00 PM IST',
    'form_title' => 'Product Quotation & Inquiry Form',
    'form_subtitle' => 'Please fill in the project details below. Fields marked with an asterisk (*) are required.',
    'form_btn_text' => 'Submit Quotation Request',
    'form_privacy_note' => 'Your commercial information is protected. No spam guaranteed.'
];

// Default fallback values for Footer Section
$footerSection = [
    'logo_path' => 'images/Logo.png',
    'description' => 'Upgrade your washroom with an Automatic Hand Dryers for fast, hygienic, and touch-free hand drying. Energy-efficient, stylish, and durable, it reduces paper towel waste and ensures a cleaner, more convenient experience for every user.',
    'badge_1_icon' => 'bi bi-shield-check', 'badge_1_text' => 'CE Certified',
    'badge_2_icon' => 'bi bi-recycle', 'badge_2_text' => 'RoHS Compliant',
    'badge_3_icon' => 'bi bi-droplet-half', 'badge_3_text' => 'IPX4 Splashproof',
    'nav_heading' => 'Navigation',
    'cat_heading' => 'Dryer Categories',
    'contact_heading' => 'Direct Contact',
    'phone' => '+91 9205920583',
    'email' => 'info@naturehygieneindia.com',
    'website' => 'www.naturehygieneindia.com',
    'address' => '580/1, Link Road, Sahibabad Industrial Area, Site-IV, Ghaziabad, Uttar Pradesh - 201010',
    'copyright_text' => '© 2026 Nature Hygiene & Entrance Automations, All Rights Reserved.',
    'copyright_link' => 'https://naturehygieneindia.co.in/',
    'privacy_label' => 'Privacy Policy',
    'privacy_text' => "Privacy Policy: All customer and quotation request information is strictly confidential.\n\nGrievance Officer and Contact Us -\n\nIn accordance with applicable laws and regulations, the details of our Grievance Officer are provided below:\n\nGrievance Officer: Laxman Kumar\nCompany Name: Nature Hygiene & Entrance Automations\nEmail: sales@naturehygieneindia.com\nPhone: +91-8130817304\n\nComplaint Resolution Timeline: We acknowledge all complaints within 48 hours of receipt and make every effort to resolve them within 30 days from the date of receiving the complaint.\n\nIf you have any questions, concerns, or complaints regarding this Privacy Policy or the handling of your personal information, please contact us using the details mentioned above.\n\nWe are committed to addressing your concerns promptly and ensuring a transparent and secure experience.",
    'terms_label' => 'Terms & Conditions',
    'terms_text' => 'Terms: Standard commercial manufacturer warranty applies to all purchased hand dryer units.',
];
$footerNavLinks = [
    ['label' => 'Home', 'url' => '#home'],
    ['label' => 'About Us', 'url' => '#about'],
    ['label' => 'Our Products', 'url' => '#products'],
    ['label' => 'Why Us', 'url' => '#why-choose'],
    ['label' => 'Installations', 'url' => '#gallery'],
    ['label' => 'Contact Us', 'url' => '#contact'],
];
$footerCatLinks = [
    ['label' => 'Automatic Jet Hand Dryers', 'url' => '#products'],
    ['label' => 'High-Speed Jet Dryers', 'url' => '#products'],
    ['label' => 'Sensor-Based Touchless', 'url' => '#products'],
    ['label' => 'Wall-Mounted ADA Dryers', 'url' => '#products'],
    ['label' => '304 Stainless Steel Units', 'url' => '#products'],
    ['label' => 'Heavy-Duty Industrial Dryers', 'url' => '#products'],
];
$activeCatalogue = null;

if (isset($pdo) && $pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM `hero_section` LIMIT 1");
        $dbHero = $stmt->fetch();
        if ($dbHero) {
            $hero = array_merge($hero, $dbHero);
        }

        $stmtAbout = $pdo->query("SELECT * FROM `about_section` LIMIT 1");
        $dbAbout = $stmtAbout->fetch();
        if ($dbAbout) {
            $about = array_merge($about, $dbAbout);
        }

        $dbFeatures = $pdo->query("SELECT * FROM `about_features` ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
        if ($dbFeatures !== false && count($dbFeatures) > 0) {
            $aboutFeatures = $dbFeatures;
        }

        $dbProdSec = $pdo->query("SELECT * FROM `products_section` LIMIT 1")->fetch();
        if ($dbProdSec) {
            $productsSection = array_merge($productsSection, $dbProdSec);
        }

        $dbProducts = $pdo->query("SELECT * FROM `products` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
        if ($dbProducts !== false) {
            $dynamicProductsForJs = [];
            foreach ($dbProducts as $p) {
                $gallery = json_decode($p['gallery_images_json'] ?: '[]', true);
                if (!is_array($gallery) || empty($gallery)) {
                    $gallery = [$p['image_path']];
                }
                $feats = json_decode($p['features_json'] ?: '[]', true);
                if (!is_array($feats)) {
                    $feats = [];
                }
                $dynamicProductsForJs[] = [
                    'id' => $p['slug'],
                    'displayTitle' => $p['display_title'],
                    'usageLabel' => $p['usage_label'],
                    'usageTier' => $p['usage_tier'],
                    'name' => $p['name'],
                    'model' => $p['model_no'],
                    'category' => $p['usage_tier'],
                    'categories' => [$p['usage_tier']],
                    'price' => $p['price'],
                    'origPrice' => $p['orig_price'],
                    'image' => $p['image_path'],
                    'galleryImages' => $gallery,
                    'dryingTime' => $p['drying_time'],
                    'airSpeed' => $p['air_speed'],
                    'power' => $p['power_supply'],
                    'noiseLevel' => $p['noise_level'],
                    'material' => $p['material'],
                    'motor' => $p['motor'],
                    'filtration' => $p['filtration'],
                    'dimensions' => $p['dimensions'],
                    'drainTank' => $p['drain_tank'],
                    'sensorType' => $p['sensor_type'],
                    'ratedVoltage' => $p['rated_voltage'] ?? '',
                    'ratedFrequency' => $p['rated_frequency'] ?? '',
                    'ratedCurrent' => $p['rated_current'] ?? '',
                    'protectionClass' => $p['protection_class'] ?? '',
                    'waterproofClass' => $p['waterproof_class'] ?? '',
                    'autoCutOff' => $p['auto_cut_off'] ?? '',
                    'installationType' => $p['installation_type'] ?? 'Wall-Mounted with Concealed Heavy-Duty Backplate',
                    'warranty' => $p['warranty'],
                    'shortDesc' => $p['short_desc'],
                    'fullDesc' => $p['full_desc'],
                    'features' => $feats,
                ];
            }
        }

        $dbWhySec = $pdo->query("SELECT * FROM `why_section` LIMIT 1")->fetch();
        if ($dbWhySec) {
            $whySection = array_merge($whySection, $dbWhySec);
        }

        $dbWhyPillars = $pdo->query("SELECT * FROM `why_pillars` ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
        if ($dbWhyPillars !== false && count($dbWhyPillars) > 0) {
            $whyPillars = $dbWhyPillars;
        }

        $dbGalSec = $pdo->query("SELECT * FROM `gallery_section` LIMIT 1")->fetch();
        if ($dbGalSec) {
            $gallerySection = array_merge($gallerySection, $dbGalSec);
        }

        $dbGalItems = $pdo->query("SELECT * FROM `gallery_items` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
        if ($dbGalItems !== false) {
            $galleryItems = $dbGalItems;
            $dynamicGalleryForJs = [];
            foreach ($dbGalItems as $gi) {
                $dynamicGalleryForJs[] = [
                    'title' => $gi['modal_title'],
                    'category' => $gi['category'],
                    'src' => $gi['image_path'],
                    'desc' => $gi['description'],
                ];
            }
        }

        $dbContactSec = $pdo->query("SELECT * FROM `contact_section` LIMIT 1")->fetch();
        if ($dbContactSec) {
            $contactSection = array_merge($contactSection, $dbContactSec);
        }

        $dbFooterSec = $pdo->query("SELECT * FROM `footer_section` LIMIT 1")->fetch();
        if ($dbFooterSec) {
            $footerSection = array_merge($footerSection, $dbFooterSec);
        }

        $dbFooterLinks = $pdo->query("SELECT * FROM `footer_links` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
        if ($dbFooterLinks !== false) {
            $footerNavLinks = [];
            $footerCatLinks = [];
            foreach ($dbFooterLinks as $fl) {
                if ($fl['column_group'] === 'categories') {
                    $footerCatLinks[] = $fl;
                } else {
                    $footerNavLinks[] = $fl;
                }
            }
        }

        $activeCatalogue = $pdo->query("SELECT * FROM `catalogues` WHERE `is_active` = 1 ORDER BY `id` DESC LIMIT 1")->fetch();
    } catch (Exception $e) {
        // Fallback gracefully
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Automatic Hand Dryers | Touch-Free Commercial Hygiene Solutions</title>

  <!-- SEO Meta Tags -->
  <meta name="description"
    content="Discover premium commercial automatic hand dryers. Touch-free, high-speed jet air dryers, stainless steel, and ADA wall-mounted models for offices, hotels, hospitals, and airports. Request a quotation today.">
  <meta name="keywords"
    content="smart automatic hand dryers, commercial hand dryers, touchless hand dryer, jet air hand dryer, high speed hand dryer, stainless steel hand dryer, sensor hand dryer, hygiene washroom equipment">
  <meta name="author" content="Smart Automatic Hand Dryers">

  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Smart Automatic Hand Dryers - Next-Gen Commercial Hygiene">
  <meta property="og:description"
    content="Ultra-fast 7-10s drying, dual HEPA filtration, 90% energy savings. Explore our commercial hand dryer models and request bulk quotations.">
  <meta property="og:type" content="website">

  <!-- Favicon Icon (SVG Clean Emblem) -->
  <link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%230b1d33'/><path d='M30 65 Q50 30 70 65' stroke='%2300b894' stroke-width='8' fill='none' stroke-linecap='round'/><circle cx='50' cy='35' r='8' fill='%2300b894'/></svg>">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Bootstrap 5.3.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="style.css?v=7">
  <link rel="stylesheet" href="product.css">
</head>

<body data-bs-spy="scroll" data-bs-target="#navbarMain" data-bs-offset="100" tabindex="0">

  <!-- Top Trust & Quick Contact Bar -->
  <div class="top-bar d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-4">
        <span><i class="bi bi-shield-check text-teal me-1"></i> ISO 9001:2018 & CE Certified Hand Dryers</span>
        <span><i class="bi bi-patch-check text-teal me-1"></i> INDIA'S TRUSTED HYGIENE SOLUTIONS PARTNER</span>
      </div>
      <div class="d-flex align-items-center gap-3">
        <a href="tel:+919205920583" class="text-decoration-none">
          <i class="bi bi-telephone-fill text-teal me-1"></i> Sales Desk: +91 9205920583
        </a>
        <span class="text-secondary">|</span>
        <a href="mailto:info@naturehygieneindia.com" class="text-decoration-none">
          <i class="bi bi-envelope-fill text-teal me-1"></i> info@naturehygieneindia.com
        </a>
      </div>
    </div>
  </div>

  <!-- Main Navigation Bar -->
  <nav id="navbarMain" class="navbar navbar-expand-lg main-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand-logo" href="#home">
        <img src="images/Logo.png?v=3" alt="Nature Hygiene" class="site-brand-logo">
      </a>

      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
        data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-divider d-none d-lg-flex" aria-hidden="true">|</li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-divider d-none d-lg-flex" aria-hidden="true">|</li>
          <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
          <li class="nav-divider d-none d-lg-flex" aria-hidden="true">|</li>
          <li class="nav-item"><a class="nav-link" href="#why-choose">Why Us</a></li>
          <li class="nav-divider d-none d-lg-flex" aria-hidden="true">|</li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <a class="btn btn-primary-custom btn-sm-custom" href="#contact">
              <i class="bi bi-file-earmark-text"></i> Get a Quote
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- 1. Home / Hero Section -->
  <section id="home" class="hero-section">
    <div class="hero-pattern-overlay"></div>
    <div class="hero-glow-blob hero-glow-blob-1"></div>
    <div class="hero-glow-blob hero-glow-blob-2"></div>

    <div class="container hero-content">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <div class="section-tag light mb-3">
            <i class="bi bi-shield-check"></i> <?= htmlspecialchars($hero['tag_badge']) ?>
          </div>
          <h1 class="hero-headline">
            <?= htmlspecialchars($hero['headline_prefix']) ?> <span class="highlight"><?= htmlspecialchars($hero['highlight_text']) ?></span>
          </h1>
          <p class="hero-subtext">
            <?= nl2br(htmlspecialchars($hero['subtext'])) ?>
          </p>

          <div class="hero-badges-row">
            <div class="hero-pill-badge">
              <i class="bi bi-check2-circle"></i> <?= htmlspecialchars($hero['badge_1']) ?>
            </div>
            <div class="hero-pill-badge">
              <i class="bi bi-lightning-charge"></i> <?= htmlspecialchars($hero['badge_2']) ?>
            </div>
            <div class="hero-pill-badge">
              <i class="bi bi-tree"></i> <?= htmlspecialchars($hero['badge_3']) ?>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="<?= htmlspecialchars($hero['btn1_link']) ?>" class="btn btn-primary-custom">
              <i class="bi bi-grid-fill"></i> <?= htmlspecialchars($hero['btn1_text']) ?>
            </a>
            <a href="<?= htmlspecialchars($hero['btn2_link']) ?>" class="btn btn-secondary-custom">
              <i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($hero['btn2_text']) ?>
            </a>
          </div>
        </div>

        <div class="col-lg-5 hero-visual-wrapper">
          <div class="hero-main-card">
            <!-- Product Showcase Graphic -->
            <div class="hero-image-box">
              <div class="hero-photo-wrapper">
                <img src="<?= htmlspecialchars($hero['image_path']) ?>" alt="Nature Hygiene Smart Automatic Hand Dryer"
                  class="hero-photo-img">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Hero Stats Floating Strip -->
  <div class="container">
    <div class="hero-stats-strip">
      <div class="row g-4">
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <div class="stat-icon"><i class="bi bi-buildings"></i></div>
            <div class="stat-info">
              <h3>5000+</h3>
              <p>Units Installed</p>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <div class="stat-icon"><i class="bi bi-speedometer"></i></div>
            <div class="stat-info">
              <h3>7 - 10s</h3>
              <p>Rapid Hand Drying</p>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <div class="stat-icon"><i class="bi bi-piggy-bank"></i></div>
            <div class="stat-info">
              <h3>90%</h3>
              <p>Potential Cost Savings</p>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-item">
            <div class="stat-icon"><i class="bi bi-shield-check"></i></div>
            <div class="stat-info">
              <h3>5 Years</h3>
              <p>Warranty Support</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. About Us Section -->
  <section id="about" class="section-padding">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="about-image-card">
            <img src="<?= htmlspecialchars($about['image_path']) ?>" alt="Commercial Automatic Hand Dryer in Modern Restroom"
              class="about-main-img" loading="lazy">
          </div>
        </div>

        <div class="col-lg-6">
          <div class="section-tag"><?= htmlspecialchars($about['tag_badge']) ?></div>
          <h2 class="section-title text-navy"><?= htmlspecialchars($about['title']) ?></h2>
          <p class="mb-4">
            <?= nl2br(htmlspecialchars($about['description'])) ?>
          </p>

          <div class="about-icons-showcase">
            <div class="about-icons-grid">
              <?php foreach ($aboutFeatures as $feat): ?>
              <?php $isImageIcon = preg_match('/\.(svg|png|jpe?g|webp)$/i', $feat['icon_class']); ?>
              <div class="about-icon-item" title="<?= htmlspecialchars($feat['description']) ?>">
                <div class="about-icon-circle">
                  <?php if ($isImageIcon): ?>
                    <img src="<?= htmlspecialchars($feat['icon_class']) ?>" alt="<?= htmlspecialchars($feat['title']) ?>" loading="lazy">
                  <?php else: ?>
                    <i class="<?= htmlspecialchars($feat['icon_class']) ?>"></i>
                  <?php endif; ?>
                </div>
                <h6 class="about-icon-label"><?= htmlspecialchars($feat['title']) ?></h6>
              </div>
              <?php endforeach; ?>
            </div>
            <div class="about-advantages-strip">
              <div class="about-advantage-pill"><span class="about-advantage-dot"></span><span class="about-advantage-text">Cost Advantage</span></div>
              <div class="about-advantage-pill"><span class="about-advantage-dot"></span><span class="about-advantage-text">Always on Duty</span></div>
              <div class="about-advantage-pill"><span class="about-advantage-dot"></span><span class="about-advantage-text">Labor Saving</span></div>
              <div class="about-advantage-pill"><span class="about-advantage-dot"></span><span class="about-advantage-text">Improve Cleanliness</span></div>
              <div class="about-advantage-pill"><span class="about-advantage-dot"></span><span class="about-advantage-text">Environmental Advantage</span></div>
            </div>
          </div>

          <div class="mt-4 pt-2">
            <a href="<?= htmlspecialchars($about['btn_link']) ?>" class="btn btn-navy-outline">
              <i class="bi bi-arrow-right-circle me-1"></i> <?= htmlspecialchars($about['btn_text']) ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Our Products Section -->
  <section id="products" class="section-padding bg-navy-light">
    <div class="container">
      <div class="text-center mb-5">
        <div class="explore-tag-wrapper">
          <span class="explore-line"></span>
          <span class="explore-text"><?= htmlspecialchars($productsSection['explore_tag']) ?></span>
          <span class="explore-line"></span>
        </div>
        <h2 class="section-title text-navy text-uppercase fw-bold mb-3" style="letter-spacing: 0.5px;">
          <?= htmlspecialchars($productsSection['title']) ?>
        </h2>
        <p class="section-subtitle mx-auto" style="max-width: 720px; color: #5f676c;">
          <?= htmlspecialchars($productsSection['subtitle']) ?>
        </p>
        <?php if (!empty($activeCatalogue)): ?>
          <div class="mt-3">
            <a href="<?= htmlspecialchars($activeCatalogue['file_path']) ?>" download class="btn btn-navy-outline btn-sm rounded-pill px-4 py-2 fw-semibold">
              <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
              Download <?= htmlspecialchars($activeCatalogue['title']) ?>
              <?php if (!empty($activeCatalogue['file_size_label'])): ?>
                <span class="opacity-75 small ms-1">(<?= htmlspecialchars($activeCatalogue['file_size_label']) ?>)</span>
              <?php endif; ?>
            </a>
          </div>
        <?php endif; ?>
      </div>

      <!-- Products Grid Container (Populated via script.js in 3-Column Studio Showcase Layout) -->
      <div id="productsContainer" class="row g-3">
        <!-- Rendered dynamically -->
      </div>
    </div>
  </section>

  <!-- 4. Why Choose Us & Cost Comparison Calculator -->
  <section id="why-choose" class="section-padding">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="section-tag"><?= htmlspecialchars($whySection['tag_badge']) ?></div>
          <h2 class="section-title text-navy"><?= htmlspecialchars($whySection['title']) ?></h2>
          <p class="mb-4">
            <?= nl2br(htmlspecialchars($whySection['description'])) ?>
          </p>

          <div class="d-flex flex-column gap-3">
            <?php foreach ($whyPillars as $pil): ?>
            <div class="why-pill-card">
              <div class="stat-icon bg-light text-teal"><i class="<?= htmlspecialchars($pil['icon_class']) ?>"></i></div>
              <div>
                <h5 class="text-navy mb-1 font-weight-bold"><?= htmlspecialchars($pil['title']) ?></h5>
                <p class="small text-muted mb-0"><?= htmlspecialchars($pil['description']) ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Interactive Cost Savings Calculator -->
        <div class="col-lg-6">
          <div class="calculator-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="text-navy font-weight-bold mb-0"><?= htmlspecialchars($whySection['calc_title']) ?></h4>
              <span class="badge bg-teal text-white px-3 py-2 rounded-pill"><?= htmlspecialchars($whySection['calc_badge']) ?></span>
            </div>
            <p class="small text-muted mb-4">
              <?= htmlspecialchars($whySection['calc_subtitle']) ?>
            </p>

            <div class="mb-4">
              <div class="d-flex justify-content-between font-weight-bold mb-2">
                <label for="calcUsers" class="form-label text-navy mb-0"><?= htmlspecialchars($whySection['calc_users_label']) ?></label>
                <span id="calcUsersVal" class="text-teal font-weight-bold"><?= (int)$whySection['calc_default_users'] ?> People</span>
              </div>
              <input type="range" class="form-range" id="calcUsers" min="50" max="2500" step="50" value="<?= (int)$whySection['calc_default_users'] ?>">
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between font-weight-bold mb-2">
                <label for="calcDays" class="form-label text-navy mb-0"><?= htmlspecialchars($whySection['calc_days_label']) ?></label>
                <span id="calcDaysVal" class="text-teal font-weight-bold"><?= (int)$whySection['calc_default_days'] ?> Days</span>
              </div>
              <input type="range" class="form-range" id="calcDays" min="100" max="365" step="5" value="<?= (int)$whySection['calc_default_days'] ?>">
            </div>

            <div class="calc-result-box">
              <span class="text-light small text-uppercase letter-spacing-1"><?= htmlspecialchars($whySection['calc_result_label']) ?></span>
              <div id="calcSavingsDisplay" class="calc-savings-val">₹2,32,500</div>
              <div class="row pt-2 border-top border-secondary mt-2">
                <div class="col-4">
                  <small class="text-light d-block">Cost Cut</small>
                  <strong id="calcPercentDisplay" class="text-white">99%</strong>
                </div>
                <div class="col-4">
                  <small class="text-light d-block">Trees Saved</small>
                  <strong id="calcTreesDisplay" class="text-white">23.4 Trees</strong>
                </div>
                <div class="col-4">
                  <small class="text-light d-block">Dryer Power</small>
                  <strong id="calcDryerCostDisplay" class="text-white">₹1,890/yr</strong>
                </div>
              </div>
            </div>

            <div class="text-center mt-3">
              <a href="<?= htmlspecialchars($whySection['calc_btn_link']) ?>" class="btn btn-primary-custom btn-sm w-100">
                <i class="bi bi-calculator me-1"></i> <?= htmlspecialchars($whySection['calc_btn_text']) ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Product Gallery Section -->
  <section id="gallery" class="section-padding bg-navy-light">
    <div class="container">
      <div class="text-center mb-5">
        <div class="section-tag"><?= htmlspecialchars($gallerySection['tag_badge']) ?></div>
        <h2 class="section-title text-navy"><?= htmlspecialchars($gallerySection['title']) ?></h2>
        <p class="section-subtitle">
          <?= htmlspecialchars($gallerySection['subtitle']) ?>
        </p>
      </div>

      <div class="row g-4">
        <?php foreach ($galleryItems as $idx => $gItem): ?>
        <div class="col-lg-4 col-md-6">
          <div class="gallery-item"
               data-src="<?= htmlspecialchars($gItem['image_path']) ?>"
               data-title="<?= htmlspecialchars($gItem['modal_title']) ?>"
               data-category="<?= htmlspecialchars($gItem['category']) ?>"
               data-desc="<?= htmlspecialchars($gItem['description']) ?>"
               onclick="openGalleryCard(this, <?= (int)$idx ?>)">
            <img src="<?= htmlspecialchars($gItem['image_path']) ?>" alt="<?= htmlspecialchars($gItem['modal_title']) ?>" loading="lazy">
            <div class="gallery-hover-overlay">
              <i class="bi bi-zoom-in"></i>
              <span><?= htmlspecialchars($gItem['overlay_title']) ?></span>
              <small class="text-light"><?= htmlspecialchars($gItem['overlay_location']) ?></small>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 6. Contact / Enquiry Section -->
  <section id="contact" class="section-padding bg-navy-light">
    <div class="container">
      <div class="text-center mb-5">
        <div class="section-tag"><?= htmlspecialchars($contactSection['tag_badge']) ?></div>
        <h2 class="section-title text-navy"><?= htmlspecialchars($contactSection['title']) ?></h2>
        <p class="section-subtitle">
          <?= htmlspecialchars($contactSection['subtitle']) ?>
        </p>
      </div>

      <div class="row g-4 align-items-stretch">
        <!-- Contact Information Sidebar -->
        <div class="col-lg-4">
          <div class="enquiry-info-sidebar">
            <h4 class="text-white font-weight-bold mb-3"><?= htmlspecialchars($contactSection['sidebar_title']) ?></h4>
            <p class="text-light small mb-4">
              <?= htmlspecialchars($contactSection['sidebar_desc']) ?>
            </p>

            <?php
              $telHref = preg_replace('/[^0-9+]/', '', $contactSection['phone_value']);
              $waHref = preg_replace('/[^0-9]/', '', $contactSection['whatsapp_value']);
            ?>
            <div class="contact-quick-item">
              <div class="contact-quick-icon"><i class="bi bi-telephone-outbound"></i></div>
              <div>
                <small class="text-light d-block"><?= htmlspecialchars($contactSection['phone_label']) ?></small>
                <a href="tel:<?= htmlspecialchars($telHref) ?>" class="text-white font-weight-bold text-decoration-none"><?= htmlspecialchars($contactSection['phone_value']) ?></a>
              </div>
            </div>

            <div class="contact-quick-item">
              <div class="contact-quick-icon"><i class="bi bi-whatsapp"></i></div>
              <div>
                <small class="text-light d-block"><?= htmlspecialchars($contactSection['whatsapp_label']) ?></small>
                <a href="https://wa.me/<?= htmlspecialchars($waHref) ?>" target="_blank"
                  class="text-white font-weight-bold text-decoration-none"><?= htmlspecialchars($contactSection['whatsapp_value']) ?></a>
              </div>
            </div>

            <div class="contact-quick-item">
              <div class="contact-quick-icon"><i class="bi bi-envelope-at"></i></div>
              <div>
                <small class="text-light d-block"><?= htmlspecialchars($contactSection['email_label']) ?></small>
                <a href="mailto:<?= htmlspecialchars($contactSection['email_value']) ?>"
                  class="text-white font-weight-bold text-decoration-none"><?= htmlspecialchars($contactSection['email_value']) ?></a>
              </div>
            </div>

            <div class="contact-quick-item">
              <div class="contact-quick-icon"><i class="bi bi-geo-alt"></i></div>
              <div>
                <small class="text-light d-block"><?= htmlspecialchars($contactSection['address_label']) ?></small>
                <span class="text-white font-weight-bold"><?= htmlspecialchars($contactSection['address_value']) ?></span>
              </div>
            </div>

            <div class="contact-quick-item mb-0 mt-auto pt-3 border-top border-secondary">
              <div class="contact-quick-icon"><i class="bi bi-clock-history"></i></div>
              <div>
                <small class="text-light d-block"><?= htmlspecialchars($contactSection['hours_label']) ?></small>
                <span class="text-white font-weight-bold"><?= htmlspecialchars($contactSection['hours_value']) ?></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Enquiry & Quotation Form -->
        <div class="col-lg-8">
          <div class="enquiry-card">
            <h4 class="text-navy font-weight-bold mb-1"><?= htmlspecialchars($contactSection['form_title']) ?></h4>
            <p class="text-muted small mb-4"><?= htmlspecialchars($contactSection['form_subtitle']) ?></p>

            <form id="enquiryForm" novalidate>
              <div class="row g-3">
                <!-- Full Name -->
                <div class="col-md-6">
                  <label for="enquiryName" class="form-label">Full Name *</label>
                  <input type="text" class="form-control" id="enquiryName" placeholder="e.g. John Doe" required>
                  <div class="invalid-feedback">Please enter your full name (minimum 3 characters).</div>
                </div>

                <!-- Company Name -->
                <div class="col-md-6">
                  <label for="enquiryCompany" class="form-label">Company / Organization *</label>
                  <input type="text" class="form-control" id="enquiryCompany" placeholder="e.g. Acme Tech Corporation"
                    required>
                  <div class="invalid-feedback">Please enter your company or facility name.</div>
                </div>

                <!-- Mobile Number -->
                <div class="col-md-6">
                  <label for="enquiryMobile" class="form-label">Mobile Number *</label>
                  <input type="tel" class="form-control" id="enquiryMobile" placeholder="e.g. +91 92059 20583" required>
                  <div class="invalid-feedback">Please enter a valid phone number.</div>
                </div>

                <!-- Email Address -->
                <div class="col-md-6">
                  <label for="enquiryEmail" class="form-label">Business Email *</label>
                  <input type="email" class="form-control" id="enquiryEmail" placeholder="e.g. jdoe@company.com"
                    required>
                  <div class="invalid-feedback">Please enter a valid business email address.</div>
                </div>

                <!-- Product Interested In -->
                <div class="col-md-6">
                  <label for="enquiryProduct" class="form-label">Product Interested In *</label>
                  <select class="form-select" id="enquiryProduct" required>
                    <option value="" selected disabled>Select Hand Dryer Model...</option>
                    <!-- Options populated via script.js -->
                  </select>
                  <div class="invalid-feedback">Please select a hand dryer model.</div>
                </div>

                <!-- Quantity Required -->
                <div class="col-md-6">
                  <label for="enquiryQuantity" class="form-label">Estimated Quantity *</label>
                  <select class="form-select" id="enquiryQuantity" required>
                    <option value="" selected disabled>Select Estimated Units...</option>
                    <option value="1 - 5 Units (Sample / Small Office)">1 - 5 Units (Sample / Small Office)</option>
                    <option value="6 - 20 Units (Mid-size Facility)">6 - 20 Units (Mid-size Facility)</option>
                    <option value="21 - 50 Units (Large Commercial Building)">21 - 50 Units (Large Commercial Building)
                    </option>
                    <option value="50+ Units (Enterprise / Bulk Project)">50+ Units (Enterprise / Bulk Project)</option>
                    <option value="Distributorship / Resale Enquiry">Distributorship / Resale Enquiry</option>
                  </select>
                  <div class="invalid-feedback">Please select the estimated quantity.</div>
                </div>

                <!-- Application / Industry -->
                <div class="col-12">
                  <label for="enquiryIndustry" class="form-label">Industry / Installation Type</label>
                  <select class="form-select" id="enquiryIndustry">
                    <option value="Corporate Office">Corporate Office / IT Park</option>
                    <option value="Hotel & Restaurant">Hotel / Restaurant / Banquet</option>
                    <option value="Hospital & Healthcare">Hospital / Medical Clinic</option>
                    <option value="Shopping Mall">Shopping Mall / Retail Multiplex</option>
                    <option value="Airport & Transit">Airport / Metro / Railway Hub</option>
                    <option value="School & University">School / University / College</option>
                    <option value="Industrial & Factory">Industrial Facility / Factory</option>
                    <option value="Other Commercial Project">Other Commercial Facility</option>
                  </select>
                </div>

                <!-- Message / Project Details -->
                <div class="col-12">
                  <label for="enquiryMessage" class="form-label">Project Details & Delivery Requirements</label>
                  <textarea class="form-control" id="enquiryMessage" rows="3"
                    placeholder="Please mention site location, preferred delivery timeline, voltage/custom specifications, or installation assistance needed..."></textarea>
                </div>

                <!-- Submit Button -->
                <div class="col-12 mt-4">
                  <div id="enquiryServerError" class="alert alert-danger d-none mb-3" role="alert"></div>
                  <button type="submit" id="enquirySubmitBtn" class="btn btn-primary-custom w-100 py-3">
                    <i class="bi bi-send-fill me-2"></i> <?= htmlspecialchars($contactSection['form_btn_text']) ?>
                  </button>
                  <div class="text-center mt-2">
                    <small class="text-muted"><i class="bi bi-lock-fill text-teal"></i> <?= htmlspecialchars($contactSection['form_privacy_note']) ?></small>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. Footer Section -->
  <footer class="main-footer">
    <div class="container">
      <div class="row g-5">
        <!-- Col 1: About & Logo -->
        <div class="col-lg-4 col-md-6">
          <a href="#home" class="footer-logo-badge mb-3">
            <img src="<?= htmlspecialchars($footerSection['logo_path']) ?>?v=3" alt="Nature Hygiene" class="footer-brand-logo">
          </a>
          <p class="footer-desc mb-4">
            <?= nl2br(htmlspecialchars($footerSection['description'])) ?>
          </p>
          <div class="d-flex flex-wrap gap-2 text-white">
            <span class="badge bg-secondary p-2"><i class="<?= htmlspecialchars($footerSection['badge_1_icon']) ?> text-teal"></i> <?= htmlspecialchars($footerSection['badge_1_text']) ?></span>
            <span class="badge bg-secondary p-2"><i class="<?= htmlspecialchars($footerSection['badge_2_icon']) ?> text-teal"></i> <?= htmlspecialchars($footerSection['badge_2_text']) ?></span>
            <span class="badge bg-secondary p-2"><i class="<?= htmlspecialchars($footerSection['badge_3_icon']) ?> text-teal"></i> <?= htmlspecialchars($footerSection['badge_3_text']) ?></span>
          </div>
        </div>

        <!-- Col 2: Quick Links -->
        <div class="col-lg-2 col-md-6 col-6">
          <h5 class="footer-heading"><?= htmlspecialchars($footerSection['nav_heading']) ?></h5>
          <ul class="footer-links">
            <?php foreach ($footerNavLinks as $navL): ?>
              <li><a href="<?= htmlspecialchars($navL['url']) ?>"><i class="bi bi-chevron-right"></i> <?= htmlspecialchars($navL['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Col 3: Hand Dryer Categories -->
        <div class="col-lg-3 col-md-6 col-6">
          <h5 class="footer-heading"><?= htmlspecialchars($footerSection['cat_heading']) ?></h5>
          <ul class="footer-links">
            <?php foreach ($footerCatLinks as $catL): ?>
              <li><a href="<?= htmlspecialchars($catL['url']) ?>"><i class="bi bi-chevron-right"></i> <?= htmlspecialchars($catL['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Col 4: Contact Details -->
        <div class="col-lg-3 col-md-6">
          <h5 class="footer-heading"><?= htmlspecialchars($footerSection['contact_heading']) ?></h5>
          <?php $footerTel = preg_replace('/[^0-9+]/', '', $footerSection['phone']); ?>
          <ul class="footer-links">
            <li class="d-flex align-items-center gap-2 mb-2">
              <i class="bi bi-telephone-fill text-teal"></i>
              <a href="tel:<?= htmlspecialchars($footerTel) ?>"><?= htmlspecialchars($footerSection['phone']) ?></a>
            </li>
            <li class="d-flex align-items-center gap-2 mb-2">
              <i class="bi bi-envelope-fill text-teal"></i>
              <a href="mailto:<?= htmlspecialchars($footerSection['email']) ?>"><?= htmlspecialchars($footerSection['email']) ?></a>
            </li>
            <li class="d-flex align-items-center gap-2 mb-2">
              <i class="bi bi-globe text-teal"></i>
              <span><?= htmlspecialchars($footerSection['website']) ?></span>
            </li>
            <li class="d-flex align-items-start gap-2 mt-3">
              <i class="bi bi-geo-alt-fill text-teal mt-1"></i>
              <span><?= htmlspecialchars($footerSection['address']) ?></span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Copyright Notice -->
      <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
        <p class="mb-0">
          <a href="<?= htmlspecialchars($footerSection['copyright_link'] ?: '#') ?>" target="_blank" rel="noopener noreferrer"
            class="text-decoration-none" title="Visit Nature Hygiene Official Website">
            <?= htmlspecialchars($footerSection['copyright_text']) ?>
          </a>
        </p>
        <div class="d-flex gap-3 mt-2 mt-md-0">
          <a href="#privacy" class="text-decoration-none" style="color: #94a3b8;"
            data-bs-toggle="modal" data-bs-target="#privacyPolicyModal"><?= htmlspecialchars($footerSection['privacy_label']) ?></a>
          <span style="color: #94a3b8;">|</span>
          <a href="#terms" class="text-decoration-none" style="color: #94a3b8;"
            onclick="alert(<?= htmlspecialchars(json_encode($footerSection['terms_text'], JSON_UNESCAPED_UNICODE)) ?>)"><?= htmlspecialchars($footerSection['terms_label']) ?></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Privacy Policy & Grievance Officer Modal -->
  <div class="modal fade" id="privacyPolicyModal" tabindex="-1" aria-labelledby="privacyPolicyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
        <div class="modal-header border-bottom px-4 py-3" style="background: #0b1d33; color: #ffffff;">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-shield-lock-fill text-info fs-5"></i>
            <h5 class="modal-title fw-bold mb-0" id="privacyPolicyModalLabel"><?= htmlspecialchars($footerSection['privacy_label']) ?></h5>
          </div>
          <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 text-dark" style="line-height: 1.7; font-size: 0.95rem;">
          <?= nl2br(htmlspecialchars($footerSection['privacy_text'])) ?>
        </div>
        <div class="modal-footer bg-light border-top px-4 py-2">
          <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Product Details Dynamic Modal (E-Commerce Studio Format) -->
  <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-lg); overflow: hidden;">
        <div class="modal-header border-bottom bg-light px-4 py-3">
          <div class="d-flex align-items-center gap-2">
            <h5 class="modal-title text-navy font-weight-bold mb-0" id="productModalLabel">Product</h5>
          </div>
          <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0" id="productModalBody">
          <!-- Populated dynamically via script.js -->
        </div>
      </div>
    </div>
  </div>
  </div>
  </div>

  <!-- Gallery Lightbox Modal -->
  <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content bg-dark border-0 text-white" style="border-radius: var(--radius-lg); overflow: hidden;">
        <div class="position-absolute top-0 end-0 p-3" style="z-index: 10;">
          <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <div class="modal-body p-0">
          <img src="" id="galleryModalImg" class="w-100" style="max-height: 540px; object-fit: contain; background: #071527;"
            alt="Hand Dryer Installation View">
          <div class="p-4 bg-navy-dark" id="galleryModalCaption">
            <!-- Populated via script.js -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Form Submission Confirmation Modal -->
  <div class="modal fade" id="enquirySuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg text-center p-4" style="border-radius: var(--radius-lg);">
        <div class="modal-body">
          <div class="stat-icon mx-auto mb-3"
            style="width: 72px; height: 72px; font-size: 2.2rem; background: var(--accent-teal-light); color: var(--accent-teal); border-radius: 50%;">
            <i class="bi bi-check-circle-fill"></i>
          </div>
          <h3 class="text-navy font-weight-bold">Quotation Request Received!</h3>
          <p class="text-muted mt-2">
            Thank you, <strong id="successClientName" class="text-navy">Valued Client</strong>. Your automatic hand
            dryer quotation request has been assigned to our commercial engineering team.
          </p>
          <div class="p-3 bg-light rounded-3 text-start small mb-3">
            <div class="d-flex align-items-center gap-2 mb-1">
              <i class="bi bi-clock-history text-teal"></i>
              <span><strong>Turnaround Time:</strong> Formal pricing dispatched within 2 business hours.</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-file-earmark-pdf text-teal"></i>
              <span><strong>Submittals Included:</strong> Spec sheets, wiring diagrams, and bulk pricing.</span>
            </div>
          </div>
          <button type="button" class="btn btn-primary-custom w-100" data-bs-dismiss="modal">Got It, Thank You</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Product Modal Image Fullscreen Lightbox Overlay -->
  <div id="productImgLightbox" class="product-img-lightbox" onclick="closeProductLightbox()">
    <span class="lightbox-close-btn" title="Close (Esc)">&times;</span>
    <img id="productImgLightboxSrc" src="" alt="Zoomed Product View" onclick="event.stopPropagation()">
  </div>

  <!-- Floating WhatsApp Contact Button -->
  <a href="https://wa.me/918130817304" id="floatingWhatsApp" class="floating-whatsapp" target="_blank"
    rel="noopener noreferrer" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <!-- Floating Back to Top Button -->
  <div id="backToTopBtn" class="floating-back-to-top" title="Scroll to Top" aria-label="Scroll to Top">
    <i class="bi bi-chevron-up"></i>
  </div>

  <!-- jQuery 3.7.1 CDN -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <!-- Bootstrap 5.3.3 JS Bundle CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom Showcase Script -->
  <script>
    window.useFullProductPage = true;
    <?php if ($dynamicProductsForJs !== null): ?>
    window.dynamicHandDryersData = <?= json_encode($dynamicProductsForJs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
    <?php endif; ?>
    <?php if ($dynamicGalleryForJs !== null): ?>
    window.dynamicGalleryItems = <?= json_encode($dynamicGalleryForJs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
    <?php endif; ?>
    function openGalleryCard(cardEl, index) {
      const modalImg = document.getElementById("galleryModalImg");
      const modalCaption = document.getElementById("galleryModalCaption");
      const imgEl = cardEl ? cardEl.querySelector("img") : null;
      const src = (cardEl && cardEl.dataset.src) || (imgEl ? imgEl.getAttribute("src") : "");
      const title = (cardEl && cardEl.dataset.title) || "";
      const desc = (cardEl && cardEl.dataset.desc) || "";
      const category = (cardEl && cardEl.dataset.category) || "";

      if (src && modalImg) {
        modalImg.src = src;
        if (modalCaption) {
          modalCaption.innerHTML = "";
          const wrap = document.createElement("div");
          wrap.className = "d-flex justify-content-between align-items-center gap-3";
          const left = document.createElement("div");
          const h5 = document.createElement("h5");
          h5.className = "mb-1 text-white";
          h5.textContent = title;
          const p = document.createElement("p");
          p.className = "mb-0 text-light small";
          p.textContent = desc;
          left.appendChild(h5);
          left.appendChild(p);
          const badge = document.createElement("span");
          badge.className = "badge bg-teal px-3 py-2 text-dark font-weight-bold flex-shrink-0";
          badge.textContent = category;
          wrap.appendChild(left);
          wrap.appendChild(badge);
          modalCaption.appendChild(wrap);
        }
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById("galleryModal"));
        modal.show();
        return;
      }
      if (typeof openGalleryModal === "function") {
        openGalleryModal(index);
      }
    }
  </script>
  <script src="script.js?v=<?= @filemtime(__DIR__ . '/script.js') ?: time() ?>"></script>
</body>

</html>