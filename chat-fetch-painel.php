<?php
$visitor = $_GET['visitor'] ?? '';
if(!$visitor) exit;
$chatFile = __DIR__."/chats/{$visitor}.json";
$messages = [];
if(file_exists($chatFile)){
    $messages = json_decode(file_get_contents($chatFile), true);
}
header('Content-Type: application/json');
echo json_encode($messages);
?>
