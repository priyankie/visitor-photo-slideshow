<?php
require_once __DIR__ . '/../app/includes/functions.php';
$token = (string)($_GET['token'] ?? '');
$visitor = visitor_by_token($token);
if (!$visitor) { http_response_code(404); $pageTitle='Link not found'; require_once __DIR__.'/../app/includes/header.php'; echo '<section class="panel"><h2>Private link not found</h2><p class="sub">This link may be incorrect or no longer valid. Please contact the administrator.</p></section>'; require_once __DIR__.'/../app/includes/footer.php'; exit; }
$_SESSION['visitor_id'] = (int)$visitor['id'];
$_SESSION['visitor_token'] = $token;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'forget') {
        unset($_SESSION['visitor_id'], $_SESSION['visitor_token']);
        redirect('index.php');
    }
}
$stmt = db()->prepare('SELECT id, original_name, status, uploaded_at FROM photos WHERE visitor_id = ? AND status <> "deleted" ORDER BY id DESC');
$stmt->execute([$visitor['id']]);
$photos = $stmt->fetchAll();
$pageTitle = 'Your private gallery';
require_once __DIR__ . '/../app/includes/header.php';
?>
<section class="hero"><div class="eyebrow">Private visitor gallery</div><h1>Welcome back, <?= e($visitor['name']) ?>.</h1><p>Your earlier photos are here. Add more whenever you like.</p></section>
<section class="panel">
  <h2>Your photographs</h2><p class="sub">Only your private link opens this gallery. Pending and rejected photos are not shown on the public slideshow.</p>
  <div class="grid">
  <?php foreach ($photos as $photo): ?>
    <article class="photo-card"><img src="<?= e(photo_url((int)$photo['id'])) ?>" alt="Your uploaded photo"><p><?= e($photo['original_name']) ?></p><span class="status <?= e($photo['status']) ?>"><?= e($photo['status']) ?></span></article>
  <?php endforeach; ?>
  <?php if (!$photos): ?><p class="sub">No photos yet.</p><?php endif; ?>
  </div>
  <form action="return-upload.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label for="photos">Add more photographs</label><input id="photos" type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required>
    <p class="hint">Up to 10 photos, maximum 5 MB each. Your existing consent applies to this visitor gallery.</p>
    <div class="actions"><button class="btn" type="submit">Upload more photos</button></div>
  </form>
  <form method="post" class="actions"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="forget"><button class="btn secondary" type="submit">Close this session</button></form>
</section>
<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>
