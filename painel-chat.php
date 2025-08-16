<?php
// Mostra lista de visitantes
if(!file_exists(__DIR__.'/chats')) mkdir(__DIR__.'/chats', 0777, true);

$chats = array_filter(scandir(__DIR__.'/chats'), function($f){
    return !in_array($f,['.','..']);
});

$selected = $_GET['visitor'] ?? ($chats[0] ?? null);
$messages = [];

if($selected && file_exists(__DIR__."/chats/$selected")){
    $messages = json_decode(file_get_contents(__DIR__."/chats/$selected"), true);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Chat</title>
<style>
body{font-family:sans-serif;margin:20px;}
.visitors{float:left;width:200px;border-right:1px solid #ccc;padding-right:10px;}
.visitors a{display:block;padding:5px;text-decoration:none;color:#001547;}
.visitors a.active{font-weight:bold;}
.chat{margin-left:220px;}
.chat-messages{border:1px solid #001547;padding:10px;height:400px;overflow-y:auto;}
.chat-messages .user{background:#D1E8FF;color:#001547;padding:8px;margin:5px 0;border-radius:10px;align-self:flex-start;}
.chat-messages .painel{background:#001547;color:#fff;padding:8px;margin:5px 0;border-radius:10px;align-self:flex-end;}
</style>
</head>
<body>

<div class="visitors">
<h3>Visitantes</h3>
<?php foreach($chats as $chat): ?>
    <a href="?visitor=<?= $chat ?>" <?= $chat==$selected?'class="active"':'' ?>><?= $chat ?></a>
<?php endforeach; ?>
</div>

<div class="chat">
<h3>Chat: <?= $selected ?></h3>
<div class="chat-messages" id="chatMessages">
<?php foreach($messages as $m): ?>
<p class="<?= $m['from']=='user'?'user':'painel' ?>"><?= htmlspecialchars($m['text']) ?></p>
<?php endforeach; ?>
</div>
<input type="text" id="chatInput" placeholder="Digite sua mensagem...">
<button id="sendBtn">Enviar</button>
</div>

<script>
const visitor = "<?= $selected ?>";
const chatMessages = document.getElementById('chatMessages');
const chatInput = document.getElementById('chatInput');

function loadMessages(){
    fetch('chat-fetch-painel.php?visitor='+visitor)
    .then(res => res.json())
    .then(data => {
        chatMessages.innerHTML='';
        data.forEach(m=>{
            const p = document.createElement('p');
            p.className = m.from==='user'?'user':'painel';
            p.textContent = m.text;
            chatMessages.appendChild(p);
        });
        chatMessages.scrollTop = chatMessages.scrollHeight;
    });
}

document.getElementById('sendBtn').addEventListener('click', ()=>{
    const text = chatInput.value.trim();
    if(text==='') return;
    fetch('chat.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({text:text, from:'painel'})
    }).then(()=> {
        chatInput.value='';
        loadMessages();
    });
});

setInterval(loadMessages,1000);
</script>
</body>
</html>
