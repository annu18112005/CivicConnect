<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'CivicConnect';
$u = current_user();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | CivicConnect</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= isset($assetPrefix) ? e($assetPrefix) : '' ?>css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= isset($assetPrefix) ? e($assetPrefix) : '' ?>index.php">CivicConnect</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <?php if (!$u): ?>
          <a class="nav-link" href="<?= isset($assetPrefix) ? e($assetPrefix) : '' ?>index.php">Home</a>
          <a class="nav-link" href="<?= isset($assetPrefix) ? e($assetPrefix) : '' ?>login.php">Login</a>
          <a class="btn btn-light btn-sm px-3" href="<?= isset($assetPrefix) ? e($assetPrefix) : '' ?>signup.php">Sign Up</a>
        <?php else: ?>
          <span class="navbar-text me-2">Hi, <?= e($u['name']) ?></span>
          <a class="nav-link" href="<?= e($assetPrefix ?? '') ?><?= $u['role'] ?>/dashboard.php">Dashboard</a>
          <a class="nav-link" href="<?= e($assetPrefix ?? '') ?>logout.php">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php show_flash(); ?>
