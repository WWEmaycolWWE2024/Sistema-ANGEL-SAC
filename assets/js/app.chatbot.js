// ===================================================
// 💬 AngelBot 3.0 — Interfaz interactiva con botones
// ===================================================
window.App = window.App || {};

App.chatbot = {
  init() {
    console.log("💬 AngelBot UI interactiva iniciada");

    const chat = document.getElementById("chat-area");
    const input = document.getElementById("userInput");
    const send = document.getElementById("sendBtn");
    const typing = document.getElementById("typing");

    const sSend = new Audio("https://cdn.pixabay.com/download/audio/2022/03/15/audio_8ab9a9966b.mp3?filename=pop-click-94319.mp3");
    const sReply = new Audio("https://cdn.pixabay.com/download/audio/2022/03/15/audio_f5dbdc4187.mp3?filename=pop-94318.mp3");

    // --- Función para agregar mensaje ---
    function addMessage(text, cls = "bot") {
      const msg = document.createElement("div");
      msg.className = "message " + cls;
      msg.innerHTML = text;
      chat.appendChild(msg);
      chat.scrollTop = chat.scrollHeight;
    }

    function showProductButtons() {
  const buttons = `
    <div class="bot-options-carousel" id="carousel-products">
      <button class="opt-btn" data-product="banner">🖼️ Banners</button>
      <button class="opt-btn" data-product="vinil">🎨 Vinil</button>
      <button class="opt-btn" data-product="roll screen">📜 Roll Screen</button>
      <button class="opt-btn" data-product="letras 3d">🔠 Letras 3D</button>
    </div>`;
  addMessage(`Elige el producto que deseas cotizar:<br>${buttons}`, "bot");

  // Activar clics
  document.querySelectorAll(".opt-btn").forEach(btn => {
    btn.onclick = () => startQuote(btn.dataset.product);
  });

  // Deslizar suavemente (efecto "inercia")
  const carousel = document.getElementById("carousel-products");
  let isDown = false;
  let startX, scrollLeft;

  carousel.addEventListener('mousedown', e => {
    isDown = true;
    startX = e.pageX - carousel.offsetLeft;
    scrollLeft = carousel.scrollLeft;
  });
  carousel.addEventListener('mouseleave', () => isDown = false);
  carousel.addEventListener('mouseup', () => isDown = false);
  carousel.addEventListener('mousemove', e => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - carousel.offsetLeft;
    const walk = (x - startX) * 1.5; // velocidad del desplazamiento
    carousel.scrollLeft = scrollLeft - walk;
  });

  // soporte táctil (para móviles)
  carousel.addEventListener("touchstart", e => {
    startX = e.touches[0].pageX;
    scrollLeft = carousel.scrollLeft;
  });
  carousel.addEventListener("touchmove", e => {
    const x = e.touches[0].pageX;
    const walk = (x - startX) * 1.2;
    carousel.scrollLeft = scrollLeft - walk;
  });
}


    // --- Mostrar formulario de medidas ---
    function startQuote(producto) {
      addMessage(`🧮 Cotización de <b>${producto}</b>:<br>
      <div class='measure-form'>
        <input type='number' id='wInput' placeholder='Ancho (m)' step='0.01'>
        <input type='number' id='hInput' placeholder='Alto (m)' step='0.01'>
        <button id='calcBtn'>Calcular precio</button>
      </div>`, "bot");

      document.getElementById("calcBtn").onclick = async () => {
        const w = parseFloat(document.getElementById("wInput").value);
        const h = parseFloat(document.getElementById("hInput").value);
        if (!w || !h) {
          addMessage("⚠️ Por favor ingresa ambas medidas.", "bot");
          return;
        }

        try {
          typing.style.display = "block";
          const res = await fetch(`api/get_price.php?q=${encodeURIComponent(producto)}`);
          const data = await res.json();
          typing.style.display = "none";

          if (!data.error) {
            const area = w * h;
            const total = area * data.price;
            addMessage(`📏 Medidas: ${w} × ${h} = ${area.toFixed(2)} m²<br>
            💰 Precio base: S/ ${data.price.toFixed(2)} / ${data.unit}<br>
            💵 Total estimado: <b>S/ ${total.toFixed(2)}</b>`, "bot");
            sReply.play();
          } else {
            addMessage("⚠️ Producto no encontrado.", "bot");
          }
        } catch (err) {
          typing.style.display = "none";
          console.error(err);
          addMessage("❌ Error al obtener precio.", "bot");
        }
      };
    }

    // --- Enviar mensaje normal ---
    async function sendMsg() {
      const text = input.value.trim();
      if (!text) return;
      addMessage(text, "user");
      sSend.play();
      input.value = "";

      // 🔹 Modo rápido de acceso (palabras clave ampliadas)
if (
  text.includes("cotizacion") ||
  text.includes("cotización") ||
  text.includes("producto") ||
  text.includes("productos") ||
  text.includes("servicio") ||
  text.includes("servicios") ||
  text.includes("cotizar") ||
  text.includes("lista")
) {
  showProductButtons();
  return;
}


      // Dejar que botbrain maneje respuestas normales
      typing.style.display = "block";
      const reply = await App.botbrain.respond(text);
      typing.style.display = "none";
      addMessage(reply, "bot");
      sReply.play();
    }

    send.onclick = sendMsg;
    input.addEventListener("keypress", e => {
      if (e.key === "Enter") sendMsg();
    });

    // Mensaje inicial
    addMessage("👋 ¡Hola! Soy <b>AngelBot</b>, tu asistente virtual de <b>El Ángel S.A.C.</b><br>¿Deseas una <b>cotización</b> o información sobre nuestros <b>servicios</b>?", "bot");
  }
};
