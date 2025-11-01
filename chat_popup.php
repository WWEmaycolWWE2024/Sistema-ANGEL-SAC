<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AngelBot 2.0</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
  background: radial-gradient(circle at 20% 20%, #0b1232, #05071a);
  font-family:'Poppins',sans-serif;
  color:#fff;
  height:100vh;
  display:flex;
  flex-direction:column;
  overflow:hidden;
}

/* HEADER con logo, brillo animado y botón cerrar */
header{
  display:flex;
  align-items:center;
  justify-content:space-between;
  background:linear-gradient(90deg,#ff2bd6,#00e1ff);
  color:#fff;
  font-weight:600;
  padding:12px 16px;
  font-size:1rem;
  position:relative;
  overflow:hidden;
  border-bottom:1px solid #00e1ff50;
  box-shadow:0 0 12px #00e1ff60;
}
header::before{
  content:"";
  position:absolute;
  top:0; left:-50%;
  width:50%; height:100%;
  background:linear-gradient(120deg,transparent,rgba(255,255,255,0.4),transparent);
  transform:skewX(-20deg);
  animation:shine 5s infinite linear;
}
@keyframes shine{
  0%{left:-50%;}
  50%{left:100%;}
  100%{left:100%;}
}
.chat-header-left{
  display:flex;
  align-items:center;
  gap:10px;
}
.chat-header-left img{
  width:38px; height:38px;
  border-radius:8px;
  object-fit:contain;
  filter:drop-shadow(0 0 4px #fff8);
}
.chat-header-left span{
  font-size:1rem;
  font-weight:600;
  text-shadow:0 0 8px #fff6;
}
.chat-header-left span b{
  color:#fff;
  text-shadow:0 0 15px #00e1ff;
}

/* BOTÓN ✕ */
#closeChat{
  background:rgba(255,255,255,0.15);
  border:none;
  border-radius:50%;
  width:32px; height:32px;
  color:#fff;
  font-size:1.1rem;
  font-weight:bold;
  cursor:pointer;
  transition:all .25s ease;
  position:relative;
  box-shadow:0 0 8px #00e1ff70;
}
#closeChat:hover{
  background:linear-gradient(90deg,#ff2bd6,#00e1ff);
  transform:rotate(90deg) scale(1.1);
  box-shadow:0 0 15px #00e1ff;
}



/* MAIN CHAT AREA */
#chat-area{
  flex:1;
  padding:12px;
  display:flex;
  flex-direction:column;
  overflow-y:auto;
  scroll-behavior:smooth;
}

