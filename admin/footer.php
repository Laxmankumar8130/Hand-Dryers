<?php
// admin/footer.php
$pageTitle = 'Manage Footer & Links';
require_once __DIR__ . '/layout_header.php';

$success = '';
$error = '';

// 1. Ensure footer_section exists
$footerSec = $pdo->query("SELECT * FROM `footer_section` LIMIT 1")->fetch();
if (!$footerSec) {
    $pdo->prepare("INSERT INTO `footer_section` (
        `logo_path`, `description`,
        `badge_1_icon`, `badge_1_text`, `badge_2_icon`, `badge_2_text`, `badge_3_icon`, `badge_3_text`,
        `nav_heading`, `cat_heading`, `contact_heading`,
        `phone`, `email`, `website`, `address`,
        `copyright_text`, `copyright_link`, `privacy_label`, `privacy_text`, `terms_label`, `terms_text`
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")->execute([
        'images/Logo.png',
        'Upgrade your washroom with an Automatic Hand Dryers for fast, hygienic, and touch-free hand drying. Energy-efficient, stylish, and durable, it reduces paper towel waste and ensures a cleaner, more convenient experience for every user.',
        'bi bi-shield-check', 'CE Certified',
        'bi bi-recycle', 'RoHS Compliant',
        'bi bi-droplet-half', 'IPX4 Splashproof',
        'Navigation', 'Dryer Categories', 'Direct Contact',
        '+91 9205920583', 'info@naturehygieneindia.com', 'www.naturehygieneindia.com',
        '580/1, Link Road, Sahibabad Industrial Area, Site-IV, Ghaziabad, Uttar Pradesh - 201010',
        '© 2026 Nature Hygiene & Entrance Automations, All Rights Reserved.',
        'https://naturehygieneindia.co.in/',
        'Privacy Policy', 'Privacy Policy: All customer and quotation request information is strictly confidential.',
        'Terms & Conditions', 'Terms: Standard commercial manufacturer warranty applies to all purchased hand dryer units.'
    ]);
    $footerSec = $pdo->query("SELECT * FROM `footer_section` LIMIT 1")->fetch();
}

