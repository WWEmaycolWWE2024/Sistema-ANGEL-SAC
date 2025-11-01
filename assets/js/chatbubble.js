document.addEventListener("DOMContentLoaded", () => {
  console.log("💬 AngelBot flotante activo");

  // Crear burbuja
  const bubble = document.createElement("div");
  bubble.id = "angel-bubble";
  bubble.title = "Habla con AngelBot";
  bubble.innerHTML = `<img src="assets/img/icon-bubble.png" alt="Chat AngelBot">`;
  document.body.appendChild(bubble);

  // Crear iframe
  const frame = document.createElement("iframe");
  frame.id = "angel-frame";
  frame.src = "chat_popup.php";
  document.body.appendChild(frame);

  // Abrir/cerrar chat
  bubble.addEventListener("click", () => {
    frame.classList.toggle("open");
  });

  // Escuchar mensajes desde el iframe (chat_popup.php)
  window.addEventListener("message", (event) => {
    if (!event.data || !event.data.action) return;
    if (event.data.action === "close-angelbot") {
      if (frame.classList.contains("open")) {
        frame.classList.add("closing");
        setTimeout(() => {
          frame.classList.remove("open", "closing");
        }, 300);
      }
    }
  });
});
