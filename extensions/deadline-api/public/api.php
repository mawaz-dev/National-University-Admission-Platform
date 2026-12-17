<?php
declare(strict_types=1);
require __DIR__.'/../deadlines.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'none'");
if (($_SERVER['REQUEST_METHOD']??'GET')!=='GET') {
    http_response_code(405);header('Allow: GET');echo json_encode(['error'=>'GET only']);exit;
}
try {
    $result=findDeadlines(demoDeadlines(),stringParameter($_GET,'as_of','2027-01-01'),stringParameter($_GET,'q',''),stringParameter($_GET,'status','all'));
    echo json_encode($result,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);
} catch(InvalidArgumentException $e) {
    http_response_code(400);echo json_encode(['error'=>$e->getMessage()]);
}