// 2. Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $error = 'Invalid security session token. Please reload and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_footer') {
            $logoPath = $footerSec['logo_path'];
            if (isset($_FILES['footer_logo']) && $_FILES['footer_logo']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['footer_logo'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'])) {
                    $error = 'Logo must be PNG, JPG, WebP, or SVG.';
                } elseif ($file['size'] > 4 * 1024 * 1024) {
                    $error = 'Logo file size must be under 4MB.';
                } else {
                    $dir = __DIR__ . '/../uploads/footer/';
                    if (!is_dir($dir)) mkdir($dir, 0777, true);
                    $fname = 'logo_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    if (move_uploaded_file($file['tmp_name'], $dir . $fname)) {
                        $logoPath = 'uploads/footer/' . $fname;
                    } else {
                        $error = 'Failed to upload logo image.';
                    }
                }
            }

            $description = trim($_POST['description'] ?? '');
            $b1Icon = trim($_POST['badge_1_icon'] ?? 'bi bi-shield-check');
            $b1Text = trim($_POST['badge_1_text'] ?? '');
            $b2Icon = trim($_POST['badge_2_icon'] ?? 'bi bi-recycle');
            $b2Text = trim($_POST['badge_2_text'] ?? '');
            $b3Icon = trim($_POST['badge_3_icon'] ?? 'bi bi-droplet-half');
            $b3Text = trim($_POST['badge_3_text'] ?? '');
            $navHeading = trim($_POST['nav_heading'] ?? 'Navigation');
            $catHeading = trim($_POST['cat_heading'] ?? 'Dryer Categories');
            $contactHeading = trim($_POST['contact_heading'] ?? 'Direct Contact');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $website = trim($_POST['website'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $copyrightText = trim($_POST['copyright_text'] ?? '');
            $copyrightLink = trim($_POST['copyright_link'] ?? '');
            $privacyLabel = trim($_POST['privacy_label'] ?? 'Privacy Policy');
            $privacyText = trim($_POST['privacy_text'] ?? '');
            $termsLabel = trim($_POST['terms_label'] ?? 'Terms & Conditions');
            $termsText = trim($_POST['terms_text'] ?? '');

            if (empty($error) && (empty($description) || empty($phone) || empty($email) || empty($copyrightText))) {
                $error = 'Footer description, phone, email, and copyright text are required.';
            }

            if (empty($error)) {
                $upd = $pdo->prepare("UPDATE `footer_section` SET
                    `logo_path` = ?, `description` = ?,
                    `badge_1_icon` = ?, `badge_1_text` = ?,
                    `badge_2_icon` = ?, `badge_2_text` = ?,
                    `badge_3_icon` = ?, `badge_3_text` = ?,
                    `nav_heading` = ?, `cat_heading` = ?, `contact_heading` = ?,
                    `phone` = ?, `email` = ?, `website` = ?, `address` = ?,
                    `copyright_text` = ?, `copyright_link` = ?,
                    `privacy_label` = ?, `privacy_text` = ?,
                    `terms_label` = ?, `terms_text` = ?
                    WHERE `id` = ?");
                if ($upd->execute([
                    $logoPath, $description,
                    $b1Icon, $b1Text, $b2Icon, $b2Text, $b3Icon, $b3Text,
                    $navHeading, $catHeading, $contactHeading,
                    $phone, $email, $website, $address,
                    $copyrightText, $copyrightLink,
                    $privacyLabel, $privacyText, $termsLabel, $termsText,
                    $footerSec['id']
                ])) {
                    $success = 'Footer settings updated successfully!';
                    $footerSec = $pdo->query("SELECT * FROM `footer_section` LIMIT 1")->fetch();
                } else {
                    $error = 'Failed to update footer settings.';
                }
            }
        } elseif ($action === 'add_link' || $action === 'edit_link') {
            $editId = ($action === 'edit_link') ? (int)($_POST['link_id'] ?? 0) : 0;
            $colGroup = ($_POST['column_group'] ?? 'navigation') === 'categories' ? 'categories' : 'navigation';
            $label = trim($_POST['label'] ?? '');
            $url = trim($_POST['url'] ?? '#home');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if (empty($label) || empty($url)) {
                $error = 'Link label and URL are required.';
            } elseif ($action === 'add_link') {
                $ins = $pdo->prepare("INSERT INTO `footer_links` (`column_group`, `label`, `url`, `sort_order`, `is_active`) VALUES (?, ?, ?, ?, ?)");
                if ($ins->execute([$colGroup, $label, $url, $sortOrder, $isActive])) {
                    $success = 'New footer link "' . $label . '" added!';
                } else {
                    $error = 'Failed to add footer link.';
                }
            } else {
                $updL = $pdo->prepare("UPDATE `footer_links` SET `column_group` = ?, `label` = ?, `url` = ?, `sort_order` = ?, `is_active` = ? WHERE `id` = ?");
                if ($updL->execute([$colGroup, $label, $url, $sortOrder, $isActive, $editId])) {
                    $success = 'Footer link "' . $label . '" updated!';
                } else {
                    $error = 'Failed to update footer link.';
                }
            }
        } elseif ($action === 'toggle_link') {
            $lid = (int)($_POST['link_id'] ?? 0);
            if ($lid > 0) {
                $pdo->prepare("UPDATE `footer_links` SET `is_active` = 1 - `is_active` WHERE `id` = ?")->execute([$lid]);
                $success = 'Footer link visibility updated!';
            }
        } elseif ($action === 'delete_link') {
            $lid = (int)($_POST['link_id'] ?? 0);
            if ($lid > 0) {
                $pdo->prepare("DELETE FROM `footer_links` WHERE `id` = ?")->execute([$lid]);
                $success = 'Footer link deleted!';
            }
        }
    }
}

$links = $pdo->query("SELECT * FROM `footer_links` ORDER BY `column_group` ASC, `sort_order` ASC, `id` ASC")->fetchAll();
$linksMap = [];
foreach ($links as $l) {
    $linksMap[$l['id']] = [
        'id' => (int)$l['id'],
        'column_group' => $l['column_group'],
        'label' => $l['label'],
        'url' => $l['url'],
        'sort_order' => (int)$l['sort_order'],
        'is_active' => (int)$l['is_active'],
    ];
}
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-1">Footer &amp; Links Management</h4>
    <p class="text-muted small mb-0">Customize footer brand description, badges, contact details, legal links, and Navigation / Category link columns (Full CRUD).</p>
  </div>
  <a href="../index.php" target="_blank" class="btn btn-outline-info btn-sm">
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

