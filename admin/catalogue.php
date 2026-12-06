<?php
// admin/catalogue.php
$pageTitle = 'Product Catalogue Upload';
require_once __DIR__ . '/layout_header.php';

$success = '';
$error = '';

function formatSizeLabel($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
    return $bytes . ' B';
}

function uploadCatalogueFile($fileInput) {
    if (!isset($fileInput) || $fileInput['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Please select a valid catalogue file to upload.'];
    }
    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts)) {
        return ['ok' => false, 'error' => 'Allowed formats: PDF, JPG, PNG, WebP.'];
    }
    if ($fileInput['size'] > 25 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Catalogue file size must be under 25MB.'];
    }
    $uploadDir = __DIR__ . '/../uploads/catalogues/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fileName = 'catalogue_' . time() . '_' . rand(100, 999) . '.' . $ext;
    if (move_uploaded_file($fileInput['tmp_name'], $uploadDir . $fileName)) {
        return [
            'ok' => true,
            'path' => 'uploads/catalogues/' . $fileName,
            'size_label' => formatSizeLabel($fileInput['size'])
        ];
    }
    return ['ok' => false, 'error' => 'Failed to save catalogue file. Check folder permissions.'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $error = 'Invalid security session token. Please reload and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add_catalogue' || $action === 'edit_catalogue') {
            $editId = ($action === 'edit_catalogue') ? (int)($_POST['catalogue_id'] ?? 0) : 0;
            $existing = null;
            if ($action === 'edit_catalogue') {
                $st = $pdo->prepare("SELECT * FROM `catalogues` WHERE `id` = ?");
                $st->execute([$editId]);
                $existing = $st->fetch();
                if (!$existing) $error = 'Catalogue record not found.';
            }

            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if (empty($title)) {
                $error = 'Catalogue Title is required.';
            }

            $filePath = $existing ? $existing['file_path'] : trim($_POST['existing_file_url'] ?? '');
            $sizeLabel = $existing ? $existing['file_size_label'] : '';

            if (empty($error) && isset($_FILES['catalogue_file']) && $_FILES['catalogue_file']['error'] === UPLOAD_ERR_OK) {
                $up = uploadCatalogueFile($_FILES['catalogue_file']);
                if (!$up['ok']) {
                    $error = $up['error'];
                } else {
                    $filePath = $up['path'];
                    $sizeLabel = $up['size_label'];
                }
            } elseif (empty($error) && empty($filePath)) {
                $error = 'Please upload a Catalogue PDF/Image file (or provide a file path).';
            }

            if (empty($error)) {
                if ($action === 'add_catalogue') {
                    $ins = $pdo->prepare("INSERT INTO `catalogues` (`title`, `description`, `file_path`, `file_size_label`, `is_active`) VALUES (?, ?, ?, ?, ?)");
                    if ($ins->execute([$title, $description, $filePath, $sizeLabel ?: 'PDF', $isActive])) {
                        $success = 'Catalogue "' . $title . '" uploaded and saved!';
                    } else {
                        $error = 'Failed to save catalogue record.';
                    }
                } else {
                    $upd = $pdo->prepare("UPDATE `catalogues` SET `title` = ?, `description` = ?, `file_path` = ?, `file_size_label` = ?, `is_active` = ? WHERE `id` = ?");
                    if ($upd->execute([$title, $description, $filePath, $sizeLabel ?: 'PDF', $isActive, $editId])) {
                        $success = 'Catalogue "' . $title . '" updated successfully!';
                    } else {
                        $error = 'Failed to update catalogue.';
                    }
                }
            }
        } elseif ($action === 'toggle_catalogue') {
            $cid = (int)($_POST['catalogue_id'] ?? 0);
            if ($cid > 0) {
                $pdo->prepare("UPDATE `catalogues` SET `is_active` = 1 - `is_active` WHERE `id` = ?")->execute([$cid]);
                $success = 'Catalogue visibility updated!';
            }
        } elseif ($action === 'delete_catalogue') {
            $cid = (int)($_POST['catalogue_id'] ?? 0);
            if ($cid > 0) {
                $st = $pdo->prepare("SELECT `file_path` FROM `catalogues` WHERE `id` = ?");
                $st->execute([$cid]);
                $row = $st->fetch();
                $pdo->prepare("DELETE FROM `catalogues` WHERE `id` = ?")->execute([$cid]);
                if ($row && strpos($row['file_path'], 'uploads/catalogues/') === 0) {
                    $diskPath = __DIR__ . '/../' . $row['file_path'];
                    if (is_file($diskPath)) @unlink($diskPath);
                }
                $success = 'Catalogue deleted successfully!';
            }
        }
    }
}

