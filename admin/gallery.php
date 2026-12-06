<?php
// admin/gallery.php
$pageTitle = 'Manage Restroom Gallery';
require_once __DIR__ . '/layout_header.php';

$success = '';
$error = '';

function uploadGalleryImage($fileInput) {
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
    $uploadDir = __DIR__ . '/../uploads/gallery/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fileName = 'gal_' . time() . '_' . rand(100, 999) . '.' . $ext;
    if (move_uploaded_file($fileInput['tmp_name'], $uploadDir . $fileName)) {
        return ['ok' => true, 'path' => 'uploads/gallery/' . $fileName];
    }
    return ['ok' => false, 'error' => 'Failed to save uploaded gallery image.'];
}

// 1. Ensure gallery_section exists
$galSec = $pdo->query("SELECT * FROM `gallery_section` LIMIT 1")->fetch();
if (!$galSec) {
    $pdo->prepare("INSERT INTO `gallery_section` (`tag_badge`, `title`, `subtitle`) VALUES (?, ?, ?)")->execute([
        'Real World Installations',
        'Product Gallery & Restroom Showcase',
        'See how our automatic hand dryers integrate seamlessly into prestigious commercial washrooms around the globe. Click any image to view details.'
    ]);
    $galSec = $pdo->query("SELECT * FROM `gallery_section` LIMIT 1")->fetch();
}

// 2. Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $error = 'Invalid security session token. Please reload and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_section') {
            $tagBadge = trim($_POST['tag_badge'] ?? '');
            $secTitle = trim($_POST['section_title'] ?? '');
            $secSubtitle = trim($_POST['section_subtitle'] ?? '');
            if (empty($tagBadge) || empty($secTitle) || empty($secSubtitle)) {
                $error = 'Tag badge, title, and subtitle are required.';
            } else {
                $upd = $pdo->prepare("UPDATE `gallery_section` SET `tag_badge` = ?, `title` = ?, `subtitle` = ? WHERE `id` = ?");
                if ($upd->execute([$tagBadge, $secTitle, $secSubtitle, $galSec['id']])) {
                    $success = 'Gallery section headings updated successfully!';
                    $galSec = $pdo->query("SELECT * FROM `gallery_section` LIMIT 1")->fetch();
                } else {
                    $error = 'Failed to update gallery headings.';
                }
            }
        } elseif ($action === 'add_item' || $action === 'edit_item') {
            $editId = ($action === 'edit_item') ? (int)($_POST['item_id'] ?? 0) : 0;
            $existing = null;
            if ($action === 'edit_item') {
                $st = $pdo->prepare("SELECT * FROM `gallery_items` WHERE `id` = ?");
                $st->execute([$editId]);
                $existing = $st->fetch();
                if (!$existing) {
                    $error = 'Selected gallery item not found.';
                }
            }

            $overlayTitle = trim($_POST['overlay_title'] ?? '');
            $overlayLocation = trim($_POST['overlay_location'] ?? '');
            $modalTitle = trim($_POST['modal_title'] ?? '');
            $category = trim($_POST['category'] ?? 'Commercial');
            $description = trim($_POST['description'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if (empty($overlayTitle) || empty($overlayLocation) || empty($modalTitle) || empty($description)) {
                $error = 'Overlay Title, Location, Modal Title, and Description are required.';
            }

            $imagePath = $existing ? $existing['image_path'] : trim($_POST['existing_image_url'] ?? '');
            if (empty($error) && isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] === UPLOAD_ERR_OK) {
                $up = uploadGalleryImage($_FILES['gallery_image']);
                if (!$up['ok']) {
                    $error = $up['error'];
                } elseif ($up['path']) {
                    $imagePath = $up['path'];
                }
            }
            if (empty($error) && empty($imagePath)) {
                $imagePath = 'images/gallery-1.jpg';
            }

            if (empty($error)) {
                if ($action === 'add_item') {
                    $ins = $pdo->prepare("INSERT INTO `gallery_items` (`image_path`, `overlay_title`, `overlay_location`, `modal_title`, `category`, `description`, `sort_order`, `is_active`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    if ($ins->execute([$imagePath, $overlayTitle, $overlayLocation, $modalTitle, $category ?: 'Commercial', $description, $sortOrder, $isActive])) {
                        $success = 'New installation photo added to Gallery!';
                    } else {
                        $error = 'Failed to add installation photo.';
                    }
                } else {
                    $upd = $pdo->prepare("UPDATE `gallery_items` SET `image_path` = ?, `overlay_title` = ?, `overlay_location` = ?, `modal_title` = ?, `category` = ?, `description` = ?, `sort_order` = ?, `is_active` = ? WHERE `id` = ?");
                    if ($upd->execute([$imagePath, $overlayTitle, $overlayLocation, $modalTitle, $category ?: 'Commercial', $description, $sortOrder, $isActive, $editId])) {
                        $success = 'Gallery item updated successfully!';
                    } else {
                        $error = 'Failed to update gallery item.';
                    }
                }
            }
        } elseif ($action === 'toggle_item') {
            $gid = (int)($_POST['item_id'] ?? 0);
            if ($gid > 0) {
                $pdo->prepare("UPDATE `gallery_items` SET `is_active` = 1 - `is_active` WHERE `id` = ?")->execute([$gid]);
                $success = 'Gallery item visibility updated!';
            }
        } elseif ($action === 'delete_item') {
            $gid = (int)($_POST['item_id'] ?? 0);
            if ($gid > 0) {
                $pdo->prepare("DELETE FROM `gallery_items` WHERE `id` = ?")->execute([$gid]);
                $success = 'Gallery item deleted successfully!';
            }
        }
    }
}

