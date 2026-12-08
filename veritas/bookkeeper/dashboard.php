<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('bookkeeper','admin');
$stmt = $pdo->query("SELECT d.id,d.original_filename,d.upload_date,u.full_name AS client_name FROM documents d JOIN users u ON u.id=d.client_id WHERE d.status='Pending' ORDER BY d.upload_date ASC");
$docs=$stmt->fetchAll();
$pageTitle='Review queue'; require '../includes/header.php';
?>
<section class="page-head"><div class="eyebrow">BOOKKEEPER WORKSPACE / 01</div><h1>Review queue.</h1><p>Review client submissions, open each document, and verify only after confirming that the record is correct and readable.</p></section>
<section class="section"><div class="section-title"><h2>Pending documents</h2><span class="section-no"><?= count($docs) ?> / AWAITING REVIEW</span></div><?php if (!$docs): ?><div class="empty">The review queue is clear. No pending documents.</div><?php else: ?><table class="data-table"><thead><tr><th>CLIENT</th><th>DOCUMENT</th><th>SUBMITTED</th><th>STATUS</th><th>ACTION</th></tr></thead><tbody><?php foreach($docs as $d): ?><tr><td><?= e($d['client_name']) ?></td><td><?= e($d['original_filename']) ?></td><td><?= e(format_date($d['upload_date'])) ?></td><td><span class="status pending">Pending</span></td><td><div class="actions"><a class="preview-link" href="../view_document.php?id=<?= (int)$d['id'] ?>">Review ↗</a><form class="inline-form" method="post" action="verify.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>"><button data-confirm="Confirm that you have reviewed this document?">Verify</button></form></div></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></section>
<?php require '../includes/footer.php'; ?>
