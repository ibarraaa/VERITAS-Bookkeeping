<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$rows=$pdo->query('SELECT a.id,a.action,a.created_at,u.full_name,u.email,u.role FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 500')->fetchAll();
$pageTitle='Audit trail'; require '../includes/header.php';
?>
<section class="page-head"><div class="eyebrow">ADMINISTRATION / 03</div><h1>Audit trail.</h1><p>A chronological record of important account and document actions. Audit entries are read-only through the application.</p></section>
<section class="section"><div class="section-title"><h2>Recorded activities</h2><span class="section-no">LATEST <?= count($rows) ?> / MAX 500</span></div><?php if(!$rows): ?><div class="empty">No audit events have been recorded.</div><?php else: ?><table class="data-table"><thead><tr><th>DATE / TIME</th><th>USER</th><th>ROLE</th><th>ACTION</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e(format_date($r['created_at'])) ?></td><td><?= e($r['full_name']??'Unknown') ?><br><span class="muted"><?= e($r['email']??'') ?></span></td><td><?= e(ucfirst($r['role']??'—')) ?></td><td><?= e($r['action']) ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></section>
<?php require '../includes/footer.php'; ?>
