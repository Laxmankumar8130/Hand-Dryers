<?php
// admin/login.php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$error = '';
$success = '';

if (isset($_GET['msg']) && $_GET['msg'] === 'logged_out') {
    $success = 'You have successfully logged out.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT * FROM `admin_users` WHERE `username` = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // Regenerate session id to protect against fixation
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_user'] = $user['username'];
                $_SESSION['admin_name'] = $user['full_name'];
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header("Location: index.php");
                exit;
            } else {
                $error = 'Invalid username or password. Please try again.';
            }
        } else {
            $error = 'Database connection error. Please ensure MySQL is running in XAMPP.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Nature Hygiene</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --navy-dark: #071527;
      --navy-card: #0b1e36;
      --navy-border: #163255;
      --teal-primary: #059669;
      --teal-hover: #047857;
      --teal-glow: rgba(5, 150, 105, 0.28);
    }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: radial-gradient(circle at 50% 20%, #0d2847 0%, var(--navy-dark) 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      color: #e2e8f0;
    }
    .login-card {
      background: var(--navy-card);
      border: 1px solid var(--navy-border);
      border-radius: 18px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
      width: 100%;
      max-width: 440px;
      padding: 38px 34px;
      position: relative;
      overflow: hidden;
    }
    .login-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #10b981, #06b6d4, #059669);
    }
    .brand-logo-wrap {
      text-align: center;
      margin-bottom: 26px;
    }
    .brand-logo-img {
      max-height: 44px;
      background: #ffffff;
      padding: 6px 16px;
      border-radius: 10px;
      display: inline-block;
    }
    .brand-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #34d399;
      background: rgba(5, 150, 105, 0.15);
      padding: 4px 12px;
      border-radius: 50px;
      margin-top: 10px;
      border: 1px solid rgba(52, 211, 153, 0.3);
    }
    .form-label {
      font-size: 0.88rem;
      font-weight: 600;
      color: #cbd5e1;
      margin-bottom: 6px;
    }
    .form-control {
      background: #061120;
      border: 1px solid var(--navy-border);
      color: #ffffff;
      border-radius: 10px;
      padding: 12px 16px;
      font-size: 0.95rem;
      transition: all 0.2s ease;
    }
    .form-control:focus {
      background: #061120;
      border-color: #10b981;
      box-shadow: 0 0 0 4px var(--teal-glow);
      color: #ffffff;
    }
    .btn-login {
      background: linear-gradient(135deg, #059669 0%, #10b981 100%);
      border: none;
      color: #ffffff;
      font-weight: 700;
      padding: 13px;
      border-radius: 10px;
      font-size: 1rem;
      width: 100%;
      margin-top: 10px;
      transition: all 0.25s ease;
      box-shadow: 0 6px 18px rgba(5, 150, 105, 0.35);
    }
    .btn-login:hover {
      background: linear-gradient(135deg, #047857 0%, #059669 100%);
      transform: translateY(-1px);
      box-shadow: 0 8px 24px rgba(5, 150, 105, 0.45);
      color: #ffffff;
    }
    .creds-hint {
      background: rgba(15, 23, 42, 0.7);
      border: 1px dashed #334155;
      border-radius: 10px;
      padding: 12px 14px;
      font-size: 0.82rem;
      color: #94a3b8;
      margin-top: 24px;
    }
    .creds-hint strong {
      color: #38bdf8;
    }
    .input-group-text {
      background: #061120;
      border: 1px solid var(--navy-border);
      border-left: none;
      color: #94a3b8;
      cursor: pointer;
    }
    .input-group .form-control {
      border-right: none;
    }
    .view-site-link {
      display: block;
      text-align: center;
      margin-top: 18px;
      color: #94a3b8;
      font-size: 0.86rem;
      text-decoration: none;
      transition: color 0.2s ease;
    }
    .view-site-link:hover {
      color: #38bdf8;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="brand-logo-wrap">
      <img src="../images/Logo.png" alt="Nature Hygiene" class="brand-logo-img">
      <div>
        <span class="brand-badge"><i class="bi bi-shield-lock-fill"></i> Content Management Portal</span>
      </div>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger d-flex align-items-center py-2 px-3 mb-3" role="alert" style="border-radius: 8px; font-size: 0.88rem;">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($error) ?></div>
      </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success d-flex align-items-center py-2 px-3 mb-3" role="alert" style="border-radius: 8px; font-size: 0.88rem;">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($success) ?></div>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="off">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <div class="input-group">
          <input type="text" name="username" id="username" class="form-control" placeholder="Enter username" value="admin" required autofocus>
          <span class="input-group-text"><i class="bi bi-person"></i></span>
        </div>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" value="Admin@12345" required>
          <span class="input-group-text" id="togglePasswordBtn" title="Show / Hide Password">
            <i class="bi bi-eye" id="toggleIcon"></i>
          </span>
        </div>
      </div>

      <button type="submit" class="btn btn-login">
        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Dashboard
      </button>

      <div class="creds-hint">
        <div class="d-flex align-items-center justify-content-between mb-1">
          <span class="text-white fw-bold"><i class="bi bi-key-fill text-warning me-1"></i> Default Credentials</span>
          <span class="badge bg-secondary" style="font-size: 0.7rem;">Local Dev</span>
        </div>
        <div>User: <strong>admin</strong> &nbsp;|&nbsp; Pass: <strong>Admin@12345</strong></div>
      </div>

      <a href="../index.html" class="view-site-link" target="_blank">
        <i class="bi bi-arrow-left me-1"></i> Return to Live Website
      </a>
    </form>
  </div>

  <script>
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const pwdInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (toggleBtn && pwdInput) {
      toggleBtn.addEventListener('click', function() {
        if (pwdInput.type === 'password') {
          pwdInput.type = 'text';
          toggleIcon.classList.remove('bi-eye');
          toggleIcon.classList.add('bi-eye-slash');
        } else {
          pwdInput.type = 'password';
          toggleIcon.classList.remove('bi-eye-slash');
          toggleIcon.classList.add('bi-eye');
        }
      });
    }
  </script>
</body>
</html>
