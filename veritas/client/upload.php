<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('client');
$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Choose a file to upload.';
    } else {
        $file = $_FILES['document'];
        $max = 10 * 1024 * 1024;
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['application/pdf'=>'pdf', 'image/jpeg'=>'jpg'];
        if ($file['size'] > $max || !isset($allowed[$mime])) {
            $error = 'Only PDF and JPG/JPEG files up to 10 MB are accepted.';
        } else {
            $storage = __DIR__ . '/../uploads';
            if (!is_dir($storage)) mkdir($storage, 0750, true);
            $stored = bin2hex(random_bytes(24)) . '.' . $allowed[$mime];
            if (move_uploaded_file($file['tmp_name'], $storage . '/' . $stored)) {
                $stmt = $pdo->prepare("INSERT INTO documents (client_id, original_filename, stored_filename, mime_type, file_size, upload_date, status) VALUES (?,?,?,?,?,NOW(),'Pending')");
                $stmt->execute([(int)$_SESSION['user_id'], basename($file['name']), $stored, $mime, (int)$file['size']]);
                log_action($pdo, (int)$_SESSION['user_id'], 'Uploaded document ID ' . $pdo->lastInsertId());
                redirect('dashboard.php?uploaded=1');
            } else $error = 'The server could not save this file. Check the uploads folder permissions.';
        }
    }
}
$pageTitle='Upload document'; require '../includes/header.php';
?>
<section class="page-head"><div class="eyebrow">CLIENT PORTAL / 02</div><h1>Submit a record.</h1><p>Upload a clear scan or photo of a receipt, invoice, or financial document for review.</p></section>
<section class="section form-wrap"><div class="section-title"><h2>New submission</h2><span class="section-no">PDF / JPG / JPEG</span></div><?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label>SELECT DOCUMENT</label><input type="file" name="document" accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg" data-validate-file required></div><p class="file-note">Maximum file size: 10 MB. Allowed formats: PDF and JPG/JPEG. Files are checked again on the server before they are stored.</p><button class="btn" type="submit">Upload document ↗</button> <a class="btn secondary" href="dashboard.php">Cancel</a></form></section>
<?php require '../includes/footer.php'; ?>
