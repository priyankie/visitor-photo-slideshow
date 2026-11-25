<?php
require_once __DIR__ . '/../app/includes/functions.php';
$pageTitle = 'Share your photos';
require_once __DIR__ . '/../app/includes/header.php';
?>
<section class="hero">
  <div class="eyebrow">A little moment, a lasting memory</div>
  <h1>Share your moment.</h1>
  <p>Add your photos to the visitor gallery. After review and approval, your pictures can appear on the shared display.</p>
</section>
<section class="panel">
  <h2>Visitor photo upload</h2>
  <p class="sub">Enter your name and choose up to 10 images. JPG, PNG and WEBP are supported (maximum 5 MB each).</p>
  <form action="register-upload.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label for="visitor_name">Your name</label>
    <input id="visitor_name" name="visitor_name" type="text" maxlength="120" required autocomplete="name" placeholder="e.g. Priya Sharma">
    <label class="consent"><input type="checkbox" name="consent" value="1" required><span>I give permission for the photos I upload to be reviewed and, if approved, displayed on the shared public slideshow. I understand I can request deletion from the administrator.</span></label>
    <label for="photos">Choose photographs</label>
    <input id="photos" name="photos[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required>
    <p class="hint">Maximum 10 photos per upload · 5 MB per photo.</p>
    <div class="actions"><button class="btn" type="submit">Upload my photos <span>→</span></button></div>
  </form>
  <p class="hint">Already visited? Use your private return link to view your previous photos and add more.</p>
</section>
<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>
