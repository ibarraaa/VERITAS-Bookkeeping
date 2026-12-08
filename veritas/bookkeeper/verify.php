<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('bookkeeper','admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) redirect('dashboard.php');
$stmt = $pdo->prepare("UPDATE documents SET status='Verified', verified_by=?, verified_at=NOW() WHERE id=? AND status='Pending'");
$stmt->execute([(int)$_SESSION['user_id'], $id]);
if ($stmt->rowCount()) log_action($pdo, (int)$_SESSION['user_id'], 'Verified document ID ' . $id);
redirect('dashboard.php');
