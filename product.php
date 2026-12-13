<?php
require_once __DIR__ . '/config/db.php';

$slug = trim($_GET['id'] ?? '');
$product = null;
$otherProducts = [];

// Default Contact & Footer fallbacks
$contactSection = [
    'phone_value' => '+91 9205920583',
    'whatsapp_value' => '+91 8130817304',
    'email_value' => 'info@naturehygieneindia.com',
];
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
    ['label' => 'Home', 'url' => 'index.php#home'],
    ['label' => 'About Us', 'url' => 'index.php#about'],
    ['label' => 'Our Products', 'url' => 'index.php#products'],
    ['label' => 'Why Us', 'url' => 'index.php#why-choose'],
    ['label' => 'Installations', 'url' => 'index.php#gallery'],
    ['label' => 'Contact Us', 'url' => 'index.php#contact'],
];
$footerCatLinks = [
    ['label' => 'Automatic Jet Hand Dryers', 'url' => 'index.php#products'],
    ['label' => 'High-Speed Jet Dryers', 'url' => 'index.php#products'],
    ['label' => 'Sensor-Based Touchless', 'url' => 'index.php#products'],
    ['label' => 'Wall-Mounted ADA Dryers', 'url' => 'index.php#products'],
    ['label' => '304 Stainless Steel Units', 'url' => 'index.php#products'],
    ['label' => 'Heavy-Duty Industrial Dryers', 'url' => 'index.php#products'],
];

if (isset($pdo) && $pdo) {
    try {
        if (!empty($slug)) {
            $st = $pdo->prepare("SELECT * FROM `products` WHERE `slug` = ? AND `is_active` = 1 LIMIT 1");
            $st->execute([$slug]);
            $product = $st->fetch();
        }
        if (!$product) {
            $product = $pdo->query("SELECT * FROM `products` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC LIMIT 1")->fetch();
        }
        if ($product) {
            $stOthers = $pdo->prepare("SELECT * FROM `products` WHERE `is_active` = 1 AND `id` != ? ORDER BY `sort_order` ASC, `id` ASC LIMIT 3");
            $stOthers->execute([$product['id']]);
            $otherProducts = $stOthers->fetchAll();
        }

        $dbContactSec = $pdo->query("SELECT * FROM `contact_section` LIMIT 1")->fetch();
        if ($dbContactSec) $contactSection = array_merge($contactSection, $dbContactSec);

        $dbFooterSec = $pdo->query("SELECT * FROM `footer_section` LIMIT 1")->fetch();
        if ($dbFooterSec) $footerSection = array_merge($footerSection, $dbFooterSec);

        $dbFooterLinks = $pdo->query("SELECT * FROM `footer_links` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
        if ($dbFooterLinks !== false) {
            $footerNavLinks = [];
            $footerCatLinks = [];
            foreach ($dbFooterLinks as $fl) {
                $url = $fl['url'];
                if (strpos($url, '#') === 0) $url = 'index.php' . $url;
                $fl['url'] = $url;
                if ($fl['column_group'] === 'categories') $footerCatLinks[] = $fl;
                else $footerNavLinks[] = $fl;
            }
        }
    } catch (Exception $e) {
        // Fallback gracefully
    }
}

if (!$product) {
    $product = [
        'slug' => 'hd-1800-ea',
        'display_title' => 'Hand Dryer HD-1800 EA',
        'usage_label' => '0-100 usage per day',
        'name' => 'Automatic Hand Dryer in ABS Body',
        'model_no' => 'Model: HD-1800 EA',
        'price' => '₹2,850',
        'orig_price' => '₹3,999',
        'image_path' => 'images/Hand%20Dryer%20HD-1800%20EA.png',
        'gallery_images_json' => json_encode(['images/hd-1800ea-real.jpg', 'images/hd-1800ea-washroom.jpg']),
        'drying_time' => '10 - 12 Seconds',
        'air_speed' => '85 m/s',
        'power_supply' => '1800W Smart Thermal',
        'noise_level' => '65 dB Whisper Quiet',
        'material' => 'High-Impact Glossy Fire-Retardant ABS',
        'motor' => 'High-Efficiency Brushless Thermal Motor',
        'filtration' => 'Antimicrobial Dust & Hygiene Pre-Filter',
        'dimensions' => '260 x 240 x 165 mm',
        'drain_tank' => 'Splash-Free Curved Bottom Outlet',
        'sensor_type' => 'Touch-Free Infrared Sensor (0.2s Activation)',
        'warranty' => '1 Year Comprehensive Warranty',
        'short_desc' => "Nature Hygiene's sleek glossy white ABS automatic hand dryer with instant touchless infrared activation.",
        'full_desc' => 'The Nature Hygiene Hand Dryer HD-1800 EA delivers dependable, hygienic touch-free drying for corporate offices, clinics, cafes, and modern washrooms with 0-100 daily uses.',
        'features_json' => json_encode(['100% touch-free infrared sensor with instant 0.2s activation'])
    ];
}

$galleryImgs = json_decode($product['gallery_images_json'] ?: '[]', true);
if (!is_array($galleryImgs) || empty($galleryImgs)) {
    $galleryImgs = [$product['image_path']];
}
$features = json_decode($product['features_json'] ?: '[]', true);
if (!is_array($features)) $features = [];

$modelCode = trim(str_replace('Model:', '', $product['model_no']));
$materialPrefix = explode(' ', trim($product['material']))[0] ?? '';
$waNumber = preg_replace('/[^0-9]/', '', $contactSection['whatsapp_value']);
$telNumber = preg_replace('/[^0-9+]/', '', $contactSection['phone_value']);
$waText = rawurlencode("Hello! I want pricing & details for {$product['name']} ({$product['model_no']}).");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($modelCode) ?>) — Nature Hygiene</title>

  <link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%230b1d33'/><path d='M30 65 Q50 30 70 65' stroke='%2300b894' stroke-width='8' fill='none' stroke-linecap='round'/><circle cx='50' cy='35' r='8' fill='%2300b894'/></svg>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="style.css?v=7">
  <link rel="stylesheet" href="product.css?v=2">
