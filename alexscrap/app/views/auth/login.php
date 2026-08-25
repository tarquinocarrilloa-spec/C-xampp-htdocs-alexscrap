<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ScrapArte — Iniciar Sesión</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="icon" href="<?= BASE_URL ?>/../assets/img/logo.png">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --bg: #121c16;
  --card: #182319;
  --primary: #ee6b68;
  --primary-dark: #d9534f;
  --primary-glow: rgba(238,107,104,0.32);
  --sage: #c2d6aa;
  --sage-deep: #5c9650;
  --text: #f4efe2;
  --text2: #a8b89a;
  --border: rgba(194,214,170,0.16);
  --red: #e5615c;
}
[data-theme="light"] {
  --bg: #faf5e9;
  --card: #ffffff;
  --primary: #e15b57;
  --primary-dark: #c94a46;
  --primary-glow: rgba(225,91,87,0.18);
  --sage: #a9c98f;
  --sage-deep: #4f7a3c;
  --text: #2b3324;
  --text2: #5c6a50;
  --border: #e4dcc3;
  --red: #c8433f;
}

body {
  min-height: 100vh;
  display: flex;
  background: var(--bg);
  font-family: 'DM Sans', sans-serif;
  overflow: hidden;
  position: relative;
  transition: background 0.3s;
}

/* Fondo suave — hojas discretas (motivo del logo) en las esquinas */
body::before {
  content: '';
  position: fixed; inset: 0; pointer-events: none; z-index: 0;
  background:
    radial-gradient(circle at 8% 92%, var(--sage) 0%, transparent 40%),
    radial-gradient(circle at 95% 8%, var(--sage) 0%, transparent 35%);
  opacity: 0.16;
}

