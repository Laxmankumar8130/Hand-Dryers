<?php
// admin/hero.php
$pageTitle = 'Edit Hero Section';
require_once __DIR__ . '/layout_header.php';

$success = '';
$error = '';

// 1. Fetch current hero data
$stmt = $pdo->query("SELECT * FROM `hero_section` LIMIT 1");
$hero = $stmt->fetch();

if (!$hero) {
    // If table was cleared, insert fallback
    $pdo->exec("INSERT INTO `hero_section` 
        (`tag_badge`, `headline_prefix`, `highlight_text`, `subtext`, `badge_1`, `badge_2`, `badge_3`, `btn1_text`, `btn1_link`, `btn2_text`, `btn2_link`, `image_path`) 
        VALUES (
            'Next-Gen Commercial Hygiene Solutions',
            'Smart Automatic Hand Dryers for',
            'Modern Hygiene.',
            'Nature Hygiene offering a range of premium world class Hand Dryers with high quality, ecofriendly and innovative technology.',
            'Touch-Free IR Sensor',
            '7-10s Ultra-Fast Drying',
            '90% Cost & Waste Cut',
            'Explore Products',
            '#products',
            'Request for a Quote',
            '#contact',
            'images/hero-hand-dryer.jpg'
        )");
    $stmt = $pdo->query("SELECT * FROM `hero_section` LIMIT 1");
    $hero = $stmt->fetch();
}

// 2. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $error = 'Invalid security session token. Please reload and try again.';
    } else {
        $tagBadge = trim($_POST['tag_badge'] ?? '');
        $headlinePrefix = trim($_POST['headline_prefix'] ?? '');
        $highlightText = trim($_POST['highlight_text'] ?? '');
        $subtext = trim($_POST['subtext'] ?? '');
        $badge1 = trim($_POST['badge_1'] ?? '');
        $badge2 = trim($_POST['badge_2'] ?? '');
        $badge3 = trim($_POST['badge_3'] ?? '');
        $btn1Text = trim($_POST['btn1_text'] ?? '');
        $btn1Link = trim($_POST['btn1_link'] ?? '');
        $btn2Text = trim($_POST['btn2_text'] ?? '');
        $btn2Link = trim($_POST['btn2_link'] ?? '');

        $imagePath = $hero['image_path']; // Default to current

        // Handle Image Upload if provided
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['hero_image'];
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($fileExt, $allowedExts)) {
                $error = 'Only JPG, PNG, and WebP image formats are allowed.';
            } elseif ($file['size'] > 6 * 1024 * 1024) {
                $error = 'Uploaded image size must be under 6MB.';
            } else {
                $uploadDir = __DIR__ . '/../uploads/hero/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $newFileName = 'hero_' . time() . '_' . rand(100, 999) . '.' . $fileExt;
                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($file['tmp_name'], $destPath)) {
                    $imagePath = 'uploads/hero/' . $newFileName;
                } else {
                    $error = 'Failed to save uploaded image. Please check directory permissions.';
                }
            }
        }

        // If no errors, update database
        if (empty($error)) {
            $sql = "UPDATE `hero_section` SET 
                `tag_badge` = ?,
                `headline_prefix` = ?,
                `highlight_text` = ?,
                `subtext` = ?,
                `badge_1` = ?,
                `badge_2` = ?,
                `badge_3` = ?,
                `btn1_text` = ?,
                `btn1_link` = ?,
                `btn2_text` = ?,
                `btn2_link` = ?,
                `image_path` = ?
                WHERE `id` = ?";
            
            $updateStmt = $pdo->prepare($sql);
            $res = $updateStmt->execute([
                $tagBadge,
                $headlinePrefix,
                $highlightText,
                $subtext,
                $badge1,
                $badge2,
                $badge3,
                $btn1Text,
                $btn1Link,
                $btn2Text,
                $btn2Link,
                $imagePath,
                $hero['id']
            ]);

            if ($res) {
                $success = 'Hero Section updated successfully! Live website has been updated.';
                // Re-fetch updated hero data
                $stmt = $pdo->prepare("SELECT * FROM `hero_section` WHERE `id` = ?");
                $stmt->execute([$hero['id']]);
                $hero = $stmt->fetch();
            } else {
                $error = 'Failed to update database record. Please try again.';
            }
        }
    }
}
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h4 class="fw-bold mb-1">Hero Section Management</h4>
    <p class="text-muted small mb-0">Customize your homepage banner text, badges, CTA links, and graphics.</p>
  </div>
  <a href="../index.php#home" target="_blank" class="btn btn-outline-info btn-sm">
    <i class="bi bi-box-arrow-up-right me-1"></i> Preview on Website
  </a>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(5, 150, 105, 0.2); border-left: 4px solid #10b981 !important; color: #a7f3d0;">
    <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
    <div>
      <div class="fw-bold"><?= htmlspecialchars($success) ?></div>
      <small class="text-light opacity-75">Changes are immediately reflected on the live homepage.</small>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(220, 38, 38, 0.2); border-left: 4px solid #ef4444 !important; color: #fca5a5;">
    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger"></i>
    <div>
      <div class="fw-bold"><?= htmlspecialchars($error) ?></div>
    </div>
  </div>