</head>
<body>

  <!-- Top Trust & Quick Contact Bar -->
  <div class="top-bar d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-4">
        <span><i class="bi bi-shield-check text-teal me-1"></i> ISO 9001:2018 &amp; CE Certified Hand Dryers</span>
        <span><i class="bi bi-patch-check text-teal me-1"></i> INDIA'S TRUSTED HYGIENE SOLUTIONS PARTNER</span>
      </div>
      <div class="d-flex align-items-center gap-3">
        <a href="tel:<?= htmlspecialchars($telNumber) ?>" class="text-decoration-none">
          <i class="bi bi-telephone-fill text-teal me-1"></i> Sales Desk: <?= htmlspecialchars($contactSection['phone_value']) ?>
        </a>
        <span class="text-secondary">|</span>
        <a href="mailto:<?= htmlspecialchars($contactSection['email_value']) ?>" class="text-decoration-none">
          <i class="bi bi-envelope-fill text-teal me-1"></i> <?= htmlspecialchars($contactSection['email_value']) ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Main Navigation Bar -->
  <nav id="navbarMain" class="navbar navbar-expand-lg main-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand-logo" href="index.php#home">
        <img src="images/Logo.png?v=3" alt="Nature Hygiene" class="site-brand-logo">
      </a>

      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
        data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="index.php#home">Home</a></li>
          <li class="nav-divider d-none d-lg-flex" aria-hidden="true">|</li>
          <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
          <li class="nav-divider d-none d-lg-flex" aria-hidden="true">|</li>
          <li class="nav-item"><a class="nav-link active" href="index.php#products">Products</a></li>
          <li class="nav-divider d-none d-lg-flex" aria-hidden="true">|</li>
          <li class="nav-item"><a class="nav-link" href="index.php#why-choose">Why Us</a></li>
          <li class="nav-divider d-none d-lg-flex" aria-hidden="true">|</li>
          <li class="nav-item"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
          <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <a class="btn btn-primary-custom btn-sm-custom" href="index.php?quote=<?= urlencode($product['slug']) ?>#contact">
              <i class="bi bi-file-earmark-text"></i> Get a Quote
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- 1. Breadcrumb Header Banner -->
  <section class="product-header-banner">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="product-breadcrumb">
        <a href="index.php#home">Home</a>
        <span class="breadcrumb-sep">&gt;&gt;</span>
        <a href="index.php#products">Our Hand Dryer Range</a>
        <span class="breadcrumb-sep">&gt;&gt;</span>
        <span class="breadcrumb-current"><?= htmlspecialchars($product['name']) ?><?= $materialPrefix ? ' (' . htmlspecialchars($materialPrefix) . ')' : '' ?></span>
      </div>
      <a href="index.php#products" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Back to All Models
      </a>
    </div>
  </section>

  <!-- 2. Main Two-Column Product Showcase Section -->
  <section class="product-detail-section">
    <div class="container">
      <div class="row g-5 align-items-start">

        <!-- Left Column: Product Gallery -->
        <div class="col-lg-5 col-md-6">
          <div class="gallery-wrapper">
            <div class="main-image-card" id="pageMainImgCard" style="height: auto; min-height: 320px; max-height: 520px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; display: flex; align-items: center; justify-content: center; position: relative; padding: 14px; overflow: hidden;" title="Hover to zoom, click to view fullscreen">
              <button type="button" class="gallery-fullscreen-btn" onclick="openProductLightbox(currentGalleryIdx)" title="View Fullscreen">
                <i class="bi bi-arrows-fullscreen"></i>
              </button>
              <img id="pageMainProductImg" src="<?= htmlspecialchars($galleryImgs[0]) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: auto; max-width: 100%; max-height: 460px; object-fit: contain;">
              <div class="zoom-indicator-badge" id="pageZoomBadge"><i class="bi bi-search"></i> Hover to zoom</div>
            </div>

            <!-- Multiple Thumbnail Images -->
            <div class="thumbnail-strip mt-3" id="pageThumbStrip">
              <?php foreach ($galleryImgs as $idx => $imgUrl): ?>
                <div class="thumb-item <?= $idx === 0 ? 'active' : '' ?>" onclick="switchPageGalleryImg(<?= htmlspecialchars(json_encode($imgUrl)) ?>, this, <?= (int)$idx ?>)" title="View <?= $idx + 1 ?>">
                  <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($product['name']) ?> view <?= $idx + 1 ?>">
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Brochure Preview & Download Trigger -->
            <?php
              $hasUploadedBrochure = !empty($product['brochure_path']);
              $brochureExt = $hasUploadedBrochure ? strtolower(pathinfo($product['brochure_path'], PATHINFO_EXTENSION)) : '';
              $isBrochureImage = in_array($brochureExt, ['jpg', 'jpeg', 'png', 'webp']);
              $brochureUrl = $hasUploadedBrochure
                  ? $product['brochure_path']
                  : ('brochure.php?id=' . urlencode($product['slug']));
            ?>
            <div class="mt-3 pt-1">
              <button type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#brochurePreviewModal"
                      class="btn btn-outline-dark w-100 rounded-3 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2"
                      style="border-color: #cbd5e1; color: #0b1d33; background: #f8fafc;">
                <i class="bi bi-file-earmark-arrow-down-fill text-teal fs-5"></i>
                <span>Download Brochure</span>
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 ms-1" style="font-size: 0.72rem;">Preview &amp; Download</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Right Column: Product Information -->
        <div class="col-lg-7 col-md-6">
          <div class="product-info-wrap">
            <h1 class="fw-bold text-navy mb-1" style="font-size: 1.9rem; line-height: 1.3;"><?= htmlspecialchars($product['name']) ?></h1>
            <p class="text-muted small fw-semibold mb-2"><?= htmlspecialchars($product['model_no']) ?></p>

            <!-- Price & GST Notice -->
            <div class="my-3">
              <div class="d-flex align-items-baseline gap-2 mb-1">
                <span class="fs-2 fw-bolder text-dark"><?= htmlspecialchars($product['price']) ?></span>
                <?php if (!empty($product['orig_price'])): ?>
                  <del class="text-muted small"><?= htmlspecialchars($product['orig_price']) ?></del>
                <?php endif; ?>
              </div>
              <div class="gst-notice-badge">
                <i class="bi bi-check2-circle"></i>
                <span>18% GST will be applicable on the price</span>
              </div>
            </div>

            <!-- Full Description -->
            <?php $displayDesc = !empty($product['full_desc']) ? $product['full_desc'] : ($product['short_desc'] ?? ''); ?>
            <?php if (!empty($displayDesc)): ?>
              <p class="text-muted mb-4" style="font-size: 1rem; line-height: 1.65;">
                <?= nl2br(htmlspecialchars($displayDesc)) ?>
              </p>
            <?php endif; ?>

            <!-- Trust & Delivery Highlights -->
            <div class="trust-badges-strip mt-3">
              <div class="trust-badge-item">
                <i class="bi bi-shield-check"></i>
                <div>
                  <strong>1 Year Comprehensive Warranty</strong>
                  <span>Comprehensive Coverage</span>
                </div>
              </div>
              <div class="trust-badge-item">
                <i class="bi bi-truck"></i>
                <div>
                  <strong>Estimated Delivery : 2-4 Days</strong>
                  <span>Pan-India Fast Dispatch</span>
                </div>
              </div>
              <div class="trust-badge-item">
                <i class="bi bi-arrow-repeat"></i>
                <div>
                  <strong>10 Days Return/Replacement/Refund assurance</strong>
                  <span>100% Buyer Protection</span>
                </div>
              </div>
              <div class="trust-badge-item">
                <i class="bi bi-patch-check"></i>
                <div>
                  <strong>100% Original Product</strong>
                  <span>Direct Brand Genuine</span>
                </div>
              </div>
            </div>

            <!-- Payment Options -->
            <div class="payment-options-strip">
              <span class="payment-options-label">Payment Options</span>
              <div class="payment-options-logos">
                <a href="bank-details.php?from=<?= urlencode($product['slug']) ?>" target="_blank" rel="noopener noreferrer" title="Click to view YES Bank Details PDF" style="display: inline-block; cursor: pointer;">
                  <img src="images/payment-options-logos@2x.png" alt="Payment Options: VISA, MasterCard, Paytm, Net Banking" height="25">
                </a>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- 3. Specifications, Features & Video Link Tabs Section -->
  <?php
    $rawVideoUrl = trim($product['video_url'] ?? '');
    $videoEmbedUrl = '';
    $videoMode = 'empty';
    if (!empty($rawVideoUrl)) {
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', $rawVideoUrl, $ym)) {
            $videoMode = 'iframe';
            $videoEmbedUrl = 'https://www.youtube.com/embed/' . $ym[1] . '?rel=0';
        } elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $rawVideoUrl, $vm)) {
            $videoMode = 'iframe';
            $videoEmbedUrl = 'https://player.vimeo.com/video/' . $vm[1];
        } elseif (preg_match('~\.(mp4|webm|ogg)(\?.*)?$~i', $rawVideoUrl)) {
            $videoMode = 'video';
            $videoEmbedUrl = $rawVideoUrl;
        } else {
            $videoMode = 'link';
            $videoEmbedUrl = $rawVideoUrl;
        }
    }
  ?>
  <section class="py-5 bg-white border-top">
    <div class="container">
      <div class="custom-product-tabs" role="tablist">
        <button class="tab-nav-btn active" id="pageTabSpecsBtn" type="button" onclick="switchPageTab('specs')">
          Specifications
        </button>
        <button class="tab-nav-btn" id="pageTabFeaturesBtn" type="button" onclick="switchPageTab('features')">
          Features
        </button>
        <button class="tab-nav-btn" id="pageTabVideoBtn" type="button" onclick="switchPageTab('video')">
          <i class="bi bi-play-circle-fill text-danger me-1"></i> Video Link
        </button>
      </div>

      <!-- Tab 1: Specifications -->
      <div id="pageTabSpecsPane">
        <h5 class="tab-pane-heading">Model No: <?= htmlspecialchars($modelCode) ?></h5>
        <div class="spec-table-card">
          <div class="table-responsive">
            <table class="table-custom-specs">
              <thead>
                <tr>
                  <th>Specification</th>
                  <th>Value</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  if (($product['slug'] ?? '') === 'hd-sl150') {
                    $specRows = [
                      'Body:' => $product['material'] ?? '',
                      'Product Size:' => $product['dimensions'] ?? '',
                      'Input Voltage:' => $product['rated_voltage'] ?? '',
                      'Drying Time:' => $product['drying_time'] ?? '',
                      'Sensor Range:' => $product['sensor_type'] ?? '',
                      'Noise Level:' => $product['noise_level'] ?? '',
                      'Motor:' => $product['motor'] ?? '',
                      'Protection Level:' => $product['waterproof_class'] ?? '',
                      'Installation Type:' => !empty($product['installation_type']) ? $product['installation_type'] : 'Wall-Mounted with Heavy-Duty Backplate',
                    ];
                  } elseif (($product['slug'] ?? '') === 'hd-ig500') {
                    $specRows = [
                      'Rated Voltage:' => $product['rated_voltage'] ?? '',
                      'Rated Frequency:' => $product['rated_frequency'] ?? '',
                      'Air Speed:' => $product['air_speed'] ?? '',
                      'Auto Cut Off:' => $product['auto_cut_off'] ?? '',
                      'Drying Time:' => $product['drying_time'] ?? '',
                      'Power Variable:' => $product['power_supply'] ?? '',
                      'Material:' => $product['material'] ?? '',
                      'Motor Speed:' => $product['motor'] ?? '',
                      'Installation Type:' => !empty($product['installation_type']) ? $product['installation_type'] : 'Wall-Mounted with Heavy-Duty Backplate',
                    ];
                  } else {
                    $specRows = [
                      'Material:' => $product['material'] ?? '',
                      'Product Size:' => $product['dimensions'] ?? '',
                      'Drying Time:' => $product['drying_time'] ?? '',
                      'Air Injection Rate:' => $product['air_speed'] ?? '',
                      'Motor Rate (RPM):' => $product['motor'] ?? '',
                      'Rated Power:' => $product['power_supply'] ?? '',
                      'Rated Voltage:' => $product['rated_voltage'] ?? '',
                      'Rated Frequency:' => $product['rated_frequency'] ?? '',
                      'Rated Current:' => $product['rated_current'] ?? '',
                      'Noise Level:' => $product['noise_level'] ?? '',
                      'Protection Class:' => $product['protection_class'] ?? '',
                      'Water-Proof Class:' => $product['waterproof_class'] ?? '',
                      'Auto Cut Off:' => $product['auto_cut_off'] ?? '',
                      'Air Filtration:' => $product['filtration'] ?? '',
                      'Sensor Technology:' => $product['sensor_type'] ?? '',
                      'Drain / Drip Control:' => $product['drain_tank'] ?? '',
                      'Installation Type:' => !empty($product['installation_type']) ? $product['installation_type'] : 'Wall-Mounted with Heavy-Duty Backplate',
                    ];
                  }
                  foreach ($specRows as $sLabel => $sVal):
                    if (trim((string)$sVal) === '') continue;
                ?>
                  <tr><td class="spec-name"><?= htmlspecialchars($sLabel) ?></td><td class="spec-val"><?= htmlspecialchars($sVal) ?></td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Tab 2: Features -->
      <div id="pageTabFeaturesPane" class="d-none">
        <h5 class="tab-pane-heading">Key Engineering Features</h5>
        <div class="features-grid">
          <?php foreach ($features as $f): ?>
            <div class="feature-box-card">
              <div class="feature-icon-circle"><i class="bi bi-check2-circle"></i></div>
              <h5><?= htmlspecialchars($f) ?></h5>
              <p>Designed and built for continuous commercial operation, maximum user hygiene, and reliable multi-year washroom performance.</p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Tab 3: Video Link -->
      <div id="pageTabVideoPane" class="d-none">
        <h5 class="tab-pane-heading">Product Video Demonstration</h5>
        <div class="p-4 bg-light border rounded-4" style="max-width: 860px;">
          <?php if ($videoMode === 'iframe'): ?>
            <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm bg-dark mb-3">
              <iframe id="productVideoIframe" data-src="<?= htmlspecialchars($videoEmbedUrl) ?>" src="about:blank" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen allow="autoplay; encrypted-media"></iframe>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
              <div class="small text-muted">
                <div><i class="bi bi-play-btn-fill text-danger me-1"></i> <strong><?= htmlspecialchars($product['name']) ?></strong> (<?= htmlspecialchars($modelCode) ?>)</div>
                <div class="mt-1">Preview Link: <a href="<?= htmlspecialchars($rawVideoUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-primary"><?= htmlspecialchars($rawVideoUrl) ?></a></div>
              </div>
              <a href="<?= htmlspecialchars($rawVideoUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary-custom btn-sm px-4">
                <i class="bi bi-box-arrow-up-right me-1"></i> Open Video Link
              </a>
            </div>
          <?php elseif ($videoMode === 'video'): ?>
            <div class="rounded-3 overflow-hidden bg-black mb-3">
              <video id="productVideoPlayer" controls class="w-100" style="max-height: 480px;">
                <source src="<?= htmlspecialchars($videoEmbedUrl) ?>">
              </video>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
              <small class="text-muted"><?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($modelCode) ?>)</small>
              <a href="<?= htmlspecialchars($rawVideoUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary-custom btn-sm px-4">
                <i class="bi bi-box-arrow-up-right me-1"></i> Open Video Link
              </a>
            </div>
          <?php elseif ($videoMode === 'link'): ?>
            <div class="p-4 text-center bg-white rounded-3 border">
              <i class="bi bi-play-circle-fill text-danger" style="font-size: 3rem;"></i>
              <h5 class="fw-bold mt-3 text-navy">Watch Product Video</h5>
              <p class="text-muted small mb-4">Click below to open the demonstration video for <?= htmlspecialchars($product['name']) ?>.</p>
              <a href="<?= htmlspecialchars($videoEmbedUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary-custom px-4">
                <i class="bi bi-box-arrow-up-right me-1"></i> Open Video Link
              </a>
            </div>
          <?php else: ?>
            <div class="p-4 text-center bg-white rounded-3 border">
              <i class="bi bi-camera-video text-muted" style="font-size: 3rem;"></i>
              <h5 class="fw-bold mt-3 text-navy">Product Demo Video Coming Soon</h5>
              <p class="text-muted small mb-4">We are currently updating the video demonstration for <?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($modelCode) ?>). You can request a live video demo on WhatsApp right away.</p>
              <a href="https://wa.me/<?= htmlspecialchars($waNumber) ?>?text=<?= $waText ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success rounded-pill px-4">
                <i class="bi bi-whatsapp me-1"></i> Request Demo Video on WhatsApp
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Other Hand Dryers Strip -->
  <?php if (!empty($otherProducts)): ?>
  <section class="section-padding bg-navy-light">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
          <span class="section-tag">Explore More</span>
          <h3 class="text-navy fw-bold mb-0">Other Commercial Hand Dryers</h3>
        </div>
        <a href="index.php#products" class="btn btn-navy-outline btn-sm">View Complete Range</a>
      </div>
      <div class="row g-3">
        <?php foreach ($otherProducts as $op): ?>
          <div class="col-lg-4 col-md-6">
            <a href="product.php?id=<?= urlencode($op['slug']) ?>" class="text-decoration-none">
              <div class="dryer-showcase-card" style="cursor: pointer;">
                <img src="<?= htmlspecialchars($op['image_path']) ?>" alt="<?= htmlspecialchars($op['display_title']) ?>" class="dryer-card-bg">
                <div class="dryer-card-vignette"></div>
                <div class="dryer-card-footer-info">
                  <div>
                    <h4 class="dryer-card-heading"><?= htmlspecialchars($op['display_title']) ?></h4>
                    <p class="dryer-card-sub"><?= htmlspecialchars($op['usage_label']) ?></p>
                  </div>
                  <div class="dryer-card-actions">
                    <span class="dryer-action-btn"><i class="bi bi-eye"></i> View</span>
                  </div>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Dynamic Footer Section -->
  <footer class="main-footer">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4 col-md-6">
          <a href="index.php#home" class="footer-logo-badge mb-3">
            <img src="<?= htmlspecialchars($footerSection['logo_path']) ?>?v=3" alt="Nature Hygiene" class="footer-brand-logo">
          </a>
          <p class="footer-desc mb-4"><?= nl2br(htmlspecialchars($footerSection['description'])) ?></p>
          <div class="d-flex flex-wrap gap-2 text-white">
            <span class="badge bg-secondary p-2"><i class="<?= htmlspecialchars($footerSection['badge_1_icon']) ?> text-teal"></i> <?= htmlspecialchars($footerSection['badge_1_text']) ?></span>
            <span class="badge bg-secondary p-2"><i class="<?= htmlspecialchars($footerSection['badge_2_icon']) ?> text-teal"></i> <?= htmlspecialchars($footerSection['badge_2_text']) ?></span>
            <span class="badge bg-secondary p-2"><i class="<?= htmlspecialchars($footerSection['badge_3_icon']) ?> text-teal"></i> <?= htmlspecialchars($footerSection['badge_3_text']) ?></span>
          </div>
        </div>
        <div class="col-lg-2 col-md-6 col-6">
          <h5 class="footer-heading"><?= htmlspecialchars($footerSection['nav_heading']) ?></h5>
          <ul class="footer-links">
            <?php foreach ($footerNavLinks as $navL): ?>
              <li><a href="<?= htmlspecialchars($navL['url']) ?>"><i class="bi bi-chevron-right"></i> <?= htmlspecialchars($navL['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 col-6">
          <h5 class="footer-heading"><?= htmlspecialchars($footerSection['cat_heading']) ?></h5>
          <ul class="footer-links">
            <?php foreach ($footerCatLinks as $catL): ?>
              <li><a href="<?= htmlspecialchars($catL['url']) ?>"><i class="bi bi-chevron-right"></i> <?= htmlspecialchars($catL['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5 class="footer-heading"><?= htmlspecialchars($footerSection['contact_heading']) ?></h5>
          <?php $footerTel = preg_replace('/[^0-9+]/', '', $footerSection['phone']); ?>
          <ul class="footer-links">
            <li class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-telephone-fill text-teal"></i> <a href="tel:<?= htmlspecialchars($footerTel) ?>"><?= htmlspecialchars($footerSection['phone']) ?></a></li>
            <li class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-envelope-fill text-teal"></i> <a href="mailto:<?= htmlspecialchars($footerSection['email']) ?>"><?= htmlspecialchars($footerSection['email']) ?></a></li>
            <li class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-globe text-teal"></i> <span><?= htmlspecialchars($footerSection['website']) ?></span></li>
            <li class="d-flex align-items-start gap-2 mt-3"><i class="bi bi-geo-alt-fill text-teal mt-1"></i> <span><?= htmlspecialchars($footerSection['address']) ?></span></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
        <p class="mb-0">
          <a href="<?= htmlspecialchars($footerSection['copyright_link'] ?: '#') ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
            <?= htmlspecialchars($footerSection['copyright_text']) ?>
          </a>
        </p>
        <div class="d-flex gap-3 mt-2 mt-md-0">
          <a href="#privacy" class="text-decoration-none" style="color: #94a3b8;" data-bs-toggle="modal" data-bs-target="#privacyPolicyModal"><?= htmlspecialchars($footerSection['privacy_label']) ?></a>
          <span style="color: #94a3b8;">|</span>
          <a href="#terms" class="text-decoration-none" style="color: #94a3b8;" onclick="alert(<?= htmlspecialchars(json_encode($footerSection['terms_text'], JSON_UNESCAPED_UNICODE)) ?>)"><?= htmlspecialchars($footerSection['terms_label']) ?></a>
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

  <!-- Brochure Preview & Download Modal (Vertical One-by-One Portrait Pages) -->
  <div class="modal fade" id="brochurePreviewModal" tabindex="-1" aria-labelledby="brochurePreviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 780px; width: 95%;">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
        <div class="modal-header bg-light border-bottom px-4 py-3">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-text-fill text-teal fs-5"></i>
            <h5 class="modal-title text-navy fw-bold mb-0" id="brochurePreviewLabel">
              Brochure Preview — <?= htmlspecialchars($product['name']) ?>
            </h5>
          </div>
          <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body p-0" style="background: #e2e8f0;">
          <?php if ($hasUploadedBrochure && $isBrochureImage): ?>
            <div class="p-4 text-center">
              <img src="<?= htmlspecialchars($product['brochure_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?> Brochure" class="img-fluid rounded shadow-sm" style="max-height: 78vh; object-fit: contain;">
            </div>
          <?php elseif ($hasUploadedBrochure): ?>
            <div id="pdfCatalogueReader" data-pdf-url="<?= htmlspecialchars($product['brochure_path']) ?>" style="padding: 20px 14px; min-height: 74vh; display: flex; flex-direction: column; align-items: center; gap: 18px;">
              <div id="pdfCatalogueLoader" class="text-center py-5 text-secondary">
                <div class="spinner-border text-primary mb-2" role="status"></div>
                <div class="small fw-semibold">Loading catalogue pages...</div>
              </div>
            </div>
          <?php else: ?>
            <iframe id="brochurePreviewIframe" src="brochure.php?id=<?= urlencode($product['slug']) ?>&amp;embed=1" style="width: 100%; height: 78vh; border: none; display: block; background: #ffffff;"></iframe>
          <?php endif; ?>
        </div>

        <div class="modal-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">
            <i class="bi bi-check-circle-fill text-success me-1"></i>
            <?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($modelCode) ?>)
          </small>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Close</button>
            <?php if ($hasUploadedBrochure): ?>
              <a href="brochure.php?id=<?= urlencode($product['slug']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <i class="bi bi-box-arrow-up-right me-1"></i> Open in New Tab
              </a>
              <a href="<?= htmlspecialchars($product['brochure_path']) ?>" download class="btn btn-primary-custom btn-sm px-4">
                <i class="bi bi-download me-1"></i> Download Brochure
              </a>
            <?php else: ?>
              <a href="brochure.php?id=<?= urlencode($product['slug']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <i class="bi bi-box-arrow-up-right me-1"></i> Open Full Page
              </a>
              <button type="button" onclick="printBrochureFromModal()" class="btn btn-primary-custom btn-sm px-4">
                <i class="bi bi-download me-1"></i> Download / Save PDF
              </button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Fullscreen Image Lightbox Overlay -->
  <div id="productImgLightbox" class="product-img-lightbox" onclick="closeProductLightbox()" style="padding: 16px;">
    <span class="lightbox-close-btn" title="Close (Esc)">&times;</span>
    <?php if (count($galleryImgs) > 1): ?>
      <button type="button" onclick="event.stopPropagation(); stepProductLightbox(-1)" class="btn btn-dark bg-opacity-75 border border-secondary rounded-circle position-absolute start-0 ms-3 ms-md-4 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; z-index: 10;" title="Previous Image">
        <i class="bi bi-chevron-left fs-5 text-white"></i>
      </button>
    <?php endif; ?>
    <img id="productImgLightboxSrc" src="" alt="Zoomed Product View" onclick="event.stopPropagation()" style="max-width: 95vw; max-height: 92vh; width: auto; height: auto; object-fit: contain;">
    <?php if (count($galleryImgs) > 1): ?>
      <button type="button" onclick="event.stopPropagation(); stepProductLightbox(1)" class="btn btn-dark bg-opacity-75 border border-secondary rounded-circle position-absolute end-0 me-3 me-md-4 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; z-index: 10;" title="Next Image">
        <i class="bi bi-chevron-right fs-5 text-white"></i>
      </button>
      <div id="productLightboxCounter" class="position-absolute bottom-0 mb-3 px-3 py-1 rounded-pill bg-dark bg-opacity-75 text-white small border border-secondary" style="z-index: 10;">1 / <?= count($galleryImgs) ?></div>
    <?php endif; ?>
  </div>

  <!-- Floating WhatsApp Contact Button -->
  <a href="https://wa.me/<?= htmlspecialchars($waNumber) ?>?text=<?= $waText ?>" class="floating-whatsapp" target="_blank" rel="noopener noreferrer" title="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const productGalleryImages = <?= json_encode(array_values($galleryImgs), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
    let currentGalleryIdx = 0;

    function switchPageGalleryImg(imgSrc, element, idx) {
      if (typeof idx === "number") {
        currentGalleryIdx = idx;
      }
      const mainImg = document.getElementById("pageMainProductImg");
      const card = document.getElementById("pageMainImgCard");
      const badge = document.getElementById("pageZoomBadge");
      if (mainImg) {
        mainImg.style.transform = "scale(1)";
        mainImg.style.transformOrigin = "center center";
        if (card) card.classList.remove("is-zoomed");
        if (badge) {
          badge.innerHTML = '<i class="bi bi-search"></i> Hover to zoom';
          badge.classList.remove("active");
        }
        mainImg.style.opacity = "0.4";
        setTimeout(() => {
          mainImg.src = imgSrc;
          mainImg.style.opacity = "1";
        }, 120);
      }
      document.querySelectorAll("#pageThumbStrip .thumb-item").forEach(t => t.classList.remove("active"));
      if (element) element.classList.add("active");
    }

    function switchPageTab(tabName) {
      const specsBtn = document.getElementById("pageTabSpecsBtn");
      const featsBtn = document.getElementById("pageTabFeaturesBtn");
      const videoBtn = document.getElementById("pageTabVideoBtn");
      const specsPane = document.getElementById("pageTabSpecsPane");
      const featsPane = document.getElementById("pageTabFeaturesPane");
      const videoPane = document.getElementById("pageTabVideoPane");
      const videoIframe = document.getElementById("productVideoIframe");
      const videoPlayer = document.getElementById("productVideoPlayer");

      [specsBtn, featsBtn, videoBtn].forEach(b => b && b.classList.remove("active"));
      [specsPane, featsPane, videoPane].forEach(p => p && p.classList.add("d-none"));

      if (tabName === "specs") {
        if (specsBtn) specsBtn.classList.add("active");
        if (specsPane) specsPane.classList.remove("d-none");
      } else if (tabName === "features") {
        if (featsBtn) featsBtn.classList.add("active");
        if (featsPane) featsPane.classList.remove("d-none");
      } else if (tabName === "video") {
        if (videoBtn) videoBtn.classList.add("active");
        if (videoPane) videoPane.classList.remove("d-none");
        if (videoIframe && videoIframe.dataset.src && videoIframe.getAttribute("src") !== videoIframe.dataset.src) {
          videoIframe.setAttribute("src", videoIframe.dataset.src);
        }
      }

      if (tabName !== "video") {
        if (videoIframe && videoIframe.getAttribute("src") !== "about:blank") {
          videoIframe.setAttribute("src", "about:blank");
        }
        if (videoPlayer) videoPlayer.pause();
      }
    }

    function openProductLightbox(idxOrSrc) {
      const lightbox = document.getElementById("productImgLightbox");
      if (!lightbox) return;
      if (typeof idxOrSrc === "number" && productGalleryImages.length > 0) {
        currentGalleryIdx = (idxOrSrc + productGalleryImages.length) % productGalleryImages.length;
        document.getElementById("productImgLightboxSrc").src = productGalleryImages[currentGalleryIdx];
      } else {
        document.getElementById("productImgLightboxSrc").src = idxOrSrc;
      }
      const counterEl = document.getElementById("productLightboxCounter");
      if (counterEl && productGalleryImages.length > 0) {
        counterEl.textContent = (currentGalleryIdx + 1) + " / " + productGalleryImages.length;
      }
      lightbox.classList.add("active");
      document.body.style.overflow = "hidden";
    }

    function stepProductLightbox(delta) {
      if (!productGalleryImages.length) return;
      openProductLightbox(currentGalleryIdx + delta);
    }

    function closeProductLightbox() {
      const lightbox = document.getElementById("productImgLightbox");
      if (lightbox) {
        lightbox.classList.remove("active");
        document.body.style.overflow = "";
      }
    }

    function printBrochureFromModal() {
      const iframe = document.getElementById("brochurePreviewIframe");
      if (iframe && iframe.contentWindow) {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
      }
    }

    // Interactive Magnifier Zoom on Main Product Image
    (function setupZoom() {
      const card = document.getElementById("pageMainImgCard");
      const img = document.getElementById("pageMainProductImg");
      const badge = document.getElementById("pageZoomBadge");
      if (!card || !img) return;

      card.addEventListener("mousemove", function (e) {
        const rect = card.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        img.style.transformOrigin = `${x}% ${y}%`;
        img.style.transform = "scale(2.2)";
        card.classList.add("is-zoomed");
        if (badge) {
          badge.innerHTML = '<i class="bi bi-arrows-move"></i> Move to inspect';
          badge.classList.add("active");
        }
      });

      card.addEventListener("mouseleave", function () {
        img.style.transform = "scale(1)";
        img.style.transformOrigin = "center center";
        card.classList.remove("is-zoomed");
        if (badge) {
          badge.innerHTML = '<i class="bi bi-search"></i> Hover to zoom';
          badge.classList.remove("active");
        }
      });

      card.addEventListener("click", function (e) {
        if (e.target.closest(".gallery-fullscreen-btn") || e.target.closest(".gallery-badge")) return;
        openProductLightbox(currentGalleryIdx);
      });

      document.addEventListener("keydown", function (e) {
        const lb = document.getElementById("productImgLightbox");
        const isOpen = lb && lb.classList.contains("active");
        if (e.key === "Escape") closeProductLightbox();
        if (isOpen && e.key === "ArrowLeft") stepProductLightbox(-1);
        if (isOpen && e.key === "ArrowRight") stepProductLightbox(1);
      });
    })();
  </script>

  <?php if ($hasUploadedBrochure && !$isBrochureImage): ?>
  <script src="js/pdfjs/pdf.min.js"></script>
  <script src="js/pdf-vertical-reader.js"></script>
  <script>
    (function setupVerticalPdfReader() {
      const modalEl = document.getElementById("brochurePreviewModal");
      const readerEl = document.getElementById("pdfCatalogueReader");
      if (!modalEl || !readerEl) return;

      modalEl.addEventListener("shown.bs.modal", function () {
        window.renderVerticalPdfReader(readerEl, { maxPageWidth: 680, fallbackHeight: "76vh" });
      });
    })();
  </script>
  <?php endif; ?>
</body>
</html>
