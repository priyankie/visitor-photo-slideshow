<?php
require_once __DIR__ . '/../app/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();

$name = trim((string)($_POST['visitor_name'] ?? ''));
if ($name === '' || mb_strlen($name) > 120) {
    flash('error', 'Please enter a name (maximum 120 characters).');
    redirect('index.php');
}
if (($_POST['consent'] ?? '') !== '1') {
    flash('error', 'Consent is required before uploading photos.');
    redirect('index.php');
}
if (!isset($_FILES['photos']) || !is_array($_FILES['photos']['name'])) {
    flash('error', 'Please choose at least one photo.');
    redirect('index.php');
}
$count = count($_FILES['photos']['name']);
if ($count < 1 || $count > MAX_FILES_PER_UPLOAD) {
    flash('error', 'Choose between 1 and ' . MAX_FILES_PER_UPLOAD . ' photos.');
    redirect('index.php');
}

$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$prepared = [];
$errors = [];
for ($i = 0; $i < $count; $i++) {
    $err = $_FILES['photos']['error'][$i] ?? UPLOAD_ERR_NO_FILE;
    if ($err !== UPLOAD_ERR_OK) { $errors[] = 'One file did not upload correctly.'; continue; }
    $tmp = $_FILES['photos']['tmp_name'][$i];
    $size = (int)$_FILES['photos']['size'][$i];
    if (!is_uploaded_file($tmp) || $size < 1 || $size > MAX_FILE_BYTES) { $errors[] = 'Each photo must be a valid upload no larger than 5 MB.'; continue; }
    $mime = $finfo->file($tmp);
    if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) { $errors[] = 'Only genuine JPG, PNG or WEBP image files are accepted.'; continue; }
    $original = basename((string)$_FILES['photos']['name'][$i]);
    $prepared[] = ['tmp' => $tmp, 'size' => $size, 'mime' => $mime, 'ext' => $allowed[$mime], 'original' => mb_substr($original, 0, 255)];
}
if ($errors || count($prepared) !== $count) {
    flash('error', implode(' ', array_unique($errors)) ?: 'Please check your selected photos.');
    redirect('index.php');
}

$createdFiles = [];
try {
    ensure_upload_dir();
    $pdo = db();
    $pdo->beginTransaction();

    // Each registration gets a new visitor record and a high-entropy private link.
    $token = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare('INSERT INTO visitors (name, private_token_hash) VALUES (?, ?)');
    $stmt->execute([$name, hash('sha256', $token)]);
    $visitorId = (int)$pdo->lastInsertId();

    $ipHash = isset($_SERVER['REMOTE_ADDR']) ? hash('sha256', $_SERVER['REMOTE_ADDR']) : null;
    $consent = $pdo->prepare('INSERT INTO consent_records (visitor_id, consent_text_version, ip_hash) VALUES (?, ?, ?)');
    $consent->execute([$visitorId, CONSENT_VERSION, $ipHash]);

    $photoStmt = $pdo->prepare('INSERT INTO photos (visitor_id, stored_name, original_name, mime_type, file_size) VALUES (?, ?, ?, ?, ?)');
    foreach ($prepared as $photo) {
        $stored = bin2hex(random_bytes(24)) . '.' . $photo['ext'];
        $destination = UPLOAD_DIR . '/' . $stored;
        if (!move_uploaded_file($photo['tmp'], $destination)) throw new RuntimeException('Could not save an uploaded image.');
        $createdFiles[] = $destination;
        $photoStmt->execute([$visitorId, $stored, $photo['original'], $photo['mime'], $photo['size']]);
    }
    $pdo->commit();
    $_SESSION['new_private_link'] = BASE_URL . '/return.php?token=' . $token;
    $_SESSION['new_upload_count'] = count($prepared);
    redirect('upload-success.php');
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    foreach ($createdFiles as $file) if (is_file($file)) @unlink($file);
    error_log('Visitor upload failed: ' . $e->getMessage());
    flash('error', 'Upload could not be completed. Please try again or contact the administrator.');
    redirect('index.php');
}
