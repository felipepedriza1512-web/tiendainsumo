<?php
require_once __DIR__ . '/../../controllers/registerController.php';
$response = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $response = $auth->register();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Crea tu cuenta en AgroStock 360 — Plataforma Agro-Tech de gestión de inventario, ventas y analíticas agrícolas." />
  <title>Crear Cuenta | AgroStock 360</title>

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
    body { font-family: var(--font-main); background-color: var(--clr-bg); color: var(--clr-text); min-height: 100vh; display: flex; flex-direction: column; overflow-x: hidden; }

    /* ---- Background ---- */
    .bg-scene { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
    .bg-scene::before {
      content: ''; position: absolute; inset: 0;
      background-image: linear-gradient(rgba(52,211,130,0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(52,211,130,0.035) 1px, transparent 1px);
      background-size: 55px 55px;
    }
    .orb { position: absolute; border-radius: 50%; filter: blur(80px); animation: orbFloat 12s ease-in-out infinite alternate; }
    .orb-1 { width: 650px; height: 650px; background: radial-gradient(circle, rgba(10,77,46,0.5) 0%, transparent 70%); top: -200px; right: -150px; animation-duration: 16s; }
    .orb-2 { width: 500px; height: 500px; background: radial-gradient(circle, rgba(18,135,78,0.35) 0%, transparent 70%); bottom: -80px; left: -100px; animation-duration: 11s; animation-delay: -6s; }
    .orb-3 { width: 280px; height: 280px; background: radial-gradient(circle, rgba(52,211,130,0.12) 0%, transparent 70%); top: 30%; left: 20%; animation-duration: 20s; animation-delay: -4s; }
    @keyframes orbFloat { from { transform: translate(0,0) scale(1); } to { transform: translate(35px,25px) scale(1.07); } }
    .scan-line { position: absolute; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, rgba(52,211,130,0.35), transparent); animation: scanMove 10s linear infinite; }
    @keyframes scanMove { from { top: -10px; opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } to { top: 100vh; opacity: 0; } }

    /* ---- Layout ---- */
    .register-wrapper { position: relative; z-index: 1; flex: 1; display: flex; align-items: center; justify-content: center; padding: 2.5rem 1rem; }

    /* ---- Glass Card ---- */
    .register-card {
      width: 100%; max-width: 620px;
      background: var(--clr-glass); backdrop-filter: var(--blur-glass); -webkit-backdrop-filter: var(--blur-glass);
      border: 1px solid var(--clr-glass-border); border-radius: var(--radius-card);
      padding: 2.8rem 2.8rem 2.4rem; position: relative; overflow: hidden;
      box-shadow: 0 30px 80px rgba(0,0,0,0.55), 0 0 0 1px rgba(52,211,130,0.06) inset, 0 1px 0 rgba(255,255,255,0.06) inset;
    }
    .register-card::before { content: ''; position: absolute; top: 0; left: 10%; right: 10%; height: 2px; background: linear-gradient(90deg, transparent, var(--clr-neon), transparent); }
    .register-card::after  { content: ''; position: absolute; bottom: 0; right: 0; width: 160px; height: 160px; background: radial-gradient(circle at 100% 100%, rgba(52,211,130,0.07) 0%, transparent 65%); }

    /* ---- Brand ---- */
    .card-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 1.8rem; }
    .brand-icon { width: 40px; height: 40px; background: linear-gradient(135deg, var(--clr-green-mid), var(--clr-neon)); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: var(--clr-bg); box-shadow: 0 0 16px var(--clr-neon-glow); flex-shrink: 0; }
    .brand-text-sm { font-size: 1.1rem; font-weight: 800; color: #fff; }
    .brand-text-sm span { color: var(--clr-neon); }
    .card-title-group { margin-bottom: 2rem; }
    .card-headline { font-size: 1.6rem; font-weight: 800; color: #fff; letter-spacing: -0.5px; line-height: 1.2; margin-bottom: 0.35rem; }
    .card-sub { font-size: 0.86rem; color: var(--clr-text-muted); }

    /* Step indicator */
    .step-indicator { display: flex; align-items: center; gap: 6px; margin-bottom: 2rem; }
    .step-dot { width: 28px; height: 4px; border-radius: 4px; background: rgba(52,211,130,0.15); transition: var(--transition); }
    .step-dot.active { background: var(--clr-neon); box-shadow: 0 0 8px var(--clr-neon-glow); }

    /* ---- Inputs ---- */
    .input-label { display: block; font-size: 0.76rem; font-weight: 600; color: var(--clr-text-muted); text-transform: uppercase; letter-spacing: 0.7px; margin-bottom: 0.4rem; }
    .input-wrapper { position: relative; margin-bottom: 1.1rem; }
    .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--clr-text-muted); font-size: 0.95rem; pointer-events: none; transition: var(--transition); z-index: 2; }
    .form-input {
      width: 100%; background: var(--clr-input-bg); border: 1.5px solid rgba(52,211,130,0.15);
      border-radius: var(--radius-input); color: var(--clr-text); font-family: var(--font-main);
      font-size: 0.93rem; padding: 0.76rem 1rem 0.76rem 2.6rem; transition: var(--transition); outline: none; -webkit-appearance: none;
    }
    .form-input::placeholder { color: rgba(122,173,150,0.4); }
    .form-input:focus { border-color: var(--clr-neon); background: rgba(5,20,14,0.85); box-shadow: 0 0 0 3px rgba(52,211,130,0.1), 0 0 16px rgba(52,211,130,0.12); }
    .form-input:focus ~ .input-icon { color: var(--clr-neon); }

    .form-select-agro {
      width: 100%; background: var(--clr-input-bg); border: 1.5px solid rgba(52,211,130,0.15);
      border-radius: var(--radius-input); color: var(--clr-text); font-family: var(--font-main);
      font-size: 0.93rem; padding: 0.76rem 2.5rem 0.76rem 2.6rem; transition: var(--transition); outline: none; appearance: none; -webkit-appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%237aad96' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat; background-position: right 14px center;
    }
    .form-select-agro:focus { border-color: var(--clr-neon); box-shadow: 0 0 0 3px rgba(52,211,130,0.1), 0 0 16px rgba(52,211,130,0.12); }
    .form-select-agro option { background: #0a1a12; color: var(--clr-text); }

    .toggle-pass { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--clr-text-muted); font-size: 0.95rem; cursor: pointer; padding: 4px; transition: var(--transition); z-index: 2; }
    .toggle-pass:hover { color: var(--clr-neon); }

    /* Strength meter */
    .strength-meter { display: flex; gap: 5px; margin-top: 8px; }
    .strength-bar { flex: 1; height: 3px; background: rgba(52,211,130,0.1); border-radius: 3px; transition: var(--transition); }
    .strength-bar.weak   { background: #ff6b6b; }
    .strength-bar.fair   { background: #ffd482; }
    .strength-bar.strong { background: var(--clr-neon); box-shadow: 0 0 6px var(--clr-neon-glow); }
    .strength-label { font-size: 0.7rem; color: var(--clr-text-muted); margin-top: 4px; }
    .input-hint { font-size: 0.71rem; color: rgba(122,173,150,0.5); margin-top: 5px; }

    /* Section divider */
    .section-divider { display: flex; align-items: center; gap: 10px; margin: 1.5rem 0 1.3rem; }
    .section-divider-line { flex: 1; height: 1px; background: rgba(52,211,130,0.1); }
    .section-divider-text { font-size: 0.7rem; color: rgba(122,173,150,0.5); text-transform: uppercase; letter-spacing: 0.8px; white-space: nowrap; }

    /* ---- Terms ---- */
    .terms-wrap { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 1.6rem; padding: 1rem 1.1rem; background: rgba(52,211,130,0.04); border: 1px solid rgba(52,211,130,0.1); border-radius: 12px; transition: var(--transition); }
    .terms-wrap:focus-within { border-color: rgba(52,211,130,0.25); }
    .custom-check { position: relative; width: 20px; height: 20px; flex-shrink: 0; margin-top: 1px; }
    .custom-check input { opacity: 0; position: absolute; inset: 0; cursor: pointer; margin: 0; }
    .check-box { position: absolute; inset: 0; background: var(--clr-input-bg); border: 1.5px solid rgba(52,211,130,0.2); border-radius: 5px; transition: var(--transition); display: flex; align-items: center; justify-content: center; pointer-events: none; }
    .check-box i { font-size: 0.7rem; color: var(--clr-bg); opacity: 0; transition: var(--transition); }
    .custom-check input:checked ~ .check-box { background: var(--clr-neon); border-color: var(--clr-neon); box-shadow: 0 0 10px var(--clr-neon-glow); }
    .custom-check input:checked ~ .check-box i { opacity: 1; }
    .terms-text { font-size: 0.82rem; color: var(--clr-text-muted); line-height: 1.6; }
    .terms-text a { color: var(--clr-neon); text-decoration: none; font-weight: 600; transition: var(--transition); }
    .terms-text a:hover { color: var(--clr-neon-bright); }

    /* ---- Submit ---- */
    .btn-submit {
      width: 100%; padding: 0.95rem;
      background: linear-gradient(135deg, var(--clr-green-mid) 0%, var(--clr-neon) 100%);
      border: none; border-radius: var(--radius-btn); color: var(--clr-bg); font-family: var(--font-main);
      font-size: 1rem; font-weight: 700; letter-spacing: 0.3px; cursor: pointer; position: relative;
      overflow: hidden; transition: var(--transition); box-shadow: 0 6px 28px rgba(52,211,130,0.35);
      display: flex; align-items: center; justify-content: center; gap: 9px; margin-bottom: 0.4rem;
    }
    .btn-submit::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, var(--clr-neon) 0%, var(--clr-neon-bright) 100%); opacity: 0; transition: var(--transition); }
    .btn-submit:hover::before { opacity: 1; }
    .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(52,211,130,0.55); }
    .btn-submit:active { transform: translateY(-1px); }
    .btn-submit > * { position: relative; z-index: 1; }
    .btn-submit:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

    /* ---- Bottom link ---- */
    .bottom-link { text-align: center; font-size: 0.87rem; color: var(--clr-text-muted); margin-top: 1.3rem; }
    .bottom-link a { color: var(--clr-neon); text-decoration: none; font-weight: 600; transition: var(--transition); }
    .bottom-link a:hover { color: var(--clr-neon-bright); text-shadow: 0 0 10px var(--clr-neon-glow); }

    /* ---- Status ---- */
    .status-msg { display: none; align-items: center; gap: 8px; padding: 0.7rem 1rem; border-radius: 10px; font-size: 0.84rem; margin-bottom: 1.2rem; font-weight: 500; }
    .status-msg.error   { background: rgba(255,107,107,0.1); border: 1px solid rgba(255,107,107,0.25); color: #ff8e8e; display: flex; }
    .status-msg.success { background: rgba(52,211,130,0.1);  border: 1px solid rgba(52,211,130,0.25);  color: var(--clr-neon); display: flex; }

    /* ---- Footer ---- */
    .page-footer { position: relative; z-index: 1; text-align: center; padding: 1.2rem; }
    .page-footer p { font-size: 0.75rem; color: rgba(122,173,150,0.38); }
    .page-footer p span { color: rgba(52,211,130,0.5); }

    @media (max-width: 600px) { .register-card { padding: 2rem 1.4rem; } .card-headline { font-size: 1.35rem; } }
  </style>
</head>
<body>

  <div class="bg-scene" aria-hidden="true">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="scan-line"></div>
  </div>

  <main class="register-wrapper">
    <div class="register-card">

      <!-- Brand — vuelve al index -->
      <div class="card-brand">
        <!-- ✅ Ruta: public/views/auth/ → public/index.php -->
        <a href="../../index.php" class="d-flex align-items-center gap-2 text-decoration-none">
          <div class="brand-icon"><i class="bi bi-diagram-3-fill"></i></div>
          <span class="brand-text-sm">Agro<span>Stock</span> <span style="font-weight:400;font-size:0.75em;opacity:0.65;">360</span></span>
        </a>
      </div>

      <div class="card-title-group">
        <h1 class="card-headline">Crea tu cuenta <span style="color:var(--clr-neon);">Agro-Tech</span> 🌱</h1>
        <p class="card-sub">Únete a la red de distribuidores agrícolas más avanzada de la región.</p>
      </div>

      <div class="step-indicator" aria-label="Progreso del formulario">
        <div class="step-dot active" id="step1Dot"></div>
        <div class="step-dot" id="step2Dot"></div>
        <div class="step-dot" id="step3Dot"></div>
      </div>

      <div class="status-msg" id="statusMsg" role="alert">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span id="statusText"></span>
      </div>

      <form id="registerForm" method="POST" novalidate>

        <!-- Datos Personales -->
          
        <div class="section-divider">
          <div class="section-divider-line"></div>
          <span class="section-divider-text"><i class="bi bi-person-fill me-1"></i>Datos Personales</span>
          <div class="section-divider-line"></div>
        </div>

        <div class="row g-3">
          <div class="col-12">
            <label class="input-label" for="fullName"><i class="bi bi-person me-1"></i>Nombre Completo</label>
            <div class="input-wrapper">
              <i class="bi bi-person-fill input-icon"></i>
              <input type="text" id="fullName" name="full_name" class="form-input" placeholder="Juan Andrés Martínez" required minlength="3" autocomplete="name" />
            </div>
          </div>
          <div class="col-md-6 col-12">
            <label class="input-label" for="email"><i class="bi bi-envelope me-1"></i>Correo Corporativo</label>
            <div class="input-wrapper">
              <i class="bi bi-envelope-fill input-icon"></i>
              <input type="email" id="email" name="email" class="form-input" placeholder="juan@agroempresa.com" required autocomplete="email" />
            </div>
          </div>
        </div> 
          
        <!-- Seguridad -->
        <div class="section-divider">
          <div class="section-divider-line"></div>
          <span class="section-divider-text"><i class="bi bi-lock-fill me-1"></i>Seguridad de Acceso</span>
          <div class="section-divider-line"></div>
        </div>

        <div class="row g-3">
          <div class="col-md-6 col-12">
            <label class="input-label" for="password"><i class="bi bi-lock me-1"></i>Contraseña</label>
            <div class="input-wrapper">
              <i class="bi bi-lock-fill input-icon"></i>
              <input type="password" id="password" name="password" class="form-input" placeholder="••••••••••" required minlength="8" autocomplete="new-password" />
              <button type="button" class="toggle-pass" id="togglePass1" aria-label="Mostrar contraseña"><i class="bi bi-eye-fill" id="eye1"></i></button>
            </div>
            <div class="strength-meter" id="strengthMeter" aria-hidden="true">
              <div class="strength-bar" id="sb1"></div>
              <div class="strength-bar" id="sb2"></div>
              <div class="strength-bar" id="sb3"></div>
              <div class="strength-bar" id="sb4"></div>
            </div>
            <div class="strength-label" id="strengthLabel"></div>
            <div class="input-hint">Mínimo 8 caracteres con mayúsculas, números y símbolos.</div>
          </div>
          <div class="col-md-6 col-12">
            <label class="input-label" for="confirmPassword"><i class="bi bi-lock me-1"></i>Confirmar Contraseña</label>
            <div class="input-wrapper">
              <i class="bi bi-lock-fill input-icon"></i>
              <input type="password" id="confirmPassword" name="confirm_password" class="form-input" placeholder="••••••••••" required autocomplete="new-password" />
              <button type="button" class="toggle-pass" id="togglePass2" aria-label="Mostrar confirmación"><i class="bi bi-eye-fill" id="eye2"></i></button>
            </div>
            <div class="input-hint" id="matchHint"></div>
          </div>
        </div>

        <!-- Términos -->
        <div class="terms-wrap mt-3">
          <div class="custom-check">
            <input type="checkbox" id="terms" name="terms" required />
            <span class="check-box"><i class="bi bi-check-lg"></i></span>
          </div>
          <label for="terms" class="terms-text mb-0" style="cursor: pointer;">
            Acepto los <a href="#" id="termsLink">Términos de Licencia</a> y las <a href="#" id="privacyLink">Políticas de Privacidad</a> de la plataforma AgroStock 360.
          </label>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
          <i class="bi bi-rocket-takeoff-fill"></i>
          <span>Crear Cuenta Agro-Tech</span>
          <i class="bi bi-arrow-right"></i>
        </button>

      </form>

      <div class="bottom-link">
        <!-- ✅ Rutas: mismo directorio public/views/auth/ -->
        ¿Ya tienes cuenta? <a href="login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Iniciar sesión</a>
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
            window.location.href = 'login.php';
          }, 2000);
        }
      });
    <?php endif; ?>

    // Toggle password
    function setupToggle(btnId, inputId, iconId) {
      document.getElementById(btnId).addEventListener('click', () => {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        const hide  = input.type === 'password';
        input.type  = hide ? 'text' : 'password';
        icon.className = hide ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill';
      });
    }
    setupToggle('togglePass1', 'password', 'eye1');
    setupToggle('togglePass2', 'confirmPassword', 'eye2');

    // Strength meter
    const passwordInput = document.getElementById('password');
    const bars  = ['sb1','sb2','sb3','sb4'].map(id => document.getElementById(id));
    const label = document.getElementById('strengthLabel');
    passwordInput.addEventListener('input', () => {
      const val = passwordInput.value;
      let score = 0;
      if (val.length >= 8)           score++;
      if (/[A-Z]/.test(val))         score++;
      if (/[0-9]/.test(val))         score++;
      if (/[^A-Za-z0-9]/.test(val))  score++;
      const levels = ['','weak','fair','fair','strong'];
      const labels = ['','Débil','Regular','Buena','Fuerte 🔒'];
      const colors = ['','#ff6b6b','#ffd482','#ffd482','#34d382'];
      bars.forEach((bar, i) => { bar.className = 'strength-bar' + (i < score ? ' ' + levels[score] : ''); });
      label.textContent = val.length ? labels[score] : '';
      label.style.color = val.length ? colors[score] : '';
    });

    // Confirm match
    const confirmInput = document.getElementById('confirmPassword');
    const matchHint    = document.getElementById('matchHint');
    confirmInput.addEventListener('input', () => {
      if (!confirmInput.value) { matchHint.textContent = ''; return; }
      const ok = confirmInput.value === passwordInput.value;
      matchHint.textContent = ok ? '✓ Las contraseñas coinciden' : '✗ Las contraseñas no coinciden';
      matchHint.style.color = ok ? 'var(--clr-neon)' : '#ff8e8e';
    });

    // Step dots
    document.getElementById('registerForm').addEventListener('input', () => {
      const email = document.getElementById('email').value;
      const pass  = passwordInput.value;
      const terms = document.getElementById('terms').checked;
      document.getElementById('step1Dot').classList.toggle('active', !!email);
      document.getElementById('step2Dot').classList.toggle('active', !!pass);
      document.getElementById('step3Dot').classList.toggle('active', !!terms);
    });

    // Submit validation
    const registerForm = document.getElementById('registerForm');
    const submitBtn    = document.getElementById('submitBtn');
    registerForm.addEventListener('submit', (e) => {
      const fullName = document.getElementById('fullName').value.trim();
      const email    = document.getElementById('email').value.trim();
      const pass     = passwordInput.value;
      const confirm  = confirmInput.value;
      const terms    = document.getElementById('terms').checked;
      if (!fullName || !email || !pass || !confirm) {
        e.preventDefault(); showStatus('error', 'Por favor completa todos los campos del formulario.'); return;
      }
      if (pass !== confirm) { e.preventDefault(); showStatus('error', 'Las contraseñas no coinciden.'); return; }
      if (pass.length < 8)  { e.preventDefault(); showStatus('error', 'La contraseña debe tener al menos 8 caracteres.'); return; }
      if (!terms) { e.preventDefault(); showStatus('error', 'Debes aceptar los Términos y Políticas para continuar.'); return; }
      submitBtn.disabled = true;
      submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span><span>Creando tu cuenta...</span>`;
    });

    function showStatus(type, msg) {
      const el = document.getElementById('statusMsg');
      el.className = 'status-msg ' + type;
      document.getElementById('statusText').textContent = msg;
      el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    document.getElementById('termsLink').addEventListener('click',   e => { e.preventDefault(); alert('Términos de licencia — Próximamente.'); });
    document.getElementById('privacyLink').addEventListener('click',  e => { e.preventDefault(); alert('Política de privacidad — Próximamente.'); });
  </script>
</body>
</html>
