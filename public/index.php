<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="AgroStock 360 — Plataforma de gestión de inventario, ventas y analíticas predictivas para el sector agrícola. Control total de insumos en tiempo real." />
  <title>AgroStock 360 | El Futuro del Control Agrícola</title>

  <!-- Bootstrap 5 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    /* ===========================
       DESIGN TOKENS & ROOT
    =========================== */
    :root {
      --clr-bg:          #050d0a;
      --clr-bg2:         #081410;
      --clr-surface:     rgba(10, 30, 22, 0.65);
      --clr-glass:       rgba(16, 48, 34, 0.55);
      --clr-glass-border:rgba(52, 211, 130, 0.25);
      --clr-green-deep:  #0a4d2e;
      --clr-green-mid:   #12874e;
      --clr-neon:        #34d382;
      --clr-neon-bright: #6fffa8;
      --clr-neon-glow:   rgba(52, 211, 130, 0.45);
      --clr-accent:      #00ffa3;
      --clr-text:        #d4f0e4;
      --clr-text-muted:  #7aad96;
      --clr-white:       #ffffff;
      --font-main:       'Outfit', sans-serif;
      --font-mono:       'Space Grotesk', sans-serif;
      --radius-card:     20px;
      --radius-btn:      50px;
      --blur-glass:      blur(18px);
      --transition:      all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }

    body {
      font-family: var(--font-main);
      background-color: var(--clr-bg);
      color: var(--clr-text);
      overflow-x: hidden;
      line-height: 1.7;
    }

    /* Grid background */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(52,211,130,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(52,211,130,0.04) 1px, transparent 1px);
      background-size: 60px 60px;
      z-index: 0;
      pointer-events: none;
    }
    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 20% 10%, rgba(10,77,46,0.45) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 80% 85%, rgba(18,135,78,0.3) 0%, transparent 55%);
      z-index: 0;
      pointer-events: none;
    }
    section, nav, footer { position: relative; z-index: 1; }

    /* Glassmorphism */
    .glass {
      background: var(--clr-glass);
      backdrop-filter: var(--blur-glass);
      -webkit-backdrop-filter: var(--blur-glass);
      border: 1px solid var(--clr-glass-border);
      border-radius: var(--radius-card);
    }

    /* Neon text */
    .neon-text { color: var(--clr-neon); text-shadow: 0 0 8px var(--clr-neon), 0 0 20px var(--clr-neon-glow); }
    .gradient-text {
      background: linear-gradient(135deg, var(--clr-neon-bright) 0%, var(--clr-accent) 60%, #34d382 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* ===========================
       NAVBAR
    =========================== */
    .navbar-agro {
      padding: 1rem 0;
      background: rgba(5, 13, 10, 0.82);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(52, 211, 130, 0.12);
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: var(--transition);
    }
    .navbar-agro.scrolled {
      padding: 0.65rem 0;
      background: rgba(5, 13, 10, 0.96);
      border-bottom-color: rgba(52, 211, 130, 0.22);
    }
    .navbar-brand-agro {
      display: flex; align-items: center; gap: 10px; text-decoration: none;
    }
    .brand-icon {
      width: 40px; height: 40px;
      background: linear-gradient(135deg, var(--clr-green-mid), var(--clr-neon));
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem; color: var(--clr-bg);
      box-shadow: 0 0 16px var(--clr-neon-glow);
    }
    .brand-text { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.5px; color: var(--clr-white); }
    .brand-text span { color: var(--clr-neon); }

    .nav-link-agro {
      color: var(--clr-text-muted) !important;
      font-weight: 500; font-size: 0.9rem;
      padding: 0.5rem 1rem !important;
      border-radius: 8px; transition: var(--transition); letter-spacing: 0.3px;
    }
    .nav-link-agro:hover { color: var(--clr-neon) !important; background: rgba(52,211,130,0.08); }

    /* ===========================
       BUTTONS
    =========================== */
    .btn-neon {
      background: linear-gradient(135deg, var(--clr-green-mid) 0%, var(--clr-neon) 100%);
      color: var(--clr-bg) !important; border: none; border-radius: var(--radius-btn);
      font-weight: 700; font-size: 0.9rem; padding: 0.6rem 1.6rem; letter-spacing: 0.3px;
      transition: var(--transition); box-shadow: 0 4px 20px rgba(52,211,130,0.3);
      position: relative; overflow: hidden; text-decoration: none;
      display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-neon::before {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(135deg, var(--clr-neon) 0%, var(--clr-neon-bright) 100%);
      opacity: 0; transition: var(--transition);
    }
    .btn-neon:hover::before { opacity: 1; }
    .btn-neon:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(52,211,130,0.55); }
    .btn-neon > * { position: relative; z-index: 1; }

    .btn-outline-neon {
      background: transparent; color: var(--clr-neon) !important;
      border: 1.5px solid var(--clr-neon); border-radius: var(--radius-btn);
      font-weight: 600; font-size: 0.9rem; padding: 0.55rem 1.5rem; letter-spacing: 0.3px;
      transition: var(--transition); text-decoration: none;
      display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-outline-neon:hover {
      background: rgba(52,211,130,0.12); box-shadow: 0 0 20px var(--clr-neon-glow);
      transform: translateY(-2px);
    }

    /* ===========================
       HERO SECTION
    =========================== */
    .hero-section { min-height: 92vh; display: flex; align-items: center; padding: 5rem 0 4rem; overflow: hidden; }

    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(52,211,130,0.1); border: 1px solid rgba(52,211,130,0.3);
      border-radius: 50px; padding: 0.35rem 1rem;
      font-size: 0.78rem; font-weight: 600; color: var(--clr-neon);
      letter-spacing: 0.8px; text-transform: uppercase; margin-bottom: 1.5rem;
    }
    .hero-badge .dot {
      width: 7px; height: 7px; background: var(--clr-neon); border-radius: 50%;
      animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
      0%, 100% { box-shadow: 0 0 0 0 rgba(52,211,130,0.7); }
      50%       { box-shadow: 0 0 0 6px rgba(52,211,130,0); }
    }

    .hero-title {
      font-size: clamp(2.4rem, 5.5vw, 4rem); font-weight: 900;
      line-height: 1.1; letter-spacing: -1.5px; color: var(--clr-white); margin-bottom: 1.4rem;
    }
    .hero-desc { font-size: 1.05rem; color: var(--clr-text-muted); max-width: 500px; margin-bottom: 2.2rem; line-height: 1.8; }

    .hero-stats { display: flex; gap: 2rem; margin-top: 2.8rem; flex-wrap: wrap; }
    .stat-item { display: flex; flex-direction: column; gap: 2px; }
    .stat-number { font-size: 1.6rem; font-weight: 800; color: var(--clr-neon); font-family: var(--font-mono); line-height: 1; }
    .stat-label  { font-size: 0.75rem; color: var(--clr-text-muted); text-transform: uppercase; letter-spacing: 0.8px; }

    /* Dashboard mockup */
    .dashboard-mockup { position: relative; padding: 1.5rem; }
    .mock-window {
      background: rgba(8, 25, 18, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(52,211,130,0.2);
      border-radius: 18px; overflow: hidden; box-shadow: 0 30px 80px rgba(0,0,0,0.6), 0 0 60px rgba(52,211,130,0.07);
    }
    .mock-titlebar {
      background: rgba(10,30,22,0.9); padding: 0.75rem 1.2rem;
      display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(52,211,130,0.12);
    }
    .mock-dot { width: 10px; height: 10px; border-radius: 50%; }
    .mock-dot.red { background: #ff5f57; }
    .mock-dot.yel { background: #ffbd2e; }
    .mock-dot.grn { background: var(--clr-neon); box-shadow: 0 0 8px var(--clr-neon); }
    .mock-title-text { font-size: 0.75rem; font-family: var(--font-mono); color: var(--clr-text-muted); margin-left: 4px; }
    .mock-body { padding: 1.5rem; }

    .kpi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; margin-bottom: 1rem; }
    .kpi-card {
      background: rgba(52,211,130,0.07); border: 1px solid rgba(52,211,130,0.15);
      border-radius: 12px; padding: 0.85rem;
    }
    .kpi-icon { font-size: 1.1rem; color: var(--clr-neon); margin-bottom: 0.3rem; }
    .kpi-val  { font-size: 1.1rem; font-weight: 700; color: var(--clr-white); font-family: var(--font-mono); }
    .kpi-lbl  { font-size: 0.65rem; color: var(--clr-text-muted); text-transform: uppercase; letter-spacing: 0.6px; }

    .chart-area {
      background: rgba(52,211,130,0.04); border: 1px solid rgba(52,211,130,0.1);
      border-radius: 12px; padding: 1rem; margin-bottom: 1rem;
    }
    .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; }
    .chart-title  { font-size: 0.7rem; font-weight: 600; color: var(--clr-text-muted); text-transform: uppercase; letter-spacing: 0.6px; }
    .chart-badge  { font-size: 0.62rem; background: rgba(52,211,130,0.15); color: var(--clr-neon); padding: 2px 8px; border-radius: 20px; }
    .bars { display: flex; align-items: flex-end; gap: 6px; height: 70px; }
    .bar {
      flex: 1; border-radius: 4px 4px 0 0;
      background: linear-gradient(to top, var(--clr-green-mid), var(--clr-neon));
      opacity: 0.75; animation: barGrow 1.2s ease-out both; transform-origin: bottom;
    }
    @keyframes barGrow {
      from { transform: scaleY(0); opacity: 0; }
      to   { transform: scaleY(1); opacity: 0.75; }
    }
    .bar:nth-child(1) { height: 45%; animation-delay: 0.1s; }
    .bar:nth-child(2) { height: 72%; animation-delay: 0.2s; }
    .bar:nth-child(3) { height: 55%; animation-delay: 0.3s; }
    .bar:nth-child(4) { height: 90%; animation-delay: 0.4s; background: linear-gradient(to top, var(--clr-neon), var(--clr-neon-bright)); opacity: 1; box-shadow: 0 0 12px var(--clr-neon-glow); }
    .bar:nth-child(5) { height: 65%; animation-delay: 0.5s; }
    .bar:nth-child(6) { height: 80%; animation-delay: 0.6s; }
    .bar:nth-child(7) { height: 58%; animation-delay: 0.7s; }

    .activity-list { display: flex; flex-direction: column; gap: 0.5rem; }
    .activity-item {
      display: flex; align-items: center; gap: 10px;
      background: rgba(52,211,130,0.04); border: 1px solid rgba(52,211,130,0.08);
      border-radius: 8px; padding: 0.55rem 0.75rem;
    }
    .activity-icon { width: 28px; height: 28px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; flex-shrink: 0; }
    .activity-icon.green { background: rgba(52,211,130,0.15); color: var(--clr-neon); }
    .activity-icon.blue  { background: rgba(52,130,255,0.15); color: #82b4ff; }
    .activity-icon.amber { background: rgba(255,180,52,0.15); color: #ffd482; }
    .activity-text { font-size: 0.65rem; color: var(--clr-text-muted); line-height: 1.3; flex: 1; }
    .activity-time { font-size: 0.6rem; color: rgba(122,173,150,0.5); font-family: var(--font-mono); flex-shrink: 0; }

    .glow-orb { position: absolute; border-radius: 50%; filter: blur(70px); z-index: -1; pointer-events: none; }
    .glow-orb-1 { width: 280px; height: 280px; background: rgba(18,135,78,0.35); top: -60px; right: -60px; }
    .glow-orb-2 { width: 200px; height: 200px; background: rgba(52,211,130,0.2); bottom: 0; left: -40px; }

    /* ===========================
       FEATURES SECTION
    =========================== */
    .features-section { padding: 6rem 0; }
    .section-badge { display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--clr-neon); margin-bottom: 0.75rem; }
    .section-title { font-size: clamp(1.9rem, 3.5vw, 2.8rem); font-weight: 800; color: var(--clr-white); letter-spacing: -0.8px; line-height: 1.2; margin-bottom: 1rem; }
    .section-desc  { color: var(--clr-text-muted); font-size: 1rem; max-width: 560px; margin: 0 auto 3.5rem; }

    .feature-card {
      background: var(--clr-glass); backdrop-filter: var(--blur-glass); -webkit-backdrop-filter: var(--blur-glass);
      border: 1px solid var(--clr-glass-border); border-radius: var(--radius-card);
      padding: 2.2rem 2rem; transition: var(--transition); height: 100%; position: relative; overflow: hidden; cursor: default;
    }
    .feature-card::before {
      content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, transparent, var(--clr-neon), transparent); opacity: 0; transition: var(--transition);
    }
    .feature-card:hover { transform: translateY(-8px); border-color: rgba(52,211,130,0.45); box-shadow: 0 20px 60px rgba(0,0,0,0.4), 0 0 40px rgba(52,211,130,0.1); }
    .feature-card:hover::before { opacity: 1; }

    .feature-icon-wrap { width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 1.4rem; }
    .feature-icon-wrap.green { background: linear-gradient(135deg, rgba(18,135,78,0.4), rgba(52,211,130,0.2)); color: var(--clr-neon); box-shadow: 0 0 20px rgba(52,211,130,0.2); }
    .feature-icon-wrap.teal  { background: linear-gradient(135deg, rgba(0,180,150,0.3), rgba(52,211,180,0.15)); color: #34d3c8; box-shadow: 0 0 20px rgba(52,211,180,0.2); }
    .feature-icon-wrap.lime  { background: linear-gradient(135deg, rgba(120,200,50,0.3), rgba(160,230,80,0.15)); color: #a0e650; box-shadow: 0 0 20px rgba(160,230,80,0.2); }

    .feature-title { font-size: 1.15rem; font-weight: 700; color: var(--clr-white); margin-bottom: 0.7rem; letter-spacing: -0.3px; }
    .feature-desc  { font-size: 0.88rem; color: var(--clr-text-muted); line-height: 1.75; }
    .feature-tags  { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 1.4rem; }
    .feature-tag {
      font-size: 0.68rem; padding: 3px 10px; border-radius: 20px;
      background: rgba(52,211,130,0.08); border: 1px solid rgba(52,211,130,0.15);
      color: var(--clr-neon); font-weight: 500; letter-spacing: 0.3px;
    }

    /* ===========================
       STEPS SECTION
    =========================== */
    .steps-section { padding: 6rem 0; }
    .step-item { display: flex; align-items: flex-start; gap: 1.5rem; margin-bottom: 3rem; position: relative; }
    .step-item:not(:last-child)::after {
      content: ''; position: absolute; left: 27px; top: 56px;
      width: 2px; height: calc(100% + 0.5rem);
      background: linear-gradient(to bottom, var(--clr-neon), transparent); opacity: 0.3;
    }
    .step-num {
      width: 54px; height: 54px; flex-shrink: 0; border-radius: 14px;
      background: rgba(52,211,130,0.1); border: 1.5px solid rgba(52,211,130,0.3);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem; font-weight: 800; color: var(--clr-neon); font-family: var(--font-mono);
    }
    .step-content-title { font-size: 1.05rem; font-weight: 700; color: var(--clr-white); margin-bottom: 0.3rem; }
    .step-content-desc  { font-size: 0.87rem; color: var(--clr-text-muted); }

    /* ===========================
       CTA SECTION
    =========================== */
    .cta-section { padding: 5rem 0; }
    .cta-banner {
      background: linear-gradient(135deg, rgba(10,77,46,0.7) 0%, rgba(18,135,78,0.4) 50%, rgba(10,77,46,0.7) 100%);
      backdrop-filter: blur(20px); border: 1px solid rgba(52,211,130,0.3);
      border-radius: 24px; padding: 4rem 3rem; text-align: center; position: relative; overflow: hidden;
    }
    .cta-banner::before {
      content: ''; position: absolute; inset: 0;
      background: radial-gradient(ellipse 70% 60% at 50% 50%, rgba(52,211,130,0.08) 0%, transparent 70%);
    }
    .cta-banner > * { position: relative; z-index: 1; }
    .cta-title { font-size: clamp(1.8rem, 3.5vw, 2.8rem); font-weight: 900; color: var(--clr-white); letter-spacing: -0.8px; margin-bottom: 1rem; }
    .cta-desc  { color: var(--clr-text-muted); font-size: 1rem; margin-bottom: 2.2rem; max-width: 520px; margin-left: auto; margin-right: auto; }

    /* ===========================
       FOOTER
    =========================== */
    footer { border-top: 1px solid rgba(52,211,130,0.1); padding: 2rem 0; text-align: center; }
    footer p { font-size: 0.83rem; color: rgba(122,173,150,0.55); margin: 0; }
    footer p span { color: var(--clr-neon); }

    /* Navbar toggler */
    .navbar-toggler { border: 1px solid rgba(52,211,130,0.3) !important; padding: 0.35rem 0.65rem !important; }
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2852%2C211%2C130%2C0.85%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    /* Scroll animations */
    .fade-up { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease, transform 0.6s ease; }
    .fade-up.visible { opacity: 1; transform: translateY(0); }

    /* Responsive */
    @media (max-width: 991.98px) {
      .hero-section { min-height: auto; padding: 3.5rem 0 3rem; }
      .hero-title { font-size: 2.2rem; }
      .dashboard-mockup { margin-top: 3rem; }
      .hero-stats { gap: 1.2rem; }
    }
    @media (max-width: 575.98px) {
      .kpi-grid { grid-template-columns: repeat(2, 1fr); }
      .cta-banner { padding: 3rem 1.5rem; }
    }
  </style>
</head>
<body>

  <!-- =====================
       NAVBAR
  ===================== -->
  <nav class="navbar-agro" id="mainNavbar">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between w-100">

        <a href="index.php" class="navbar-brand-agro">
          <div class="brand-icon"><i class="bi bi-diagram-3-fill"></i></div>
          <span class="brand-text">Agro<span>Stock</span> <span style="font-weight:400;font-size:0.8em;opacity:0.7;">360</span></span>
        </a>

        <div class="d-none d-lg-flex align-items-center gap-1">
          <a href="#caracteristicas" class="nav-link-agro"><i class="bi bi-grid-3x3-gap me-1"></i>Módulos</a>
          <a href="#como-funciona"    class="nav-link-agro"><i class="bi bi-lightning-charge me-1"></i>Cómo Funciona</a>
          <a href="#contacto"         class="nav-link-agro"><i class="bi bi-headset me-1"></i>Soporte</a>
        </div>

        <div class="d-none d-lg-flex align-items-center gap-2">
          <!-- ✅ RUTAS CORRECTAS desde public/ a views/auth/ (raíz) -->
          <a href="../views/auth/login.php"    class="btn-outline-neon" id="btn-ingresar"><i class="bi bi-box-arrow-in-right"></i> Ingresar</a>
          <a href="../views/auth/register.php" class="btn-neon"         id="btn-registro"><span><i class="bi bi-person-plus-fill"></i> Registrarse</span></a>
        </div>

        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>

      <div class="collapse navbar-collapse mt-3" id="mobileMenu">
        <div class="glass p-3 d-flex flex-column gap-2">
          <a href="#caracteristicas" class="nav-link-agro"><i class="bi bi-grid-3x3-gap me-2"></i>Módulos</a>
          <a href="#como-funciona"   class="nav-link-agro"><i class="bi bi-lightning-charge me-2"></i>Cómo Funciona</a>
          <a href="#contacto"        class="nav-link-agro"><i class="bi bi-headset me-2"></i>Soporte</a>
          <hr style="border-color:rgba(52,211,130,0.15);" />
          <!-- ✅ RUTAS CORRECTAS desde public/ a views/auth/ (raíz) -->
          <a href="../views/auth/login.php"    class="btn-outline-neon text-center justify-content-center"><i class="bi bi-box-arrow-in-right"></i> Ingresar</a>
          <a href="../views/auth/register.php" class="btn-neon text-center justify-content-center"><span><i class="bi bi-person-plus-fill"></i> Registrarse</span></a>
        </div>
      </div>
    </div>
  </nav>

  <!-- =====================
       HERO
  ===================== -->
  <section class="hero-section" id="hero">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="hero-badge"><span class="dot"></span>Sistema Agro-Tech v3.0 &bull; En Vivo</div>
          <h1 class="hero-title">
            El Futuro del<br />
            <span class="gradient-text">Control Agrícola</span><br />
            en tus Manos
          </h1>
          <p class="hero-desc">Domina tu inventario de insumos, optimiza tus ventas y anticipa la demanda con analítica predictiva avanzada. Todo desde un ecosistema diseñado para el campo del siglo XXI.</p>
          <div class="d-flex flex-wrap gap-3">
            <!-- ✅ RUTAS CORRECTAS desde public/ a views/auth/ (raíz) -->
            <a href="../views/auth/register.php" class="btn-neon" style="font-size:1rem;padding:0.75rem 2rem;" id="cta-registro">
              <span><i class="bi bi-rocket-takeoff-fill"></i> Comenzar Ahora</span>
            </a>
            <a href="../views/auth/login.php" class="btn-outline-neon" style="font-size:1rem;padding:0.72rem 2rem;" id="cta-ingresar">
              <i class="bi bi-play-circle"></i> Acceder al Sistema
            </a>
          </div>
          <div class="hero-stats">
            <div class="stat-item"><span class="stat-number">+2.4K</span><span class="stat-label">Productores Activos</span></div>
            <div class="stat-item"><span class="stat-number">98.7%</span><span class="stat-label">Uptime Garantizado</span></div>
            <div class="stat-item"><span class="stat-number">+47%</span><span class="stat-label">Eficiencia Promedio</span></div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="dashboard-mockup">
            <div class="glow-orb glow-orb-1"></div>
            <div class="glow-orb glow-orb-2"></div>
            <div class="mock-window">
              <div class="mock-titlebar">
                <div class="mock-dot red"></div>
                <div class="mock-dot yel"></div>
                <div class="mock-dot grn"></div>
                <span class="mock-title-text">AgroStock 360 &mdash; Dashboard Principal</span>
              </div>
              <div class="mock-body">
                <div class="kpi-grid">
                  <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-boxes"></i></div><div class="kpi-val">1,842</div><div class="kpi-lbl">Productos</div></div>
                  <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-cart-check-fill"></i></div><div class="kpi-val">$84.2K</div><div class="kpi-lbl">Ventas Hoy</div></div>
                  <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-exclamation-triangle-fill" style="color:#ffd482;"></i></div><div class="kpi-val" style="color:#ffd482;">12</div><div class="kpi-lbl">Stock Bajo</div></div>
                </div>
                <div class="chart-area">
                  <div class="chart-header">
                    <span class="chart-title">Ventas Semanales — Insumos</span>
                    <span class="chart-badge">+18.4% ▲</span>
                  </div>
                  <div class="bars">
                    <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
                    <div class="bar"></div><div class="bar"></div><div class="bar"></div>
                  </div>
                </div>
                <div class="activity-list">
                  <div class="activity-item">
                    <div class="activity-icon green"><i class="bi bi-plus-circle-fill"></i></div>
                    <div class="activity-text"><strong style="color:var(--clr-text);">Entrada:</strong> Fertilizante NPK 500 kg</div>
                    <div class="activity-time">02:14m</div>
                  </div>
                  <div class="activity-item">
                    <div class="activity-icon blue"><i class="bi bi-receipt-cutoff"></i></div>
                    <div class="activity-text"><strong style="color:var(--clr-text);">Venta:</strong> Agroquímico Folimax — $2,400</div>
                    <div class="activity-time">08:31m</div>
                  </div>
                  <div class="activity-item">
                    <div class="activity-icon amber"><i class="bi bi-bell-fill"></i></div>
                    <div class="activity-text"><strong style="color:var(--clr-text);">Alerta:</strong> Herbicida Glifosato &lt; mín.</div>
                    <div class="activity-time">14:02m</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =====================
       FEATURES
  ===================== -->
  <section class="features-section" id="caracteristicas">
    <div class="container">
      <div class="text-center mb-2 fade-up">
        <span class="section-badge"><i class="bi bi-hexagon-fill me-1"></i> Módulos del Sistema</span>
      </div>
      <h2 class="section-title text-center fade-up">Tecnología diseñada para el<br /><span class="gradient-text">Campo del Futuro</span></h2>
      <p class="section-desc text-center fade-up">Cada módulo está optimizado para el ciclo real del negocio agrícola: desde la bodega hasta la facturación final.</p>
      <div class="row g-4">
        <div class="col-lg-4 col-md-6 fade-up">
          <div class="feature-card">
            <div class="feature-icon-wrap green"><i class="bi bi-boxes"></i></div>
            <h3 class="feature-title">Control de Stock & Inventario</h3>
            <p class="feature-desc">Gestiona en tiempo real el inventario de semillas, fertilizantes y agroquímicos. Trazabilidad completa por lote, vencimiento y bodega con alertas automáticas.</p>
            <div class="feature-tags"><span class="feature-tag">Trazabilidad</span><span class="feature-tag">Código de Barras</span><span class="feature-tag">Multi-Bodega</span></div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 fade-up" style="transition-delay:0.1s">
          <div class="feature-card">
            <div class="feature-icon-wrap teal"><i class="bi bi-graph-up-arrow"></i></div>
            <h3 class="feature-title">Ventas & Facturación en Tiempo Real</h3>
            <p class="feature-desc">Punto de venta ágil con generación de facturas electrónicas, historial de transacciones y reportes de rentabilidad al instante.</p>
            <div class="feature-tags"><span class="feature-tag">Facturación E.</span><span class="feature-tag">POS Táctil</span><span class="feature-tag">Reportes PDF</span></div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 fade-up" style="transition-delay:0.2s">
          <div class="feature-card">
            <div class="feature-icon-wrap lime"><i class="bi bi-cpu-fill"></i></div>
            <h3 class="feature-title">Analíticas Predictivas de Cultivos</h3>
            <p class="feature-desc">Algoritmos de IA que predicen la demanda estacional de insumos e identifican tendencias para maximizar rentabilidad.</p>
            <div class="feature-tags"><span class="feature-tag">IA Predictiva</span><span class="feature-tag">Temporadas</span><span class="feature-tag">Dashboard Live</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =====================
       STEPS
  ===================== -->
  <section class="steps-section" id="como-funciona">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5">
          <span class="section-badge fade-up"><i class="bi bi-lightning-charge-fill me-1"></i> Proceso Simple</span>
          <h2 class="section-title fade-up">Tres pasos para dominar<br /><span class="gradient-text">tu inventario</span></h2>
          <p class="fade-up" style="color:var(--clr-text-muted);font-size:0.95rem;margin-bottom:2.5rem;">Implementación rápida, curva de aprendizaje mínima y resultados visibles desde el primer día.</p>
          <!-- ✅ RUTA CORRECTA -->
          <a href="../views/auth/register.php" class="btn-neon fade-up" id="step-cta"><span><i class="bi bi-arrow-right-circle-fill"></i> Empieza Gratis Hoy</span></a>
        </div>
        <div class="col-lg-7">
          <div class="step-item fade-up">
            <div class="step-num">01</div>
            <div><div class="step-content-title">Registra tu empresa y carga el inventario inicial</div><div class="step-content-desc">Importa tu catálogo desde Excel o ingrésalos manualmente. AgroStock 360 organiza automáticamente por categorías, lotes y bodegas.</div></div>
          </div>
          <div class="step-item fade-up" style="transition-delay:0.1s">
            <div class="step-num">02</div>
            <div><div class="step-content-title">Configura tus flujos de venta y precios</div><div class="step-content-desc">Define listas de precios por cliente, descuentos por volumen y políticas de crédito. Nuestro POS inteligente adapta cada transacción.</div></div>
          </div>
          <div class="step-item fade-up" style="transition-delay:0.2s">
            <div class="step-num">03</div>
            <div><div class="step-content-title">Analiza, decide y escala tu negocio</div><div class="step-content-desc">Los dashboards en tiempo real y reportes predictivos te dan la visión 360° para tomar decisiones basadas en datos.</div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =====================
       CTA BANNER
  ===================== -->
  <section class="cta-section" id="contacto">
    <div class="container">
      <div class="cta-banner fade-up">
        <p class="section-badge" style="color:var(--clr-neon-bright);"><i class="bi bi-rocket-takeoff-fill me-1"></i> Acceso Inmediato</p>
        <h2 class="cta-title">¿Listo para transformar la<br /><span class="gradient-text">gestión de tu agronegocio?</span></h2>
        <p class="cta-desc">Únete a más de 2,400 distribuidores de insumos que ya operan con AgroStock 360. Sin costos ocultos, sin contratos anuales.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <!-- ✅ RUTAS CORRECTAS desde public/ -->
          <a href="../views/auth/register.php" class="btn-neon" style="font-size:1rem;padding:0.8rem 2.2rem;" id="cta-bottom-registro">
            <span><i class="bi bi-person-plus-fill"></i> Crear Cuenta Gratis</span>
          </a>
          <a href="../views/auth/login.php" class="btn-outline-neon" style="font-size:1rem;padding:0.78rem 2.2rem;" id="cta-bottom-login">
            <i class="bi bi-box-arrow-in-right"></i> Ya Tengo Cuenta
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <p>&copy; 2025 <span>AgroStock 360</span> &mdash; Plataforma Agro-Tech de Gestión de Inventario y Ventas &bull; Todos los derechos reservados.</p>
    </div>
  </footer>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const navbar = document.getElementById('mainNavbar');
    window.addEventListener('scroll', () => { navbar.classList.toggle('scrolled', window.scrollY > 40); });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.12 });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
  </script>
</body>
</html>
