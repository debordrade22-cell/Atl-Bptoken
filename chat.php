<?php
session_start();
if(!isset($_SESSION['visitor_id'])){
    $_SESSION['visitor_id'] = uniqid('visitor_');
}
$visitor_id = $_SESSION['visitor_id'];
$chatFile = __DIR__."/chats/{$visitor_id}.json";

$data = json_decode(file_get_contents('php://input'), true);
if(!$data || !isset($data['text'], $data['from'])) exit;

if(!file_exists(__DIR__.'/chats')) mkdir(__DIR__.'/chats', 0777, true);

$messages = [];
if(file_exists($chatFile)){
    $messages = json_decode(file_get_contents($chatFile), true);
}
$messages[] = ['from'=>$data['from'], 'text'=>$data['text'], 'time'=>time()];

file_put_contents($chatFile, json_encode($messages));
?>
