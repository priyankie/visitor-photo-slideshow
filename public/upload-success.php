<?php
require_once __DIR__ . '/../app/includes/functions.php';
$link = $_SESSION['new_private_link'] ?? null;
$count = (int)($_SESSION['new_upload_count'] ?? 0);
unset($_SESSION['new_private_link'], $_SESSION['new_upload_count']);
if (!$link) redirect('index.php');
$pageTitle = 'Upload complete';
require_once __DIR__ . '/../app/includes/header.php';
?>
<section class="panel success-panel">
  <div class="eyebrow">Upload received</div>
  <h1>Thank you for sharing!</h1>
  <p class="sub"><?= $count ?> photo(s) uploaded successfully. They are pending administrator review and will appear in the slideshow only after approval.</p>
  <h2>Your private return link</h2>
  <p class="sub">Save this link somewhere safe. It lets you see your photos and add more later. Anyone with this link can access this visitor gallery, so do not share it publicly.</p>
  <div class="private-link" id="privateLink"><?= e($link) ?></div>
  <div class="actions" style="justify-content:center">
    <button class="btn" type="button" onclick="navigator.clipboard.writeText(document.getElementById('privateLink').textContent).then(()=>alert('Link copied!')).catch(()=>alert('Please copy the link manually.'))">Copy private link</button>
    <a class="btn secondary" href="<?= e($link) ?>">Open my gallery</a>
  </div>
</section>
<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>
