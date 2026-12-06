<?php
// admin/why_choose.php
$pageTitle = 'Manage Why Choose Us & ROI';
require_once __DIR__ . '/layout_header.php';

$success = '';
$error = '';

// 1. Ensure why_section has a record
$why = $pdo->query("SELECT * FROM `why_section` LIMIT 1")->fetch();
if (!$why) {
    $pdo->prepare("INSERT INTO `why_section` (
        `tag_badge`, `title`, `description`, `calc_title`, `calc_badge`, `calc_subtitle`,
        `calc_users_label`, `calc_days_label`, `calc_default_users`, `calc_default_days`,
        `calc_result_label`, `calc_btn_text`, `calc_btn_link`
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")->execute([
        'The Smart Hand Dryer Advantage',
        'Why Commercial Facilities Choose Our Hand Dryers',
        'Investing in our automatic hand dryers yields immediate operational savings, eliminates plumbing clogs caused by paper towels, and supports corporate sustainability goals.',
        'ROI & Savings Calculator',
        'Paper vs Dryer',
        'Slide to see how much your building saves annually by replacing paper towels with our Smart Automatic Hand Dryers.',
        'Daily Washroom Users',
        'Operating Days Per Year',
        250,
        300,
        'Estimated Annual Savings (INR)',
        'Request Custom Facility ROI Audit',
        '#contact'
    ]);
    $why = $pdo->query("SELECT * FROM `why_section` LIMIT 1")->fetch();
}

// 2. Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $error = 'Invalid security session token. Please reload and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_why') {
            $tagBadge = trim($_POST['tag_badge'] ?? '');
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $calcTitle = trim($_POST['calc_title'] ?? '');
            $calcBadge = trim($_POST['calc_badge'] ?? '');
            $calcSubtitle = trim($_POST['calc_subtitle'] ?? '');
            $calcUsersLabel = trim($_POST['calc_users_label'] ?? '');
            $calcDaysLabel = trim($_POST['calc_days_label'] ?? '');
            $calcDefaultUsers = max(50, min(2500, (int)($_POST['calc_default_users'] ?? 250)));
            $calcDefaultDays = max(100, min(365, (int)($_POST['calc_default_days'] ?? 300)));
            $calcResultLabel = trim($_POST['calc_result_label'] ?? '');
            $calcBtnText = trim($_POST['calc_btn_text'] ?? '');
            $calcBtnLink = trim($_POST['calc_btn_link'] ?? '');

            if (empty($tagBadge) || empty($title) || empty($description) || empty($calcTitle) || empty($calcBtnText)) {
                $error = 'Required section and calculator fields cannot be empty.';
            } else {
                $upd = $pdo->prepare("UPDATE `why_section` SET
                    `tag_badge` = ?, `title` = ?, `description` = ?,
                    `calc_title` = ?, `calc_badge` = ?, `calc_subtitle` = ?,
                    `calc_users_label` = ?, `calc_days_label` = ?,
                    `calc_default_users` = ?, `calc_default_days` = ?,
                    `calc_result_label` = ?, `calc_btn_text` = ?, `calc_btn_link` = ?
                    WHERE `id` = ?");

                if ($upd->execute([
                    $tagBadge, $title, $description,
                    $calcTitle, $calcBadge, $calcSubtitle,
                    $calcUsersLabel, $calcDaysLabel,
                    $calcDefaultUsers, $calcDefaultDays,
                    $calcResultLabel, $calcBtnText, $calcBtnLink,
                    $why['id']
                ])) {
                    $success = 'Why Choose Us & ROI Calculator settings updated successfully!';
                    $why = $pdo->query("SELECT * FROM `why_section` LIMIT 1")->fetch();
                } else {
                    $error = 'Failed to update section settings.';
                }
            }
        } elseif ($action === 'add_pillar') {
            $iconClass = trim($_POST['icon_class'] ?? 'bi bi-shield-check');
            $pTitle = trim($_POST['pillar_title'] ?? '');
            $pDesc = trim($_POST['pillar_desc'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);

            if (empty($pTitle) || empty($pDesc)) {
                $error = 'Advantage card title and description are required.';
            } else {
                $ins = $pdo->prepare("INSERT INTO `why_pillars` (`icon_class`, `title`, `description`, `sort_order`) VALUES (?, ?, ?, ?)");
                if ($ins->execute([$iconClass ?: 'bi bi-shield-check', $pTitle, $pDesc, $sortOrder])) {
                    $success = 'New Advantage card added!';
                } else {
                    $error = 'Failed to add advantage card.';
                }
            }
        } elseif ($action === 'edit_pillar') {
            $pid = (int)($_POST['pillar_id'] ?? 0);
            $iconClass = trim($_POST['icon_class'] ?? 'bi bi-shield-check');
            $pTitle = trim($_POST['pillar_title'] ?? '');
            $pDesc = trim($_POST['pillar_desc'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);

            if ($pid <= 0 || empty($pTitle) || empty($pDesc)) {
                $error = 'Invalid advantage card ID or missing required fields.';
            } else {
                $updP = $pdo->prepare("UPDATE `why_pillars` SET `icon_class` = ?, `title` = ?, `description` = ?, `sort_order` = ? WHERE `id` = ?");
                if ($updP->execute([$iconClass ?: 'bi bi-shield-check', $pTitle, $pDesc, $sortOrder, $pid])) {
                    $success = 'Advantage card updated successfully!';
                } else {
                    $error = 'Failed to update advantage card.';
                }
            }
        } elseif ($action === 'delete_pillar') {
            $pid = (int)($_POST['pillar_id'] ?? 0);
            if ($pid > 0) {
                $del = $pdo->prepare("DELETE FROM `why_pillars` WHERE `id` = ?");
                if ($del->execute([$pid])) {
                    $success = 'Advantage card deleted successfully!';
                } else {
                    $error = 'Failed to delete advantage card.';
                }
            }
        }
    }
}

