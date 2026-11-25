<?php
require_once __DIR__ . '/../app/includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit; }
$stmt = db()->prepare('SELECT p.stored_name,p.mime_type,p.visitor_id,p.status FROM photos p WHERE p.id=?');
$stmt->execute([$id]); $photo=$stmt->fetch();
if (!$photo || $photo['status']==='deleted') { http_response_code(404); exit; }
$allowed = !empty($_SESSION['admin_id']) || (!empty($_SESSION['visitor_id']) && (int)$_SESSION['visitor_id']===(int)$photo['visitor_id']) || $photo['status']==='approved';
if (!$allowed) { http_response_code(403); exit; }
$path=UPLOAD_DIR.'/'.$photo['stored_name'];
if (!is_file($path)) { http_response_code(404); exit; }
header('Content-Type: '.$photo['mime_type']);
header('Content-Length: '.(string)filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=300');
readfile($path);
