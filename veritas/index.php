<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['user_id'])) {
    $dest = match ($_SESSION['role']) {
        'admin' => 'admin/dashboard.php',
        'bookkeeper' => 'bookkeeper/dashboard.php',
        default => 'client/dashboard.php'
    };
    redirect($dest);
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash, role, is_active FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $account = $stmt->fetch();
    if ($account && (int)$account['is_active'] === 1 && password_verify($password, $account['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$account['id'];
        $_SESSION['full_name'] = $account['full_name'];
        $_SESSION['email'] = $account['email'];
        $_SESSION['role'] = $account['role'];
        log_action($pdo, (int)$account['id'], 'Successful login');
        redirect(match ($account['role']) {
            'admin' => 'admin/dashboard.php',
            'bookkeeper' => 'bookkeeper/dashboard.php',
            default => 'client/dashboard.php'
        });
    }
    $error = 'The email or password is incorrect, or this account is inactive.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Veritas — Secure Portal</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/css/style.css"></head>
<body><div class="auth-page"><section class="auth-intro"><a class="brand" href="index.php"><span class="brand-mark">V.</span><span>VERITAS<small>BOOKKEEPING & SYSTEMS</small></span></a><div><div class="eyebrow">PRIVATE DOCUMENT PORTAL / 01</div><h1>Clarity in<br>every record.</h1><p>A secure workspace for submitting, reviewing, and tracking the financial documents that keep your business organized.</p></div><div class="mono">IAS101 · INFORMATION ASSURANCE & SECURITY</div></section><section class="auth-form"><div class="eyebrow">ACCOUNT ACCESS / 01</div><h2>Sign in to Veritas</h2><p>Use your registered account credentials to continue.</p><?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><form method="post" autocomplete="on"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label for="email">EMAIL ADDRESS</label><input id="email" type="email" name="email" required autocomplete="username"></div><div class="field"><label for="password">PASSWORD</label><input id="password" type="password" name="password" required autocomplete="current-password"></div><button class="btn" type="submit">Sign in ↗</button></form><div class="auth-links">New client? <a href="register.php">Create a client account</a><br><br>Staff and administrator accounts are created through the controlled setup process.</div></section></div></body></html>
