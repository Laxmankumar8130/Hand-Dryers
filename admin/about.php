<?php
// admin/about.php
$pageTitle = 'Manage About Solutions';
require_once __DIR__ . '/layout_header.php';

$success = '';
$error = '';

// 1. Ensure about_section has a record
$stmt = $pdo->query("SELECT * FROM `about_section` LIMIT 1");
$about = $stmt->fetch();

if (!$about) {
    $pdo->prepare("INSERT INTO `about_section` (`tag_badge`, `title`, `description`, `btn_text`, `btn_link`, `image_path`) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([
            'About Our Solutions',
            'Revolutionizing Commercial Restroom Hygiene & Efficiency',
            'At Smart Automatic Hand Dryers, we deliver advanced touch-free hand-drying solutions designed for modern commercial spaces. From busy airports and corporate offices to hospitals and healthcare facilities, our high-speed dryers ensure superior hygiene, rapid drying, energy efficiency, and reliable performance—helping businesses reduce operational costs while creating cleaner, smarter, and more sustainable washroom environments.',
            'View Hand Dryer Models',
            '#products',
            'images/about-hand-dryer.jpg'
        ]);
    $about = $pdo->query("SELECT * FROM `about_section` LIMIT 1")->fetch();
}

// 2. Handle POST Requests (Update Section + Feature Cards CRUD)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $error = 'Invalid security session token. Please reload and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_about') {
            $tagBadge = trim($_POST['tag_badge'] ?? '');
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $btnText = trim($_POST['btn_text'] ?? '');
            $btnLink = trim($_POST['btn_link'] ?? '');
            $imagePath = $about['image_path'];

            if (empty($tagBadge) || empty($title) || empty($description) || empty($btnText) || empty($btnLink)) {
                $error = 'All text fields for About Our Solutions are required.';
            }

            if (empty($error) && isset($_FILES['about_image']) && $_FILES['about_image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['about_image'];
                $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
                $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                if (!in_array($fileExt, $allowedExts)) {
                    $error = 'Only JPG, PNG, and WebP image formats are allowed.';
                } elseif ($file['size'] > 6 * 1024 * 1024) {
                    $error = 'Uploaded image size must be under 6MB.';
                } else {
                    $uploadDir = __DIR__ . '/../uploads/about/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    $newFileName = 'about_' . time() . '_' . rand(100, 999) . '.' . $fileExt;
                    $destPath = $uploadDir . $newFileName;

                    if (move_uploaded_file($file['tmp_name'], $destPath)) {
                        $imagePath = 'uploads/about/' . $newFileName;
                    } else {
                        $error = 'Failed to save uploaded image. Please check directory permissions.';
                    }
                }
            }

            if (empty($error)) {
                $upd = $pdo->prepare("UPDATE `about_section` SET `tag_badge` = ?, `title` = ?, `description` = ?, `btn_text` = ?, `btn_link` = ?, `image_path` = ? WHERE `id` = ?");
                if ($upd->execute([$tagBadge, $title, $description, $btnText, $btnLink, $imagePath, $about['id']])) {
                    $success = 'About Our Solutions section updated successfully!';
                    $stmt = $pdo->prepare("SELECT * FROM `about_section` WHERE `id` = ?");
                    $stmt->execute([$about['id']]);
                    $about = $stmt->fetch();
                } else {
                    $error = 'Failed to update About section.';
                }
            }
        } elseif ($action === 'add_feature') {
            $iconClass = trim($_POST['icon_class'] ?? 'bi bi-check-circle');
            $featTitle = trim($_POST['feature_title'] ?? '');
            $featDesc = trim($_POST['feature_desc'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);

            if (empty($featTitle) || empty($featDesc)) {
                $error = 'Feature title and description are required.';
            } else {
                $ins = $pdo->prepare("INSERT INTO `about_features` (`icon_class`, `title`, `description`, `sort_order`) VALUES (?, ?, ?, ?)");
                if ($ins->execute([$iconClass ?: 'bi bi-check-circle', $featTitle, $featDesc, $sortOrder])) {
                    $success = 'New feature card added to About Our Solutions!';
                } else {
                    $error = 'Failed to add feature card.';
                }
            }
        } elseif ($action === 'edit_feature') {
            $featId = (int)($_POST['feature_id'] ?? 0);
            $iconClass = trim($_POST['icon_class'] ?? 'bi bi-check-circle');
            $featTitle = trim($_POST['feature_title'] ?? '');
            $featDesc = trim($_POST['feature_desc'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);

            if ($featId <= 0 || empty($featTitle) || empty($featDesc)) {
                $error = 'Invalid feature ID or missing required fields.';
            } else {
                $updFeat = $pdo->prepare("UPDATE `about_features` SET `icon_class` = ?, `title` = ?, `description` = ?, `sort_order` = ? WHERE `id` = ?");
                if ($updFeat->execute([$iconClass ?: 'bi bi-check-circle', $featTitle, $featDesc, $sortOrder, $featId])) {
                    $success = 'Feature card updated successfully!';
                } else {
                    $error = 'Failed to update feature card.';
                }
            }
        } elseif ($action === 'delete_feature') {
            $featId = (int)($_POST['feature_id'] ?? 0);
            if ($featId > 0) {
                $del = $pdo->prepare("DELETE FROM `about_features` WHERE `id` = ?");
                if ($del->execute([$featId])) {
                    $success = 'Feature card deleted successfully!';
                } else {
                    $error = 'Failed to delete feature card.';
                }
            }
        }
    }
}