$catalogues = $pdo->query("SELECT * FROM `catalogues` ORDER BY `id` DESC")->fetchAll();
$cataloguesMap = [];
foreach ($catalogues as $cat) {
    $cataloguesMap[$cat['id']] = [
        'id' => (int)$cat['id'],
        'title' => $cat['title'],
        'description' => $cat['description'] ?? '',
        'file_path' => $cat['file_path'],
        'file_size_label' => $cat['file_size_label'] ?? '',
        'is_active' => (int)$cat['is_active'],
    ];
}
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-1">Product Catalogue Upload &amp; Management</h4>
    <p class="text-muted small mb-0">Upload your complete company product catalogue (PDF / Image). The latest active catalogue appears on the website for visitors to download.</p>
  </div>
  <a href="../index.php#products" target="_blank" class="btn btn-outline-info btn-sm">
    <i class="bi bi-box-arrow-up-right me-1"></i> Preview on Website
  </a>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(5, 150, 105, 0.2); border-left: 4px solid #10b981 !important; color: #a7f3d0;">
    <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
    <div><div class="fw-bold"><?= htmlspecialchars($success) ?></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(220, 38, 38, 0.2); border-left: 4px solid #ef4444 !important; color: #fca5a5;">
    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger"></i>
    <div><div class="fw-bold"><?= htmlspecialchars($error) ?></div></div>
  </div>
<?php endif; ?>