.message{
  max-width:80%;
  padding:10px 14px;
  border-radius:18px;
  margin:8px 0;
  line-height:1.4;
  animation:fadeIn .3s ease;
}
.message.bot{
  background:linear-gradient(120deg,#101737,#111c47);
  border:1px solid #00e1ff40;
  align-self:flex-start;
  box-shadow:0 0 12px #00e1ff30;
}
.message.user{
  background:linear-gradient(120deg,#ff2bd6,#00e1ff);
  color:#fff;
  align-self:flex-end;
  box-shadow:0 0 12px #00e1ff40;
}
@keyframes fadeIn{
  from{opacity:0;transform:translateY(10px);}
  to{opacity:1;transform:translateY(0);}
}

/* TYPING */
#typing{
  font-size:.8rem;
  color:#ccc;
  padding:5px 12px;
  display:none;
}

/* FOOTER INPUT */
footer{
  display:flex;
  align-items:center;
  padding:8px;
  background:#0b1232;
  border-top:1px solid #11163a;
}
input{
  flex:1;
  padding:10px;
  border:none;
  outline:none;
  border-radius:8px;
  font-family:'Poppins',sans-serif;
  background:#11163a;
  color:#fff;
}
button{
  margin-left:8px;
  background:linear-gradient(90deg,#ff2bd6,#00e1ff);
  color:#fff;
  border:none;
  border-radius:8px;
  padding:10px 16px;
  font-weight:600;
  cursor:pointer;
  transition:transform .2s;
}
button:hover{transform:scale(1.05);}

/* SCROLLBAR */
#chat-area::-webkit-scrollbar{width:6px;}
#chat-area::-webkit-scrollbar-thumb{background:#00e1ff40;border-radius:4px;}

.bot-options-carousel {
  display: flex;
  gap: 10px;
  overflow-x: auto;
  padding: 8px 4px;
  scroll-behavior: smooth;
  margin-top: 8px;
}
.bot-options-carousel::-webkit-scrollbar {
  height: 6px;
}
.bot-options-carousel::-webkit-scrollbar-thumb {
  background: #00e1ff40;
  border-radius: 4px;
}
.opt-btn {
  flex: 0 0 auto;
  background: linear-gradient(90deg,#ff2bd6,#00e1ff);
  border: none;
  border-radius: 10px;
  color: #fff;
  padding: 10px 14px;
  cursor: pointer;
  font-family: 'Poppins', sans-serif;
  transition: all .2s;
  font-size: .9rem;
  box-shadow: 0 0 8px #00e1ff40;
}
.opt-btn:hover {
  transform: scale(1.08);
  box-shadow: 0 0 15px #00e1ff90;
}

/* FORMULARIO DE CÁLCULO VISUAL */
.calc-form {
  display: flex;
  gap: 6px;
  margin-top: 8px;
}
.calc-form input {
  flex: 1;
  padding: 8px;
  border: none;
  border-radius: 6px;
  background: #11163a;
  color: #fff;
  font-family: 'Poppins', sans-serif;
  text-align: center;
}
.calc-btn {
  background: linear-gradient(90deg,#ff2bd6,#00e1ff);
  border: none;
  border-radius: 8px;
  color: #fff;
  padding: 8px 10px;
  font-weight: 600;
  cursor: pointer;
  transition: transform .2s;
}
.calc-btn:hover {
  transform: scale(1.05);
}



</style>

<script src="assets/js/app.botbrain.js"></script>
<script src="assets/js/app.chatbot.js"></script>
</head>
<body>
<header>
  <div class="chat-header-left">
    <img src="assets/img/logo.png" alt="Logo El Ángel S.A.C.">
    <span>🤖 <b>AngelBot</b> — El Ángel S.A.C.</span>
  </div>
  <button id="closeChat" title="Cerrar chat">✕</button>
</header>


<main id="chat-area">
  <div class="message bot">
    ¡Hola! 👋 Soy <b>AngelBot</b>, tu asistente virtual de <b>El Ángel S.A.C.</b><br>
    ¿En qué puedo ayudarte hoy?
  </div>
</main>
<div id="typing">AngelBot está escribiendo...</div>
<footer>
  <input id="userInput" placeholder="Escribe tu mensaje...">
  <button id="sendBtn">Enviar</button>
</footer>

<script>
const chat = document.getElementById("chat-area");
const typing = document.getElementById("typing");
const input = document.getElementById("userInput");
const send = document.getElementById("sendBtn");

// Sonidos
const sSend = new Audio("https://cdn.pixabay.com/download/audio/2022/03/15/audio_8ab9a9966b.mp3?filename=pop-click-94319.mp3");
const sReply = new Audio("https://cdn.pixabay.com/download/audio/2022/03/15/audio_f5dbdc4187.mp3?filename=pop-94318.mp3");

function addMessage(text, cls){
  const msg=document.createElement("div");
  msg.className="message "+cls;
  msg.innerHTML=text;
  chat.appendChild(msg);
  chat.scrollTop=chat.scrollHeight;
}

async function sendMsg(){
  const text=input.value.trim();
  if(!text)return;
  addMessage(text,"user");
  sSend.play();
  input.value="";
  typing.style.display="block";

  try{
    let reply="🤖 No estoy seguro de haber entendido.";
    if(window.App && App.botbrain){
      reply = await App.botbrain.respond(text);
    }
    setTimeout(()=>{
      typing.style.display="none";
      addMessage(reply,"bot");
      sReply.play();
    },600);
  }catch(e){
    typing.style.display="none";
    addMessage("⚠️ Error al procesar la respuesta.","bot");
    console.error(e);
  }
}

send.onclick=sendMsg;
input.addEventListener("keypress",e=>{
  if(e.key==="Enter")sendMsg();
});

send.onclick=sendMsg;
input.addEventListener("keypress",e=>{
  if(e.key==="Enter")sendMsg();
});

// --- Botón Cerrar Chat (universal con #angel-frame) ---
const closeBtn = document.getElementById("closeChat");
if (closeBtn) {
  closeBtn.addEventListener("click", () => {
    if (window.parent) {
      // Envía mensaje al padre para cerrar el iframe
      window.parent.postMessage({ action: "close-angelbot" }, "*");
    }
  });
}



</script>
</body>
</html>
