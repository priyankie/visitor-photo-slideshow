<?php
require_once __DIR__ . '/../app/includes/functions.php';
admin_required();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$id=filter_input(INPUT_POST,'photo_id',FILTER_VALIDATE_INT);$action=(string)($_POST['action']??'');
 if($id && in_array($action,['approve','reject','delete'],true)){
  $pdo=db();$stmt=$pdo->prepare('SELECT stored_name FROM photos WHERE id=?');$stmt->execute([$id]);$photo=$stmt->fetch();
  if($photo){
   if($action==='delete'){
    $up=$pdo->prepare("UPDATE photos SET status='deleted', moderated_at=NOW() WHERE id=?");$up->execute([$id]);
    $path=UPLOAD_DIR.'/'.$photo['stored_name'];if(is_file($path))@unlink($path);
    flash('success','Photo deleted.');
   }else{
    $status=$action==='approve'?'approved':'rejected';$up=$pdo->prepare('UPDATE photos SET status=?, moderated_at=NOW() WHERE id=?');$up->execute([$status,$id]);flash('success','Photo '.$status.'.');
   }
  }
 }
 redirect('admin.php');
}
$filter=(string)($_GET['status']??'all');$valid=['all','pending','approved','rejected'];
if(!in_array($filter,$valid,true))$filter='all';
$sql="SELECT p.id,p.original_name,p.status,p.uploaded_at,v.name AS visitor_name FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE p.status <> 'deleted'";
$params=[];if($filter!=='all'){$sql.=' AND p.status=?';$params[]=$filter;}$sql.=' ORDER BY p.uploaded_at DESC';
$stmt=db()->prepare($sql);$stmt->execute($params);$photos=$stmt->fetchAll();
$counts=db()->query("SELECT status,COUNT(*) total FROM photos GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$pageTitle='Admin dashboard';require_once __DIR__.'/../app/includes/header.php';
?>
<section class="hero"><div class="eyebrow">Moderation dashboard</div><h1>Photo management</h1><p>Signed in as <?= e($_SESSION['admin_username']??'Admin') ?> · Approve photos to publish them on the slideshow.</p></section>
<section class="panel" style="max-width:100%">
 <div class="actions" style="margin-top:0;margin-bottom:18px">
  <a class="btn <?= $filter==='all'?'':'secondary' ?>" href="?status=all">All</a>
  <?php foreach(['pending','approved','rejected'] as $s): ?><a class="btn <?= $filter===$s?'':'secondary' ?>" href="?status=<?= e($s) ?>"><?= ucfirst($s) ?> (<?= (int)($counts[$s]??0) ?>)</a><?php endforeach; ?>
  <a class="btn secondary" href="admin-logout.php">Log out</a>
 </div>
 <?php if(!$photos): ?><p class="sub">No photos in this filter.</p><?php else: ?>
 <div class="grid">
 <?php foreach($photos as $p): ?>
  <article class="photo-card">
   <img src="<?= e(photo_url((int)$p['id'])) ?>" alt="Visitor submitted photo">
   <p><strong><?= e($p['visitor_name']) ?></strong><br><?= e($p['original_name']) ?></p>
   <span class="status <?= e($p['status']) ?>"><?= e($p['status']) ?></span>
   <div class="actions">
    <?php if($p['status']!=='approved'): ?><form method="post" class="inline-form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="approve"><button class="btn small-btn" type="submit">Approve</button></form><?php endif; ?>
    <?php if($p['status']!=='rejected'): ?><form method="post" class="inline-form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="reject"><button class="btn secondary small-btn" type="submit">Reject</button></form><?php endif; ?>
    <form method="post" class="inline-form" onsubmit="return confirm('Permanently delete this photo?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn danger small-btn" type="submit">Delete</button></form>
   </div>
  </article>
 <?php endforeach; ?>
 </div><?php endif; ?>
</section>
<?php require_once __DIR__.'/../app/includes/footer.php'; ?>
