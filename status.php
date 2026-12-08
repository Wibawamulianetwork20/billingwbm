<?php
require __DIR__.'/lib.php';
header('Content-Type: application/json; charset=utf-8');
$token=(string)($_GET['t']??'');
if(!preg_match('/^[a-f0-9]{64}$/',$token)){http_response_code(404);echo json_encode(['error'=>'not_found']);exit;}
$s=db()->prepare("SELECT status FROM payment_invoices WHERE public_token=?");
$s->execute([$token]);$r=$s->fetch();
if(!$r){http_response_code(404);echo json_encode(['error'=>'not_found']);exit;}
echo json_encode(['status'=>$r['status']]);