/* ── Fondo animado: tinta/agua difundiéndose lentamente (nada de fuego) ── */
.ink-layer {
  position: fixed; inset: 0; overflow: hidden; pointer-events: none; z-index: 0;
  transition: transform 0.6s ease-out; /* reacciona suave al mouse */
}
.ink-blob { position: absolute; border-radius: 50%; filter: blur(75px); will-change: transform; }
.ink-blob.b1 {
  width: 460px; height: 460px; top: -130px; left: -110px;
  background: var(--sage); opacity: 0.32;
  animation: inkDrift1 24s ease-in-out infinite;
}
.ink-blob.b2 {
  width: 420px; height: 420px; bottom: -150px; right: -90px;
  background: var(--primary); opacity: 0.22;
  animation: inkDrift2 28s ease-in-out infinite;
}
.ink-blob.b3 {
  width: 340px; height: 340px; top: 38%; left: 58%;
  background: var(--sage-deep); opacity: 0.16;
  animation: inkDrift3 32s ease-in-out infinite;
}
.ink-blob.b4 {
  width: 260px; height: 260px; top: 8%; right: 18%;
  background: var(--cream, #fdf5e5); opacity: 0.20;
  animation: inkDrift1 20s ease-in-out infinite reverse;
}
[data-theme="light"] .ink-blob { opacity: 0.85; } /* fondo claro "lava" el color — se compensa aquí */
[data-theme="light"] .ink-blob.b1 { opacity: 0.55; }
[data-theme="light"] .ink-blob.b2 { opacity: 0.38; }
[data-theme="light"] .ink-blob.b3 { opacity: 0.30; }
[data-theme="light"] .ink-blob.b4 { opacity: 0.40; }
@keyframes inkDrift1 {
  0%, 100% { transform: translate(0,0) scale(1); }
  50%      { transform: translate(70px, 50px) scale(1.18); }
}
@keyframes inkDrift2 {
  0%, 100% { transform: translate(0,0) scale(1); }
  50%      { transform: translate(-60px, -40px) scale(1.12); }
}
@keyframes inkDrift3 {
  0%, 100% { transform: translate(0,0) scale(1); }
  50%      { transform: translate(-50px, 55px) scale(0.88); }
}

/* ── Burbujas — distintas de las manchas de tinta: contorno fino +
   brillo, como pompas de jabón subiendo despacio ── */
.bubble {
  position: absolute; border-radius: 50%; pointer-events: none;
  border: 1.5px solid color-mix(in srgb, var(--sage) 70%, transparent);
  background: radial-gradient(circle at 30% 28%, rgba(255,255,255,0.35), transparent 60%);
  box-shadow: inset 0 0 14px rgba(255,255,255,0.10), 0 4px 18px rgba(0,0,0,0.06);
  animation: bubbleRise linear infinite;
}
@keyframes bubbleRise {
  0%   { transform: translateY(0) translateX(0) scale(0.9); opacity: 0; }
  8%   { opacity: 0.6; }
  50%  { transform: translateY(-55vh) translateX(var(--bdrift, 18px)) scale(1.05); }
  92%  { opacity: 0.45; }
  100% { transform: translateY(-112vh) translateX(calc(var(--bdrift, 18px) * -1)) scale(0.95); opacity: 0; }
}

/* ── Partículas flotantes, sutiles ── */
.particles { position: fixed; inset: 0; overflow: hidden; pointer-events: none; z-index: 0; }
.particle { position: absolute; bottom: -20px; border-radius: 50%; background: var(--sage); animation: floatUp linear infinite; }
@keyframes floatUp {
  0%   { transform: translateY(0) translateX(0); opacity: 0; }
  12%  { opacity: 0.55; }
  88%  { opacity: 0.35; }
  100% { transform: translateY(-108vh) translateX(var(--drift, 24px)); opacity: 0; }
}

/* Quienes prefieren menos movimiento: se detiene todo, sin excepción */
@media (prefers-reduced-motion: reduce) {
  .ink-blob, .particle, .bubble, .brand-logo-wrap img, .sidebar-brand img {
    animation: none !important;
  }
  .ink-layer { transition: none !important; }
}

.theme-toggle-login {
  position: fixed; top: 20px; right: 20px; z-index: 10;
  width: 40px; height: 40px; border-radius: 50%;
  background: var(--card); border: 1px solid var(--border);
  display: flex; align-items: center; justify-content: center;
  font-size: 17px; cursor: pointer; box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}

.panel-left {
  flex: 0 0 45%;
  position: relative; z-index: 1;
  display: flex; flex-direction: column; justify-content: center; align-items: center;
  padding: 60px;
}
.panel-right {
  flex: 1;
  display: flex; align-items: center; justify-content: center;
  padding: 60px 40px; position: relative; z-index: 1;
}

/* ── Marca: logo real, 3D con MÁS movimiento (flota, gira y respira) ── */
.brand { text-align: center; }
.brand-logo-wrap { perspective: 900px; margin: 0 auto 26px; width: 168px; height: 168px; }
.brand-logo-wrap img {
  width: 168px; height: 168px; border-radius: 50%;
  box-shadow: 0 0 0 10px rgba(194,214,170,0.10), 0 20px 45px rgba(0,0,0,0.35);
  animation: logo3d 4s ease-in-out infinite;
  transform-style: preserve-3d;
}
@keyframes logo3d {
  0%   { transform: rotateY(0deg)   rotateX(0deg)  translateY(0)    scale(1); }
  20%  { transform: rotateY(16deg)  rotateX(5deg)  translateY(-11px) scale(1.035); }
  40%  { transform: rotateY(4deg)   rotateX(-6deg) translateY(-3px) scale(1.01); }
  60%  { transform: rotateY(-16deg) rotateX(5deg)  translateY(-11px) scale(1.035); }
  80%  { transform: rotateY(-4deg)  rotateX(-4deg) translateY(-5px) scale(1.015); }
  100% { transform: rotateY(0deg)   rotateX(0deg)  translateY(0)    scale(1); }
}
.brand h1 { font-family: 'Playfair Display', serif; font-size: 46px; font-weight: 900; color: var(--text); line-height: 1; letter-spacing: -1px; }
.brand h1 span { color: var(--primary); }
.brand .sub { font-size: 12px; color: var(--text2); letter-spacing: 3px; text-transform: uppercase; margin-top: 10px; font-weight: 300; }
.deco-line { width: 50px; height: 2px; background: linear-gradient(90deg, transparent, var(--sage-deep), transparent); margin: 22px auto; }
.tagline { color: var(--text2); font-size: 15px; line-height: 1.75; max-width: 300px; text-align: center; margin: 0 auto; }

/* ── Login box — más profundidad: sombra en capas + vidrio esmerilado
      sobre la tinta que se mueve detrás ── */
.login-box {
  width: 100%; max-width: 420px;
  background: var(--card); /* respaldo si el navegador no soporta color-mix() */
  background: color-mix(in srgb, var(--card) 92%, transparent);
  backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
  border: 1px solid var(--border); border-radius: 18px;
  padding: 44px;
  box-shadow:
    0 2px 0 rgba(255,255,255,0.05) inset,
    0 30px 70px rgba(0,0,0,0.30),
    0 10px 25px rgba(0,0,0,0.18);
  position: relative; z-index: 1;
  transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.login-box:hover { box-shadow: 0 2px 0 rgba(255,255,255,0.06) inset, 0 34px 80px rgba(0,0,0,0.32), 0 12px 28px rgba(0,0,0,0.2); }
.login-box h2 { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; color: var(--text); margin-bottom: 6px; }
.login-box .subtitle { font-size: 14px; color: var(--text2); margin-bottom: 36px; }
.form-group { margin-bottom: 22px; }
.form-group label { display: block; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; color: var(--text2); margin-bottom: 8px; }
.form-group input {
  width: 100%; padding: 13px 16px; background: #fffdf8; color: #2b3324;
  border: 1.5px solid var(--border); border-radius: 8px;
  font-family: 'DM Sans', sans-serif; font-size: 15px;
  transition: border-color 0.2s, box-shadow 0.2s; outline: none;
}
.form-group input::placeholder { color: #8a8577; }
.form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-glow); }
.form-group input.err { border-color: var(--red); }
.field-err { font-size: 12px; color: var(--red); margin-top: 5px; display: none; }

.btn-login {
  width: 100%; padding: 15px; position: relative; overflow: hidden;
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  color: #fff; border: none; border-radius: 8px;
  font-family: 'DM Sans', sans-serif; font-size: 16px; font-weight: 600; cursor: pointer;
  transition: transform 0.25s ease, box-shadow 0.25s ease; margin-top: 8px;
  box-shadow: 0 6px 20px var(--primary-glow); letter-spacing: 0.3px;
}
.btn-login::before {
  content: ''; position: absolute; top: 0; left: -60%; width: 40%; height: 100%;
  background: linear-gradient(120deg, transparent, rgba(255,255,255,0.35), transparent);
  transform: skewX(-20deg); transition: left 0.6s ease;
}
.btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 28px var(--primary-glow); }
.btn-login:hover::before { left: 130%; }
.btn-login:active { transform: translateY(0); }
.btn-login:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

