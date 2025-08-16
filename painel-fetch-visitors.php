<?php
$chatDir = __DIR__.'/chats';
if(!file_exists($chatDir)) mkdir($chatDir,0777,true);

$files = glob($chatDir.'/*.json');
$visitors = [];
foreach($files as $f){
    $visitors[] = ['id'=>basename($f,'.json')];
}
echo json_encode($visitors);
?>
