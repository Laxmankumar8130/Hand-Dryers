<?php
// admin/inquiries.php
$pageTitle = 'B2B Procurement & Quote Inquiries';
require_once __DIR__ . '/layout_header.php';

$success = '';
$error = '';

// 1. Ensure contact_section exists
$contactSec = $pdo->query("SELECT * FROM `contact_section` LIMIT 1")->fetch();
if (!$contactSec) {
    $pdo->prepare("INSERT INTO `contact_section` (
        `tag_badge`, `title`, `subtitle`, `sidebar_title`, `sidebar_desc`,
        `phone_label`, `phone_value`, `whatsapp_label`, `whatsapp_value`,
        `email_label`, `email_value`, `address_label`, `address_value`,
        `hours_label`, `hours_value`, `form_title`, `form_subtitle`,
        `form_btn_text`, `form_privacy_note`
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")->execute([
        'Direct B2B Procurement',
        'Request a Commercial Quotation',
        'Submit your requirements for institutional pricing, bulk project supply, architectural submittals, or dealership opportunities. Our engineering team responds within 2 business hours.',
        'Hygiene Sales Division',
        'Connect directly with our commercial washroom product specialists for customized quotations, tenders, and technical site audits.',
        'Sales & Support Desk',
        '+91 9205920583',
        'WhatsApp Commercial Desk',
        '+91 8130817304',
        'Email Quotations',
        'info@naturehygieneindia.com',
        'Corporate Office & Works',
        '580/1, Link Road, Sahibabad Industrial Area, Site-IV, Ghaziabad, Uttar Pradesh - 201010',
        'Business Hours',
        'Mon - Sat: 10:00 AM - 6:00 PM IST',
        'Product Quotation & Inquiry Form',
        'Please fill in the project details below. Fields marked with an asterisk (*) are required.',
        'Submit Quotation Request',
        'Your commercial information is protected. No spam guaranteed.'
    ]);
    $contactSec = $pdo->query("SELECT * FROM `contact_section` LIMIT 1")->fetch();
}