.error-alert {
  background: rgba(229,97,92,0.12); border: 1px solid var(--red); color: var(--red);
  padding: 12px 16px; border-radius: 8px; font-size: 14px; margin-bottom: 22px;
  display: flex; align-items: center; gap: 8px;
}
.corner-deco { position: absolute; bottom: 24px; right: 28px; font-size: 11px; color: var(--text2); letter-spacing: 0.5px; opacity: 0.7; }

@media (max-width: 700px) {
  body { flex-direction: column; overflow-y: auto; }
  .panel-left { flex: 0 0 auto; padding: 40px 30px; }
  .brand h1 { font-size: 36px; }
  .brand-logo-wrap, .brand-logo-wrap img { width: 120px; height: 120px; }
  .panel-right { padding: 30px 20px; }
  .login-box { padding: 30px 24px; }
}
</style>
</head>
<body>

<!-- Fondo animado: tinta/agua difundiéndose lentamente -->
<div class="ink-layer" id="inkLayer">
  <div class="ink-blob b1"></div>
  <div class="ink-blob b2"></div>
  <div class="ink-blob b3"></div>
  <div class="ink-blob b4"></div>
</div>
<div class="particles" id="particles"></div>
<div class="particles" id="bubbles"></div>

<button type="button" class="theme-toggle-login" id="themeToggleLogin" title="Cambiar tema">🌙</button>

<div class="panel-left">
  <div class="brand">
    <div class="brand-logo-wrap">
      <img src="<?= BASE_URL ?>/../assets/img/logo.png" alt="ScrapArte">
    </div>
    <h1>Scrap<span>Arte</span></h1>
    <p class="sub">Sistema de Gestión</p>
    <div class="deco-line"></div>
    <p class="tagline">Control de ventas, inventario y productos para tu librería creativa.</p>
  </div>
</div>

<div class="panel-right">
  <div class="login-box">
    <h2>Bienvenido</h2>
    <p class="subtitle">Ingresa tus credenciales para continuar</p>

    <?php if (!empty($error)): ?>
      <div class="error-alert"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/auth/login" id="loginForm" novalidate>
      <div class="form-group">
        <label for="usuario">Usuario o correo</label>
        <input type="text" id="usuario" name="usuario"
               placeholder="usuario o correo@ejemplo.com"
               value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
               autocomplete="username" autofocus>
        <div class="field-err" id="err-usuario">El usuario es obligatorio.</div>
      </div>
      <div class="form-group">
        <label for="contrasena">Contraseña</label>
        <div style="position:relative;">
          <input type="password" id="contrasena" name="contrasena"
                 placeholder="••••••••" autocomplete="current-password"
                 style="padding-right:46px;">
          <button type="button" id="togglePass"
                  style="position:absolute;right:0;top:0;height:100%;width:44px;
                         background:none;border:none;cursor:pointer;color:var(--text2);
                         font-size:18px;display:flex;align-items:center;justify-content:center;
                         transition:color 0.2s;"
                  title="Mostrar/ocultar contraseña"
                  onmouseover="this.style.color='var(--primary)'"
                  onmouseout="this.style.color='var(--text2)'">
            👁
          </button>
        </div>
        <div class="field-err" id="err-pass">La contraseña es obligatoria.</div>
      </div>
      <button type="submit" class="btn-login" id="btnLogin">Iniciar sesión →</button>
    </form>
  </div>
  <span class="corner-deco">ScrapArte Bolivia © 2026</span>
