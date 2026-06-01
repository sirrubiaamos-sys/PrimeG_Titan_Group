<?php
// $meta optional
$metaTitle = $meta['title'] ?? 'Primeg Titan Group';
$metaDesc  = $meta['description'] ?? 'Primeg Titan Group services and contact.';
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($baseUrl === '') $baseUrl = '.';

$dark = isset($_COOKIE['bb_dark']) && $_COOKIE['bb_dark'] === '1';
if (isset($GLOBALS['bb_force_dark'])) {
  $dark = (bool)$GLOBALS['bb_force_dark'];
}
?>
<!doctype html>
<html lang="en" data-theme="<?= $dark ? 'dark' : 'light' ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($metaTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">

  <!-- Open Graph -->
  <meta property="og:title" content="<?= htmlspecialchars($metaTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://example.com" />

  <!-- Fonts / Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/styles.css">

  <script>
    // Global config
    window.BB = window.BB || {};
    window.BB.csrfToken = '<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>';
  </script>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg sticky-top navbar-light bg-white border-bottom" id="mainNav">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">
        <span class="text-primary">Primeg</span> <span class="text-dark">Titan</span> <span class="text-primary">Group</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbars" aria-controls="navbars" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbars">
        <ul class="navbar-nav ms-auto me-3 mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About us</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="portfolio.php">Portfolio</a></li>
          <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact us</a></li>
        </ul>

        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-outline-secondary btn-sm" id="darkToggle" type="button" aria-label="Toggle dark mode">
            <i class="fa-solid fa-moon"></i>
          </button>

          <?php if (function_exists('current_user')): ?>
          <?php if (current_user()): ?>
            <a class="btn btn-primary btn-sm" href="user/dashboard.php"><i class="fa-solid fa-user me-1"></i> Dashboard</a>
          <?php else: ?>
            <a class="btn btn-outline-primary btn-sm" href="login.php"><i class="fa-solid fa-right-to-bracket me-1"></i> Login</a>
          <?php endif; ?>
          <?php else: ?>
            <a class="btn btn-outline-primary btn-sm" href="login.php"><i class="fa-solid fa-right-to-bracket me-1"></i> Login</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <main>

