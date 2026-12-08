<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['user_id'])) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        $error = 'Enter your name, a valid email, and a password with at least 10 characters.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name,email,password_hash,role,is_active,created_at) VALUES (?,?,?,'client',1,NOW())");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT)]);
            $id = (int)$pdo->lastInsertId();
            log_action($pdo, $id, 'Client account registered');
            redirect('index.php?registered=1');
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000' ? 'That email address is already registered.' : 'Registration could not be completed.';
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Create account — Veritas</title><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="auth-page"><section class="auth-intro"><a class="brand" href="index.php"><span class="brand-mark">V.</span><span>VERITAS<small>BOOKKEEPING & SYSTEMS</small></span></a><div><div class="eyebrow">CLIENT ONBOARDING / 02</div><h1>Your records,<br>in one place.</h1><p>Create a client account to submit receipts, invoices, and other financial documents to your bookkeeper.</p></div><div class="mono">CONFIDENTIALITY · INTEGRITY · AVAILABILITY</div></section><section class="auth-form"><div class="eyebrow">NEW CLIENT ACCOUNT</div><h2>Create account</h2><p>Registration is limited to the Client role.</p><?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label>FULL NAME</label><input name="full_name" required maxlength="120"></div><div class="field"><label>EMAIL ADDRESS</label><input type="email" name="email" required maxlength="190"></div><div class="field"><label>PASSWORD · MINIMUM 10 CHARACTERS</label><input type="password" name="password" required minlength="10"></div><button class="btn" type="submit">Create client account ↗</button></form><div class="auth-links"><a href="index.php">Return to sign in</a></div></section></div></body></html>
