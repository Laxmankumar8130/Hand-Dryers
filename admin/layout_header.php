<?php
// admin/layout_header.php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$adminUser = $_SESSION['admin_user'] ?? 'admin';
$adminName = $_SESSION['admin_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Admin Dashboard' ?> — Nature Hygiene Management</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    :root {
      --sidebar-width: 260px;
      --bg-dark: #071527;
      --bg-card: #0b1e36;
      --bg-card-light: #102848;
      --border-color: #17365c;
      --teal-primary: #059669;
      --teal-light: #10b981;
      --text-main: #f1f5f9;
      --text-muted: #94a3b8;
    }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: #050d1a;
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
    }
    /* Sidebar */
    .admin-sidebar {
      width: var(--sidebar-width);
      background: var(--bg-dark);
      border-right: 1px solid var(--border-color);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      height: 100vh;
      overflow-y: auto;
      overflow-x: hidden;
      z-index: 100;
      padding: 20px 16px;
      scrollbar-width: thin;
      scrollbar-color: #1e426e #071527;
    }
    .admin-sidebar::-webkit-scrollbar,
    .sidebar-menu::-webkit-scrollbar {
      width: 6px;
    }
    .admin-sidebar::-webkit-scrollbar-track,
    .sidebar-menu::-webkit-scrollbar-track {
      background: transparent;
    }
    .admin-sidebar::-webkit-scrollbar-thumb,
    .sidebar-menu::-webkit-scrollbar-thumb {
      background: #1e426e;
      border-radius: 10px;
    }
    .admin-sidebar::-webkit-scrollbar-thumb:hover,
    .sidebar-menu::-webkit-scrollbar-thumb:hover {
      background: #10b981;
    }
    .sidebar-brand {
      padding-bottom: 18px;
      margin-bottom: 14px;
      border-bottom: 1px solid var(--border-color);
      text-align: center;
      flex-shrink: 0;
    }
    .sidebar-brand-img {
      max-height: 40px;
      background: #ffffff;
      padding: 6px 14px;
      border-radius: 8px;
    }
    .sidebar-menu {
      list-style: none;
      padding: 0 4px 8px 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 6px;
      flex: 1 1 auto;
      min-height: 0;
      overflow-y: auto;
      overflow-x: hidden;
      scrollbar-width: thin;
      scrollbar-color: #1e426e transparent;
    }
    .sidebar-menu-title {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #64748b;
      margin: 14px 12px 6px 12px;
    }
    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 14px;
      color: #94a3b8;
      text-decoration: none;
      border-radius: 10px;
      font-size: 0.92rem;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .sidebar-link i {
      font-size: 1.15rem;
    }
    .sidebar-link:hover {
      background: var(--bg-card);
      color: #ffffff;
      transform: translateX(2px);
    }
    .sidebar-link.active {
      background: linear-gradient(135deg, rgba(5, 150, 105, 0.25) 0%, rgba(16, 185, 129, 0.15) 100%);
      color: #34d399;
      border: 1px solid rgba(52, 211, 153, 0.35);
    }
    .sidebar-badge {
      margin-left: auto;
      font-size: 0.68rem;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 50px;
    }
    /* Main Content */
    .admin-main {
      margin-left: var(--sidebar-width);
      flex-grow: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      background: #081424;
    }
    .admin-topbar {
      height: 72px;
      border-bottom: 1px solid var(--border-color);
      background: rgba(7, 21, 39, 0.85);
      backdrop-filter: blur(10px);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
      position: sticky;
      top: 0;
      z-index: 90;
    }
    .admin-body {
      padding: 32px;
      flex-grow: 1;
    }
    .panel-card {
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: 14px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
      overflow: hidden;
    }
    .panel-card-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(7, 21, 39, 0.4);
    }
    .panel-card-body {
      padding: 26px 24px;
    }
    .form-label {
      font-size: 0.88rem;
      font-weight: 600;
      color: #cbd5e1;
      margin-bottom: 6px;
    }
    .form-control, .form-select {
      background: #061120;
      border: 1px solid var(--border-color);
      color: #ffffff;
      border-radius: 10px;
      padding: 10px 14px;
      font-size: 0.94rem;
    }
    .form-control:focus, .form-select:focus {
      background: #061120;
      border-color: #10b981;
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
      color: #ffffff;
    }
    .btn-teal {
      background: linear-gradient(135deg, #059669 0%, #10b981 100%);
      color: #ffffff;
      border: none;
      font-weight: 700;
      padding: 10px 20px;
      border-radius: 10px;
      transition: all 0.2s ease;
      box-shadow: 0 4px 14px rgba(5, 150, 105, 0.3);
    }
    .btn-teal:hover {
      background: linear-gradient(135deg, #047857 0%, #059669 100%);
      color: #ffffff;
      box-shadow: 0 6px 18px rgba(5, 150, 105, 0.45);
      transform: translateY(-1px);
    }
    .db-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.78rem;
      padding: 4px 10px;
      border-radius: 50px;
      background: rgba(16, 185, 129, 0.15);
      color: #34d399;
      border: 1px solid rgba(52, 211, 153, 0.3);
    }
    .live-preview-box {
      background: radial-gradient(circle at 50% 20%, #0d2847 0%, #071527 100%);
      border: 1px solid #1e3a5f;
      border-radius: 14px;
      padding: 24px;
      position: relative;
      overflow: hidden;
    }
    .hero-pill-badge-demo {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.15);
      color: #e2e8f0;
      font-size: 0.8rem;
      font-weight: 600;
      padding: 6px 14px;
      border-radius: 50px;
    }
    .hero-highlight-demo {
      color: #34d399;
      position: relative;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="sidebar-brand">
      <img src="../images/Logo.png" alt="Nature Hygiene" class="sidebar-brand-img">
    </div>

    <ul class="sidebar-menu">
      <li class="sidebar-menu-title">Main Navigation</li>
      <li>
        <a href="index.php" class="sidebar-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
          <i class="bi bi-speedometer2"></i> Dashboard
        </a>
      </li>
      <li>
        <a href="hero.php" class="sidebar-link <?= $currentPage === 'hero.php' ? 'active' : '' ?>">
          <i class="bi bi-layout-text-window-reverse"></i> Hero Section
          <span class="sidebar-badge bg-success">Dynamic</span>
        </a>
      </li>
      <li>
        <a href="about.php" class="sidebar-link <?= $currentPage === 'about.php' ? 'active' : '' ?>">
          <i class="bi bi-info-square"></i> About Solutions
          <span class="sidebar-badge bg-success">Dynamic</span>
        </a>
      </li>
      <li>
        <a href="products.php" class="sidebar-link <?= $currentPage === 'products.php' ? 'active' : '' ?>">
          <i class="bi bi-box-seam"></i> Hand Dryer Range
          <span class="sidebar-badge bg-success">Dynamic</span>
        </a>
      </li>
      <li>
        <a href="catalogue.php" class="sidebar-link <?= $currentPage === 'catalogue.php' ? 'active' : '' ?>">
          <i class="bi bi-file-earmark-pdf"></i> Product Catalogue
          <span class="sidebar-badge bg-success">Dynamic</span>
        </a>
      </li>
      <li>
        <a href="why_choose.php" class="sidebar-link <?= $currentPage === 'why_choose.php' ? 'active' : '' ?>">
          <i class="bi bi-award"></i> Why Choose Us
          <span class="sidebar-badge bg-success">Dynamic</span>
        </a>
      </li>
      <li>
        <a href="gallery.php" class="sidebar-link <?= $currentPage === 'gallery.php' ? 'active' : '' ?>">
          <i class="bi bi-images"></i> Restroom Gallery
          <span class="sidebar-badge bg-success">Dynamic</span>
        </a>
      </li>

      <li class="sidebar-menu-title">Sales &amp; Inquiries</li>
      <li>
        <a href="inquiries.php" class="sidebar-link <?= $currentPage === 'inquiries.php' ? 'active' : '' ?>">
          <i class="bi bi-chat-left-dots"></i> B2B Procurement &amp; Leads
          <span class="sidebar-badge bg-success">Dynamic</span>
        </a>
      </li>
      <li>
        <a href="footer.php" class="sidebar-link <?= $currentPage === 'footer.php' ? 'active' : '' ?>">
          <i class="bi bi-layout-three-columns"></i> Footer &amp; Links
          <span class="sidebar-badge bg-success">Dynamic</span>
        </a>
      </li>
    </ul>

    <div class="pt-3 border-top border-secondary border-opacity-25 mt-auto">
      <a href="../index.php" target="_blank" class="sidebar-link text-info">
        <i class="bi bi-box-arrow-up-right"></i> View Live Site
      </a>
      <a href="logout.php" class="sidebar-link text-danger mt-1">
        <i class="bi bi-box-arrow-right"></i> Sign Out
      </a>
    </div>
  </aside>

  <!-- Main Area -->
  <main class="admin-main">
    <!-- Topbar -->
    <header class="admin-topbar">
      <div>
        <h5 class="mb-0 fw-bold"><?= $pageTitle ?? 'Dashboard' ?></h5>
        <small class="text-muted">Content Management System</small>
      </div>

      <div class="d-flex align-items-center gap-3">
        <div class="db-badge">
          <i class="bi bi-database-check"></i> DB: <strong>single_page</strong> (Active)
        </div>
        <div class="dropdown">
          <button class="btn btn-dark btn-sm d-flex align-items-center gap-2 border-secondary" type="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle text-teal-light fs-6"></i>
            <span><?= htmlspecialchars($adminUser) ?></span>
            <i class="bi bi-chevron-down small"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
            <li><h6 class="dropdown-header"><?= htmlspecialchars($adminName) ?></h6></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Log Out</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Body Container -->
    <div class="admin-body">
