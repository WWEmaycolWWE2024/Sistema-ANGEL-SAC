<?php // Ultra v5 ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>El Ángel S.A.C. — Gigantografías</title>
<link rel="stylesheet" href="assets/css/chatbubble.css">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"/>
<link rel="icon" href="assets/img/logo-angel-sac.png">
<script src="https://cdn.jsdelivr.net/npm/tsparticles@3/tsparticles.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

<script src="assets/js/app.audio.js"></script>
<script src="assets/js/app.effects.js"></script>
<script src="assets/js/app.animations.js"></script>
<script src="assets/js/app.botbrain.js"></script>
<script src="assets/js/app.chatbot.js"></script>
<script src="assets/js/app.main.js"></script>
</head>
<body>
<div class="bg-lights"></div><div id="particles"></div>

<header class="glass">
  <div class="container nav">
    <div class="logo">
      <img src="assets/img/logo-angel-sac.png" alt="logo">
      <span>El Ángel S.A.C.</span>
    </div>
    <nav>
      <a href="#inicio">Inicio</a>
      <a href="#servicios">Servicios</a>
      <a href="#portafolio">Portafolio</a>
      <a href="admin/index.php" target="blank">Iniciar Sesion</a>
    </nav>
  </div>
</header>

<main>
  <section id="inicio" class="hero container">
    <h1 class="neon-title">Gigantografías de Impacto en <span class="neon">24–48h</span></h1>
    <p class="lead">Banners, lonas, vinil, backlight, microperforado y letras 3D</p>
    <div class="inline-form">
      <input type="number" step="0.01" placeholder="Ancho (cm)">
      <input type="number" step="0.01" placeholder="Alto (cm)">
      <a href="#contacto" class="btn beep">Cotiza ahora</a>
    </div>
    <div class="hero-badges">
      <span><i class="fa-solid fa-bolt"></i> Entrega 24–48h</span>
      <span><i class="fa-solid fa-shield"></i> Calidad pro</span>
      <span><i class="fa-solid fa-truck"></i> Envíos a todo el país</span>
    </div>
  </section>

  <section id="servicios" class="section container">
    <h2>Servicios</h2>
    <p class="sub">Haz clic para ir al cotizador con el servicio seleccionado.</p>
    <div class="grid tilt">
      <div class="service-card active" data-service="Banners">
        <div class="glow"></div>
        <div class="icon"><i class="fa-solid fa-image"></i></div>
        <div class="title">Banners</div>
        <p>Rollscreen, lonas front & back, mupi.</p>
      </div>
      <div class="service-card" data-service="Vinil">
        <div class="glow"></div>
        <div class="icon"><i class="fa-solid fa-clone"></i></div>
        <div class="title">Vinil</div>
        <p>Normal, laminado y troquelado por plancha.</p>
      </div>
      <div class="service-card" data-service="Backlight">
        <div class="glow"></div>
        <div class="icon"><i class="fa-solid fa-lightbulb"></i></div>
        <div class="title">Backlight</div>
        <p>Para cajas de luz y letreros luminosos.</p>
      </div>
      <div class="service-card" data-service="Microperforado">
        <div class="glow"></div>
        <div class="icon"><i class="fa-solid fa-grip-lines"></i></div>
        <div class="title">Microperforado</div>
        <p>Vitrinas y vehículos.</p>
      </div>
      <div class="service-card" data-service="Letras 3D">
        <div class="glow"></div>
        <div class="icon"><i class="fa-solid fa-cubes"></i></div>
        <div class="title">Letras 3D</div>
        <p>Corpóreas en acrílico, PVC y metal.</p>
      </div>
    </div>
  </section>

  <section id="portafolio" class="section container">
    <h2>Portafolio</h2>
    <div class="filters">
      <button class="chip active" data-filter="all">Todo</button>
      <button class="chip" data-filter="Banners">Banners</button>
      <button class="chip" data-filter="Vinil">Vinil</button>
      <button class="chip" data-filter="Letras 3D">Letras 3D</button>
      <button class="chip" data-filter="Tarjetas">Tarjetas personalizadas</button>
    </div>
    <div class="masonry">
      <figure class="item" data-cat="Banners"><img src="https://picsum.photos/seed/ba1/600/420"><figcaption>Banners</figcaption></figure>
      <figure class="item" data-cat="Vinil"><img src="https://picsum.photos/seed/vi1/600/420"><figcaption>Vinil</figcaption></figure>
      <figure class="item" data-cat="Letras 3D"><img src="https://picsum.photos/seed/3d1/600/420"><figcaption>Letras 3D</figcaption></figure>
      <figure class="item" data-cat="Tarjetas"><img src="https://picsum.photos/seed/card1/600/420"><figcaption>Tarjetas personalizadas</figcaption></figure>
    </div>
  </section>

  <section id="contacto" class="section container">
    <h2>Contacto y Cotización</h2>
    <div class="contact-grid">
      <div class="form-card glass">
        <h3>Solicita tu cotización</h3>
        <!-- (Se mantiene tu formulario original) -->
        <form id="quote-form">
          <input name="name" required placeholder="Tu nombre">
          <input type="email" name="email" required placeholder="Tu correo">
          <textarea name="notes" placeholder="Descripción del proyecto"></textarea>
          <button type="submit" class="btn beep">Enviar solicitud</button>
        </form>
      </div>
    </div>
  </section>
</main>

<footer>© <?php echo date('Y'); ?> El Ángel S.A.C. — Todos los derechos reservados.</footer>

<script>
document.addEventListener('DOMContentLoaded',()=>{
  if(window.App && App.main && typeof App.main.init==='function'){
    App.main.init();
  }
});
</script>

<!-- Chatbot flotante -->
<link rel="stylesheet" href="assets/css/chatbubble.css">
<script src="assets/js/chatbubble.js"></script>

</body>
</html>
