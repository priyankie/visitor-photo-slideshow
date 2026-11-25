<?php
require_once __DIR__ . '/../app/includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
$stmt=db()->query("SELECT id FROM photos WHERE status='approved' ORDER BY id ASC");
$rows=$stmt->fetchAll();
$out=[];
foreach($rows as $row){$id=(int)$row['id'];$out[]=['id'=>$id,'url'=>photo_url($id)];}
echo json_encode(['photos'=>$out],JSON_UNESCAPED_SLASHES);