// Fetch all feature cards ordered by sort_order, id
$features = $pdo->query("SELECT * FROM `about_features` ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-1">About Our Solutions Management</h4>
    <p class="text-muted small mb-0">Manage the About section copy, showcase photo, CTA button, and highlight feature cards (Full CRUD).</p>
  </div>
  <a href="../index.php#about" target="_blank" class="btn btn-outline-info btn-sm">
    <i class="bi bi-box-arrow-up-right me-1"></i> Preview on Website
  </a>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(5, 150, 105, 0.2); border-left: 4px solid #10b981 !important; color: #a7f3d0;">
    <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
    <div>
      <div class="fw-bold"><?= htmlspecialchars($success) ?></div>
      <small class="text-light opacity-75">Changes are immediately live on the homepage.</small>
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

<div class="row g-4 mb-4">
  <!-- Left Column: Section Content Form -->
  <div class="col-lg-7">
    <form method="POST" action="about.php" enctype="multipart/form-data" id="aboutForm">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="update_about">

      <!-- Panel 1: Main Copy -->
      <div class="panel-card mb-4">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-fonts text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Section Headline &amp; Overview</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="mb-3">
            <label for="tag_badge" class="form-label">Section Tag Badge</label>
            <input type="text" name="tag_badge" id="tag_badge" class="form-control"
                   value="<?= htmlspecialchars($about['tag_badge']) ?>" required>
            <div class="form-text text-muted">Example: <em>About Our Solutions</em></div>
          </div>

          <div class="mb-3">
            <label for="title" class="form-label">Section Main Title</label>
            <input type="text" name="title" id="title" class="form-control"
                   value="<?= htmlspecialchars($about['title']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="description" class="form-label">Description Paragraph</label>
            <textarea name="description" id="description" rows="4" class="form-control" required><?= htmlspecialchars($about['description']) ?></textarea>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="btn_text" class="form-label">Button Text</label>
              <input type="text" name="btn_text" id="btn_text" class="form-control"
                     value="<?= htmlspecialchars($about['btn_text']) ?>" required>
            </div>
            <div class="col-md-6">
              <label for="btn_link" class="form-label">Button Link / Anchor</label>
              <input type="text" name="btn_link" id="btn_link" class="form-control"
                     value="<?= htmlspecialchars($about['btn_link']) ?>" required>
            </div>
          </div>
        </div>
      </div>

      <!-- Panel 2: About Image Upload -->
      <div class="panel-card mb-4">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-image text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Section Showcase Photo</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="row g-3 align-items-center">
            <div class="col-md-4 text-center">
              <div class="p-2 bg-dark rounded-3 border border-secondary border-opacity-25">
                <img id="imgPreviewTarget" src="../<?= htmlspecialchars($about['image_path']) ?>"
                     alt="Current About Photo" class="img-fluid rounded" style="max-height: 150px; object-fit: cover;">
                <div class="small text-muted mt-1">Current Photo</div>
              </div>
            </div>
            <div class="col-md-8">
              <label for="about_image" class="form-label">Upload New Showcase Image</label>
              <input type="file" name="about_image" id="about_image" class="form-control" accept="image/png, image/jpeg, image/webp">
              <div class="form-text text-muted mt-2">
                Supports JPG, PNG, WebP (Max 6MB). Leave empty to keep current image.
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex gap-3">
        <button type="submit" class="btn btn-teal px-4 py-2 fs-6">
          <i class="bi bi-save2-fill me-2"></i> Save About Section
        </button>
        <a href="index.php" class="btn btn-outline-secondary px-4 py-2">Back to Dashboard</a>
      </div>
    </form>
  </div>

  <!-- Right Column: Real-Time Visual Preview -->
  <div class="col-lg-5">
    <div class="sticky-top" style="top: 96px; z-index: 10;">
      <div class="panel-card">
        <div class="panel-card-header">
          <div class="d-flex align-items-center justify-content-between w-100">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-eye-fill text-teal-light"></i>
              <h6 class="mb-0 fw-bold">Real-Time Section Preview</h6>
            </div>
            <span class="badge bg-success" style="font-size: 0.7rem;"><i class="bi bi-record-circle me-1"></i> Live</span>
          </div>
        </div>
        <div class="panel-card-body p-3">
          <div class="rounded-3 p-3 bg-white text-dark shadow-sm">
            <!-- Image preview -->
            <div class="mb-3 text-center">
              <img id="prev_image" src="../<?= htmlspecialchars($about['image_path']) ?>" class="img-fluid rounded-3 shadow-sm" style="max-height: 170px; width: 100%; object-fit: cover;">
            </div>

            <!-- Tag badge -->
            <div class="mb-2">
              <span id="prev_tag" class="d-inline-block px-3 py-1 rounded-pill fw-bold text-uppercase" style="background: #e6f7f1; color: #059669; font-size: 0.7rem; letter-spacing: 0.05em;">
                <?= htmlspecialchars($about['tag_badge']) ?>
              </span>
            </div>

            <!-- Title -->
            <h5 id="prev_title" class="fw-bold mb-2" style="color: #0b1d33; line-height: 1.3;">
              <?= htmlspecialchars($about['title']) ?>
            </h5>

            <!-- Description -->
            <p id="prev_desc" class="text-secondary mb-3" style="font-size: 0.8rem; line-height: 1.5;">
              <?= htmlspecialchars($about['description']) ?>
            </p>

            <!-- Feature cards mini preview -->
            <div class="row g-2 mb-3">
              <?php foreach ($features as $feat): ?>
                <?php $isImageIcon = preg_match('/\.(svg|png|jpe?g|webp)$/i', $feat['icon_class']); ?>
                <div class="col-4 col-sm-3">
                  <div class="p-2 rounded-2 border bg-light h-100 d-flex flex-column align-items-center text-center gap-1">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                      <?php if ($isImageIcon): ?>
                        <img src="../<?= htmlspecialchars($feat['icon_class']) ?>" alt="<?= htmlspecialchars($feat['title']) ?>" style="width: 34px; height: 34px; object-fit: contain;">
                      <?php else: ?>
                        <i class="<?= htmlspecialchars($feat['icon_class']) ?>" style="color: #00a3ee; font-size: 1.2rem;"></i>
                      <?php endif; ?>
                    </div>
                    <div class="fw-bold" style="font-size: 0.68rem; color: #0b1d33; line-height: 1.2;"><?= htmlspecialchars($feat['title']) ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Button preview -->
            <div>
              <span id="prev_btn" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold" style="border: 1.5px solid #0b1d33; color: #0b1d33; font-size: 0.78rem;">
                <i class="bi bi-arrow-right-circle me-1"></i> <span id="prev_btn_text"><?= htmlspecialchars($about['btn_text']) ?></span>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Feature Cards CRUD Panel -->
<div class="panel-card">
  <div class="panel-card-header flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-grid-3x3-gap-fill text-teal-light fs-5"></i>
      <div>
        <h6 class="mb-0 fw-bold">Highlight Feature Cards (Create / Read / Update / Delete)</h6>
        <small class="text-muted">These cards appear in a 2-column grid under the About description.</small>
      </div>
    </div>
    <button type="button" class="btn btn-teal btn-sm" data-bs-toggle="modal" data-bs-target="#addFeatureModal">
      <i class="bi bi-plus-circle me-1"></i> Add Feature Card
    </button>
  </div>
  <div class="panel-card-body">
    <?php if (empty($features)): ?>
      <div class="text-center py-4 text-muted">
        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
        No feature cards added yet. Click <strong>Add Feature Card</strong> to create one.
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent; --bs-table-border-color: #17365c;">
          <thead>
            <tr class="text-muted small text-uppercase">
              <th style="width: 70px;">Order</th>
              <th style="width: 70px;">Icon</th>
              <th>Title</th>
              <th>Description</th>
              <th class="text-end" style="width: 170px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($features as $feat): ?>
              <tr>
                <td><span class="badge bg-secondary bg-opacity-50">#<?= (int)$feat['sort_order'] ?></span></td>
                <td>
                  <?php $isImageIcon = preg_match('/\.(svg|png|jpe?g|webp)$/i', $feat['icon_class']); ?>
                  <div class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 38px; height: 38px; background: rgba(255, 255, 255, 0.95); color: #00a3ee; border: 1px solid rgba(0, 163, 238, 0.3);">
                    <?php if ($isImageIcon): ?>
                      <img src="../<?= htmlspecialchars($feat['icon_class']) ?>" alt="<?= htmlspecialchars($feat['title']) ?>" style="width: 30px; height: 30px; object-fit: contain;">
                    <?php else: ?>
                      <i class="<?= htmlspecialchars($feat['icon_class']) ?> fs-5"></i>
                    <?php endif; ?>
                  </div>
                </td>
                <td class="fw-bold text-white"><?= htmlspecialchars($feat['title']) ?></td>
                <td class="text-muted small"><?= htmlspecialchars($feat['description']) ?></td>
                <td class="text-end">
                  <button type="button"
                          class="btn btn-sm btn-outline-info me-1 edit-feature-btn"
                          data-id="<?= (int)$feat['id'] ?>"
                          data-icon="<?= htmlspecialchars($feat['icon_class']) ?>"
                          data-title="<?= htmlspecialchars($feat['title']) ?>"
                          data-desc="<?= htmlspecialchars($feat['description']) ?>"
                          data-order="<?= (int)$feat['sort_order'] ?>"
                          data-bs-toggle="modal"
                          data-bs-target="#editFeatureModal">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                  <form method="POST" action="about.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this feature card?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="action" value="delete_feature">
                    <input type="hidden" name="feature_id" value="<?= (int)$feat['id'] ?>">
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

<!-- Add Feature Modal -->
<div class="modal fade" id="addFeatureModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="about.php" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="add_feature">
      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-success me-2"></i>Add Feature Card</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="add_title" class="form-label">Feature Title</label>
          <input type="text" name="feature_title" id="add_title" class="form-control" placeholder="e.g., Medical-Grade HEPA" required>
        </div>
        <div class="mb-3">
          <label for="add_desc" class="form-label">Feature Description</label>
          <textarea name="feature_desc" id="add_desc" rows="3" class="form-control" placeholder="Short explanation shown under the title..." required></textarea>
        </div>
        <div class="row g-3 mb-2">
          <div class="col-md-8">
            <label for="add_icon" class="form-label">Icon Class (Bootstrap / Font Awesome)</label>
            <input type="text" name="icon_class" id="add_icon" class="form-control" value="bi bi-virus" required>
          </div>
          <div class="col-md-4">
            <label for="add_order" class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="add_order" class="form-control" value="<?= count($features) + 1 ?>" min="0">
          </div>
        </div>
        <div class="mt-2">
          <small class="text-muted d-block mb-1">Quick Icon Presets:</small>
          <div class="d-flex flex-wrap gap-1">
            <?php
            $presetIcons = [
                'bi bi-virus', 'bi bi-cpu', 'bi bi-shield-shaded', 'fa-solid fa-leaf',
                'bi bi-lightning-charge', 'bi bi-award', 'bi bi-droplet-half', 'bi bi-check2-circle'
            ];
            foreach ($presetIcons as $ic): ?>
              <button type="button" class="btn btn-sm btn-outline-secondary icon-preset-btn" data-target="add_icon" data-icon="<?= $ic ?>" title="<?= $ic ?>">
                <i class="<?= $ic ?>"></i>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-teal"><i class="bi bi-check-lg me-1"></i> Create Feature</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Feature Modal -->
<div class="modal fade" id="editFeatureModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="about.php" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="edit_feature">
      <input type="hidden" name="feature_id" id="edit_feature_id" value="">
      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-info me-2"></i>Edit Feature Card</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="edit_title" class="form-label">Feature Title</label>
          <input type="text" name="feature_title" id="edit_title" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="edit_desc" class="form-label">Feature Description</label>
          <textarea name="feature_desc" id="edit_desc" rows="3" class="form-control" required></textarea>
        </div>
        <div class="row g-3 mb-2">
          <div class="col-md-8">
            <label for="edit_icon" class="form-label">Icon Class (Bootstrap / Font Awesome)</label>
            <input type="text" name="icon_class" id="edit_icon" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label for="edit_order" class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="edit_order" class="form-control" min="0">
          </div>
        </div>
        <div class="mt-2">
          <small class="text-muted d-block mb-1">Quick Icon Presets:</small>
          <div class="d-flex flex-wrap gap-1">
            <?php foreach ($presetIcons as $ic): ?>
              <button type="button" class="btn btn-sm btn-outline-secondary icon-preset-btn" data-target="edit_icon" data-icon="<?= $ic ?>" title="<?= $ic ?>">
                <i class="<?= $ic ?>"></i>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-teal"><i class="bi bi-save me-1"></i> Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>
  // Live typing preview for About Section
  function syncText(inputId, targetId) {
    const input = document.getElementById(inputId);
    const target = document.getElementById(targetId);
    if (input && target) {
      input.addEventListener('input', function() {
        target.textContent = this.value;
      });
    }
  }
  syncText('tag_badge', 'prev_tag');
  syncText('title', 'prev_title');
  syncText('description', 'prev_desc');

  const btnInput = document.getElementById('btn_text');
  const prevBtnText = document.getElementById('prev_btn_text');
  if (btnInput && prevBtnText) {
    btnInput.addEventListener('input', function() {
      prevBtnText.textContent = this.value;
    });
  }

  // Live image preview
  const aboutImgInput = document.getElementById('about_image');
  const imgTarget1 = document.getElementById('imgPreviewTarget');
  const imgTarget2 = document.getElementById('prev_image');
  if (aboutImgInput) {
    aboutImgInput.addEventListener('change', function() {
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

  // Populate Edit Feature Modal
  document.querySelectorAll('.edit-feature-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.getElementById('edit_feature_id').value = this.dataset.id;
      document.getElementById('edit_icon').value = this.dataset.icon;
      document.getElementById('edit_title').value = this.dataset.title;
      document.getElementById('edit_desc').value = this.dataset.desc;
      document.getElementById('edit_order').value = this.dataset.order;
    });
  });

  // Icon preset buttons
  document.querySelectorAll('.icon-preset-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const targetInput = document.getElementById(this.dataset.target);
      if (targetInput) {
        targetInput.value = this.dataset.icon;
      }
    });
  });
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
