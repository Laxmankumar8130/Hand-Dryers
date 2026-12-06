<?php
// admin/index.php
$pageTitle = 'Dashboard Overview';
require_once __DIR__ . '/layout_header.php';

// Fetch hero, about & products rows for summary
$heroData = null;
$aboutData = null;
$aboutFeaturesCount = 0;
$productsCount = 0;
$productsActiveCount = 0;
if ($pdo) {
    $stmt = $pdo->query("SELECT * FROM `hero_section` LIMIT 1");
    $heroData = $stmt->fetch();
    $stmtAbout = $pdo->query("SELECT * FROM `about_section` LIMIT 1");
    $aboutData = $stmtAbout->fetch();
    $aboutFeaturesCount = (int)$pdo->query("SELECT COUNT(*) FROM `about_features`")->fetchColumn();
    $productsCount = (int)$pdo->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
    $productsActiveCount = (int)$pdo->query("SELECT COUNT(*) FROM `products` WHERE `is_active` = 1")->fetchColumn();
    $whyPillarsCount = (int)$pdo->query("SELECT COUNT(*) FROM `why_pillars`")->fetchColumn();
    $galleryCount = (int)$pdo->query("SELECT COUNT(*) FROM `gallery_items`")->fetchColumn();
    $inquiriesCount = (int)$pdo->query("SELECT COUNT(*) FROM `inquiries`")->fetchColumn();
    $newInquiriesCount = (int)$pdo->query("SELECT COUNT(*) FROM `inquiries` WHERE `status` = 'New'")->fetchColumn();
    $footerLinksCount = (int)$pdo->query("SELECT COUNT(*) FROM `footer_links`")->fetchColumn();
    $cataloguesCount = (int)$pdo->query("SELECT COUNT(*) FROM `catalogues` WHERE `is_active` = 1")->fetchColumn();
}
?>

<div class="row g-4 mb-4">
  <!-- Stat Card 1: Database -->
  <div class="col-xl-3 col-sm-6">
    <div class="panel-card p-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="text-muted small fw-bold text-uppercase">Database</span>
        <div class="stat-icon-circle bg-success bg-opacity-10 text-success p-2 rounded-3">
          <i class="bi bi-database-check fs-5"></i>
        </div>
      </div>
      <h3 class="fw-bold mb-1">single_page</h3>
      <p class="text-success small mb-0"><i class="bi bi-check-circle-fill me-1"></i> MySQL Connected & Ready</p>
    </div>
  </div>

  <!-- Stat Card 2: Hero & About Sections -->
  <div class="col-xl-3 col-sm-6">
    <div class="panel-card p-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="text-muted small fw-bold text-uppercase">Dynamic Sections</span>
        <div class="stat-icon-circle bg-info bg-opacity-10 text-info p-2 rounded-3">
          <i class="bi bi-layout-text-window-reverse fs-5"></i>
        </div>
      </div>
      <h3 class="fw-bold mb-1">Hero &amp; About</h3>
      <p class="text-info small mb-0"><i class="bi bi-arrow-repeat me-1"></i> <?= $aboutFeaturesCount ?> About Features Active</p>
    </div>
  </div>

  <!-- Stat Card 3: Products Catalog -->
  <div class="col-xl-3 col-sm-6">
    <div class="panel-card p-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="text-muted small fw-bold text-uppercase">Products</span>
        <div class="stat-icon-circle bg-primary bg-opacity-10 text-primary p-2 rounded-3">
          <i class="bi bi-box-seam fs-5"></i>
        </div>
      </div>
      <h3 class="fw-bold mb-1"><?= $productsCount ?> Dryers</h3>
      <p class="text-info small mb-0"><i class="bi bi-check2-circle me-1"></i> <?= $productsActiveCount ?> Active on Site</p>
    </div>
  </div>

  <!-- Stat Card 4: System User -->
  <div class="col-xl-3 col-sm-6">
    <div class="panel-card p-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="text-muted small fw-bold text-uppercase">Logged In As</span>
        <div class="stat-icon-circle bg-warning bg-opacity-10 text-warning p-2 rounded-3">
          <i class="bi bi-shield-check fs-5"></i>
        </div>
      </div>
      <h3 class="fw-bold mb-1"><?= htmlspecialchars($adminUser) ?></h3>
      <p class="text-muted small mb-0"><?= htmlspecialchars($adminName) ?></p>
    </div>
  </div>
