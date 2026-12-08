<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){http_response_code(404);exit('Document not found.');}
$stmt=$pdo->prepare('SELECT id,client_id,original_filename,stored_filename,mime_type FROM documents WHERE id=?');
$stmt->execute([$id]); $doc=$stmt->fetch();
if(!$doc){http_response_code(404);exit('Document not found.');}
$role=$_SESSION['role'];
if($role==='client' && (int)$doc['client_id'] !== (int)$_SESSION['user_id']){http_response_code(403);exit('Access denied.');}
if(!in_array($role,['client','bookkeeper','admin'],true)){http_response_code(403);exit('Access denied.');}
if(!in_array($doc['mime_type'],['application/pdf','image/jpeg'],true)){http_response_code(415);exit('Unsupported file type.');}
$path=__DIR__.'/uploads/'.$doc['stored_filename'];
if(!is_file($path)){http_response_code(404);exit('Stored file is missing.');}
log_action($pdo,(int)$_SESSION['user_id'],'Viewed document ID '.$id);
header('Content-Type: '.$doc['mime_type']);
header('Content-Length: '.filesize($path));
header('Content-Disposition: inline; filename="document-'.$id.'.'.($doc['mime_type']==='application/pdf'?'pdf':'jpg').'"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
