(function (win) {
  win.App = win.App || {};
  const App = win.App;

  App.bubble = {
    init() {
      console.log("✅ AngelBot Bubble iniciada");

      // Crear burbuja flotante
      const bubble = document.createElement("div");
      bubble.id = "chat-bubble";
      bubble.title = "Habla con AngelBot";
      bubble.innerHTML = '<img src="assets/img/icon-bubble.png" alt="AngelBot">';
      document.body.appendChild(bubble);

      // Crear iframe del chat
      const frame = document.createElement("iframe");
      frame.id = "chat-frame";
      frame.src = "chat_popup.php";
      document.body.appendChild(frame);

      // Clic para abrir/cerrar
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
            }, 300); // tiempo igual al de la animación CSS
          }
        }
      });
    },
  };

  document.addEventListener("DOMContentLoaded", () => App.bubble.init());
})(window);
