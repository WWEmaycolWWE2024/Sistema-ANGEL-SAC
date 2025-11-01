<?php
session_start();
if (isset($_SESSION['admin'])) {
  header('Location: dashboard.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel Administrativo — El Ángel S.A.C.</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" href="../assets/img/logo-angel-sac.png">
<style>
:root {
  --primary: #007bff;
  --secondary: #6610f2;
  --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
  --error: #ff4d4f;
}

/* Reset */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* Fondo general */
html, body {
  height: 100%; width: 100%;
  display: flex; align-items: center; justify-content: center;
  background: radial-gradient(circle at 25% 25%, #10131a, #0c0d12 80%);
  font-family: 'Poppins', sans-serif; color: #fff; overflow: hidden;
}

/* Fondo animado */
.bg-anim {
  position: absolute;
  width: 150%; height: 150%;
  background: var(--gradient);
  filter: blur(180px);
  opacity: 0.15;
  animation: move 16s ease-in-out infinite alternate;
  z-index: 0;
}
@keyframes move {
  0% { transform: scale(1) translate(-5%, -5%) rotate(0deg); }
  100% { transform: scale(1.2) translate(5%, 5%) rotate(15deg); }
}

/* Tarjeta principal */
.login-card {
  position: relative; z-index: 2;
  background: rgba(255,255,255,0.07);
  backdrop-filter: blur(20px);
  border-radius: 20px;
  padding: 50px 40px;
  width: 90%; max-width: 400px;
  box-shadow: 0 15px 45px rgba(0,0,0,0.5);
  animation: fadeIn 1s ease-out;
  transition: transform 0.3s ease;
}
.login-card:hover { transform: scale(1.02); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

/* Logo */
.logo { text-align: center; margin-bottom: 20px; }
.logo img {
  width: 80px; height: 80px; border-radius: 50%;
  box-shadow: 0 0 20px rgba(102,16,242,0.4);
  animation: pulse 3s ease-in-out infinite;
}
@keyframes pulse {
  0%,100% { transform: scale(1); box-shadow: 0 0 20px rgba(102,16,242,0.4); }
  50% { transform: scale(1.08); box-shadow: 0 0 30px rgba(0,123,255,0.5); }
}
.logo h1 { font-size: 1.4rem; font-weight: 600; margin-top: 10px; color: #fff; }
.logo span { font-size: 0.85rem; color: rgba(255,255,255,0.7); }

/* Inputs */
.input-group { position: relative; margin-bottom: 20px; }
.input-group input {
  width: 100%; padding: 12px 45px 12px 15px;
  border: 1px solid transparent; border-radius: 10px;
  background: rgba(255,255,255,0.1);
  color: #fff; font-size: 15px; outline: none;
  transition: all 0.3s ease;
}
.input-group input::placeholder { color: rgba(255,255,255,0.6); }
.input-group input:focus {
  background: rgba(255,255,255,0.15);
  border: 1px solid rgba(0,123,255,0.5);
  box-shadow: 0 0 10px rgba(0,123,255,0.4);
}
.input-group i {
  position: absolute; right: 14px; top: 50%;
  transform: translateY(-50%);
  color: rgba(255,255,255,0.6);
  transition: color 0.3s ease;
}
.input-group input:focus + i { color: var(--primary); }

/* Botón */
.btn-login {
  width: 100%; background: var(--gradient);
  border: none; padding: 13px; font-weight: 600;
  color: #fff; border-radius: 12px; cursor: pointer;
  transition: all 0.3s ease; font-size: 15px;
}
.btn-login:hover { transform: translateY(-3px); box-shadow: 0 0 15px rgba(102,16,242,0.6); }
.btn-login:active { transform: scale(0.98); }

/* Error */
.error { animation: shake 0.4s ease-in-out; border: 2px solid var(--error); box-shadow: 0 0 10px var(--error); }
@keyframes shake {
  0%,100% { transform: translateX(0); }
  20%,60% { transform: translateX(-8px); }
  40%,80% { transform: translateX(8px); }
}

/* Footer */
.footer { text-align: center; margin-top: 25px; font-size: 13px; color: rgba(255,255,255,0.6); }
.footer a { color: #00bfff; text-decoration: none; transition: color 0.2s ease; }
.footer a:hover { color: #66ccff; }

/* Mensaje de error */
#error-msg {
  display: none;
  text-align: center;
  color: var(--error);
  font-size: 0.9rem;
  margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="bg-anim"></div>

<div class="login-card" id="loginCard">
  <div class="logo">
    <img src="../assets/img/logo-angel-sac.png" alt="El Ángel S.A.C.">
    <h1>El Ángel S.A.C.</h1>
    <span>Panel Administrativo — Gigantografías & Publicidad Visual</span>
  </div>

  <form id="loginForm">
    <div id="error-msg">❌ Usuario o contraseña incorrectos</div>
    <div class="input-group">
      <input type="text" name="username" id="username" placeholder="Usuario" required autofocus>
      <i class="fa-solid fa-user"></i>
    </div>
    <div class="input-group">
      <input type="password" name="password" id="password" placeholder="Contraseña" required>
      <i class="fa-solid fa-lock"></i>
    </div>
    <button type="submit" class="btn-login">
      <i class="fa-solid fa-right-to-bracket"></i> Iniciar sesión
    </button>
  </form>

  <div class="footer">
    © <?= date('Y') ?> El Ángel S.A.C.<br>
    <a href="../index.php" target="_blank">Volver al sitio principal</a>
  </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const formData = new FormData(this);
  const card = document.getElementById('loginCard');
  const errorMsg = document.getElementById('error-msg');

  try {
    const res = await fetch('admin_login.php', {
      method: 'POST',
      body: formData
    });
    const data = await res.json();

    if (data.ok) {
      // Éxito visual + redirección
      card.style.border = '2px solid #00ff99';
      card.style.boxShadow = '0 0 20px #00ff99';
      errorMsg.style.display = 'none';
      setTimeout(() => window.location.href = 'dashboard.php', 600);
    } else {
      // Error visual
      card.classList.remove('error');
      void card.offsetWidth;
      card.classList.add('error');
      errorMsg.textContent = '❌ ' + (data.error || 'Usuario o contraseña incorrectos');
      errorMsg.style.display = 'block';
    }
  } catch (err) {
    errorMsg.textContent = '⚠️ Error de conexión con el servidor.';
    errorMsg.style.display = 'block';
  }
});
</script>

</body>
</html>
