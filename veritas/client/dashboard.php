<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('client');
$id = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT id, original_filename, upload_date, status FROM documents WHERE client_id = ? ORDER BY upload_date DESC');
$stmt->execute([$id]); $docs = $stmt->fetchAll();
$pending = count(array_filter($docs, fn($d) => $d['status'] === 'Pending'));
$verified = count(array_filter($docs, fn($d) => $d['status'] === 'Verified'));
$pageTitle = 'Client overview'; require '../includes/header.php';
?>
<section class="page-head"><div class="eyebrow">CLIENT PORTAL / 01</div><h1>Your documents.<br>One clear view.</h1><p>Submit financial records and follow their review status. Only you and authorized Veritas staff can access your documents.</p><div class="actions" style="margin-top:22px"><a class="btn" href="upload.php">Upload a document ↗</a></div></section>
<section class="section"><div class="section-title"><h2>Document summary</h2><span class="section-no">01 / STATUS</span></div><div class="metrics"><div class="metric"><div class="metric-label">TOTAL UPLOADS</div><div class="metric-value"><?= count($docs) ?></div></div><div class="metric"><div class="metric-label">PENDING REVIEW</div><div class="metric-value"><?= $pending ?></div></div><div class="metric"><div class="metric-label">VERIFIED</div><div class="metric-value"><?= $verified ?></div></div></div></section>
<section class="section"><div class="section-title"><h2>Your document history</h2><span class="section-no">02 / RECORDS</span></div><?php if (!$docs): ?><div class="empty">No documents have been uploaded yet. Your submissions will appear here.</div><?php else: ?><table class="data-table"><thead><tr><th>DOCUMENT</th><th>DATE SUBMITTED</th><th>STATUS</th><th>FILE</th></tr></thead><tbody><?php foreach ($docs as $d): ?><tr><td><?= e($d['original_filename']) ?></td><td><?= e(format_date($d['upload_date'])) ?></td><td><span class="status <?= strtolower($d['status']) ?>"><?= e($d['status']) ?></span></td><td><a class="preview-link" href="../view_document.php?id=<?= (int)$d['id'] ?>">Open ↗</a></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></section>
<?php require '../includes/footer.php'; ?>