// 2. Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
        $error = 'Invalid security session token. Please reload and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_contact') {
            $fields = [
                trim($_POST['tag_badge'] ?? ''),
                trim($_POST['title'] ?? ''),
                trim($_POST['subtitle'] ?? ''),
                trim($_POST['sidebar_title'] ?? ''),
                trim($_POST['sidebar_desc'] ?? ''),
                trim($_POST['phone_label'] ?? ''),
                trim($_POST['phone_value'] ?? ''),
                trim($_POST['whatsapp_label'] ?? ''),
                trim($_POST['whatsapp_value'] ?? ''),
                trim($_POST['email_label'] ?? ''),
                trim($_POST['email_value'] ?? ''),
                trim($_POST['address_label'] ?? ''),
                trim($_POST['address_value'] ?? ''),
                trim($_POST['hours_label'] ?? ''),
                trim($_POST['hours_value'] ?? ''),
                trim($_POST['form_title'] ?? ''),
                trim($_POST['form_subtitle'] ?? ''),
                trim($_POST['form_btn_text'] ?? ''),
                trim($_POST['form_privacy_note'] ?? ''),
                $contactSec['id']
            ];

            if (empty($fields[0]) || empty($fields[1]) || empty($fields[6]) || empty($fields[10])) {
                $error = 'Section badge, title, phone, and email cannot be empty.';
            } else {
                $upd = $pdo->prepare("UPDATE `contact_section` SET
                    `tag_badge` = ?, `title` = ?, `subtitle` = ?, `sidebar_title` = ?, `sidebar_desc` = ?,
                    `phone_label` = ?, `phone_value` = ?, `whatsapp_label` = ?, `whatsapp_value` = ?,
                    `email_label` = ?, `email_value` = ?, `address_label` = ?, `address_value` = ?,
                    `hours_label` = ?, `hours_value` = ?, `form_title` = ?, `form_subtitle` = ?,
                    `form_btn_text` = ?, `form_privacy_note` = ?
                    WHERE `id` = ?");
                if ($upd->execute($fields)) {
                    $success = 'Direct B2B Procurement & Sales Division settings updated successfully!';
                    $contactSec = $pdo->query("SELECT * FROM `contact_section` LIMIT 1")->fetch();
                } else {
                    $error = 'Failed to update contact section settings.';
                }
            }
        } elseif ($action === 'add_inquiry' || $action === 'edit_inquiry') {
            $editId = ($action === 'edit_inquiry') ? (int)($_POST['inquiry_id'] ?? 0) : 0;
            $fullName = trim($_POST['full_name'] ?? '');
            $company  = trim($_POST['company'] ?? '');
            $mobile   = trim($_POST['mobile'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $product  = trim($_POST['product'] ?? '');
            $quantity = trim($_POST['quantity'] ?? '');
            $industry = trim($_POST['industry'] ?? 'Corporate Office');
            $message  = trim($_POST['message'] ?? '');
            $status   = $_POST['status'] ?? 'New';
            $notes    = trim($_POST['admin_notes'] ?? '');

            $allowedStatuses = ['New', 'Contacted', 'Quoted', 'Closed'];
            if (!in_array($status, $allowedStatuses)) $status = 'New';

            if (empty($fullName) || empty($company) || empty($mobile) || empty($email) || empty($product)) {
                $error = 'Full Name, Company, Mobile, Email, and Product are required.';
            } elseif ($action === 'add_inquiry') {
                $ins = $pdo->prepare("INSERT INTO `inquiries` (`full_name`, `company`, `mobile`, `email`, `product`, `quantity`, `industry`, `message`, `status`, `admin_notes`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                if ($ins->execute([$fullName, $company, $mobile, $email, $product, $quantity ?: '1 - 5 Units (Sample / Small Office)', $industry, $message, $status, $notes])) {
                    $success = 'New B2B inquiry added to database!';
                } else {
                    $error = 'Failed to add inquiry.';
                }
            } else {
                $updInq = $pdo->prepare("UPDATE `inquiries` SET `full_name` = ?, `company` = ?, `mobile` = ?, `email` = ?, `product` = ?, `quantity` = ?, `industry` = ?, `message` = ?, `status` = ?, `admin_notes` = ? WHERE `id` = ?");
                if ($updInq->execute([$fullName, $company, $mobile, $email, $product, $quantity, $industry, $message, $status, $notes, $editId])) {
                    $success = 'Inquiry #' . $editId . ' updated successfully!';
                } else {
                    $error = 'Failed to update inquiry.';
                }
            }
        } elseif ($action === 'delete_inquiry') {
            $iid = (int)($_POST['inquiry_id'] ?? 0);
            if ($iid > 0) {
                $pdo->prepare("DELETE FROM `inquiries` WHERE `id` = ?")->execute([$iid]);
                $success = 'Inquiry #' . $iid . ' deleted!';
            }
        }
    }
}

$filterStatus = $_GET['status'] ?? 'All';
$allowedFilters = ['All', 'New', 'Contacted', 'Quoted', 'Closed'];
if (!in_array($filterStatus, $allowedFilters)) $filterStatus = 'All';

if ($filterStatus === 'All') {
    $inquiries = $pdo->query("SELECT * FROM `inquiries` ORDER BY `created_at` DESC, `id` DESC")->fetchAll();
} else {
    $stInq = $pdo->prepare("SELECT * FROM `inquiries` WHERE `status` = ? ORDER BY `created_at` DESC, `id` DESC");
    $stInq->execute([$filterStatus]);
    $inquiries = $stInq->fetchAll();
}

$countsByStatus = ['All' => 0, 'New' => 0, 'Contacted' => 0, 'Quoted' => 0, 'Closed' => 0];
foreach ($pdo->query("SELECT `status`, COUNT(*) AS c FROM `inquiries` GROUP BY `status`")->fetchAll() as $r) {
    $countsByStatus[$r['status']] = (int)$r['c'];
    $countsByStatus['All'] += (int)$r['c'];
}

$productOptions = $pdo->query("SELECT `name`, `model_no` FROM `products` ORDER BY `sort_order` ASC, `id` ASC")->fetchAll();

$inquiriesMap = [];
foreach ($inquiries as $inq) {
    $inquiriesMap[$inq['id']] = $inq;
}
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-1">Direct B2B Procurement &amp; Quote Inquiries</h4>
    <p class="text-muted small mb-0">Manage incoming commercial quotation leads (CRUD) and customize Hygiene Sales Division contact details.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="../index.php#contact" target="_blank" class="btn btn-outline-info btn-sm">
      <i class="bi bi-box-arrow-up-right me-1"></i> Preview on Website
    </a>
    <button type="button" class="btn btn-teal btn-sm" id="openAddInquiryBtn">
      <i class="bi bi-plus-circle me-1"></i> Add Manual Inquiry
    </button>
  </div>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(5, 150, 105, 0.2); border-left: 4px solid #10b981 !important; color: #a7f3d0;">
    <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
    <div>
      <div class="fw-bold"><?= htmlspecialchars($success) ?></div>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger d-flex align-items-center py-3 px-4 mb-4 border-0 shadow-sm" role="alert" style="background: rgba(220, 38, 38, 0.2); border-left: 4px solid #ef4444 !important; color: #fca5a5;">
    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger"></i>
    <div><div class="fw-bold"><?= htmlspecialchars($error) ?></div></div>
  </div>
<?php endif; ?>

<!-- 1. Inquiries Leads Table CRUD -->
<div class="panel-card mb-4">
  <div class="panel-card-header flex-wrap gap-3">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-chat-left-dots-fill text-teal-light fs-5"></i>
      <div>
        <h6 class="mb-0 fw-bold">Commercial Quotation Requests (<?= $countsByStatus['All'] ?> Total)</h6>
        <small class="text-muted">Submissions from the live website form appear here automatically.</small>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-1">
      <?php foreach ($allowedFilters as $st): ?>
        <a href="inquiries.php?status=<?= urlencode($st) ?>" class="btn btn-sm <?= $filterStatus === $st ? 'btn-teal' : 'btn-outline-secondary text-light' ?>">
          <?= $st ?> <span class="badge bg-dark ms-1"><?= $countsByStatus[$st] ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="panel-card-body">
    <?php if (empty($inquiries)): ?>
      <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        No quotation inquiries found for filter <strong><?= htmlspecialchars($filterStatus) ?></strong>.
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent; --bs-table-border-color: #17365c;">
          <thead>
            <tr class="text-muted small text-uppercase">
              <th>ID</th>
              <th>Client &amp; Company</th>
              <th>Contact</th>
              <th>Product &amp; Qty</th>
              <th>Status</th>
              <th>Date</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($inquiries as $inq):
              $statusBadgeClass = match($inq['status']) {
                  'New' => 'bg-info text-dark',
                  'Contacted' => 'bg-warning text-dark',
                  'Quoted' => 'bg-primary',
                  'Closed' => 'bg-success',
                  default => 'bg-secondary'
              };
            ?>
              <tr>
                <td><span class="text-muted small">#<?= (int)$inq['id'] ?></span></td>
                <td>
                  <div class="fw-bold text-white"><?= htmlspecialchars($inq['full_name']) ?></div>
                  <div class="small text-info"><?= htmlspecialchars($inq['company']) ?> &bull; <span class="text-muted"><?= htmlspecialchars($inq['industry']) ?></span></div>
                </td>
                <td>
                  <div class="small text-light"><i class="bi bi-telephone me-1 text-teal-light"></i><?= htmlspecialchars($inq['mobile']) ?></div>
                  <div class="small text-muted"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($inq['email']) ?></div>
                </td>
                <td>
                  <div class="small fw-semibold text-white"><?= htmlspecialchars($inq['product']) ?></div>
                  <div class="small text-muted"><?= htmlspecialchars($inq['quantity']) ?></div>
                </td>
                <td><span class="badge <?= $statusBadgeClass ?>"><?= htmlspecialchars($inq['status']) ?></span></td>
                <td class="small text-muted"><?= htmlspecialchars(date('d M Y, H:i', strtotime($inq['created_at']))) ?></td>
                <td class="text-end">
                  <button type="button" class="btn btn-sm btn-outline-info me-1 edit-inq-btn" data-id="<?= (int)$inq['id'] ?>">
                    <i class="bi bi-pencil-square"></i> Manage
                  </button>
                  <form method="POST" action="inquiries.php" class="d-inline" onsubmit="return confirm('Delete inquiry #<?= (int)$inq['id'] ?> permanently?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="action" value="delete_inquiry">
                    <input type="hidden" name="inquiry_id" value="<?= (int)$inq['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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

<!-- 2. Direct B2B Procurement & Sales Sidebar Editor -->
<form method="POST" action="inquiries.php">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
  <input type="hidden" name="action" value="update_contact">

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="panel-card h-100">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-building text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Section Headings &amp; Form Copy</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="mb-3">
            <label class="form-label">Section Tag Badge</label>
            <input type="text" name="tag_badge" class="form-control" value="<?= htmlspecialchars($contactSec['tag_badge']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Main Section Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($contactSec['title']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Section Subtitle</label>
            <textarea name="subtitle" rows="3" class="form-control" required><?= htmlspecialchars($contactSec['subtitle']) ?></textarea>
          </div>
          <hr class="border-secondary opacity-25 my-3">
          <div class="mb-3">
            <label class="form-label">Form Card Heading</label>
            <input type="text" name="form_title" class="form-control" value="<?= htmlspecialchars($contactSec['form_title']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Form Card Subtext</label>
            <input type="text" name="form_subtitle" class="form-control" value="<?= htmlspecialchars($contactSec['form_subtitle']) ?>" required>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Submit Button Text</label>
              <input type="text" name="form_btn_text" class="form-control" value="<?= htmlspecialchars($contactSec['form_btn_text']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Privacy Note</label>
              <input type="text" name="form_privacy_note" class="form-control" value="<?= htmlspecialchars($contactSec['form_privacy_note']) ?>" required>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="panel-card h-100">
        <div class="panel-card-header">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-telephone-outbound text-teal-light"></i>
            <h6 class="mb-0 fw-bold">Hygiene Sales Division Sidebar Details</h6>
          </div>
        </div>
        <div class="panel-card-body">
          <div class="row g-3 mb-3">
            <div class="col-md-5">
              <label class="form-label">Sidebar Heading</label>
              <input type="text" name="sidebar_title" class="form-control" value="<?= htmlspecialchars($contactSec['sidebar_title']) ?>" required>
            </div>
            <div class="col-md-7">
              <label class="form-label">Sidebar Description</label>
              <input type="text" name="sidebar_desc" class="form-control" value="<?= htmlspecialchars($contactSec['sidebar_desc']) ?>" required>
            </div>
          </div>

          <div class="row g-3 mb-2">
            <div class="col-md-5">
              <label class="form-label">Phone Label</label>
              <input type="text" name="phone_label" class="form-control" value="<?= htmlspecialchars($contactSec['phone_label']) ?>" required>
            </div>
            <div class="col-md-7">
              <label class="form-label">Phone Number</label>
              <input type="text" name="phone_value" class="form-control" value="<?= htmlspecialchars($contactSec['phone_value']) ?>" required>
            </div>
          </div>

          <div class="row g-3 mb-2">
            <div class="col-md-5">
              <label class="form-label">WhatsApp Label</label>
              <input type="text" name="whatsapp_label" class="form-control" value="<?= htmlspecialchars($contactSec['whatsapp_label']) ?>" required>
            </div>
            <div class="col-md-7">
              <label class="form-label">WhatsApp Number</label>
              <input type="text" name="whatsapp_value" class="form-control" value="<?= htmlspecialchars($contactSec['whatsapp_value']) ?>" required>
            </div>
          </div>

          <div class="row g-3 mb-2">
            <div class="col-md-5">
              <label class="form-label">Email Label</label>
              <input type="text" name="email_label" class="form-control" value="<?= htmlspecialchars($contactSec['email_label']) ?>" required>
            </div>
            <div class="col-md-7">
              <label class="form-label">Email Address</label>
              <input type="email" name="email_value" class="form-control" value="<?= htmlspecialchars($contactSec['email_value']) ?>" required>
            </div>
          </div>

          <div class="row g-3 mb-2">
            <div class="col-md-5">
              <label class="form-label">Address Label</label>
              <input type="text" name="address_label" class="form-control" value="<?= htmlspecialchars($contactSec['address_label']) ?>" required>
            </div>
            <div class="col-md-7">
              <label class="form-label">Corporate Office Address</label>
              <textarea name="address_value" rows="2" class="form-control" required><?= htmlspecialchars($contactSec['address_value']) ?></textarea>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-5">
              <label class="form-label">Hours Label</label>
              <input type="text" name="hours_label" class="form-control" value="<?= htmlspecialchars($contactSec['hours_label']) ?>" required>
            </div>
            <div class="col-md-7">
              <label class="form-label">Business Hours</label>
              <input type="text" name="hours_value" class="form-control" value="<?= htmlspecialchars($contactSec['hours_value']) ?>" required>
            </div>
          </div>

          <button type="submit" class="btn btn-teal w-100 py-2">
            <i class="bi bi-save2-fill me-2"></i> Save Direct B2B Procurement Details
          </button>
        </div>
      </div>
    </div>
  </div>
</form>

<!-- Add / Manage Inquiry Modal -->
<div class="modal fade" id="inquiryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="POST" action="inquiries.php" class="modal-content bg-dark text-light border border-secondary">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <input type="hidden" name="action" id="inq_action" value="add_inquiry">
      <input type="hidden" name="inquiry_id" id="inq_id" value="">

      <div class="modal-header border-secondary">
        <h5 class="modal-title fw-bold" id="inqModalHeading"><i class="bi bi-plus-circle text-success me-2"></i>Add Manual Inquiry</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Full Name *</label>
            <input type="text" name="full_name" id="i_full_name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Company / Organization *</label>
            <input type="text" name="company" id="i_company" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Mobile Number *</label>
            <input type="text" name="mobile" id="i_mobile" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Business Email *</label>
            <input type="email" name="email" id="i_email" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Product Interested In *</label>
            <input type="text" name="product" id="i_product" list="productSuggestions" class="form-control" required>
            <datalist id="productSuggestions">
              <?php foreach ($productOptions as $po): ?>
                <option value="<?= htmlspecialchars($po['name'] . ' (' . $po['model_no'] . ')') ?>">
              <?php endforeach; ?>
            </datalist>
          </div>
          <div class="col-md-6">
            <label class="form-label">Estimated Quantity *</label>
            <input type="text" name="quantity" id="i_quantity" class="form-control" value="6 - 20 Units (Mid-size Facility)" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Industry / Installation Type</label>
            <input type="text" name="industry" id="i_industry" class="form-control" value="Corporate Office">
          </div>
          <div class="col-md-6">
            <label class="form-label">Lead Status</label>
            <select name="status" id="i_status" class="form-select">
              <option value="New">New</option>
              <option value="Contacted">Contacted</option>
              <option value="Quoted">Quoted</option>
              <option value="Closed">Closed</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Client Project Details / Message</label>
            <textarea name="message" id="i_message" rows="2" class="form-control"></textarea>
          </div>
          <div class="col-12">
            <label class="form-label">Internal Admin Follow-up Notes</label>
            <textarea name="admin_notes" id="i_admin_notes" rows="2" class="form-control" placeholder="Quotation sent via email, follow-up date, pricing shared..."></textarea>
          </div>
        </div>
      </div>

      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-teal px-4"><i class="bi bi-save2 me-1"></i> Save Inquiry</button>
      </div>
    </form>
  </div>
</div>

<script>
  const inquiriesMap = <?= json_encode($inquiriesMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
  const inqModalEl = document.getElementById('inquiryModal');
  let inqModal = null;

  function getInqModal() {
    if (!inqModal) inqModal = new bootstrap.Modal(inqModalEl);
    return inqModal;
  }

  document.getElementById('openAddInquiryBtn').addEventListener('click', function() {
    document.getElementById('inq_action').value = 'add_inquiry';
    document.getElementById('inq_id').value = '';
    document.getElementById('inqModalHeading').innerHTML = '<i class="bi bi-plus-circle text-success me-2"></i>Add Manual Inquiry';
    document.getElementById('i_full_name').value = '';
    document.getElementById('i_company').value = '';
    document.getElementById('i_mobile').value = '';
    document.getElementById('i_email').value = '';
    document.getElementById('i_product').value = '';
    document.getElementById('i_quantity').value = '6 - 20 Units (Mid-size Facility)';
    document.getElementById('i_industry').value = 'Corporate Office';
    document.getElementById('i_status').value = 'New';
    document.getElementById('i_message').value = '';
    document.getElementById('i_admin_notes').value = '';
    getInqModal().show();
  });

  document.querySelectorAll('.edit-inq-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const inq = inquiriesMap[this.dataset.id];
      if (!inq) return;
      document.getElementById('inq_action').value = 'edit_inquiry';
      document.getElementById('inq_id').value = inq.id;
      document.getElementById('inqModalHeading').innerHTML = '<i class="bi bi-pencil-square text-info me-2"></i>Manage Inquiry #' + inq.id;
      document.getElementById('i_full_name').value = inq.full_name;
      document.getElementById('i_company').value = inq.company;
      document.getElementById('i_mobile').value = inq.mobile;
      document.getElementById('i_email').value = inq.email;
      document.getElementById('i_product').value = inq.product;
      document.getElementById('i_quantity').value = inq.quantity;
      document.getElementById('i_industry').value = inq.industry || 'Corporate Office';
      document.getElementById('i_status').value = inq.status || 'New';
      document.getElementById('i_message').value = inq.message || '';
      document.getElementById('i_admin_notes').value = inq.admin_notes || '';
      getInqModal().show();
    });
  });
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
