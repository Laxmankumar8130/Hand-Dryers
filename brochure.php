<?php
require_once __DIR__ . '/config/db.php';

$slug = trim($_GET['id'] ?? '');
$product = null;
$contactSection = [
    'phone_value' => '+91 9205920583',
    'whatsapp_value' => '+91 8130817304',
    'email_value' => 'info@naturehygieneindia.com',
    'address_value' => '580/1, Link Road, Sahibabad Industrial Area, Site-IV, Ghaziabad, Uttar Pradesh - 201010',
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
        $dbContactSec = $pdo->query("SELECT * FROM `contact_section` LIMIT 1")->fetch();
        if ($dbContactSec) $contactSection = array_merge($contactSection, $dbContactSec);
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
        'image_path' => 'images/Hand%20Dryer%20HD-1800%20EA.png',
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
        'installation_type' => 'Wall-Mounted with Concealed Heavy-Duty Backplate',
        'short_desc' => "Nature Hygiene's sleek glossy white ABS automatic hand dryer with instant touchless infrared activation.",
        'full_desc' => '',
        'features_json' => '[]'
    ];
}

$features = json_decode($product['features_json'] ?: '[]', true);
if (!is_array($features)) $features = [];
$modelCode = trim(str_replace('Model:', '', $product['model_no']));
$hasUploadedBrochure = !empty($product['brochure_path']);
$brochureExt = $hasUploadedBrochure ? strtolower(pathinfo($product['brochure_path'], PATHINFO_EXTENSION)) : '';
$isBrochureImage = $hasUploadedBrochure && in_array($brochureExt, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Brochure — <?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($modelCode) ?>)</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; color: #0f172a; }
    .sheet { max-width: 900px; margin: 24px auto; background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 12px 35px rgba(15, 23, 42, 0.1); }
    .sheet-header { background: linear-gradient(135deg, #07192f 0%, #0d2b4e 100%); color: #ffffff; padding: 28px 36px; display: flex; justify-content: space-between; align-items: center; }
    .sheet-logo { background: #ffffff; padding: 8px 16px; border-radius: 8px; max-height: 46px; }
    .sheet-body { padding: 32px 36px; }
    .spec-table td { padding: 9px 14px; border-bottom: 1px solid #e2e8f0; font-size: 0.92rem; }
    .spec-table td:first-child { font-weight: 700; color: #0b1d33; width: 38%; background: #f8fafc; }
    .sheet-footer { background: #07192f; color: #cbd5e1; padding: 18px 36px; font-size: 0.85rem; }
    @media print {
      body { background: #ffffff; }
      .no-print { display: none !important; }
      .sheet { margin: 0; box-shadow: none; border-radius: 0; max-width: 100%; }
    }
    <?php if (isset($_GET['embed'])): ?>
    body { background: #ffffff; }
    .sheet { margin: 12px auto; box-shadow: none; border: 1px solid #e2e8f0; }
    <?php endif; ?>
  </style>
</head>
<body>
  <?php if (!isset($_GET['embed'])): ?>
  <div class="container py-3 no-print d-flex justify-content-between align-items-center" style="max-width: 900px;">
    <a href="product.php?id=<?= urlencode($product['slug']) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
      <i class="bi bi-arrow-left me-1"></i> Back to Product
    </a>
    <?php if ($hasUploadedBrochure): ?>
      <a href="<?= htmlspecialchars($product['brochure_path']) ?>" download class="btn btn-success btn-sm rounded-pill px-4 fw-bold">
        <i class="bi bi-download me-1"></i> Download Brochure PDF
      </a>
    <?php else: ?>
      <button type="button" onclick="window.print()" class="btn btn-success btn-sm rounded-pill px-4 fw-bold">
        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Save / Print Brochure PDF
      </button>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <?php if ($hasUploadedBrochure && $isBrochureImage): ?>
    <div class="container pb-5 text-center" style="max-width: 820px;">
      <img src="<?= htmlspecialchars($product['brochure_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?> Brochure" class="img-fluid rounded shadow">
    </div>
  <?php elseif ($hasUploadedBrochure): ?>
    <div class="container pb-5" style="max-width: 820px;">
      <div id="brochurePdfPageReader" data-pdf-url="<?= htmlspecialchars($product['brochure_path']) ?>" style="display: flex; flex-direction: column; align-items: center; gap: 20px;">
        <div class="text-center py-5 text-secondary">
          <div class="spinner-border text-primary mb-2" role="status"></div>
          <div class="small fw-semibold">Loading catalogue pages...</div>
        </div>
      </div>
    </div>
    <script src="js/pdfjs/pdf.min.js"></script>
    <script src="js/pdf-vertical-reader.js"></script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const readerEl = document.getElementById("brochurePdfPageReader");
        if (readerEl) {
          window.renderVerticalPdfReader(readerEl, { maxPageWidth: 760, fallbackHeight: "85vh" });
        }
      });
    </script>
  <?php else: ?>
  <div class="sheet">
    <div class="sheet-header">
      <div>
        <span class="badge bg-success mb-2"><?= htmlspecialchars($product['usage_label']) ?></span>
        <h2 class="fw-bold mb-1"><?= htmlspecialchars($product['name']) ?></h2>
        <div class="opacity-75 small">Model No: <?= htmlspecialchars($modelCode) ?> &bull; Technical Product Datasheet</div>
      </div>
      <img src="images/Logo.png?v=3" alt="Nature Hygiene" class="sheet-logo">
    </div>

    <div class="sheet-body">
      <div class="row g-4 align-items-center mb-4">
        <div class="col-md-5 text-center">
          <div class="p-3 border rounded-3 bg-light">
            <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid" style="max-height: 230px; object-fit: contain;">
          </div>
        </div>
        <div class="col-md-7">
          <h5 class="fw-bold text-dark mb-2">Product Overview</h5>
          <p class="text-secondary small mb-3" style="line-height: 1.65;">
            <?= htmlspecialchars($product['full_desc'] ?: $product['short_desc']) ?>
          </p>
          <?php if (!empty($features)): ?>
            <h6 class="fw-bold text-dark mb-2">Key Highlights</h6>
            <ul class="list-unstyled small mb-0">
              <?php foreach ($features as $f): ?>
                <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i><?= htmlspecialchars($f) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>

      <h5 class="fw-bold mb-3" style="color: #0b1d33;">Technical Specifications</h5>
      <table class="table spec-table border rounded">
        <tbody>
          <tr><td>Model Number</td><td><?= htmlspecialchars($modelCode) ?></td></tr>
          <?php
            if (($product['slug'] ?? '') === 'hd-sl150') {
              $brochureSpecs = [
                'Body' => $product['material'] ?? '',
                'Product Size' => $product['dimensions'] ?? '',
                'Input Voltage' => $product['rated_voltage'] ?? '',
                'Drying Time' => $product['drying_time'] ?? '',
                'Sensor Range' => $product['sensor_type'] ?? '',
                'Noise Level' => $product['noise_level'] ?? '',
                'Motor' => $product['motor'] ?? '',
                'Protection Level' => $product['waterproof_class'] ?? '',
                'Installation Type' => !empty($product['installation_type']) ? $product['installation_type'] : 'Wall-Mounted with Heavy-Duty Backplate',
              ];
            } elseif (($product['slug'] ?? '') === 'hd-ig500') {
              $brochureSpecs = [
                'Rated Voltage' => $product['rated_voltage'] ?? '',
                'Rated Frequency' => $product['rated_frequency'] ?? '',
                'Air Speed' => $product['air_speed'] ?? '',
                'Auto Cut Off' => $product['auto_cut_off'] ?? '',
                'Drying Time' => $product['drying_time'] ?? '',
                'Power Variable' => $product['power_supply'] ?? '',
                'Material' => $product['material'] ?? '',
                'Motor Speed' => $product['motor'] ?? '',
                'Installation Type' => !empty($product['installation_type']) ? $product['installation_type'] : 'Wall-Mounted with Heavy-Duty Backplate',
              ];
            } else {
              $brochureSpecs = [
                'Material' => $product['material'] ?? '',
                'Product Size' => $product['dimensions'] ?? '',
                'Drying Time' => $product['drying_time'] ?? '',
                'Air Injection Rate' => $product['air_speed'] ?? '',
                'Motor Rate (RPM)' => $product['motor'] ?? '',
                'Rated Power' => $product['power_supply'] ?? '',
                'Rated Voltage' => $product['rated_voltage'] ?? '',
                'Rated Frequency' => $product['rated_frequency'] ?? '',
                'Rated Current' => $product['rated_current'] ?? '',
                'Noise Level' => $product['noise_level'] ?? '',
                'Protection Class' => $product['protection_class'] ?? '',
                'Water-Proof Class' => $product['waterproof_class'] ?? '',
                'Auto Cut Off' => $product['auto_cut_off'] ?? '',
                'Air Filtration' => $product['filtration'] ?? '',
                'Sensor Technology' => $product['sensor_type'] ?? '',
                'Drain / Drip Control' => $product['drain_tank'] ?? '',
                'Installation Type' => !empty($product['installation_type']) ? $product['installation_type'] : 'Wall-Mounted with Heavy-Duty Backplate',
              ];
            }
            foreach ($brochureSpecs as $bLabel => $bVal):
              if (trim((string)$bVal) === '') continue;
          ?>
            <tr><td><?= htmlspecialchars($bLabel) ?></td><td><?= htmlspecialchars($bVal) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="sheet-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div><strong>Nature Hygiene</strong> &bull; <?= htmlspecialchars($contactSection['address_value']) ?></div>
      <div><i class="bi bi-telephone me-1"></i> <?= htmlspecialchars($contactSection['phone_value']) ?> &nbsp;|&nbsp; <i class="bi bi-envelope me-1"></i> <?= htmlspecialchars($contactSection['email_value']) ?></div>
    </div>
  </div>
  <?php endif; ?>
</body>
</html>
