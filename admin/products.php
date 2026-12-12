<?php
// admin/products.php
$pageTitle = 'Manage Hand Dryer Range';
require_once __DIR__ . '/layout_header.php';

$success = '';
$error = '';

// Helper to handle single image upload
function uploadProductImage($fileInput, $prefix = 'prod_') {
    if (!isset($fileInput) || $fileInput['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => true, 'path' => null];
    }
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts)) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, and WebP image formats are allowed.'];
    }
    if ($fileInput['size'] > 6 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image size must be under 6MB.'];
    }
    $uploadDir = __DIR__ . '/../uploads/products/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fileName = $prefix . time() . '_' . rand(100, 999) . '.' . $ext;
    if (move_uploaded_file($fileInput['tmp_name'], $uploadDir . $fileName)) {
        return ['ok' => true, 'path' => 'uploads/products/' . $fileName];
    }
    return ['ok' => false, 'error' => 'Failed to save uploaded image.'];
}

// Helper to handle brochure upload (PDF or Image)
function uploadBrochureFile($fileInput) {
    if (!isset($fileInput) || $fileInput['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => true, 'path' => null];
    }
    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts)) {
        return ['ok' => false, 'error' => 'Brochure must be PDF, JPG, PNG, or WebP format.'];
    }
    if ($fileInput['size'] > 12 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Brochure size must be under 12MB.'];
    }
    $uploadDir = __DIR__ . '/../uploads/brochures/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fileName = 'brochure_' . time() . '_' . rand(100, 999) . '.' . $ext;
    if (move_uploaded_file($fileInput['tmp_name'], $uploadDir . $fileName)) {
        return ['ok' => true, 'path' => 'uploads/brochures/' . $fileName];
    }
    return ['ok' => false, 'error' => 'Failed to save uploaded brochure.'];
}

// Helper to create URL-friendly slug
function makeSlug($str, $pdo, $excludeId = 0) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $str), '-'));
    if (empty($slug)) {
        $slug = 'dryer-' . time();
    }
    $base = $slug;
    $counter = 1;
    while (true) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM `products` WHERE `slug` = ? AND `id` != ?");
        $stmt->execute([$slug, $excludeId]);
        if ($stmt->fetchColumn() == 0) break;
        $slug = $base . '-' . $counter++;
    }
    return $slug;
}

// 1. Ensure products_section exists
$prodSec = $pdo->query("SELECT * FROM `products_section` LIMIT 1")->fetch();
if (!$prodSec) {
    $pdo->prepare("INSERT INTO `products_section` (`explore_tag`, `title`, `subtitle`) VALUES (?, ?, ?)")
        ->execute(['EXPLORE', 'OUR HAND DRYER RANGE', 'Choose The Right Series For Your Facility']);
    $prodSec = $pdo->query("SELECT * FROM `products_section` LIMIT 1")->fetch();
}

