<?php
require_once __DIR__ . '/../../controlers/auth/authcontroller.php';
$response = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $response = $auth->login();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Inicia sesión en AgroStock 360 — Tu plataforma de gestión de inventario y ventas agrícolas." />
  <title>Iniciar Sesión | AgroStock 360</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --clr-bg:           #050d0a;
      --clr-glass:        rgba(10, 30, 22, 0.62);
      --clr-glass-border: rgba(52, 211, 130, 0.22);
      --clr-green-mid:    #12874e;
      --clr-neon:         #34d382;
      --clr-neon-bright:  #6fffa8;
      --clr-neon-glow:    rgba(52, 211, 130, 0.45);
      --clr-text:         #d4f0e4;
      --clr-text-muted:   #7aad96;
      --clr-input-bg:     rgba(5, 20, 14, 0.7);
      --font-main:        'Outfit', sans-serif;
      --font-mono:        'Space Grotesk', sans-serif;
      --radius-card:      24px;
      --radius-btn:       50px;
      --radius-input:     12px;
      --blur-glass:       blur(22px);
      --transition:       all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { height: 100%; }

    body {
      font-family: var(--font-main);
      background-color: var(--clr-bg);
      color: var(--clr-text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      overflow-x: hidden;
    }

    /* ---- Background ---- */
    .bg-scene { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
    .bg-scene::before {
      content: ''; position: absolute; inset: 0;
      background-image:
        linear-gradient(rgba(52,211,130,0.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(52,211,130,0.035) 1px, transparent 1px);
      background-size: 55px 55px;
    }
    .orb { position: absolute; border-radius: 50%; filter: blur(80px); animation: orbFloat 12s ease-in-out infinite alternate; }
    .orb-1 { width: 600px; height: 600px; background: radial-gradient(circle, rgba(10,77,46,0.55) 0%, transparent 70%); top: -150px; left: -150px; animation-duration: 14s; }
    .orb-2 { width: 500px; height: 500px; background: radial-gradient(circle, rgba(18,135,78,0.38) 0%, transparent 70%); bottom: -100px; right: -100px; animation-duration: 10s; animation-delay: -5s; }
    .orb-3 { width: 300px; height: 300px; background: radial-gradient(circle, rgba(52,211,130,0.15) 0%, transparent 70%); top: 40%; left: 60%; animation-duration: 18s; animation-delay: -3s; }
    @keyframes orbFloat { from { transform: translate(0,0) scale(1); } to { transform: translate(40px,30px) scale(1.08); } }
    .scan-line {
      position: absolute; left: 0; right: 0; height: 1px;
      background: linear-gradient(90deg, transparent, rgba(52,211,130,0.4), transparent);
      animation: scanMove 8s linear infinite;
    }
    @keyframes scanMove { from { top: -10px; opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } to { top: 100vh; opacity: 0; } }

    /* ---- Layout ---- */
    .login-wrapper {
      position: relative; z-index: 1; flex: 1;
      display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;
    }

    /* ---- Glass Card ---- */
    .login-card {
      width: 100%; max-width: 460px;
      background: var(--clr-glass);
      backdrop-filter: var(--blur-glass); -webkit-backdrop-filter: var(--blur-glass);
      border: 1px solid var(--clr-glass-border); border-radius: var(--radius-card);
      padding: 2.8rem 2.5rem 2.5rem; position: relative; overflow: hidden;
      box-shadow: 0 30px 80px rgba(0,0,0,0.55), 0 0 0 1px rgba(52,211,130,0.06) inset, 0 1px 0 rgba(255,255,255,0.06) inset;
    }
    .login-card::before {
      content: ''; position: absolute; top: 0; left: 10%; right: 10%; height: 2px;
      background: linear-gradient(90deg, transparent, var(--clr-neon), transparent); border-radius: 0 0 4px 4px;
    }
    .login-card::after {
      content: ''; position: absolute; bottom: 0; right: 0; width: 120px; height: 120px;
      background: radial-gradient(circle at 100% 100%, rgba(52,211,130,0.08) 0%, transparent 65%);
    }

    /* ---- Brand ---- */
    .card-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 2rem; }
    .brand-icon {
      width: 40px; height: 40px;
      background: linear-gradient(135deg, var(--clr-green-mid), var(--clr-neon));
      border-radius: 10px; display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem; color: var(--clr-bg); box-shadow: 0 0 16px var(--clr-neon-glow); flex-shrink: 0;
    }
    .brand-text-sm { font-size: 1.1rem; font-weight: 800; color: #fff; }
    .brand-text-sm span { color: var(--clr-neon); }

    .card-title-group { margin-bottom: 2rem; }
    .card-headline { font-size: 1.65rem; font-weight: 800; color: #fff; letter-spacing: -0.5px; line-height: 1.2; margin-bottom: 0.4rem; }
    .card-sub { font-size: 0.86rem; color: var(--clr-text-muted); }

    /* ---- Inputs ---- */
    .input-group-agro { margin-bottom: 1.2rem; }
    .input-label { display: block; font-size: 0.78rem; font-weight: 600; color: var(--clr-text-muted); text-transform: uppercase; letter-spacing: 0.7px; margin-bottom: 0.45rem; }
    .input-wrapper { position: relative; }
    .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--clr-text-muted); font-size: 1rem; pointer-events: none; transition: var(--transition); z-index: 2; }
    .form-input {
      width: 100%; background: var(--clr-input-bg); border: 1.5px solid rgba(52,211,130,0.15);
      border-radius: var(--radius-input); color: var(--clr-text); font-family: var(--font-main);
      font-size: 0.95rem; padding: 0.78rem 1rem 0.78rem 2.7rem; transition: var(--transition); outline: none; -webkit-appearance: none;
    }
    .form-input::placeholder { color: rgba(122,173,150,0.45); }
    .form-input:focus { border-color: var(--clr-neon); background: rgba(5,20,14,0.85); box-shadow: 0 0 0 3px rgba(52,211,130,0.12), 0 0 18px rgba(52,211,130,0.15); }
    .form-input:focus ~ .input-icon { color: var(--clr-neon); }

    .toggle-pass { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--clr-text-muted); font-size: 1rem; cursor: pointer; padding: 4px; transition: var(--transition); z-index: 2; }
    .toggle-pass:hover { color: var(--clr-neon); }

    /* ---- Switch & Forgot ---- */
    .form-options { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.8rem; flex-wrap: wrap; gap: 0.5rem; }
    .switch-wrap { display: flex; align-items: center; gap: 8px; cursor: pointer; }
    .switch-toggle { position: relative; width: 40px; height: 22px; }
    .switch-toggle input { opacity: 0; width: 0; height: 0; }
    .switch-slider { position: absolute; inset: 0; background: rgba(52,211,130,0.1); border: 1.5px solid rgba(52,211,130,0.25); border-radius: 22px; transition: var(--transition); }
    .switch-slider::before { content: ''; position: absolute; left: 2px; top: 2px; width: 14px; height: 14px; background: var(--clr-text-muted); border-radius: 50%; transition: var(--transition); }
    .switch-toggle input:checked + .switch-slider { background: rgba(52,211,130,0.25); border-color: var(--clr-neon); }
    .switch-toggle input:checked + .switch-slider::before { background: var(--clr-neon); transform: translateX(18px); box-shadow: 0 0 8px var(--clr-neon-glow); }
    .switch-label { font-size: 0.82rem; color: var(--clr-text-muted); user-select: none; }
    .forgot-link { font-size: 0.82rem; color: var(--clr-neon); text-decoration: none; transition: var(--transition); font-weight: 500; }
    .forgot-link:hover { color: var(--clr-neon-bright); text-shadow: 0 0 10px var(--clr-neon-glow); }

    /* ---- Submit Button ---- */
    .btn-submit {
      width: 100%; padding: 0.9rem;
      background: linear-gradient(135deg, var(--clr-green-mid) 0%, var(--clr-neon) 100%);
      border: none; border-radius: var(--radius-btn); color: var(--clr-bg); font-family: var(--font-main);
      font-size: 1rem; font-weight: 700; letter-spacing: 0.3px; cursor: pointer; position: relative;
      overflow: hidden; transition: var(--transition); box-shadow: 0 6px 28px rgba(52,211,130,0.35);
      display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 0.5rem;
    }
    .btn-submit::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, var(--clr-neon) 0%, var(--clr-neon-bright) 100%); opacity: 0; transition: var(--transition); }
    .btn-submit:hover::before { opacity: 1; }
    .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(52,211,130,0.55); }
    .btn-submit:active { transform: translateY(-1px); }
    .btn-submit > * { position: relative; z-index: 1; }
    .btn-submit .btn-icon { animation: iconPulse 2.5s ease-in-out infinite; }
    @keyframes iconPulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.15); } }

    /* ---- Divider & Bottom link ---- */
    .divider { display: flex; align-items: center; gap: 12px; margin: 1.4rem 0; }
    .divider-line { flex: 1; height: 1px; background: rgba(52,211,130,0.12); }
    .divider-text { font-size: 0.72rem; color: rgba(122,173,150,0.5); text-transform: uppercase; letter-spacing: 0.8px; }
    .bottom-link { text-align: center; font-size: 0.87rem; color: var(--clr-text-muted); margin-top: 1.4rem; }
    .bottom-link a { color: var(--clr-neon); text-decoration: none; font-weight: 600; transition: var(--transition); }
    .bottom-link a:hover { color: var(--clr-neon-bright); text-shadow: 0 0 10px var(--clr-neon-glow); }

    /* ---- Status ---- */
    .status-msg { display: none; align-items: center; gap: 8px; padding: 0.7rem 1rem; border-radius: 10px; font-size: 0.84rem; margin-bottom: 1rem; font-weight: 500; }
    .status-msg.error   { background: rgba(255,107,107,0.1); border: 1px solid rgba(255,107,107,0.25); color: #ff8e8e; display: flex; }
    .status-msg.success { background: rgba(52,211,130,0.1);  border: 1px solid rgba(52,211,130,0.25);  color: var(--clr-neon); display: flex; }

    /* ---- Footer ---- */
    .page-footer { position: relative; z-index: 1; text-align: center; padding: 1.2rem; }
    .page-footer p { font-size: 0.75rem; color: rgba(122,173,150,0.38); }
    .page-footer p span { color: rgba(52,211,130,0.5); }

    @media (max-width: 480px) { .login-card { padding: 2rem 1.5rem; } .card-headline { font-size: 1.4rem; } }
  </style>
</head>
<body>

  <div class="bg-scene" aria-hidden="true">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="scan-line"></div>
  </div>

  <main class="login-wrapper">
    <div class="login-card">

      <!-- Brand — vuelve al index -->
      <div class="card-brand">
        <!-- ✅ Ruta: public/views/auth/ → public/index.php -->
        <a href="../../index.php" class="d-flex align-items-center gap-2 text-decoration-none">
          <div class="brand-icon"><i class="bi bi-diagram-3-fill"></i></div>
          <span class="brand-text-sm">Agro<span>Stock</span> <span style="font-weight:400;font-size:0.75em;opacity:0.65;">360</span></span>
        </a>
      </div>

      <div class="status-msg" id="statusMsg" role="alert">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span id="statusText">Credenciales incorrectas. Verifica tus datos.</span>
      </div>

      <div class="card-title-group">
        <h1 class="card-headline">Bienvenido de vuelta <span style="color:var(--clr-neon);">👋</span></h1>
        <p class="card-sub">Ingresa tus credenciales para acceder al sistema.</p>
      </div>

      <form id="loginForm" method="POST" novalidate>

        <div class="input-group-agro">
          <label class="input-label" for="email"><i class="bi bi-person me-1"></i>Correo o Usuario</label>
          <div class="input-wrapper">
            <i class="bi bi-envelope-fill input-icon"></i>
            <input type="email" id="email" name="email" class="form-input" placeholder="usuario@empresa.com" required autocomplete="email" />
          </div>
        </div>

        <div class="input-group-agro">
          <label class="input-label" for="password"><i class="bi bi-shield-lock me-1"></i>Contraseña</label>
          <div class="input-wrapper">
            <i class="bi bi-lock-fill input-icon"></i>
            <input type="password" id="password" name="password" class="form-input" placeholder="••••••••••••" required autocomplete="current-password" />
            <button type="button" class="toggle-pass" id="togglePass" aria-label="Mostrar contraseña">
              <i class="bi bi-eye-fill" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <div class="form-options">
          <label class="switch-wrap">
            <span class="switch-toggle">
              <input type="checkbox" id="rememberMe" name="remember" />
              <span class="switch-slider"></span>
            </span>
            <span class="switch-label">Recordar sesión</span>
          </label>
          <a href="#" class="forgot-link" id="forgotLink">¿Olvidaste tu contraseña?</a>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
          <span class="btn-icon"><i class="bi bi-grid-1x2-fill"></i></span>
          <span>Iniciar Dashboard</span>
          <span><i class="bi bi-arrow-right"></i></span>
        </button>

      </form>

      <div class="divider">
        <div class="divider-line"></div>
        <span class="divider-text">¿No tienes cuenta?</span>
        <div class="divider-line"></div>
      </div>

      <div class="bottom-link">
        <!-- ✅ Ruta: mismo directorio public/views/auth/ -->
        <a href="register.php"><i class="bi bi-person-plus me-1"></i>Crear cuenta Agro-Tech</a>
      </div>

    </div>
  </main>

  <footer class="page-footer">
    <p>&copy; 2025 <span>AgroStock 360</span> &bull; Plataforma de Gestión Agro-Tech &bull; Todos los derechos reservados.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Mostrar respuesta del servidor si existe
    <?php if ($response): ?>
      window.addEventListener('DOMContentLoaded', () => {
        const type = <?php echo json_encode($response['success'] ? 'success' : 'error'); ?>;
        const msg = <?php echo json_encode($response['message']); ?>;
        showStatus(type, msg);
        
        if (<?php echo json_encode($response['success']); ?>) {
          setTimeout(() => {
            window.location.href = <?php echo json_encode($response['redirect'] ?? '/'); ?>;
          }, 1500);
        }
      });
    <?php endif; ?>

    // Toggle password
    document.getElementById('togglePass').addEventListener('click', () => {
      const input = document.getElementById('password');
      const icon  = document.getElementById('eyeIcon');
      const hide  = input.type === 'password';
      input.type  = hide ? 'text' : 'password';
      icon.className = hide ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill';
    });

    // Submit
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    loginForm.addEventListener('submit', (e) => {
      const email = document.getElementById('email').value.trim();
      const pass  = document.getElementById('password').value;
      if (!email || !pass) {
        e.preventDefault();
        showStatus('error', 'Por favor completa todos los campos.');
        return;
      }
      submitBtn.disabled = true;
      submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span><span>Verificando acceso...</span>`;
    });

    function showStatus(type, msg) {
      const el   = document.getElementById('statusMsg');
      const text = document.getElementById('statusText');
      el.className = 'status-msg ' + type;
      text.textContent = msg;
      el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    document.getElementById('forgotLink').addEventListener('click', (e) => {
      e.preventDefault();
      alert('Recuperación de contraseña — Próximamente.');
    });
  </script>
</body>
</html>
