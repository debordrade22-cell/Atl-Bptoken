<?php
session_start();
if(!isset($_SESSION['visitor_id'])){
    $_SESSION['visitor_id'] = uniqid('visitor_');
}
$visitor_id = $_SESSION['visitor_id'];
$chatFile = __DIR__."/chats/{$visitor_id}.json";

$messages = [];
if(file_exists($chatFile)){
    $messages = json_decode(file_get_contents($chatFile), true);
}
header('Content-Type: application/json');
echo json_encode($messages);
?>
