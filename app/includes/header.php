<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
$notice = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= e(BASE_URL) ?>/index.php"><span class="brand-mark">✦</span> Visitor Moments</a>
  <nav>
    <a href="<?= e(BASE_URL) ?>/index.php">Upload photos</a>
    <a href="<?= e(BASE_URL) ?>/slideshow.php">Slideshow</a>
    <a href="<?= e(BASE_URL) ?>/admin-login.php">Admin</a>
  </nav>
</header>
<main class="container">
<?php if ($notice): ?>
  <div class="alert <?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
<?php endif; ?>
