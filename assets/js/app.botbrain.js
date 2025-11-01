// =======================================
// 🤖 AngelBot — Cotizador Completo con Datos + WhatsApp + BD
// =======================================
window.App = window.App || {};

App.botbrain = {
  async respond(text) {
    text = text.toLowerCase().replace(",", ".");
    const apiBase = "api/get_price.php";

    const productos = ["banner", "banners", "vinil", "roll", "screen", "lona", "letras"];
    const producto = productos.find(p => text.includes(p));

    const cantMatch = text.match(/(\d+(?:\.\d+)?)\s*(unidades?|plancha[s]?|rollos?|metros?)/);
    const cantidad = cantMatch ? parseFloat(cantMatch[1]) : null;
    const dimMatch = text.match(/(\d+(?:\.\d+)?)\s*[x×]\s*(\d+(?:\.\d+)?)/);
    const ancho = dimMatch ? parseFloat(dimMatch[1]) : null;
    const alto = dimMatch ? parseFloat(dimMatch[2]) : null;

    // --- Producto detectado ---
    if (producto) {
      try {
        const res = await fetch(`${apiBase}?q=${encodeURIComponent(producto)}`);
        const data = await res.json();

        if (data && !data.error) {
          let msg = `💬 El precio base de <b>${data.name}</b> es <b>S/ ${data.price.toFixed(2)}</b> por ${data.unit}.`;

          // --- Cálculo por área ---
          if (ancho && alto && data.unit.includes("m²")) {
            const area = ancho * alto;
            const total = area * data.price;
            msg += `<br><br>📏 Medidas: ${ancho} × ${alto} = ${area.toFixed(2)} m².`;
            msg += `<br>💰 Total: <b>S/ ${total.toFixed(2)}</b>.`;
            msg += App.botbrain.formDatosCliente(data.name, `${ancho}x${alto} m (${area.toFixed(2)} m²)`, total);
            return msg;
          }

          // --- Cálculo por cantidad ---
          if (cantidad && (data.unit.includes("plancha") || data.unit.includes("unidad") || data.unit.includes("rollo"))) {
            const total = cantidad * data.price;
            msg += `<br><br>📦 Cantidad: ${cantidad} ${data.unit}${cantidad > 1 ? 's' : ''}.`;
            msg += `<br>💰 Total: <b>S/ ${total.toFixed(2)}</b>.`;
            msg += App.botbrain.formDatosCliente(data.name, `${cantidad} ${data.unit}`, total);
            return msg;
          }

          // --- Sin dimensiones ---
          msg += `<br><br>🧮 Ingresa tus medidas para calcular:`;
          msg += `
            <div class="calc-form" style="display:flex; flex-direction:column; gap:8px; margin-top:10px;">
              <input id="w" type="number" placeholder="Ancho (m)" step="0.01">
              <input id="h" type="number" placeholder="Alto (m)" step="0.01">
              <button class="calc-btn" style="width:100%;" data-product="${data.name}" data-price="${data.price}" data-unit="${data.unit}">Calcular</button>
            </div>
          `;
          return msg;
        }
        return "⚠️ No encontré ese producto en la base de datos.";
      } catch {
        return "⚠️ Error al conectar con la base de datos.";
      }
    }

    // --- Menú de productos ---
    if (text.includes("precio") || text.includes("productos") || text.includes("cotizar")) {
      return `
        Claro 😊, puedo ayudarte con eso.<br>
        <b>Selecciona un producto:</b>
        <div class="bot-options-carousel" style="flex-wrap: wrap; justify-content:center; margin-top:8px;">
          <button class="opt-btn" data-product="banner">🖼️ Banners</button>
          <button class="opt-btn" data-product="vinil">🎨 Vinil</button>
          <button class="opt-btn" data-product="roll screen">📜 Roll Screen</button>
          <button class="opt-btn" data-product="letras 3d">🔠 Letras 3D</button>
        </div>
      `;
    }

    if (text.includes("hola")) {
      return "👋 ¡Hola! Soy <b>AngelBot</b>, tu asistente de El Ángel S.A.C. Puedo ayudarte con precios, cotizaciones y consultas personalizadas.";
    }

    return "🤖 Puedes preguntarme cosas como:<br>• 'precio del banner 2x3'<br>• 'vinil 3 planchas'<br>• 'roll screen 2 unidades'";
  },

  // 🧾 Formulario de datos del cliente
  formDatosCliente(prod, detalle, total) {
    return `
      <br><br>🧍 Completa tus datos para enviar la cotización:
      <div class="calc-form" style="display:flex; flex-direction:column; gap:6px; margin-top:10px;">
        <input id="fullname" placeholder="Nombres y Apellidos">
        <input id="dni" placeholder="DNI">
        <input id="phone" placeholder="Celular o WhatsApp">
        <button class="send-quote" style="width:100%;" data-product="${prod}" data-details="${detalle}" data-total="${total}">📤 Enviar Cotización</button>
      </div>
    `;
  }
};

// ======================================================
// 🧮 Escuchar clics globales
// ======================================================
document.addEventListener("click", (e) => {
  // Seleccionar producto
  if (e.target.classList.contains("opt-btn")) {
    const producto = e.target.dataset.product;
    document.getElementById("userInput").value = producto;
    document.getElementById("sendBtn").click();
  }

  // Calcular total
  if (e.target.classList.contains("calc-btn")) {
    const w = parseFloat(document.getElementById("w").value);
    const h = parseFloat(document.getElementById("h").value);
    const precio = parseFloat(e.target.dataset.price);
    const unit = e.target.dataset.unit;
    const prod = e.target.dataset.product;
    if (!w || !h) return alert("Por favor ingresa ancho y alto.");

    const area = w * h;
    const total = area * precio;
    const chat = document.getElementById("chat-area");
    const msg = document.createElement("div");
    msg.className = "message bot";
    msg.innerHTML = `📏 <b>${prod}</b><br>${w}×${h} = ${area.toFixed(2)} m²<br>💰 Total: <b>S/ ${total.toFixed(2)}</b> (${unit})<br>` + App.botbrain.formDatosCliente(prod, `${w}x${h} m (${area.toFixed(2)} m²)`, total);
    chat.appendChild(msg);
    chat.scrollTop = chat.scrollHeight;
  }

  // Enviar cotización
  if (e.target.classList.contains("send-quote")) {
    const fullname = document.getElementById("fullname").value.trim();
    const dni = document.getElementById("dni").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const product = e.target.dataset.product;
    const details = e.target.dataset.details;
    const total = e.target.dataset.total;

    if (!fullname || !phone) return alert("Por favor completa tus datos.");

    // Guardar en base de datos
    fetch("api/save_quote.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({ fullname, dni, phone, product, details, total })
    })
      .then(r => r.json())
      .then(res => {
        if (res.ok) {
          const mensaje = `Hola, soy ${fullname}. Solicito cotización de ${product}: ${details} → S/ ${total}.`;
          const url = `https://wa.me/51931775746?text=${encodeURIComponent(mensaje)}`;
          window.open(url, "_blank");
          alert("✅ Cotización enviada correctamente. Abriendo WhatsApp...");
        } else {
          alert("⚠️ Error al guardar la cotización.");
        }
      });
  }
});