<?php endif; ?>

<form method="POST" action="hero.php" enctype="multipart/form-data" id="heroForm">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

  <div class="row g-4">
    <!-- Left Column: Form Controls -->
    <div class="col-lg-7">
      
      <!-- Panel 1: Headings & Subtext -->
      <div class="panel-card mb-4">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-fonts text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Headline & Brand Copy</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="mb-3">
            <label for="tag_badge" class="form-label">Top Tag Badge</label>
            <input type="text" name="tag_badge" id="tag_badge" class="form-control" 
                   value="<?= htmlspecialchars($hero['tag_badge']) ?>" required>
            <div class="form-text text-muted">Example: <em>Next-Gen Commercial Hygiene Solutions</em></div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-7">
              <label for="headline_prefix" class="form-label">Headline Prefix</label>
              <input type="text" name="headline_prefix" id="headline_prefix" class="form-control" 
                     value="<?= htmlspecialchars($hero['headline_prefix']) ?>" required>
              <div class="form-text text-muted">White text portion</div>
            </div>
            <div class="col-md-5">
              <label for="highlight_text" class="form-label">Highlighted Text (Green)</label>
              <input type="text" name="highlight_text" id="highlight_text" class="form-control" 
                     value="<?= htmlspecialchars($hero['highlight_text']) ?>" required>
              <div class="form-text text-muted">Glows green</div>
            </div>
          </div>

          <div class="mb-0">
            <label for="subtext" class="form-label">Hero Description / Subtext</label>
            <textarea name="subtext" id="subtext" rows="3" class="form-control" required><?= htmlspecialchars($hero['subtext']) ?></textarea>
            <div class="form-text text-muted">Introductory paragraph shown below the main headline.</div>
          </div>
        </div>
      </div>

      <!-- Panel 2: 3 Feature Badges -->
      <div class="panel-card mb-4">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-stars text-warning"></i>
            <h6 class="mb-0 fw-bold">3 Feature Highlight Badges</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label for="badge_1" class="form-label"><i class="bi bi-check2-circle text-success me-1"></i> Badge 1</label>
              <input type="text" name="badge_1" id="badge_1" class="form-control" 
                     value="<?= htmlspecialchars($hero['badge_1']) ?>" required>
            </div>
            <div class="col-md-4">
              <label for="badge_2" class="form-label"><i class="bi bi-lightning-charge text-warning me-1"></i> Badge 2</label>
              <input type="text" name="badge_2" id="badge_2" class="form-control" 
                     value="<?= htmlspecialchars($hero['badge_2']) ?>" required>
            </div>
            <div class="col-md-4">
              <label for="badge_3" class="form-label"><i class="bi bi-tree text-info me-1"></i> Badge 3</label>
              <input type="text" name="badge_3" id="badge_3" class="form-control" 
                     value="<?= htmlspecialchars($hero['badge_3']) ?>" required>
            </div>
          </div>
        </div>
      </div>

      <!-- Panel 3: Call to Action Buttons -->
      <div class="panel-card mb-4">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-cursor-fill text-info"></i>
            <h6 class="mb-0 fw-bold">Call to Action Buttons</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="btn1_text" class="form-label">Primary Button Text</label>
              <input type="text" name="btn1_text" id="btn1_text" class="form-control" 
                     value="<?= htmlspecialchars($hero['btn1_text']) ?>" required>
            </div>
            <div class="col-md-6">
              <label for="btn1_link" class="form-label">Primary Button Link</label>
              <input type="text" name="btn1_link" id="btn1_link" class="form-control" 
                     value="<?= htmlspecialchars($hero['btn1_link']) ?>" required>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="btn2_text" class="form-label">Secondary Button Text</label>
              <input type="text" name="btn2_text" id="btn2_text" class="form-control" 
                     value="<?= htmlspecialchars($hero['btn2_text']) ?>" required>
            </div>
            <div class="col-md-6">
              <label for="btn2_link" class="form-label">Secondary Button Link</label>
              <input type="text" name="btn2_link" id="btn2_link" class="form-control" 
                     value="<?= htmlspecialchars($hero['btn2_link']) ?>" required>
            </div>
          </div>
        </div>
      </div>

      <!-- Panel 4: Hero Graphic Image -->
      <div class="panel-card mb-4">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-image text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Hero Showcase Image</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="row g-3 align-items-center">
            <div class="col-md-4 text-center">
              <div class="p-2 bg-dark rounded-3 border border-secondary border-opacity-25">
                <img id="imgPreviewTarget" src="../<?= htmlspecialchars($hero['image_path']) ?>" 
                     alt="Current Hero" class="img-fluid rounded" style="max-height: 140px; object-fit: contain;">
                <div class="small text-muted mt-1">Current Graphic</div>
              </div>
            </div>
            <div class="col-md-8">
              <label for="hero_image" class="form-label">Upload New Hero Image</label>
              <input type="file" name="hero_image" id="hero_image" class="form-control" accept="image/png, image/jpeg, image/webp">
              <div class="form-text text-muted mt-2">
                Recommended size: 800x800 to 1200x900 px. Leave empty to keep existing image.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Save Button -->
      <div class="d-flex gap-3">
        <button type="submit" class="btn btn-teal px-4 py-2 fs-6">
          <i class="bi bi-save2-fill me-2"></i> Save & Publish Changes
        </button>
        <a href="index.php" class="btn btn-outline-secondary px-4 py-2">
          Cancel
        </a>
      </div>

    </div>

    <!-- Right Column: Live Real-Time Preview -->
    <div class="col-lg-5">
      <div class="sticky-top" style="top: 96px; z-index: 10;">
        <div class="panel-card">
          <div class="panel-card-header">
            <div class="d-flex align-items-center justify-content-between w-100">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-eye-fill text-teal-light"></i>
                <h6 class="mb-0 fw-bold">Real-Time Visual Preview</h6>
              </div>
              <span class="badge bg-success" style="font-size: 0.7rem;"><i class="bi bi-record-circle me-1"></i> Live</span>
            </div>
          </div>
          <div class="panel-card-body p-3">
            <div class="live-preview-box">
              
              <!-- Tag badge preview -->
              <div class="mb-3">
                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-3 py-1" id="prev_tag" style="font-size: 0.75rem;">
                  <i class="bi bi-shield-check me-1"></i> <?= htmlspecialchars($hero['tag_badge']) ?>
                </span>
              </div>

              <!-- Headline preview -->
              <h3 class="fw-bold text-white mb-2" style="font-size: 1.35rem; line-height: 1.3;">
                <span id="prev_prefix"><?= htmlspecialchars($hero['headline_prefix']) ?></span>
                <span class="hero-highlight-demo" id="prev_highlight"><?= htmlspecialchars($hero['highlight_text']) ?></span>
              </h3>

              <!-- Subtext preview -->
              <p class="text-muted small mb-3" id="prev_subtext" style="line-height: 1.5; font-size: 0.82rem;">
                <?= htmlspecialchars($hero['subtext']) ?>
              </p>

              <!-- Badges preview -->
              <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="hero-pill-badge-demo" id="prev_b1"><i class="bi bi-check2-circle text-success"></i> <span><?= htmlspecialchars($hero['badge_1']) ?></span></span>
                <span class="hero-pill-badge-demo" id="prev_b2"><i class="bi bi-lightning-charge text-warning"></i> <span><?= htmlspecialchars($hero['badge_2']) ?></span></span>
                <span class="hero-pill-badge-demo" id="prev_b3"><i class="bi bi-tree text-info"></i> <span><?= htmlspecialchars($hero['badge_3']) ?></span></span>
              </div>

              <!-- Buttons preview -->
              <div class="d-flex gap-2 mb-3">
                <button type="button" class="btn btn-teal btn-sm" id="prev_btn1">
                  <i class="bi bi-grid-fill me-1"></i> <?= htmlspecialchars($hero['btn1_text']) ?>
                </button>
                <button type="button" class="btn btn-outline-light btn-sm" id="prev_btn2">
                  <i class="bi bi-file-earmark-text me-1"></i> <?= htmlspecialchars($hero['btn2_text']) ?>
                </button>
              </div>

              <!-- Image preview inside card -->
              <div class="p-2 bg-dark rounded border border-secondary border-opacity-25 text-center mt-3">
                <img id="prev_image" src="../<?= htmlspecialchars($hero['image_path']) ?>" class="img-fluid rounded" style="max-height: 160px; object-fit: contain;">
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</form>