$pillars = $pdo->query("SELECT * FROM `why_pillars` ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-1">The Smart Hand Dryer Advantage Management</h4>
    <p class="text-muted small mb-0">Customize section headline, advantage highlight cards (CRUD), and ROI calculator defaults.</p>
  </div>
  <a href="../index.php#why-choose" target="_blank" class="btn btn-outline-info btn-sm">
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
    <div><div class="fw-bold"><?= htmlspecialchars($error) ?></div></div>
  </div>
<?php endif; ?>

<div class="row g-4 mb-4">
  <!-- Left Column: Section & Calculator Form -->
  <div class="col-lg-7">
    <form method="POST" action="why_choose.php">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="update_why">

      <!-- Panel 1: Advantage Copy -->
      <div class="panel-card mb-4">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-fonts text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Advantage Section Copy</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="mb-3">
            <label for="tag_badge" class="form-label">Section Tag Badge</label>
            <input type="text" name="tag_badge" id="tag_badge" class="form-control" value="<?= htmlspecialchars($why['tag_badge']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="title" class="form-label">Main Section Title</label>
            <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($why['title']) ?>" required>
          </div>
          <div class="mb-0">
            <label for="description" class="form-label">Overview Paragraph</label>
            <textarea name="description" id="description" rows="3" class="form-control" required><?= htmlspecialchars($why['description']) ?></textarea>
          </div>
        </div>
      </div>

      <!-- Panel 2: ROI Calculator Settings -->
      <div class="panel-card mb-4">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-calculator text-warning"></i>
            <h6 class="mb-0 fw-bold">ROI &amp; Savings Calculator Settings</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="row g-3 mb-3">
            <div class="col-md-8">
              <label for="calc_title" class="form-label">Calculator Card Title</label>
              <input type="text" name="calc_title" id="calc_title" class="form-control" value="<?= htmlspecialchars($why['calc_title']) ?>" required>
            </div>
            <div class="col-md-4">
              <label for="calc_badge" class="form-label">Corner Pill Badge</label>
              <input type="text" name="calc_badge" id="calc_badge" class="form-control" value="<?= htmlspecialchars($why['calc_badge']) ?>" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="calc_subtitle" class="form-label">Calculator Subtitle</label>
            <textarea name="calc_subtitle" id="calc_subtitle" rows="2" class="form-control" required><?= htmlspecialchars($why['calc_subtitle']) ?></textarea>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="calc_users_label" class="form-label">Users Slider Label</label>
              <input type="text" name="calc_users_label" id="calc_users_label" class="form-control" value="<?= htmlspecialchars($why['calc_users_label']) ?>" required>
            </div>
            <div class="col-md-6">
              <label for="calc_default_users" class="form-label">Default Users (50 - 2500)</label>
              <input type="number" name="calc_default_users" id="calc_default_users" class="form-control" min="50" max="2500" step="50" value="<?= (int)$why['calc_default_users'] ?>" required>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="calc_days_label" class="form-label">Days Slider Label</label>
              <input type="text" name="calc_days_label" id="calc_days_label" class="form-control" value="<?= htmlspecialchars($why['calc_days_label']) ?>" required>
            </div>
            <div class="col-md-6">
              <label for="calc_default_days" class="form-label">Default Days (100 - 365)</label>
              <input type="number" name="calc_default_days" id="calc_default_days" class="form-control" min="100" max="365" step="5" value="<?= (int)$why['calc_default_days'] ?>" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="calc_result_label" class="form-label">Savings Result Heading</label>
            <input type="text" name="calc_result_label" id="calc_result_label" class="form-control" value="<?= htmlspecialchars($why['calc_result_label']) ?>" required>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="calc_btn_text" class="form-label">CTA Button Text</label>
              <input type="text" name="calc_btn_text" id="calc_btn_text" class="form-control" value="<?= htmlspecialchars($why['calc_btn_text']) ?>" required>
            </div>
            <div class="col-md-6">
              <label for="calc_btn_link" class="form-label">CTA Button Link</label>
              <input type="text" name="calc_btn_link" id="calc_btn_link" class="form-control" value="<?= htmlspecialchars($why['calc_btn_link']) ?>" required>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex gap-3">
        <button type="submit" class="btn btn-teal px-4 py-2 fs-6">
          <i class="bi bi-save2-fill me-2"></i> Save Section &amp; Calculator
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
          <div class="rounded-3 p-3 bg-white text-dark shadow-sm mb-3">
            <div class="mb-2">
              <span id="prev_tag" class="d-inline-block px-3 py-1 rounded-pill fw-bold text-uppercase" style="background: #e6f7f1; color: #059669; font-size: 0.7rem; letter-spacing: 0.05em;">
                <?= htmlspecialchars($why['tag_badge']) ?>
              </span>
            </div>
            <h5 id="prev_title" class="fw-bold mb-2" style="color: #0b1d33; line-height: 1.3;">
              <?= htmlspecialchars($why['title']) ?>
            </h5>
            <p id="prev_desc" class="text-secondary mb-3" style="font-size: 0.78rem; line-height: 1.5;">
              <?= htmlspecialchars($why['description']) ?>
            </p>
            <div class="d-flex flex-column gap-2">
              <?php foreach ($pillars as $pil): ?>
                <div class="p-2 rounded-2 border bg-light d-flex align-items-start gap-2">
                  <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; background: #e6f7f1; color: #059669;">
                    <i class="<?= htmlspecialchars($pil['icon_class']) ?>"></i>
                  </div>
                  <div style="min-width: 0;">
                    <div class="fw-bold" style="font-size: 0.78rem; color: #0b1d33;"><?= htmlspecialchars($pil['title']) ?></div>
                    <div class="text-muted" style="font-size: 0.68rem; line-height: 1.35;"><?= htmlspecialchars(mb_strimwidth($pil['description'], 0, 85, '...')) ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Calculator Mini Preview -->
          <div class="rounded-3 p-3 bg-white text-dark shadow-sm border-top border-3 border-success">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <strong id="prev_calc_title" style="color: #0b1d33; font-size: 0.9rem;"><?= htmlspecialchars($why['calc_title']) ?></strong>
              <span id="prev_calc_badge" class="badge rounded-pill" style="background: #059669; font-size: 0.68rem;"><?= htmlspecialchars($why['calc_badge']) ?></span>
            </div>
            <p id="prev_calc_sub" class="text-muted mb-2" style="font-size: 0.7rem;"><?= htmlspecialchars($why['calc_subtitle']) ?></p>
            <div class="p-2 rounded-2 text-center text-white mb-2" style="background: #07192f;">
              <div id="prev_res_label" class="text-uppercase" style="font-size: 0.65rem; opacity: 0.8;"><?= htmlspecialchars($why['calc_result_label']) ?></div>
              <div class="fw-bold" style="color: #10b981; font-size: 1.15rem;">₹2,32,485</div>
            </div>
            <div class="text-center">
              <span class="btn btn-teal btn-sm w-100" style="font-size: 0.75rem;">
                <i class="bi bi-calculator me-1"></i> <span id="prev_calc_btn"><?= htmlspecialchars($why['calc_btn_text']) ?></span>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Advantage Pill Cards CRUD -->
<div class="panel-card">
  <div class="panel-card-header flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-list-check text-teal-light fs-5"></i>
      <div>
        <h6 class="mb-0 fw-bold">Advantage Pill Cards (Create / Read / Update / Delete)</h6>
        <small class="text-muted">These cards appear stacked under the Advantage description on the left column.</small>
      </div>
    </div>
    <button type="button" class="btn btn-teal btn-sm" data-bs-toggle="modal" data-bs-target="#addPillarModal">
      <i class="bi bi-plus-circle me-1"></i> Add Advantage Card
    </button>
  </div>
  <div class="panel-card-body">
    <?php if (empty($pillars)): ?>
      <div class="text-center py-4 text-muted">
        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
        No advantage cards added yet. Click <strong>Add Advantage Card</strong> to create one.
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
            <?php foreach ($pillars as $pil): ?>
              <tr>
                <td><span class="badge bg-secondary bg-opacity-50">#<?= (int)$pil['sort_order'] ?></span></td>
                <td>
                  <div class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 38px; height: 38px; background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3);">
                    <i class="<?= htmlspecialchars($pil['icon_class']) ?> fs-5"></i>
                  </div>
                </td>
                <td class="fw-bold text-white"><?= htmlspecialchars($pil['title']) ?></td>
                <td class="text-muted small"><?= htmlspecialchars($pil['description']) ?></td>
                <td class="text-end">
                  <button type="button"
                          class="btn btn-sm btn-outline-info me-1 edit-pillar-btn"
                          data-id="<?= (int)$pil['id'] ?>"
                          data-icon="<?= htmlspecialchars($pil['icon_class']) ?>"
                          data-title="<?= htmlspecialchars($pil['title']) ?>"
                          data-desc="<?= htmlspecialchars($pil['description']) ?>"
                          data-order="<?= (int)$pil['sort_order'] ?>"
                          data-bs-toggle="modal"
                          data-bs-target="#editPillarModal">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>
                  <form method="POST" action="why_choose.php" class="d-inline" onsubmit="return confirm('Delete this advantage card?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="action" value="delete_pillar">
                    <input type="hidden" name="pillar_id" value="<?= (int)$pil['id'] ?>">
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

