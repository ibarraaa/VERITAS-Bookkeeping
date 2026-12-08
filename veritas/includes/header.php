<?php
$pageTitle = $pageTitle ?? 'Veritas';
$user = current_user();
$roleLabel = ucfirst($user['role'] ?: 'Guest');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — Veritas</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;650;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script defer src="../assets/js/script.js"></script>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="<?= $user['role'] ? 'dashboard.php' : '../index.php' ?>">
      <span class="brand-mark">V.</span>
      <span>VERITAS<small>BOOKKEEPING & SYSTEMS</small></span>
    </a>
    <div class="side-rule"></div>
    <div class="side-label">WORKSPACE / <?= e(strtoupper($roleLabel)) ?></div>
    <nav class="side-nav">
      <?php if ($user['role'] === 'client'): ?>
        <a href="../client/dashboard.php">01 &nbsp; Overview</a>
        <a href="../client/upload.php">02 &nbsp; Upload document</a>
      <?php elseif ($user['role'] === 'bookkeeper'): ?>
        <a href="../bookkeeper/dashboard.php">01 &nbsp; Review queue</a>
      <?php elseif ($user['role'] === 'admin'): ?>
        <a href="../admin/dashboard.php">01 &nbsp; Overview</a>
        <a href="../admin/users.php">02 &nbsp; User directory</a>
        <a href="../admin/audit.php">03 &nbsp; Audit trail</a>
      <?php endif; ?>
    </nav>
    <div class="sidebar-bottom">
      <span class="status-dot"></span>
      <span>LOCAL SYSTEM</span>
      <div class="side-rule"></div>
      <div class="user-mini"><strong><?= e($user['name']) ?></strong><small><?= e($roleLabel) ?></small></div>
      <a class="logout-link" href="../logout.php">Sign out ↗</a>
    </div>
  </aside>
  <main class="main-content">
    <header class="topbar">
      <span class="mono">VERITAS / SECURE PORTAL</span>
      <span class="top-user"><?= e($user['name']) ?> <span class="status-dot"></span></span>
    </header>