<!-- Footer Main Settings Form -->
<form method="POST" action="footer.php" enctype="multipart/form-data" class="mb-4">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
  <input type="hidden" name="action" value="update_footer">

  <div class="row g-4">
    <!-- Left Column: Brand, Badges & Legal -->
    <div class="col-lg-6">
      <div class="panel-card h-100">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-building-check text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Brand Summary, Badges &amp; Copyright</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="row g-3 align-items-center mb-3">
            <div class="col-md-4 text-center">
              <div class="p-2 bg-white rounded-3">
                <img id="footerLogoPrev" src="../<?= htmlspecialchars($footerSec['logo_path']) ?>" alt="Logo" class="img-fluid" style="max-height: 44px;">
              </div>
            </div>
            <div class="col-md-8">
              <label class="form-label">Footer Logo (Optional Upload)</label>
              <input type="file" name="footer_logo" id="footer_logo" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp, image/svg+xml">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">About Brand Description *</label>
            <textarea name="description" rows="3" class="form-control" required><?= htmlspecialchars($footerSec['description']) ?></textarea>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-4">
              <label class="form-label small">Badge 1 Text</label>
              <input type="text" name="badge_1_text" class="form-control form-control-sm mb-1" value="<?= htmlspecialchars($footerSec['badge_1_text']) ?>" required>
              <input type="text" name="badge_1_icon" class="form-control form-control-sm" value="<?= htmlspecialchars($footerSec['badge_1_icon']) ?>" placeholder="Icon class">
            </div>
            <div class="col-4">
              <label class="form-label small">Badge 2 Text</label>
              <input type="text" name="badge_2_text" class="form-control form-control-sm mb-1" value="<?= htmlspecialchars($footerSec['badge_2_text']) ?>" required>
              <input type="text" name="badge_2_icon" class="form-control form-control-sm" value="<?= htmlspecialchars($footerSec['badge_2_icon']) ?>" placeholder="Icon class">
            </div>
            <div class="col-4">
              <label class="form-label small">Badge 3 Text</label>
              <input type="text" name="badge_3_text" class="form-control form-control-sm mb-1" value="<?= htmlspecialchars($footerSec['badge_3_text']) ?>" required>
              <input type="text" name="badge_3_icon" class="form-control form-control-sm" value="<?= htmlspecialchars($footerSec['badge_3_icon']) ?>" placeholder="Icon class">
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-7">
              <label class="form-label">Copyright Notice *</label>
              <input type="text" name="copyright_text" class="form-control" value="<?= htmlspecialchars($footerSec['copyright_text']) ?>" required>
            </div>
            <div class="col-md-5">
              <label class="form-label">Copyright Link URL</label>
              <input type="text" name="copyright_link" class="form-control" value="<?= htmlspecialchars($footerSec['copyright_link']) ?>">
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small">Legal Link 1 Label &amp; Popup</label>
              <input type="text" name="privacy_label" class="form-control form-control-sm mb-2" value="<?= htmlspecialchars($footerSec['privacy_label']) ?>" required>
              <textarea name="privacy_text" class="form-control form-control-sm" rows="6" required><?= htmlspecialchars($footerSec['privacy_text']) ?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label small">Legal Link 2 Label &amp; Popup</label>
              <input type="text" name="terms_label" class="form-control form-control-sm mb-1" value="<?= htmlspecialchars($footerSec['terms_label']) ?>" required>
              <input type="text" name="terms_text" class="form-control form-control-sm" value="<?= htmlspecialchars($footerSec['terms_text']) ?>" required>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Column Headings & Direct Contact -->
    <div class="col-lg-6">
      <div class="panel-card h-100 d-flex flex-column">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-columns-gap text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Column Headings &amp; Direct Contact</h6>
          </div>
        </div>
        <div class="panel-card-body flex-grow-1 d-flex flex-column">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label">Column 2 Heading</label>
              <input type="text" name="nav_heading" class="form-control" value="<?= htmlspecialchars($footerSec['nav_heading']) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Column 3 Heading</label>
              <input type="text" name="cat_heading" class="form-control" value="<?= htmlspecialchars($footerSec['cat_heading']) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Column 4 Heading</label>
              <input type="text" name="contact_heading" class="form-control" value="<?= htmlspecialchars($footerSec['contact_heading']) ?>" required>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">Direct Contact Phone *</label>
              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($footerSec['phone']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Direct Contact Email *</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($footerSec['email']) ?>" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Website Display Domain</label>
            <input type="text" name="website" class="form-control" value="<?= htmlspecialchars($footerSec['website']) ?>" required>
          </div>

          <div class="mb-4">
            <label class="form-label">Corporate Office Address</label>
            <textarea name="address" rows="3" class="form-control" required><?= htmlspecialchars($footerSec['address']) ?></textarea>
          </div>

          <div class="mt-auto">
            <button type="submit" class="btn btn-teal w-100 py-2">
              <i class="bi bi-save2-fill me-2"></i> Save Footer Settings
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<!-- Footer Links CRUD (Navigation & Categories) -->
<div class="panel-card">
  <div class="panel-card-header flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-link-45deg text-teal-light fs-5"></i>
      <div>
        <h6 class="mb-0 fw-bold">Navigation &amp; Dryer Category Links (Create / Read / Update / Delete)</h6>
        <small class="text-muted">Manage links shown under the Navigation and Dryer Categories columns in the footer.</small>
      </div>
    </div>
    <button type="button" class="btn btn-teal btn-sm" id="openAddLinkBtn">
      <i class="bi bi-plus-circle me-1"></i> Add Footer Link
    </button>
  </div>
  <div class="panel-card-body">
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent; --bs-table-border-color: #17365c;">
        <thead>
          <tr class="text-muted small text-uppercase">
            <th style="width: 70px;">Order</th>
            <th style="width: 150px;">Column</th>
            <th>Link Label</th>
            <th>Target URL / Anchor</th>
            <th>Status</th>
            <th class="text-end" style="width: 170px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($links as $lnk): ?>
            <tr>
              <td><span class="badge bg-secondary bg-opacity-50">#<?= (int)$lnk['sort_order'] ?></span></td>
              <td>
                <span class="badge <?= $lnk['column_group'] === 'navigation' ? 'bg-info text-dark' : 'bg-primary' ?>">
                  <?= $lnk['column_group'] === 'navigation' ? htmlspecialchars($footerSec['nav_heading']) : htmlspecialchars($footerSec['cat_heading']) ?>
                </span>
              </td>
              <td class="fw-bold text-white"><?= htmlspecialchars($lnk['label']) ?></td>
              <td class="text-muted small"><code><?= htmlspecialchars($lnk['url']) ?></code></td>
              <td>
                <form method="POST" action="footer.php" class="d-inline">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                  <input type="hidden" name="action" value="toggle_link">
                  <input type="hidden" name="link_id" value="<?= (int)$lnk['id'] ?>">
                  <button type="submit" class="btn btn-sm <?= $lnk['is_active'] ? 'btn-outline-success' : 'btn-outline-secondary' ?>">
                    <?= $lnk['is_active'] ? 'Active' : 'Hidden' ?>
                  </button>
                </form>
              </td>
              <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-info me-1 edit-link-btn" data-id="<?= (int)$lnk['id'] ?>">
                  <i class="bi bi-pencil-square"></i> Edit
                </button>
                <form method="POST" action="footer.php" class="d-inline" onsubmit="return confirm('Delete this footer link?');">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                  <input type="hidden" name="action" value="delete_link">
                  <input type="hidden" name="link_id" value="<?= (int)$lnk['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add / Edit Link Modal -->
<div class="modal fade" id="footerLinkModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="footer.php" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" id="fl_action" value="add_link">
      <input type="hidden" name="link_id" id="fl_id" value="">

      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold" id="flModalHeading"><i class="bi bi-plus-circle text-success me-2"></i>Add Footer Link</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label">Footer Column</label>
          <select name="column_group" id="fl_group" class="form-select">
            <option value="navigation"><?= htmlspecialchars($footerSec['nav_heading']) ?> Column</option>
            <option value="categories"><?= htmlspecialchars($footerSec['cat_heading']) ?> Column</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Link Label *</label>
          <input type="text" name="label" id="fl_label" class="form-control" placeholder="e.g., About Us" required>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">URL / Section Anchor *</label>
            <input type="text" name="url" id="fl_url" class="form-control" value="#products" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Order</label>
            <input type="number" name="sort_order" id="fl_order" class="form-control" value="1" min="0">
          </div>
          <div class="col-md-3 d-flex align-items-end pb-2">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="is_active" id="fl_active" checked>
              <label class="form-check-label small" for="fl_active">Active</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-teal"><i class="bi bi-save2 me-1"></i> Save Link</button>
      </div>
    </form>
  </div>
</div>

<script>
  const linksMap = <?= json_encode($linksMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
  const flModalEl = document.getElementById('footerLinkModal');
  let flModal = null;

  function getFlModal() {
    if (!flModal) flModal = new bootstrap.Modal(flModalEl);
    return flModal;
  }

  document.getElementById('openAddLinkBtn').addEventListener('click', function() {
    document.getElementById('fl_action').value = 'add_link';
    document.getElementById('fl_id').value = '';
    document.getElementById('flModalHeading').innerHTML = '<i class="bi bi-plus-circle text-success me-2"></i>Add Footer Link';
    document.getElementById('fl_group').value = 'navigation';
    document.getElementById('fl_label').value = '';
    document.getElementById('fl_url').value = '#products';
    document.getElementById('fl_order').value = 7;
    document.getElementById('fl_active').checked = true;
    getFlModal().show();
  });

  document.querySelectorAll('.edit-link-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const l = linksMap[this.dataset.id];
      if (!l) return;
      document.getElementById('fl_action').value = 'edit_link';
      document.getElementById('fl_id').value = l.id;
      document.getElementById('flModalHeading').innerHTML = '<i class="bi bi-pencil-square text-info me-2"></i>Edit Link: ' + l.label;
      document.getElementById('fl_group').value = l.column_group;
      document.getElementById('fl_label').value = l.label;
      document.getElementById('fl_url').value = l.url;
      document.getElementById('fl_order').value = l.sort_order;
      document.getElementById('fl_active').checked = (l.is_active === 1);
      getFlModal().show();
    });
  });

  document.getElementById('footer_logo').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) { document.getElementById('footerLogoPrev').src = e.target.result; };
      reader.readAsDataURL(file);
    }
  });
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
