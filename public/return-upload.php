<?php
require_once __DIR__ . '/../app/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();
$visitorId = (int)($_SESSION['visitor_id'] ?? 0);
$token = (string)($_SESSION['visitor_token'] ?? '');
$visitor = $visitorId ? visitor_by_token($token) : null;
if (!$visitor || (int)$visitor['id'] !== $visitorId) { flash('error', 'Please reopen your private visitor link.'); redirect('index.php'); }
if (!isset($_FILES['photos']) || !is_array($_FILES['photos']['name'])) { flash('error','Choose at least one photo.'); redirect('return.php?token='.rawurlencode($token)); }
$count = count($_FILES['photos']['name']);
if ($count < 1 || $count > MAX_FILES_PER_UPLOAD) { flash('error','Choose between 1 and 10 photos.'); redirect('return.php?token='.rawurlencode($token)); }
$allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
$finfo = new finfo(FILEINFO_MIME_TYPE); $valid=[]; $errors=[];
for($i=0;$i<$count;$i++){
  if(($_FILES['photos']['error'][$i]??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK){$errors[]='A file did not upload correctly.';continue;}
  $tmp=$_FILES['photos']['tmp_name'][$i];$size=(int)$_FILES['photos']['size'][$i];$mime=$finfo->file($tmp);
  if(!is_uploaded_file($tmp)||$size<1||$size>MAX_FILE_BYTES||!isset($allowed[$mime])||@getimagesize($tmp)===false){$errors[]='A file was invalid or larger than 5 MB. Only genuine JPG, PNG and WEBP files are allowed.';continue;}
  $valid[]=['tmp'=>$tmp,'size'=>$size,'mime'=>$mime,'ext'=>$allowed[$mime],'original'=>mb_substr(basename((string)$_FILES['photos']['name'][$i]),0,255)];
}
if($errors||count($valid)!==$count){flash('error',implode(' ',array_unique($errors)));redirect('return.php?token='.rawurlencode($token));}
$created=[];
try{
 ensure_upload_dir();$pdo=db();$pdo->beginTransaction();$stmt=$pdo->prepare('INSERT INTO photos(visitor_id,stored_name,original_name,mime_type,file_size) VALUES(?,?,?,?,?)');
 foreach($valid as $p){$stored=bin2hex(random_bytes(24)).'.'.$p['ext'];$dest=UPLOAD_DIR.'/'.$stored;if(!move_uploaded_file($p['tmp'],$dest))throw new RuntimeException('File save failed');$created[]=$dest;$stmt->execute([$visitorId,$stored,$p['original'],$p['mime'],$p['size']]);}
 $pdo->commit();flash('success',count($valid).' new photo(s) uploaded and sent for review.');
}catch(Throwable $e){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();foreach($created as $f)if(is_file($f))@unlink($f);error_log('Returning visitor upload failed: '.$e->getMessage());flash('error','Upload failed. Please try again.');}
redirect('return.php?token='.rawurlencode($token));