</div>

<script>
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Partículas flotantes — livianas (solo CSS transform/opacity, sin canvas)
(function() {
  const cont = document.getElementById('particles');
  if (prefersReducedMotion) return;
  const N = window.innerWidth < 700 ? 8 : 15;
  for (let i = 0; i < N; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    const size = 3 + Math.random() * 6;
    p.style.width = p.style.height = size + 'px';
    p.style.left = Math.random() * 100 + '%';
    p.style.setProperty('--drift', (Math.random() * 60 - 30) + 'px');
    p.style.animationDuration = (14 + Math.random() * 14) + 's';
    p.style.animationDelay = (Math.random() * 18) + 's';
    p.style.opacity = 0.25 + Math.random() * 0.3;
    cont.appendChild(p);
  }
})();

// Burbujas — más grandes y lentas que las partículas, con contorno visible
(function() {
  const cont = document.getElementById('bubbles');
  if (prefersReducedMotion) return;
  const N = window.innerWidth < 700 ? 4 : 7;
  for (let i = 0; i < N; i++) {
    const b = document.createElement('div');
    b.className = 'bubble';
    const size = 16 + Math.random() * 34;
    b.style.width = b.style.height = size + 'px';
    b.style.left = Math.random() * 100 + '%';
    b.style.setProperty('--bdrift', (Math.random() * 50 - 25) + 'px');
    b.style.animationDuration = (16 + Math.random() * 16) + 's';
    b.style.animationDelay = (Math.random() * 20) + 's';
    cont.appendChild(b);
  }
})();

// El fondo reacciona muy sutilmente al mouse (efecto de profundidad),
// desactivado si el usuario prefiere menos movimiento.
if (!prefersReducedMotion) {
  const inkLayer = document.getElementById('inkLayer');
  window.addEventListener('mousemove', (e) => {
    const x = (e.clientX / window.innerWidth - 0.5) * 18;
    const y = (e.clientY / window.innerHeight - 0.5) * 18;
    inkLayer.style.transform = `translate(${x}px, ${y}px)`;
  });
}

// Tema — comparte la misma preferencia que el resto del sistema
(function() {
  try {
    if (localStorage.getItem('scraparte-theme') === 'light') {
      document.documentElement.setAttribute('data-theme', 'light');
    }
  } catch (e) {}
})();
const themeBtnLogin = document.getElementById('themeToggleLogin');
function applyLoginThemeIcon() {
  const isLight = document.documentElement.getAttribute('data-theme') === 'light';
  themeBtnLogin.textContent = isLight ? '🌙' : '☀️';
}
applyLoginThemeIcon();
themeBtnLogin.addEventListener('click', () => {
  const isLight = document.documentElement.getAttribute('data-theme') === 'light';
  if (isLight) {
    document.documentElement.removeAttribute('data-theme');
    localStorage.setItem('scraparte-theme', 'dark');
  } else {
    document.documentElement.setAttribute('data-theme', 'light');
    localStorage.setItem('scraparte-theme', 'light');
  }
  applyLoginThemeIcon();
});

// Toggle ver contraseña
document.getElementById('togglePass').addEventListener('click', function() {
  const inp = document.getElementById('contrasena');
  const showing = inp.type === 'text';
  inp.type = showing ? 'password' : 'text';
  this.textContent = showing ? '👁' : '🙈';
});

// Form validation
document.getElementById('loginForm').addEventListener('submit', function(e) {
  let ok = true;
  const u  = document.getElementById('usuario');
  const p  = document.getElementById('contrasena');
  const eu = document.getElementById('err-usuario');
  const ep = document.getElementById('err-pass');

  if (!u.value.trim()) {
    u.classList.add('err'); eu.style.display = 'block'; ok = false;
  } else {
    u.classList.remove('err'); eu.style.display = 'none';
  }
  if (!p.value) {
    p.classList.add('err'); ep.style.display = 'block'; ok = false;
  } else {
    p.classList.remove('err'); ep.style.display = 'none';
  }
  if (!ok) { e.preventDefault(); return; }

  const btn = document.getElementById('btnLogin');
  btn.disabled = true;
  btn.textContent = 'Ingresando…';
});
</script>
</body>
</html>
