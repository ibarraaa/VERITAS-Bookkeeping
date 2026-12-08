<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$message=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $action=$_POST['action'] ?? '';
    if ($action==='create') {
        $name=trim($_POST['full_name']??''); $email=strtolower(trim($_POST['email']??'')); $role=$_POST['role']??''; $password=$_POST['password']??'';
        if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || !in_array($role,['bookkeeper','admin'],true) || strlen($password)<10) $error='Complete all fields. Password must be at least 10 characters.';
        else {
            try {
                $stmt=$pdo->prepare('INSERT INTO users(full_name,email,password_hash,role,is_active,created_at) VALUES(?,?,?,?,1,NOW())');
                $stmt->execute([$name,$email,password_hash($password,PASSWORD_BCRYPT),$role]);
                log_action($pdo,(int)$_SESSION['user_id'],'Created '.$role.' account for '.$email);
                $message='Account created.';
            } catch(PDOException $e) {$error='That email may already be registered.';}
        }
    } elseif ($action==='toggle') {
        $target=(int)($_POST['user_id']??0);
        if ($target !== (int)$_SESSION['user_id']) {
            $stmt=$pdo->prepare('UPDATE users SET is_active=IF(is_active=1,0,1) WHERE id=?');
            $stmt->execute([$target]);
            log_action($pdo,(int)$_SESSION['user_id'],'Changed account active status for user ID '.$target);
            $message='Account status updated.';
        } else $error='You cannot deactivate your own account.';
    }
}
$rows=$pdo->query('SELECT id,full_name,email,role,is_active,created_at FROM users ORDER BY created_at DESC')->fetchAll();
$pageTitle='User directory'; require '../includes/header.php';
?>
<section class="page-head"><div class="eyebrow">ADMINISTRATION / 02</div><h1>User directory.</h1><p>Manage access to the portal. Privileged accounts are created by an administrator; public registration is restricted to clients.</p></section>
<section class="section form-wrap"><div class="section-title"><h2>Create staff account</h2><span class="section-no">BOOKKEEPER / ADMIN</span></div><?php if($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?><?php if($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="create"><div class="form-grid"><div class="field"><label>FULL NAME</label><input name="full_name" required></div><div class="field"><label>EMAIL</label><input name="email" type="email" required></div><div class="field"><label>ROLE</label><select name="role"><option value="bookkeeper">Bookkeeper</option><option value="admin">Administrator</option></select></div><div class="field"><label>TEMPORARY PASSWORD · MIN 10 CHARACTERS</label><input name="password" type="password" minlength="10" required></div></div><button class="btn" type="submit">Create account ↗</button></form></section>
<section class="section"><div class="section-title"><h2>All registered users</h2><span class="section-no"><?= count($rows) ?> / ACCOUNTS</span></div><table class="data-table"><thead><tr><th>NAME</th><th>EMAIL</th><th>ROLE</th><th>STATUS</th><th>ACCESS</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e(ucfirst($r['role'])) ?></td><td><span class="status <?= $r['is_active']?'verified':'pending' ?>"><?= $r['is_active']?'Active':'Inactive' ?></span></td><td><?php if((int)$r['id'] !== (int)$_SESSION['user_id']): ?><form class="inline-form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="user_id" value="<?= (int)$r['id'] ?>"><button data-confirm="Change this account's active status?"><?= $r['is_active']?'Deactivate':'Activate' ?></button></form><?php else: ?><span class="muted">Current user</span><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></section>
<?php require '../includes/footer.php'; ?>
