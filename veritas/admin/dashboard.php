<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$users=(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$clients=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn();
$staff=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='bookkeeper'")->fetchColumn();
$documents=(int)$pdo->query('SELECT COUNT(*) FROM documents')->fetchColumn();
$pending=(int)$pdo->query("SELECT COUNT(*) FROM documents WHERE status='Pending'")->fetchColumn();
$verified=(int)$pdo->query("SELECT COUNT(*) FROM documents WHERE status='Verified'")->fetchColumn();
$recent=$pdo->query('SELECT a.action,a.created_at,u.full_name,u.role FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 8')->fetchAll();
$pageTitle='Admin overview'; require '../includes/header.php';
?>
<section class="page-head"><div class="eyebrow">ADMINISTRATION / 01</div><h1>System overview.</h1><p>Monitor user accounts, document activity, and the audit trail. Dashboard figures are calculated from live database records.</p></section>
<section class="section"><div class="section-title"><h2>System statistics</h2><span class="section-no">01 / LIVE DATA</span></div><div class="metrics"><div class="metric"><div class="metric-label">REGISTERED USERS</div><div class="metric-value"><?= $users ?></div></div><div class="metric"><div class="metric-label">CLIENTS</div><div class="metric-value"><?= $clients ?></div></div><div class="metric"><div class="metric-label">BOOKKEEPERS</div><div class="metric-value"><?= $staff ?></div></div></div><div class="metrics" style="border-top:0"><div class="metric"><div class="metric-label">TOTAL DOCUMENTS</div><div class="metric-value"><?= $documents ?></div></div><div class="metric"><div class="metric-label">PENDING</div><div class="metric-value"><?= $pending ?></div></div><div class="metric"><div class="metric-label">VERIFIED</div><div class="metric-value"><?= $verified ?></div></div></div></section>
<section class="section"><div class="section-title"><h2>Recent system activity</h2><a class="preview-link mono" href="audit.php">FULL AUDIT TRAIL ↗</a></div><?php if (!$recent): ?><div class="empty">No recorded activity yet.</div><?php else: ?><table class="data-table"><thead><tr><th>USER</th><th>ROLE</th><th>ACTION</th><th>DATE / TIME</th></tr></thead><tbody><?php foreach($recent as $r): ?><tr><td><?= e($r['full_name'] ?? 'Unknown account') ?></td><td><?= e(ucfirst($r['role'] ?? '—')) ?></td><td><?= e($r['action']) ?></td><td><?= e(format_date($r['created_at'])) ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></section>
<?php require '../includes/footer.php'; ?>