$items = $pdo->query("SELECT * FROM `gallery_items` ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
$itemsMap = [];
foreach ($items as $it) {
    $itemsMap[$it['id']] = [
        'id' => (int)$it['id'],
        'image_path' => $it['image_path'],
        'overlay_title' => $it['overlay_title'],
        'overlay_location' => $it['overlay_location'],
        'modal_title' => $it['modal_title'],
        'category' => $it['category'],
        'description' => $it['description'],
        'sort_order' => (int)$it['sort_order'],
        'is_active' => (int)$it['is_active'],
    ];
}
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-1">Real World Installations Gallery Management</h4>
    <p class="text-muted small mb-0">Manage section headings, restroom showcase photos, hover overlays, and lightbox modal details (Full CRUD).</p>
  </div>
  <div class="d-flex gap-2">
    <a href="../index.php#gallery" target="_blank" class="btn btn-outline-info btn-sm">
      <i class="bi bi-box-arrow-up-right me-1"></i> Preview on Website
    </a>
    <button type="button" class="btn btn-teal btn-sm" id="openAddGalBtn">
      <i class="bi bi-plus-circle me-1"></i> Add Installation Photo
    </button>
  </div>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(5, 150, 105, 0.2); border-left: 4px solid #10b981 !important; color: #a7f3d0;">
    <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
    <div>
      <div class="fw-bold"><?= htmlspecialchars($success) ?></div>
      <small class="text-light opacity-75">Changes are immediately reflected on the live gallery &amp; lightbox.</small>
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
      <h6 class="mb-0 fw-bold">Gallery Section Header Settings</h6>
    </div>
  </div>
  <div class="panel-card-body">
    <form method="POST" action="gallery.php" class="row g-3 align-items-end">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="update_section">
      <div class="col-md-3">
        <label for="tag_badge" class="form-label">Section Tag Badge</label>
        <input type="text" name="tag_badge" id="tag_badge" class="form-control" value="<?= htmlspecialchars($galSec['tag_badge']) ?>" required>
      </div>
      <div class="col-md-4">
        <label for="section_title" class="form-label">Section Title</label>
        <input type="text" name="section_title" id="section_title" class="form-control" value="<?= htmlspecialchars($galSec['title']) ?>" required>
      </div>
      <div class="col-md-3">
        <label for="section_subtitle" class="form-label">Section Subtitle</label>
        <input type="text" name="section_subtitle" id="section_subtitle" class="form-control" value="<?= htmlspecialchars($galSec['subtitle']) ?>" required>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-teal w-100">
          <i class="bi bi-save2 me-1"></i> Save Header
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Gallery Showcase Grid CRUD -->
<div class="panel-card">
  <div class="panel-card-header flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-images text-teal-light fs-5"></i>
      <div>
        <h6 class="mb-0 fw-bold">Installation Photos Showcase (<?= count($items) ?> Items)</h6>
        <small class="text-muted">Manage restroom photos, hover overlay titles, categories, and lightbox descriptions.</small>
      </div>
    </div>
    <button type="button" class="btn btn-teal btn-sm" id="openAddGalBtn2">
      <i class="bi bi-plus-circle me-1"></i> Add Photo
    </button>
  </div>

  <div class="panel-card-body">
    <?php if (empty($items)): ?>
      <div class="text-center py-5 text-muted">
        <i class="bi bi-images fs-1 d-block mb-2"></i>
        No installation photos added yet. Click <strong>Add Installation Photo</strong> to create one.
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($items as $it): ?>
          <div class="col-xl-4 col-md-6">
            <div class="rounded-3 border border-secondary border-opacity-25 bg-black bg-opacity-25 overflow-hidden h-100 d-flex flex-column">
              <div class="position-relative" style="height: 190px; background: #061120;">
                <img src="../<?= htmlspecialchars($it['image_path']) ?>" alt="<?= htmlspecialchars($it['modal_title']) ?>" class="w-100 h-100" style="object-fit: cover;">
                <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2">#<?= (int)$it['sort_order'] ?></span>
                <span class="badge bg-success position-absolute top-0 end-0 m-2"><?= htmlspecialchars($it['category']) ?></span>
              </div>
              <div class="p-3 flex-grow-1 d-flex flex-column">
                <div class="fw-bold text-white mb-1"><?= htmlspecialchars($it['overlay_title']) ?></div>
                <div class="small text-info mb-2"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($it['overlay_location']) ?></div>
                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.45;">
                  <?= htmlspecialchars(mb_strimwidth($it['description'], 0, 110, '...')) ?>
                </p>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-secondary border-opacity-25">
                  <form method="POST" action="gallery.php" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="action" value="toggle_item">
                    <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                    <button type="submit" class="btn btn-sm <?= $it['is_active'] ? 'btn-outline-success' : 'btn-outline-secondary' ?>">
                      <?= $it['is_active'] ? '<i class="bi bi-eye-fill me-1"></i> Active' : '<i class="bi bi-eye-slash me-1"></i> Hidden' ?>
                    </button>
                  </form>
                  <div class="d-flex gap-1">
                    <button type="button" class="btn btn-sm btn-outline-info edit-gal-btn" data-id="<?= (int)$it['id'] ?>">
                      <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <form method="POST" action="gallery.php" class="d-inline" onsubmit="return confirm('Delete this gallery item permanently?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                      <input type="hidden" name="action" value="delete_item">
                      <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Add / Edit Gallery Item Modal -->
<div class="modal fade" id="galleryFormModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="POST" action="gallery.php" enctype="multipart/form-data" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" id="gal_form_action" value="add_item">
      <input type="hidden" name="item_id" id="gal_item_id" value="">

      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold" id="galModalHeading"><i class="bi bi-plus-circle text-success me-2"></i>Add Installation Photo</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-md-5 text-center">
            <div class="p-2 bg-black bg-opacity-50 rounded-3 border border-secondary">
              <img id="g_img_preview" src="../images/gallery-1.jpg" class="img-fluid rounded-2 w-100" style="height: 170px; object-fit: cover;">
              <div class="small text-muted mt-2">Preview</div>
            </div>
          </div>
          <div class="col-md-7">
            <div class="mb-3">
              <label class="form-label">Upload Installation Photo</label>
              <input type="file" name="gallery_image" id="g_gallery_image" class="form-control" accept="image/png, image/jpeg, image/webp">
            </div>
            <div class="mb-3">
              <label class="form-label">Or Existing Image Path</label>
              <input type="text" name="existing_image_url" id="g_existing_image_url" class="form-control" placeholder="images/gallery-1.jpg">
            </div>
            <div class="row g-2">
              <div class="col-6">
                <label class="form-label">Category Badge</label>
                <input type="text" name="category" id="g_category" class="form-control" value="Corporate" required>
              </div>
              <div class="col-3">
                <label class="form-label">Order</label>
                <input type="number" name="sort_order" id="g_sort_order" class="form-control" value="<?= count($items) + 1 ?>" min="0">
              </div>
              <div class="col-3 d-flex align-items-end pb-2">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="is_active" id="g_is_active" checked>
                  <label class="form-check-label small" for="g_is_active">Active</label>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label">Hover Overlay Title *</label>
            <input type="text" name="overlay_title" id="g_overlay_title" class="form-control" placeholder="e.g., Automatic Hand Dryer" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Hover Overlay Location *</label>
            <input type="text" name="overlay_location" id="g_overlay_location" class="form-control" placeholder="e.g., Corporate Tech Park" required>
          </div>

          <div class="col-12">
            <label class="form-label">Lightbox Modal Full Title *</label>
            <input type="text" name="modal_title" id="g_modal_title" class="form-control" placeholder="e.g., Automatic Hand Dryer in Corporate Tech Park" required>
          </div>

          <div class="col-12">
            <label class="form-label">Lightbox Description *</label>
            <textarea name="description" id="g_description" rows="3" class="form-control" required></textarea>
          </div>
        </div>
      </div>

      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-teal px-4"><i class="bi bi-save2 me-1"></i> Save Photo</button>
      </div>
    </form>
  </div>
</div>

<script>
  const itemsMap = <?= json_encode($itemsMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
  const galModalEl = document.getElementById('galleryFormModal');
  let galModal = null;

  function getGalModal() {
    if (!galModal) galModal = new bootstrap.Modal(galModalEl);
    return galModal;
  }

  function openAddGalleryModal() {
    document.getElementById('gal_form_action').value = 'add_item';
    document.getElementById('gal_item_id').value = '';
    document.getElementById('galModalHeading').innerHTML = '<i class="bi bi-plus-circle text-success me-2"></i>Add Installation Photo';
    document.getElementById('g_overlay_title').value = '';
    document.getElementById('g_overlay_location').value = '';
    document.getElementById('g_modal_title').value = '';
    document.getElementById('g_category').value = 'Corporate';
    document.getElementById('g_description').value = '';
    document.getElementById('g_sort_order').value = <?= count($items) + 1 ?>;
    document.getElementById('g_existing_image_url').value = '';
    document.getElementById('g_img_preview').src = '../images/gallery-1.jpg';
    document.getElementById('g_is_active').checked = true;
    document.getElementById('g_gallery_image').value = '';
    getGalModal().show();
  }

  document.getElementById('openAddGalBtn').addEventListener('click', openAddGalleryModal);
  document.getElementById('openAddGalBtn2').addEventListener('click', openAddGalleryModal);

  document.querySelectorAll('.edit-gal-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const it = itemsMap[this.dataset.id];
      if (!it) return;
      document.getElementById('gal_form_action').value = 'edit_item';
      document.getElementById('gal_item_id').value = it.id;
      document.getElementById('galModalHeading').innerHTML = '<i class="bi bi-pencil-square text-info me-2"></i>Edit: ' + it.overlay_title;
      document.getElementById('g_overlay_title').value = it.overlay_title;
      document.getElementById('g_overlay_location').value = it.overlay_location;
      document.getElementById('g_modal_title').value = it.modal_title;
      document.getElementById('g_category').value = it.category;
      document.getElementById('g_description').value = it.description;
      document.getElementById('g_sort_order').value = it.sort_order;
      document.getElementById('g_existing_image_url').value = it.image_path;
      document.getElementById('g_img_preview').src = '../' + it.image_path;
      document.getElementById('g_is_active').checked = (it.is_active === 1);
      document.getElementById('g_gallery_image').value = '';
      getGalModal().show();
    });
  });

  document.getElementById('g_gallery_image').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('g_img_preview').src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  });
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
