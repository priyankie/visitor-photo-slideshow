<?php
require_once __DIR__ . '/../app/includes/functions.php';
if (!empty($_SESSION['admin_id'])) redirect('admin.php');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $username=trim((string)($_POST['username']??''));$password=(string)($_POST['password']??'');
    $stmt=db()->prepare('SELECT id,username,password_hash FROM admin_users WHERE username=?');$stmt->execute([$username]);$admin=$stmt->fetch();
    if($admin && password_verify($password,$admin['password_hash'])){
        session_regenerate_id(true);$_SESSION['admin_id']=(int)$admin['id'];$_SESSION['admin_username']=$admin['username'];redirect('admin.php');
    }
    flash('error','Incorrect username or password.');
}
$pageTitle='Administrator login';require_once __DIR__.'/../app/includes/header.php';
?>
<section class="hero"><div class="eyebrow">Control room</div><h1>Administrator sign in</h1><p>Review submissions before they appear on the public display.</p></section>
<section class="panel"><h2>Admin access</h2><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label for="username">Username</label><input id="username" name="username" type="text" required autocomplete="username"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"><div class="actions"><button class="btn" type="submit">Sign in</button></div></form></section>
<?php require_once __DIR__.'/../app/includes/footer.php'; ?>