<!-- Add Advantage Modal -->
<div class="modal fade" id="addPillarModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="why_choose.php" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="add_pillar">
      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-success me-2"></i>Add Advantage Card</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="add_p_title" class="form-label">Card Title</label>
          <input type="text" name="pillar_title" id="add_p_title" class="form-control" placeholder="e.g., 90%+ Cost Reduction" required>
        </div>
        <div class="mb-3">
          <label for="add_p_desc" class="form-label">Card Description</label>
          <textarea name="pillar_desc" id="add_p_desc" rows="3" class="form-control" required></textarea>
        </div>
        <div class="row g-3 mb-2">
          <div class="col-md-8">
            <label for="add_p_icon" class="form-label">Icon Class (Bootstrap / Font Awesome)</label>
            <input type="text" name="icon_class" id="add_p_icon" class="form-control" value="bi bi-shield-check" required>
          </div>
          <div class="col-md-4">
            <label for="add_p_order" class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="add_p_order" class="form-control" value="<?= count($pillars) + 1 ?>" min="0">
          </div>
        </div>
        <div class="mt-2">
          <small class="text-muted d-block mb-1">Quick Icon Presets:</small>
          <div class="d-flex flex-wrap gap-1">
            <?php
            $presetIcons = [
                'bi bi-shield-check', 'bi bi-currency-dollar', 'bi bi-tools', 'bi bi-lightning-charge',
                'bi bi-award', 'fa-solid fa-leaf', 'bi bi-clock-history', 'bi bi-graph-up-arrow'
            ];
            foreach ($presetIcons as $ic): ?>
              <button type="button" class="btn btn-sm btn-outline-secondary icon-preset-btn" data-target="add_p_icon" data-icon="<?= $ic ?>" title="<?= $ic ?>">
                <i class="<?= $ic ?>"></i>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-teal"><i class="bi bi-check-lg me-1"></i> Create Card</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Advantage Modal -->