// 2. Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $error = 'Invalid security session token. Please reload and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_section') {
            $exploreTag = trim($_POST['explore_tag'] ?? 'EXPLORE');
            $secTitle = trim($_POST['section_title'] ?? '');
            $secSubtitle = trim($_POST['section_subtitle'] ?? '');
            if (empty($secTitle) || empty($secSubtitle)) {
                $error = 'Section Title and Subtitle are required.';
            } else {
                $updSec = $pdo->prepare("UPDATE `products_section` SET `explore_tag` = ?, `title` = ?, `subtitle` = ? WHERE `id` = ?");
                if ($updSec->execute([$exploreTag ?: 'EXPLORE', $secTitle, $secSubtitle, $prodSec['id']])) {
                    $success = 'Section headings updated successfully!';
                    $prodSec = $pdo->query("SELECT * FROM `products_section` LIMIT 1")->fetch();
                } else {
                    $error = 'Failed to update section headings.';
                }
            }
        } elseif ($action === 'add_product' || $action === 'edit_product') {
            $editId = ($action === 'edit_product') ? (int)($_POST['product_id'] ?? 0) : 0;
            $existingProd = null;
            if ($action === 'edit_product') {
                $st = $pdo->prepare("SELECT * FROM `products` WHERE `id` = ?");
                $st->execute([$editId]);
                $existingProd = $st->fetch();
                if (!$existingProd) {
                    $error = 'Selected product record was not found.';
                }
            }

            $displayTitle = trim($_POST['display_title'] ?? '');
            $usageLabel = trim($_POST['usage_label'] ?? '');
            $usageTier = trim($_POST['usage_tier'] ?? 'low');
            $name = trim($_POST['name'] ?? '');
            $modelNo = trim($_POST['model_no'] ?? '');
            $price = trim($_POST['price'] ?? '₹2,850');
            $origPrice = trim($_POST['orig_price'] ?? '₹3,999');
            $dryingTime = trim($_POST['drying_time'] ?? '8 - 10 Seconds');
            $airSpeed = trim($_POST['air_speed'] ?? '95 m/s');
            $powerSupply = trim($_POST['power_supply'] ?? '1400W High-Speed');
            $noiseLevel = trim($_POST['noise_level'] ?? '68 dB');
            $material = trim($_POST['material'] ?? 'AISI 304 Stainless Steel');
            $motor = trim($_POST['motor'] ?? 'High-RPM Brushless Motor');
            $filtration = trim($_POST['filtration'] ?? 'High-Efficiency HEPA Filter');
            $dimensions = trim($_POST['dimensions'] ?? '280 x 240 x 170 mm');
            $drainTank = trim($_POST['drain_tank'] ?? '');
            $sensorType = trim($_POST['sensor_type'] ?? '');
            $ratedVoltage = trim($_POST['rated_voltage'] ?? '');
            $ratedFrequency = trim($_POST['rated_frequency'] ?? '');
            $ratedCurrent = trim($_POST['rated_current'] ?? '');
            $protectionClass = trim($_POST['protection_class'] ?? '');
            $waterproofClass = trim($_POST['waterproof_class'] ?? '');
            $autoCutOff = trim($_POST['auto_cut_off'] ?? '');
            $installationType = trim($_POST['installation_type'] ?? 'Wall-Mounted with Heavy-Duty Backplate');
            $videoUrl = trim($_POST['video_url'] ?? '');
            $fullDesc = trim($_POST['full_desc'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if (empty($displayTitle) || empty($usageLabel) || empty($name) || empty($modelNo) || empty($fullDesc)) {
                $error = 'Display Title, Usage Label, Full Product Name, Model No, and Full Description are required.';
            }

            // Image upload or fallback
            $imagePath = $existingProd ? $existingProd['image_path'] : trim($_POST['existing_image_url'] ?? '');
            if (empty($error) && isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
                $up = uploadProductImage($_FILES['product_image'], 'prod_');
                if (!$up['ok']) {
                    $error = $up['error'];
                } elseif ($up['path']) {
                    $imagePath = $up['path'];
                }
            }
            if (empty($error) && empty($imagePath)) {
                $imagePath = 'images/Hand%20Dryer%20HD-1800%20EA.png';
            }

            // Brochure upload or URL (clearing existing_brochure_url removes it)
            $brochurePath = array_key_exists('existing_brochure_url', $_POST)
                ? trim($_POST['existing_brochure_url'])
                : ($existingProd ? ($existingProd['brochure_path'] ?? '') : '');
            if (isset($_POST['clear_brochure'])) {
                $brochurePath = '';
            }
            if ($existingProd && !empty($existingProd['brochure_path']) && empty($brochurePath) && (!isset($_FILES['brochure_file']) || $_FILES['brochure_file']['error'] !== UPLOAD_ERR_OK)) {
                if (strpos($existingProd['brochure_path'], 'uploads/brochures/') === 0) {
                    $oldBroDisk = __DIR__ . '/../' . $existingProd['brochure_path'];
                    if (is_file($oldBroDisk)) @unlink($oldBroDisk);
                }
            }
            if (empty($error) && isset($_FILES['brochure_file']) && $_FILES['brochure_file']['error'] === UPLOAD_ERR_OK) {
                $bup = uploadBrochureFile($_FILES['brochure_file']);
                if (!$bup['ok']) {
                    $error = $bup['error'];
                } elseif ($bup['path']) {
                    $brochurePath = $bup['path'];
                }
            }

            // Gallery images (existing textarea lines + newly uploaded gallery files)
            $galleryLines = array_values(array_filter(array_map('trim', explode("\n", $_POST['gallery_urls'] ?? ''))));
            if (empty($error) && isset($_FILES['gallery_files']) && is_array($_FILES['gallery_files']['name'])) {
                $uploadDir = __DIR__ . '/../uploads/products/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                foreach ($_FILES['gallery_files']['name'] as $idx => $gName) {
                    if ($_FILES['gallery_files']['error'][$idx] === UPLOAD_ERR_OK) {
                        $gExt = strtolower(pathinfo($gName, PATHINFO_EXTENSION));
                        if (in_array($gExt, ['jpg', 'jpeg', 'png', 'webp']) && $_FILES['gallery_files']['size'][$idx] <= 6 * 1024 * 1024) {
                            $newGName = 'gal_' . time() . '_' . $idx . '_' . rand(100, 999) . '.' . $gExt;
                            if (move_uploaded_file($_FILES['gallery_files']['tmp_name'][$idx], $uploadDir . $newGName)) {
                                $galleryLines[] = 'uploads/products/' . $newGName;
                            }
                        }
                    }
                }
            }
            if (empty($galleryLines)) {
                $galleryLines = [$imagePath];
            }
            $galleryJson = json_encode($galleryLines, JSON_UNESCAPED_SLASHES);

            // Features array (one per line)
            $featuresLines = array_values(array_filter(array_map('trim', explode("\n", $_POST['features_text'] ?? ''))));
            $featuresJson = json_encode($featuresLines, JSON_UNESCAPED_UNICODE);

            if (empty($error)) {
                $slug = makeSlug($displayTitle, $pdo, $editId);

                if ($action === 'add_product') {
                    $ins = $pdo->prepare("INSERT INTO `products` (
                        `slug`, `display_title`, `usage_label`, `usage_tier`, `name`, `model_no`, `price`, `orig_price`,
                        `image_path`, `gallery_images_json`, `drying_time`, `air_speed`, `power_supply`, `noise_level`,
                        `material`, `motor`, `filtration`, `dimensions`, `drain_tank`, `sensor_type`,
                        `rated_voltage`, `rated_frequency`, `rated_current`, `protection_class`, `waterproof_class`, `auto_cut_off`,
                        `installation_type`, `brochure_path`, `video_url`,
                        `short_desc`, `full_desc`, `features_json`, `sort_order`, `is_active`
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                    if ($ins->execute([
                        $slug, $displayTitle, $usageLabel, $usageTier, $name, $modelNo, $price, $origPrice,
                        $imagePath, $galleryJson, $dryingTime, $airSpeed, $powerSupply, $noiseLevel,
                        $material, $motor, $filtration, $dimensions, $drainTank, $sensorType,
                        $ratedVoltage ?: null, $ratedFrequency ?: null, $ratedCurrent ?: null, $protectionClass ?: null, $waterproofClass ?: null, $autoCutOff ?: null,
                        $installationType, $brochurePath ?: null, $videoUrl ?: null,
                        $fullDesc, $fullDesc, $featuresJson, $sortOrder, $isActive
                    ])) {
                        $success = 'New Hand Dryer "' . $displayTitle . '" added to catalog!';
                    } else {
                        $error = 'Failed to create product record.';
                    }
                } else {
                    $upd = $pdo->prepare("UPDATE `products` SET
                        `display_title` = ?, `usage_label` = ?, `usage_tier` = ?, `name` = ?, `model_no` = ?,
                        `price` = ?, `orig_price` = ?, `image_path` = ?, `gallery_images_json` = ?,
                        `drying_time` = ?, `air_speed` = ?, `power_supply` = ?, `noise_level` = ?,
                        `material` = ?, `motor` = ?, `filtration` = ?, `dimensions` = ?, `drain_tank` = ?,
                        `sensor_type` = ?, `rated_voltage` = ?, `rated_frequency` = ?, `rated_current` = ?,
                        `protection_class` = ?, `waterproof_class` = ?, `auto_cut_off` = ?,
                        `installation_type` = ?, `brochure_path` = ?, `video_url` = ?, `short_desc` = ?, `full_desc` = ?, `features_json` = ?,
                        `sort_order` = ?, `is_active` = ?
                        WHERE `id` = ?");

                    if ($upd->execute([
                        $displayTitle, $usageLabel, $usageTier, $name, $modelNo,
                        $price, $origPrice, $imagePath, $galleryJson,
                        $dryingTime, $airSpeed, $powerSupply, $noiseLevel,
                        $material, $motor, $filtration, $dimensions, $drainTank,
                        $sensorType, $ratedVoltage ?: null, $ratedFrequency ?: null, $ratedCurrent ?: null,
                        $protectionClass ?: null, $waterproofClass ?: null, $autoCutOff ?: null,
                        $installationType, $brochurePath ?: null, $videoUrl ?: null, $fullDesc, $fullDesc, $featuresJson,
                        $sortOrder, $isActive, $editId
                    ])) {
                        $success = 'Product "' . $displayTitle . '" updated successfully!';
                    } else {
                        $error = 'Failed to update product record.';
                    }
                }
            }
        } elseif ($action === 'toggle_product') {
            $pid = (int)($_POST['product_id'] ?? 0);
            if ($pid > 0) {
                $pdo->prepare("UPDATE `products` SET `is_active` = 1 - `is_active` WHERE `id` = ?")->execute([$pid]);
                $success = 'Product visibility updated!';
            }
        } elseif ($action === 'delete_brochure') {
            $pid = (int)($_POST['product_id'] ?? 0);
            if ($pid > 0) {
                $st = $pdo->prepare("SELECT `brochure_path` FROM `products` WHERE `id` = ?");
                $st->execute([$pid]);
                $row = $st->fetch();
                $pdo->prepare("UPDATE `products` SET `brochure_path` = NULL WHERE `id` = ?")->execute([$pid]);
                if ($row && !empty($row['brochure_path']) && strpos($row['brochure_path'], 'uploads/brochures/') === 0) {
                    $diskPath = __DIR__ . '/../' . $row['brochure_path'];
                    if (is_file($diskPath)) @unlink($diskPath);
                }
                $success = 'Product brochure deleted successfully! Auto-generated spec sheet will be used.';
            }
        } elseif ($action === 'delete_product') {
            $pid = (int)($_POST['product_id'] ?? 0);
            if ($pid > 0) {
                $pdo->prepare("DELETE FROM `products` WHERE `id` = ?")->execute([$pid]);
                $success = 'Hand Dryer product deleted from catalog!';
            }
        }
    }
}

$products = $pdo->query("SELECT * FROM `products` ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
$productsMap = [];
foreach ($products as $p) {
    $productsMap[$p['id']] = [
        'id' => (int)$p['id'],
        'display_title' => $p['display_title'],
        'usage_label' => $p['usage_label'],
        'usage_tier' => $p['usage_tier'],
        'name' => $p['name'],
        'model_no' => $p['model_no'],
        'price' => $p['price'],
        'orig_price' => $p['orig_price'],
        'image_path' => $p['image_path'],
        'gallery_urls' => implode("\n", json_decode($p['gallery_images_json'] ?: '[]', true) ?: []),
        'drying_time' => $p['drying_time'],
        'air_speed' => $p['air_speed'],
        'power_supply' => $p['power_supply'],
        'noise_level' => $p['noise_level'],
        'material' => $p['material'],
        'motor' => $p['motor'],
        'filtration' => $p['filtration'],
        'dimensions' => $p['dimensions'],
        'drain_tank' => $p['drain_tank'],
        'sensor_type' => $p['sensor_type'],
        'rated_voltage' => $p['rated_voltage'] ?? '',
        'rated_frequency' => $p['rated_frequency'] ?? '',
        'rated_current' => $p['rated_current'] ?? '',
        'protection_class' => $p['protection_class'] ?? '',
        'waterproof_class' => $p['waterproof_class'] ?? '',
        'auto_cut_off' => $p['auto_cut_off'] ?? '',
        'installation_type' => $p['installation_type'] ?? 'Wall-Mounted with Concealed Heavy-Duty Backplate',
        'brochure_path' => $p['brochure_path'] ?? '',
        'video_url' => $p['video_url'] ?? '',
        'short_desc' => $p['short_desc'],
        'full_desc' => $p['full_desc'],
        'features_text' => implode("\n", json_decode($p['features_json'] ?: '[]', true) ?: []),
        'sort_order' => (int)$p['sort_order'],
        'is_active' => (int)$p['is_active'],
    ];
}
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-1">Our Hand Dryer Range Management</h4>
    <p class="text-muted small mb-0">Manage section headings, hand dryer showcase cards, prices, specifications, and gallery photos (Full CRUD).</p>
  </div>
  <div class="d-flex gap-2">
    <a href="../index.php#products" target="_blank" class="btn btn-outline-info btn-sm">
      <i class="bi bi-box-arrow-up-right me-1"></i> Preview on Website
    </a>
    <button type="button" class="btn btn-teal btn-sm" id="openAddProductBtn">
      <i class="bi bi-plus-circle me-1"></i> Add Hand Dryer
    </button>
  </div>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(5, 150, 105, 0.2); border-left: 4px solid #10b981 !important; color: #a7f3d0;">
    <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
    <div>
      <div class="fw-bold"><?= htmlspecialchars($success) ?></div>
      <small class="text-light opacity-75">Changes are live in the catalog &amp; quotation dropdown.</small>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(220, 38, 38, 0.2); border-left: 4px solid #ef4444 !important; color: #fca5a5;">
    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger"></i>
    <div><div class="fw-bold"><?= htmlspecialchars($error) ?></div></div>
  </div>
<?php endif; ?>

<!-- Section Heading Editor -->
<div class="panel-card mb-4">
  <div class="panel-card-header">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-type-h2 text-teal-light"></i>
      <h6 class="mb-0 fw-bold">Section Header Settings</h6>
    </div>
  </div>
  <div class="panel-card-body">
    <form method="POST" action="products.php" class="row g-3 align-items-end">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="update_section">
      <div class="col-md-2">
        <label for="explore_tag" class="form-label">Top Eyebrow Tag</label>
        <input type="text" name="explore_tag" id="explore_tag" class="form-control" value="<?= htmlspecialchars($prodSec['explore_tag']) ?>" required>
      </div>
      <div class="col-md-4">
        <label for="section_title" class="form-label">Main Section Title</label>
        <input type="text" name="section_title" id="section_title" class="form-control" value="<?= htmlspecialchars($prodSec['title']) ?>" required>
      </div>
      <div class="col-md-4">
        <label for="section_subtitle" class="form-label">Section Subtitle</label>
        <input type="text" name="section_subtitle" id="section_subtitle" class="form-control" value="<?= htmlspecialchars($prodSec['subtitle']) ?>" required>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-teal w-100">
          <i class="bi bi-save2 me-1"></i> Save Header
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Products Catalog Table / Grid -->
<div class="panel-card">
  <div class="panel-card-header flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-box-seam-fill text-teal-light fs-5"></i>
      <div>
        <h6 class="mb-0 fw-bold">Hand Dryer Products Catalog (<?= count($products) ?> Models)</h6>
        <small class="text-muted">Click Edit to update card title, image, price, specs modal, or gallery thumbnails.</small>
      </div>
    </div>
    <button type="button" class="btn btn-teal btn-sm" id="openAddProductBtn2">
      <i class="bi bi-plus-circle me-1"></i> Add New Model
    </button>
  </div>

  <div class="panel-card-body">
    <?php if (empty($products)): ?>
      <div class="text-center py-5 text-muted">
        <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
        No hand dryer products in catalog yet. Click <strong>Add Hand Dryer</strong> to create one.
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent; --bs-table-border-color: #17365c;">
          <thead>
            <tr class="text-muted small text-uppercase">
              <th style="width: 60px;">Order</th>
              <th style="width: 85px;">Image</th>
              <th>Card Title &amp; Model</th>
              <th>Usage Tier</th>
              <th>Price</th>
              <th>Status</th>
              <th class="text-end" style="width: 210px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $prod): ?>
              <tr>
                <td><span class="badge bg-secondary bg-opacity-50">#<?= (int)$prod['sort_order'] ?></span></td>
                <td>
                  <div class="rounded-2 bg-white p-1 d-inline-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <img src="../<?= htmlspecialchars($prod['image_path']) ?>" alt="<?= htmlspecialchars($prod['display_title']) ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                  </div>
                </td>
                <td>
                  <div class="fw-bold text-white"><?= htmlspecialchars($prod['display_title']) ?></div>
                  <div class="small text-muted"><?= htmlspecialchars($prod['name']) ?> &bull; <span class="text-info"><?= htmlspecialchars($prod['model_no']) ?></span></div>
                </td>
                <td>
                  <span class="badge bg-dark border border-secondary text-light px-2 py-1"><?= htmlspecialchars($prod['usage_label']) ?></span>
                </td>
                <td>
                  <div class="fw-bold text-success"><?= htmlspecialchars($prod['price']) ?></div>
                  <small class="text-muted text-decoration-line-through"><?= htmlspecialchars($prod['orig_price']) ?></small>
                </td>
                <td>
                  <form method="POST" action="products.php" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="action" value="toggle_product">
                    <input type="hidden" name="product_id" value="<?= (int)$prod['id'] ?>">
                    <button type="submit" class="btn btn-sm <?= $prod['is_active'] ? 'btn-outline-success' : 'btn-outline-secondary' ?>" title="Click to toggle visibility">
                      <?= $prod['is_active'] ? '<i class="bi bi-eye-fill me-1"></i> Active' : '<i class="bi bi-eye-slash me-1"></i> Hidden' ?>
                    </button>
                  </form>
                </td>
                <td class="text-end">
                  <button type="button" class="btn btn-sm btn-outline-info me-1 edit-product-btn" data-id="<?= (int)$prod['id'] ?>">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                  <form method="POST" action="products.php" class="d-inline" onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($prod['display_title'])) ?> permanently?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="action" value="delete_product">
                    <input type="hidden" name="product_id" value="<?= (int)$prod['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Add / Edit Hand Dryer Modal -->
<div class="modal fade" id="productFormModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <form method="POST" action="products.php" enctype="multipart/form-data" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" id="prod_form_action" value="add_product">
      <input type="hidden" name="product_id" id="prod_id" value="">

      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold" id="prodModalHeading"><i class="bi bi-plus-circle text-success me-2"></i>Add New Hand Dryer</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <div class="row g-4">
          <!-- Column 1: Card Display & Media -->
          <div class="col-lg-6">
            <h6 class="text-teal-light fw-bold text-uppercase small mb-3"><i class="bi bi-card-heading me-1"></i> Showcase Card &amp; Basic Info</h6>

            <div class="row g-3 mb-3">
              <div class="col-md-7">
                <label class="form-label">Card Display Title *</label>
                <input type="text" name="display_title" id="f_display_title" class="form-control" placeholder="e.g., Hand Dryer HD-1800 EA" required>
              </div>
              <div class="col-md-5">
                <label class="form-label">Model No *</label>
                <input type="text" name="model_no" id="f_model_no" class="form-control" placeholder="e.g., Model: HD-1800 EA" required>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-7">
                <label class="form-label">Full Product Name (Modal) *</label>
                <input type="text" name="name" id="f_name" class="form-control" placeholder="e.g., Automatic Hand Dryer in ABS Body" required>
              </div>
              <div class="col-md-5">
                <label class="form-label">Usage Subtitle *</label>
                <input type="text" name="usage_label" id="f_usage_label" class="form-control" placeholder="e.g., 0-100 usage per day" required>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-4">
                <label class="form-label">Usage Tier</label>
                <select name="usage_tier" id="f_usage_tier" class="form-select">
                  <option value="low">Low (0-100/day)</option>
                  <option value="medium">Medium (100-500/day)</option>
                  <option value="high">High (500+/day)</option>
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Offer Price</label>
                <input type="text" name="price" id="f_price" class="form-control" value="₹2,850">
              </div>
              <div class="col-md-3">
                <label class="form-label">MRP Price</label>
                <input type="text" name="orig_price" id="f_orig_price" class="form-control" value="₹3,999">
              </div>
              <div class="col-md-2">
                <label class="form-label">Order</label>
                <input type="number" name="sort_order" id="f_sort_order" class="form-control" value="<?= count($products) + 1 ?>" min="0">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Full Description *</label>
              <textarea name="full_desc" id="f_full_desc" rows="5" class="form-control" style="min-height: 125px; overflow-y: hidden; resize: vertical;" required></textarea>
            </div>

            <!-- Main Image Upload -->
            <div class="p-3 rounded-3 border border-secondary bg-black bg-opacity-25 mb-3">
              <div class="row g-3 align-items-center">
                <div class="col-4 text-center">
                  <div class="bg-white rounded p-2">
                    <img id="f_img_preview" src="../images/Hand%20Dryer%20HD-1800%20EA.png" class="img-fluid" style="max-height: 90px; object-fit: contain;">
                  </div>
                </div>
                <div class="col-8">
                  <label class="form-label">Main Card Image Upload</label>
                  <input type="file" name="product_image" id="f_product_image" class="form-control form-control-sm mb-2" accept="image/png, image/jpeg, image/webp">
                  <input type="text" name="existing_image_url" id="f_existing_image_url" class="form-control form-control-sm" placeholder="Or image path e.g. images/...">
                </div>
              </div>
            </div>

            <!-- Features List -->
            <div class="mb-2">
              <label class="form-label">Key Engineering Features (One per line)</label>
              <textarea name="features_text" id="f_features_text" rows="4" class="form-control" placeholder="100% touch-free infrared sensor...&#10;Glossy fire-retardant ABS casing..."></textarea>
            </div>
          </div>

          <!-- Column 2: Technical Specs & Gallery -->
          <div class="col-lg-6">
            <h6 class="text-teal-light fw-bold text-uppercase small mb-3"><i class="bi bi-sliders me-1"></i> Technical Specifications (Modal Tab)</h6>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Material</label>
                <input type="text" name="material" id="f_material" class="form-control" value="Anti-bacterial ABS Plastic">
              </div>
              <div class="col-md-6">
                <label class="form-label">Product Size</label>
                <input type="text" name="dimensions" id="f_dimensions" class="form-control" value="W-300 x D-220 x H-685 mm">
              </div>
              <div class="col-md-6">
                <label class="form-label">Drying Time</label>
                <input type="text" name="drying_time" id="f_drying_time" class="form-control" value="7-10 Seconds">
              </div>
              <div class="col-md-6">
                <label class="form-label">Air Injection Rate</label>
                <input type="text" name="air_speed" id="f_air_speed" class="form-control" value="90 m/s +- 5%">
              </div>
              <div class="col-md-6">
                <label class="form-label">Motor Rate (RPM)</label>
                <input type="text" name="motor" id="f_motor" class="form-control" value="20000">
              </div>
              <div class="col-md-6">
                <label class="form-label">Rated Power</label>
                <input type="text" name="power_supply" id="f_power_supply" class="form-control" value="1100-2000W">
              </div>
              <div class="col-md-6">
                <label class="form-label">Rated Voltage</label>
                <input type="text" name="rated_voltage" id="f_rated_voltage" class="form-control" value="AC220-240V">
              </div>
              <div class="col-md-6">
                <label class="form-label">Rated Frequency</label>
                <input type="text" name="rated_frequency" id="f_rated_frequency" class="form-control" value="50/60HZ">
              </div>
              <div class="col-md-6">
                <label class="form-label">Rated Current</label>
                <input type="text" name="rated_current" id="f_rated_current" class="form-control" value="9A">
              </div>
              <div class="col-md-6">
                <label class="form-label">Noise Level</label>
                <input type="text" name="noise_level" id="f_noise_level" class="form-control" value="72db">
              </div>
              <div class="col-md-6">
                <label class="form-label">Protection Class</label>
                <input type="text" name="protection_class" id="f_protection_class" class="form-control" value="Class 1">
              </div>
              <div class="col-md-6">
                <label class="form-label">Water-Proof Class</label>
                <input type="text" name="waterproof_class" id="f_waterproof_class" class="form-control" value="IPx4">
              </div>
              <div class="col-md-6">
                <label class="form-label">Auto Cut Off (Optional)</label>
                <input type="text" name="auto_cut_off" id="f_auto_cut_off" class="form-control" value="">
              </div>
              <div class="col-md-6">
                <label class="form-label">Installation Type:</label>
                <input type="text" name="installation_type" id="f_installation_type" class="form-control" value="Wall-Mounted with Heavy-Duty Backplate">
              </div>
              <div class="col-md-6">
                <label class="form-label">Air Filtration (Optional)</label>
                <input type="text" name="filtration" id="f_filtration" class="form-control" value="">
              </div>
              <div class="col-md-6">
                <label class="form-label">Sensor Technology (Optional)</label>
                <input type="text" name="sensor_type" id="f_sensor_type" class="form-control" value="">
              </div>
              <div class="col-md-6">
                <label class="form-label">Drain / Drip Control (Optional)</label>
                <input type="text" name="drain_tank" id="f_drain_tank" class="form-control" value="">
              </div>
              <div class="col-md-12 d-flex align-items-end pt-1">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="is_active" id="f_is_active" checked>
                  <label class="form-check-label fw-semibold" for="f_is_active">Visible on Website</label>
                </div>
              </div>
            </div>

            <h6 class="text-teal-light fw-bold text-uppercase small mb-2 mt-4"><i class="bi bi-images me-1"></i> Product Modal Gallery Thumbnails</h6>
            <div class="mb-2">
              <label class="form-label small">Upload Additional Gallery Images (Multiple allowed)</label>
              <input type="file" name="gallery_files[]" class="form-control form-control-sm" multiple accept="image/png, image/jpeg, image/webp">
            </div>
            <div>
              <label class="form-label small">Gallery Image Paths (One per line)</label>
              <textarea name="gallery_urls" id="f_gallery_urls" rows="3" class="form-control form-control-sm" placeholder="images/..."></textarea>
            </div>

            <h6 class="text-teal-light fw-bold text-uppercase small mb-2 mt-4"><i class="bi bi-file-earmark-arrow-down me-1"></i> Product Brochure (Download Option)</h6>
            <div class="mb-2">
              <label class="form-label small">Upload Brochure File (PDF, JPG, PNG, WebP)</label>
              <input type="file" name="brochure_file" id="f_brochure_file" class="form-control form-control-sm" accept=".pdf,image/png,image/jpeg,image/webp">
            </div>
            <div>
              <label class="form-label small">Or Brochure File Path (Optional — auto-generates printable sheet if blank)</label>
              <input type="text" name="existing_brochure_url" id="f_existing_brochure_url" class="form-control form-control-sm" placeholder="uploads/brochures/...">
            </div>
            <div id="f_brochure_actions" class="mt-2 d-none align-items-center justify-content-between p-2 rounded border border-secondary bg-black bg-opacity-25">
              <a href="#" target="_blank" id="f_view_brochure_link" class="btn btn-sm btn-outline-light">
                <i class="bi bi-eye me-1"></i> View Current Brochure
              </a>
              <button type="button" id="f_delete_brochure_btn" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash me-1"></i> Delete Brochure
              </button>
            </div>

            <h6 class="text-teal-light fw-bold text-uppercase small mb-2 mt-4"><i class="bi bi-play-btn me-1"></i> Product Video Link</h6>
            <div>
              <label class="form-label small">Video URL (YouTube, Vimeo, or MP4 Link — Optional)</label>
              <input type="url" name="video_url" id="f_video_url" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=...">
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-teal px-4" id="prodSubmitBtn"><i class="bi bi-save2 me-1"></i> Save Hand Dryer</button>
      </div>
    </form>
  </div>
</div>

<!-- Dedicated Delete Brochure Form -->
<form method="POST" action="products.php" id="deleteBrochureForm" class="d-none">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
  <input type="hidden" name="action" value="delete_brochure">
  <input type="hidden" name="product_id" id="del_brochure_pid" value="">
</form>

<script>
  const productsMap = <?= json_encode($productsMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
  const prodModalEl = document.getElementById('productFormModal');
  let prodModal = null;

  function getProdModal() {
    if (!prodModal) {
      prodModal = new bootstrap.Modal(prodModalEl);
    }
    return prodModal;
  }

  function resetToAddProduct() {
    document.getElementById('prod_form_action').value = 'add_product';
    document.getElementById('prod_id').value = '';
    document.getElementById('prodModalHeading').innerHTML = '<i class="bi bi-plus-circle text-success me-2"></i>Add New Hand Dryer';
    document.getElementById('f_display_title').value = '';
    document.getElementById('f_model_no').value = 'Model: HD-';
    document.getElementById('f_name').value = '';
    document.getElementById('f_usage_label').value = '100-500 usage per day';
    document.getElementById('f_usage_tier').value = 'medium';
    document.getElementById('f_price').value = '₹6,500';
    document.getElementById('f_orig_price').value = '₹8,500';
    document.getElementById('f_sort_order').value = <?= count($products) + 1 ?>;
    document.getElementById('f_full_desc').value = '';
    document.getElementById('f_existing_image_url').value = '';
    document.getElementById('f_img_preview').src = '../images/Hand%20Dryer%20HD-1800%20EA.png';
    document.getElementById('f_features_text').value = '';
    document.getElementById('f_gallery_urls').value = '';
    document.getElementById('f_power_supply').value = '1100-2000W';
    document.getElementById('f_drying_time').value = '7-10 Seconds';
    document.getElementById('f_air_speed').value = '90 m/s +- 5%';
    document.getElementById('f_noise_level').value = '72db';
    document.getElementById('f_material').value = 'Anti-bacterial ABS Plastic';
    document.getElementById('f_motor').value = '20000';
    document.getElementById('f_filtration').value = '';
    document.getElementById('f_sensor_type').value = '';
    document.getElementById('f_dimensions').value = 'W-300 x D-220 x H-685 mm';
    document.getElementById('f_drain_tank').value = '';
    document.getElementById('f_rated_voltage').value = 'AC220-240V';
    document.getElementById('f_rated_frequency').value = '50/60HZ';
    document.getElementById('f_rated_current').value = '9A';
    document.getElementById('f_protection_class').value = 'Class 1';
    document.getElementById('f_waterproof_class').value = 'IPx4';
    document.getElementById('f_auto_cut_off').value = '';
    document.getElementById('f_installation_type').value = 'Wall-Mounted with Heavy-Duty Backplate';
    document.getElementById('f_existing_brochure_url').value = '';
    document.getElementById('f_brochure_file').value = '';
    document.getElementById('f_video_url').value = '';
    document.getElementById('f_brochure_actions').classList.add('d-none');
    document.getElementById('f_brochure_actions').classList.remove('d-flex');
    document.getElementById('f_is_active').checked = true;
    document.getElementById('f_product_image').value = '';
    getProdModal().show();
  }

  document.getElementById('openAddProductBtn').addEventListener('click', resetToAddProduct);
  document.getElementById('openAddProductBtn2').addEventListener('click', resetToAddProduct);

  document.querySelectorAll('.edit-product-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const p = productsMap[this.dataset.id];
      if (!p) return;
      document.getElementById('prod_form_action').value = 'edit_product';
      document.getElementById('prod_id').value = p.id;
      document.getElementById('prodModalHeading').innerHTML = '<i class="bi bi-pencil-square text-info me-2"></i>Edit: ' + p.display_title;
      document.getElementById('f_display_title').value = p.display_title;
      document.getElementById('f_model_no').value = p.model_no;
      document.getElementById('f_name').value = p.name;
      document.getElementById('f_usage_label').value = p.usage_label;
      document.getElementById('f_usage_tier').value = p.usage_tier;
      document.getElementById('f_price').value = p.price;
      document.getElementById('f_orig_price').value = p.orig_price;
      document.getElementById('f_sort_order').value = p.sort_order;
      document.getElementById('f_full_desc').value = p.full_desc || p.short_desc || '';
      document.getElementById('f_existing_image_url').value = p.image_path;
      document.getElementById('f_img_preview').src = '../' + p.image_path;
      document.getElementById('f_features_text').value = p.features_text;
      document.getElementById('f_gallery_urls').value = p.gallery_urls;
      document.getElementById('f_power_supply').value = p.power_supply;
      document.getElementById('f_drying_time').value = p.drying_time;
      document.getElementById('f_air_speed').value = p.air_speed;
      document.getElementById('f_noise_level').value = p.noise_level;
      document.getElementById('f_material').value = p.material;
      document.getElementById('f_motor').value = p.motor;
      document.getElementById('f_filtration').value = p.filtration;
      document.getElementById('f_sensor_type').value = p.sensor_type || '';
      document.getElementById('f_dimensions').value = p.dimensions || '';
      document.getElementById('f_drain_tank').value = p.drain_tank || '';
      document.getElementById('f_rated_voltage').value = p.rated_voltage || '';
      document.getElementById('f_rated_frequency').value = p.rated_frequency || '';
      document.getElementById('f_rated_current').value = p.rated_current || '';
      document.getElementById('f_protection_class').value = p.protection_class || '';
      document.getElementById('f_waterproof_class').value = p.waterproof_class || '';
      document.getElementById('f_auto_cut_off').value = p.auto_cut_off || '';
      document.getElementById('f_installation_type').value = p.installation_type || 'Wall-Mounted with Heavy-Duty Backplate';
      document.getElementById('f_existing_brochure_url').value = p.brochure_path || '';
      document.getElementById('f_brochure_file').value = '';
      document.getElementById('f_video_url').value = p.video_url || '';
      const broActions = document.getElementById('f_brochure_actions');
      const broViewLink = document.getElementById('f_view_brochure_link');
      if (p.brochure_path) {
        broViewLink.href = '../' + p.brochure_path;
        broActions.classList.remove('d-none');
        broActions.classList.add('d-flex');
      } else {
        broActions.classList.add('d-none');
        broActions.classList.remove('d-flex');
      }
      document.getElementById('f_is_active').checked = (p.is_active === 1);
      document.getElementById('f_product_image').value = '';
      getProdModal().show();
    });
  });

  // Delete Brochure button
  document.getElementById('f_delete_brochure_btn').addEventListener('click', function() {
    const pid = document.getElementById('prod_id').value;
    if (!pid) return;
    if (confirm('Delete the uploaded brochure for this hand dryer?')) {
      document.getElementById('del_brochure_pid').value = pid;
      document.getElementById('deleteBrochureForm').submit();
    }
  });

  // Auto-expand Full Description textarea to fit content without scrolling
  function autoResizeFullDesc() {
    const el = document.getElementById('f_full_desc');
    if (!el) return;
    el.style.height = 'auto';
    if (el.scrollHeight > 0) {
      el.style.height = el.scrollHeight + 'px';
    }
  }
  document.getElementById('f_full_desc').addEventListener('input', autoResizeFullDesc);
  document.getElementById('productFormModal').addEventListener('shown.bs.modal', autoResizeFullDesc);

  // Live image upload preview inside modal
  document.getElementById('f_product_image').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('f_img_preview').src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  });
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