<script>
  // Live typing preview
  function sync(inputId, targetId, prefix = '') {
    const el = document.getElementById(inputId);
    const target = document.getElementById(targetId);
    if (el && target) {
      el.addEventListener('input', function() {
        target.textContent = prefix + this.value;
      });
    }
  }

  sync('tag_badge', 'prev_tag');
  sync('headline_prefix', 'prev_prefix');
  sync('highlight_text', 'prev_highlight');
  sync('subtext', 'prev_subtext');
  
  const b1 = document.getElementById('badge_1');
  if (b1) b1.addEventListener('input', () => { document.querySelector('#prev_b1 span').textContent = b1.value; });
  const b2 = document.getElementById('badge_2');
  if (b2) b2.addEventListener('input', () => { document.querySelector('#prev_b2 span').textContent = b2.value; });
  const b3 = document.getElementById('badge_3');
  if (b3) b3.addEventListener('input', () => { document.querySelector('#prev_b3 span').textContent = b3.value; });

  const btn1 = document.getElementById('btn1_text');
  if (btn1) btn1.addEventListener('input', () => { document.getElementById('prev_btn1').innerHTML = '<i class="bi bi-grid-fill me-1"></i> ' + btn1.value; });
  const btn2 = document.getElementById('btn2_text');
  if (btn2) btn2.addEventListener('input', () => { document.getElementById('prev_btn2').innerHTML = '<i class="bi bi-file-earmark-text me-1"></i> ' + btn2.value; });

  // Live client-side image preview
  const fileInput = document.getElementById('hero_image');
  const imgTarget1 = document.getElementById('imgPreviewTarget');
  const imgTarget2 = document.getElementById('prev_image');

  if (fileInput) {
    fileInput.addEventListener('change', function() {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          if (imgTarget1) imgTarget1.src = e.target.result;
          if (imgTarget2) imgTarget2.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
  }
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