<div class="modal fade" id="editPillarModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="why_choose.php" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" value="edit_pillar">
      <input type="hidden" name="pillar_id" id="edit_pillar_id" value="">
      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-info me-2"></i>Edit Advantage Card</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="edit_p_title" class="form-label">Card Title</label>
          <input type="text" name="pillar_title" id="edit_p_title" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="edit_p_desc" class="form-label">Card Description</label>
          <textarea name="pillar_desc" id="edit_p_desc" rows="3" class="form-control" required></textarea>
        </div>
        <div class="row g-3 mb-2">
          <div class="col-md-8">
            <label for="edit_p_icon" class="form-label">Icon Class (Bootstrap / Font Awesome)</label>
            <input type="text" name="icon_class" id="edit_p_icon" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label for="edit_p_order" class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="edit_p_order" class="form-control" min="0">
          </div>
        </div>
        <div class="mt-2">
          <small class="text-muted d-block mb-1">Quick Icon Presets:</small>
          <div class="d-flex flex-wrap gap-1">
            <?php foreach ($presetIcons as $ic): ?>
              <button type="button" class="btn btn-sm btn-outline-secondary icon-preset-btn" data-target="edit_p_icon" data-icon="<?= $ic ?>" title="<?= $ic ?>">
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
  function syncText(inputId, targetId) {
    const el = document.getElementById(inputId);
    const target = document.getElementById(targetId);
    if (el && target) {
      el.addEventListener('input', function() { target.textContent = this.value; });
    }
  }
  syncText('tag_badge', 'prev_tag');
  syncText('title', 'prev_title');
  syncText('description', 'prev_desc');
  syncText('calc_title', 'prev_calc_title');
  syncText('calc_badge', 'prev_calc_badge');
  syncText('calc_subtitle', 'prev_calc_sub');
  syncText('calc_result_label', 'prev_res_label');
  syncText('calc_btn_text', 'prev_calc_btn');

  document.querySelectorAll('.edit-pillar-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.getElementById('edit_pillar_id').value = this.dataset.id;
      document.getElementById('edit_p_icon').value = this.dataset.icon;
      document.getElementById('edit_p_title').value = this.dataset.title;
      document.getElementById('edit_p_desc').value = this.dataset.desc;
      document.getElementById('edit_p_order').value = this.dataset.order;
    });
  });

  document.querySelectorAll('.icon-preset-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const target = document.getElementById(this.dataset.target);
      if (target) target.value = this.dataset.icon;
    });
  });
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