<div class="row g-4">
  <!-- Left Column: Upload New Catalogue Form -->
  <div class="col-lg-5">
    <div class="panel-card">
      <div class="panel-card-header">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-cloud-arrow-up-fill text-teal-light fs-5"></i>
          <h6 class="mb-0 fw-bold">Upload New Catalogue</h6>
        </div>
      </div>
      <div class="panel-card-body">
        <form method="POST" action="catalogue.php" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
          <input type="hidden" name="action" value="add_catalogue">

          <div class="mb-3">
            <label for="c_title" class="form-label">Catalogue Title *</label>
            <input type="text" name="title" id="c_title" class="form-control" placeholder="e.g., Nature Hygiene Complete Catalogue 2026" required>
          </div>

          <div class="mb-3">
            <label for="c_desc" class="form-label">Short Description (Optional)</label>
            <textarea name="description" id="c_desc" rows="2" class="form-control" placeholder="Full specification guide covering all commercial hand dryers..."></textarea>
          </div>

          <div class="mb-3">
            <label for="c_file" class="form-label">Catalogue File (PDF / Image, Max 25MB) *</label>
            <input type="file" name="catalogue_file" id="c_file" class="form-control" accept=".pdf,image/png,image/jpeg,image/webp" required>
          </div>

          <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" id="c_active" checked>
            <label class="form-check-label fw-semibold" for="c_active">Show "Download Catalogue" on Website</label>
          </div>

          <button type="submit" class="btn btn-teal w-100 py-2">
            <i class="bi bi-upload me-2"></i> Upload &amp; Publish Catalogue
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Right Column: Uploaded Catalogues List -->
  <div class="col-lg-7">
    <div class="panel-card">
      <div class="panel-card-header">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
          <div>
            <h6 class="mb-0 fw-bold">Uploaded Catalogues (<?= count($catalogues) ?>)</h6>
            <small class="text-muted">Manage, download, edit, or delete uploaded catalogue files.</small>
          </div>
        </div>
      </div>
      <div class="panel-card-body">
        <?php if (empty($catalogues)): ?>
          <div class="text-center py-5 text-muted">
            <i class="bi bi-file-earmark-arrow-up fs-1 d-block mb-2"></i>
            No catalogue uploaded yet. Use the form on the left to upload your PDF/Image catalogue.
          </div>
        <?php else: ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($catalogues as $cat): ?>
              <div class="p-3 rounded-3 border border-secondary border-opacity-25 bg-black bg-opacity-25">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                  <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                      <span class="fw-bold text-white"><?= htmlspecialchars($cat['title']) ?></span>
                      <?php if (!empty($cat['file_size_label'])): ?>
                        <span class="badge bg-secondary bg-opacity-50"><?= htmlspecialchars($cat['file_size_label']) ?></span>
                      <?php endif; ?>
                    </div>
                    <?php if (!empty($cat['description'])): ?>
                      <p class="small text-muted mb-2"><?= htmlspecialchars($cat['description']) ?></p>
                    <?php endif; ?>
                    <div class="small text-info"><i class="bi bi-link-45deg"></i> <code><?= htmlspecialchars($cat['file_path']) ?></code></div>
                  </div>
                  <div class="d-flex align-items-center gap-1 flex-wrap">
                    <a href="../<?= htmlspecialchars($cat['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-light" title="Open / Download">
                      <i class="bi bi-download me-1"></i> View
                    </a>
                    <form method="POST" action="catalogue.php" class="d-inline">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                      <input type="hidden" name="action" value="toggle_catalogue">
                      <input type="hidden" name="catalogue_id" value="<?= (int)$cat['id'] ?>">
                      <button type="submit" class="btn btn-sm <?= $cat['is_active'] ? 'btn-outline-success' : 'btn-outline-secondary' ?>">
                        <?= $cat['is_active'] ? 'Active' : 'Hidden' ?>
                      </button>
                    </form>
                    <button type="button" class="btn btn-sm btn-outline-info edit-cat-btn" data-id="<?= (int)$cat['id'] ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <form method="POST" action="catalogue.php" class="d-inline" onsubmit="return confirm('Delete this catalogue permanently?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                      <input type="hidden" name="action" value="delete_catalogue">
                      <input type="hidden" name="catalogue_id" value="<?= (int)$cat['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Edit Catalogue Modal -->
<div class="modal fade" id="editCatalogueModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="catalogue.php" enctype="multipart/form-data" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="edit_catalogue">
      <input type="hidden" name="catalogue_id" id="ec_id" value="">

      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-info me-2"></i>Edit Catalogue</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label">Catalogue Title *</label>
          <input type="text" name="title" id="ec_title" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Short Description</label>
          <textarea name="description" id="ec_desc" rows="2" class="form-control"></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Replace Catalogue File (Optional)</label>
          <input type="file" name="catalogue_file" class="form-control" accept=".pdf,image/png,image/jpeg,image/webp">
        </div>
        <div class="mb-3">
          <label class="form-label small">Current File Path</label>
          <input type="text" name="existing_file_url" id="ec_path" class="form-control form-control-sm">
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="is_active" id="ec_active">
          <label class="form-check-label" for="ec_active">Active on Website</label>
        </div>
      </div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-teal"><i class="bi bi-save2 me-1"></i> Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>
  const cataloguesMap = <?= json_encode($cataloguesMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
  const ecModalEl = document.getElementById('editCatalogueModal');
  let ecModal = null;

  document.querySelectorAll('.edit-cat-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const c = cataloguesMap[this.dataset.id];
      if (!c) return;
      document.getElementById('ec_id').value = c.id;
      document.getElementById('ec_title').value = c.title;
      document.getElementById('ec_desc').value = c.description;
      document.getElementById('ec_path').value = c.file_path;
      document.getElementById('ec_active').checked = (c.is_active === 1);
      if (!ecModal) ecModal = new bootstrap.Modal(ecModalEl);
      ecModal.show();
    });
  });
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
