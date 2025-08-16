<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel Ivi - Estilizado</title>
<style>
body{margin:0;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#e6e6e6;}
header{background:#001547;color:#fff;padding:15px;text-align:center;font-size:20px;font-weight:bold;position:sticky;top:0;z-index:100;}
.container{display:flex;height:calc(100vh - 60px);}
.visitors{width:250px;background:#fff;border-right:2px solid #001547;overflow-y:auto;transition:all 0.3s;}
.visitors h3{padding:15px;margin:0;background:#001547;color:#fff;text-align:center;font-size:18px;}
.visitor-item{padding:12px 15px;border-bottom:1px solid #ccc;cursor:pointer;position:relative;transition:0.2s;}
.visitor-item.active{background:#0353A4;color:#fff;}
.visitor-item.new-msg::after{content:"•";position:absolute;right:10px;top:12px;color:red;font-size:20px;}
.chat-area{flex:1;display:flex;flex-direction:column;background:#fff;position:relative;}
.chat-header{padding:15px;background:#001547;color:#fff;font-weight:bold;font-size:18px;position:sticky;top:0;z-index:50;}
.chat-messages{flex:1;padding:15px;overflow-y:auto;scroll-behavior:smooth;background:#f5f5f5;}
.chat-messages .user{background:#D1E8FF;color:#001547;padding:10px 15px;margin:6px 0;border-radius:15px;align-self:flex-start;max-width:75%;word-wrap:break-word;}
.chat-messages .painel{background:#001547;color:#fff;padding:10px 15px;margin:6px 0;border-radius:15px;align-self:flex-end;max-width:75%;word-wrap:break-word;}
.chat-input{display:flex;padding:10px;border-top:1px solid #ccc;background:#fff;}
.chat-input input{flex:1;padding:10px;border:1px solid #ccc;border-radius:25px;outline:none;}
.chat-input button{padding:10px 20px;margin-left:10px;border:none;background:#001547;color:#fff;border-radius:25px;cursor:pointer;transition:0.3s;}
.chat-input button:hover{background:#0353A4;}
</style>
</head>
<body>
<header>Painel Ivi - Estilizado</header>
<div class="container">
    <div class="visitors">
        <h3>Visitantes</h3>
        <div id="visitorList"></div>
    </div>
    <div class="chat-area">
        <div class="chat-header" id="chatHeader">Selecione um visitante</div>
        <div class="chat-messages" id="chatMessages"></div>
        <div class="chat-input">
            <input type="text" id="chatInput" placeholder="Digite sua mensagem..." disabled>
            <button id="chatSend" disabled>Enviar</button>
        </div>
    </div>
</div>

<script>
let selectedVisitor = null;
let lastMessagesCount = 0;

const visitorListEl = document.getElementById('visitorList');
const chatHeader = document.getElementById('chatHeader');
const chatMessages = document.getElementById('chatMessages');
const chatInput = document.getElementById('chatInput');
const chatSend = document.getElementById('chatSend');

// Buscar visitantes online
function carregarVisitantes(){
    fetch('painel-fetch-visitors.php')
    .then(res=>res.json())
    .then(data=>{
        visitorListEl.innerHTML='';
        data.forEach(visitor=>{
            const div = document.createElement('div');
            div.className='visitor-item'+(selectedVisitor===visitor.id?' active':'');
            div.textContent=visitor.id;
            if(visitor.new) div.classList.add('new-msg');
            div.onclick = ()=>{
                selectedVisitor = visitor.id;
                chatHeader.textContent = 'Chat com: '+visitor.id;
                chatInput.disabled=false;
                chatSend.disabled=false;
                document.querySelectorAll('.visitor-item').forEach(i=>i.classList.remove('active'));
                div.classList.add('active');
                div.classList.remove('new-msg');
                carregarMensagens();
            };
            visitorListEl.appendChild(div);
        });
    });
}

// Enviar mensagem
chatSend.addEventListener('click', ()=>{
    const msg = chatInput.value.trim();
    if(msg!=='' && selectedVisitor){
        fetch('chat.php',{
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({text:msg, from:'painel', visitor:selectedVisitor})
        }).then(()=>{ chatInput.value=''; });
    }
});

// Atualizar mensagens
function carregarMensagens(){
    if(!selectedVisitor) return;
    fetch('chat-fetch.php?visitor='+selectedVisitor)
    .then(res=>res.json())
    .then(data=>{
        if(data.length !== lastMessagesCount){
            chatMessages.innerHTML='';
            data.forEach(m=>{
                const p = document.createElement('p');
                p.className = m.from==='user' ? 'user' : 'painel';
                p.textContent = m.text;
                chatMessages.appendChild(p);
            });
            chatMessages.scrollTop = chatMessages.scrollHeight;
            lastMessagesCount = data.length;
        }
    });
}

// Atualizações periódicas a cada 1s
setInterval(()=>{
    carregarVisitantes();
    carregarMensagens();
},1000);
</script>
</body>
</html>