</div>

<!-- Main Row: Hero Section Overview & Actions -->
<div class="row g-4">
  <div class="col-lg-8">
    <div class="panel-card">
      <div class="panel-card-header">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-layout-text-window-reverse text-teal-light fs-5"></i>
          <h6 class="mb-0 fw-bold">Live Hero Section Status</h6>
        </div>
        <a href="hero.php" class="btn btn-teal btn-sm">
          <i class="bi bi-pencil-square me-1"></i> Edit Hero Section
        </a>
      </div>
      <div class="panel-card-body">
        <?php if ($heroData): ?>
          <div class="row g-4 align-items-center">
            <div class="col-md-5">
              <div class="p-2 bg-dark rounded-3 border border-secondary border-opacity-25 text-center">
                <img src="../<?= htmlspecialchars($heroData['image_path']) ?>" alt="Hero Preview" class="img-fluid rounded-2" style="max-height: 220px; object-fit: contain;">
                <div class="mt-2 text-muted small"><i class="bi bi-image me-1"></i> Current Hero Image</div>
              </div>
            </div>
            <div class="col-md-7">
              <div class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 mb-2 px-3 py-1">
                <?= htmlspecialchars($heroData['tag_badge']) ?>
              </div>
              <h4 class="fw-bold mb-2">
                <?= htmlspecialchars($heroData['headline_prefix']) ?> 
                <span class="text-success"><?= htmlspecialchars($heroData['highlight_text']) ?></span>
              </h4>
              <p class="text-muted small mb-3" style="line-height: 1.6;">
                <?= htmlspecialchars($heroData['subtext']) ?>
              </p>
              <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-dark border border-secondary text-light px-2 py-1"><i class="bi bi-check2-circle text-success me-1"></i> <?= htmlspecialchars($heroData['badge_1']) ?></span>
                <span class="badge bg-dark border border-secondary text-light px-2 py-1"><i class="bi bi-lightning-charge text-warning me-1"></i> <?= htmlspecialchars($heroData['badge_2']) ?></span>
                <span class="badge bg-dark border border-secondary text-light px-2 py-1"><i class="bi bi-tree text-info me-1"></i> <?= htmlspecialchars($heroData['badge_3']) ?></span>
              </div>
              <small class="text-muted d-block">
                <i class="bi bi-clock-history me-1"></i> Last updated: <?= htmlspecialchars($heroData['updated_at']) ?>
              </small>
            </div>
          </div>
        <?php else: ?>
          <div class="alert alert-warning mb-0">No hero section data found in database.</div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Live About Our Solutions Status -->
    <div class="panel-card mt-4">
      <div class="panel-card-header">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-info-square text-teal-light fs-5"></i>
          <h6 class="mb-0 fw-bold">Live About Our Solutions Status</h6>
        </div>
        <a href="about.php" class="btn btn-teal btn-sm">
          <i class="bi bi-pencil-square me-1"></i> Manage About Section
        </a>
      </div>
      <div class="panel-card-body">
        <?php if ($aboutData): ?>
          <div class="row g-4 align-items-center">
            <div class="col-md-5">
              <div class="p-2 bg-dark rounded-3 border border-secondary border-opacity-25 text-center">
                <img src="../<?= htmlspecialchars($aboutData['image_path']) ?>" alt="About Preview" class="img-fluid rounded-2" style="max-height: 200px; object-fit: cover;">
                <div class="mt-2 text-muted small"><i class="bi bi-image me-1"></i> Current About Image</div>
              </div>
            </div>
            <div class="col-md-7">
              <div class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 mb-2 px-3 py-1">
                <?= htmlspecialchars($aboutData['tag_badge']) ?>
              </div>
              <h5 class="fw-bold mb-2"><?= htmlspecialchars($aboutData['title']) ?></h5>
              <p class="text-muted small mb-3" style="line-height: 1.6;">
                <?= htmlspecialchars(mb_strimwidth($aboutData['description'], 0, 180, '...')) ?>
              </p>
              <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-dark border border-secondary text-light px-2 py-1">
                  <i class="bi bi-grid-3x3-gap text-success me-1"></i> <?= $aboutFeaturesCount ?> Feature Cards
                </span>
                <span class="badge bg-dark border border-secondary text-light px-2 py-1">
                  <i class="bi bi-link-45deg text-info me-1"></i> CTA: <?= htmlspecialchars($aboutData['btn_text']) ?>
                </span>
              </div>
              <small class="text-muted d-block">
                <i class="bi bi-clock-history me-1"></i> Last updated: <?= htmlspecialchars($aboutData['updated_at']) ?>
              </small>
            </div>
          </div>
        <?php else: ?>
          <div class="alert alert-warning mb-0">No about section data found in database.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="panel-card mb-4">
      <div class="panel-card-header">
        <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-fill text-warning me-2"></i>Quick Actions</h6>
      </div>
      <div class="panel-card-body d-flex flex-column gap-2">
        <a href="hero.php" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-pencil-fill text-teal-light me-2"></i>Manage Hero Section</div>
            <small class="text-muted">Update headline, badges, and hero graphic</small>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="about.php" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-info-square-fill text-success me-2"></i>Manage About Solutions</div>
            <small class="text-muted">Edit section text, image, &amp; <?= $aboutFeaturesCount ?> feature cards</small>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="products.php" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-box-seam-fill text-info me-2"></i>Manage Hand Dryer Range</div>
            <small class="text-muted">Add, edit, or delete <?= $productsCount ?> commercial dryers</small>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="catalogue.php" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>Upload Product Catalogue</div>
            <small class="text-muted"><?= $cataloguesCount ?> active downloadable catalogue(s)</small>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="why_choose.php" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-award-fill text-warning me-2"></i>Manage Why Choose Us</div>
            <small class="text-muted">Edit ROI calculator &amp; <?= $whyPillarsCount ?> advantage cards</small>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="gallery.php" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-images text-info me-2"></i>Manage Restroom Gallery</div>
            <small class="text-muted">Manage <?= $galleryCount ?> real world installation photos</small>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="inquiries.php" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-chat-left-dots-fill text-success me-2"></i>B2B Procurement &amp; Inquiries</div>
            <small class="text-muted"><?= $inquiriesCount ?> total leads (<?= $newInquiriesCount ?> new) &amp; sales contact info</small>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="footer.php" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-layout-three-columns text-info me-2"></i>Manage Footer &amp; Links</div>
            <small class="text-muted">Edit brand copy, badges, contact &amp; <?= $footerLinksCount ?> links</small>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="../index.php" target="_blank" class="btn btn-dark border-secondary text-start d-flex align-items-center justify-content-between p-3">
          <div>
            <div class="fw-bold text-white"><i class="bi bi-globe2 text-info me-2"></i>View Live Website</div>
            <small class="text-muted">See changes directly on localhost</small>
          </div>
          <i class="bi bi-box-arrow-up-right text-muted"></i>
        </a>
      </div>
    </div>

    <div class="panel-card p-3">
      <div class="d-flex align-items-center gap-2 mb-2 text-success fw-bold small">
        <i class="bi bi-shield-check"></i> Security Status
      </div>
      <p class="text-muted small mb-0">
        Admin session is active with CSRF protection and prepared statements. Password hashes are secured with BCRYPT.
      </p>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/layout_footer.php'; ?>
