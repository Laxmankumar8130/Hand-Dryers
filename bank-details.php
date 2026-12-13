<?php
$fromSlug = trim($_GET['from'] ?? '');
$backUrl = !empty($fromSlug) ? ('product.php?id=' . urlencode($fromSlug)) : 'index.php';
$pdfPath = 'uploads/yes-bank-details.pdf';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YES Bank Details — Nature Hygiene &amp; Entrance Automations</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #e2e8f0; color: #0f172a; min-height: 100vh; }
    .top-bar { background: #ffffff; border-bottom: 1px solid #cbd5e1; position: sticky; top: 0; z-index: 20; }
  </style>
</head>
<body>
  <div class="top-bar py-3 px-3 mb-4 shadow-sm">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2" style="max-width: 920px;">
      <div class="d-flex align-items-center gap-3">
        <a href="<?= htmlspecialchars($backUrl) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
          <i class="bi bi-arrow-left me-1"></i> Back
        </a>
        <div class="fw-bold text-dark" style="font-size: 0.96rem;">
          <i class="bi bi-bank2 text-primary me-1"></i> YES Bank Details — Nature Hygiene &amp; Entrance Automations
        </div>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= htmlspecialchars($pdfPath) ?>" download="YES-Bank-Details-Nature-Hygiene.pdf" class="btn btn-success btn-sm rounded-pill px-4 fw-bold">
          <i class="bi bi-download me-1"></i> Download PDF
        </a>
      </div>
    </div>
  </div>

  <div class="container pb-5" style="max-width: 920px;">
    <div id="bankDetailsPdfReader" data-pdf-url="<?= htmlspecialchars($pdfPath) ?>" style="display: flex; flex-direction: column; align-items: center; gap: 20px;">
      <div class="text-center py-5 text-secondary">
        <div class="spinner-border text-primary mb-2" role="status"></div>
        <div class="small fw-semibold">Loading YES Bank Details PDF...</div>
      </div>
    </div>
  </div>

  <script src="js/pdfjs/pdf.min.js"></script>
  <script src="js/pdf-vertical-reader.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const readerEl = document.getElementById("bankDetailsPdfReader");
      if (readerEl) {
        window.renderVerticalPdfReader(readerEl, { maxPageWidth: 860, fallbackHeight: "88vh" });
      }
    });
  </script>
</body>
</html>
