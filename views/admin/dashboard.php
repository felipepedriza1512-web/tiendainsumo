<?php require_once '../layouts/header.php'; ?>
<?php require_once '../layouts/sidebar.php'; ?>

<!-- TOPBAR -->
<div class="topbar">
    <h1 class="topbar-title">Dashboard Administrador</h1>
    
    <div class="topbar-user">
        <div class="user-avatar">
            <i class="bi bi-person-fill"></i>
        </div>
        <div class="user-info">
            <p class="user-role">Administrador</p>
            <p class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Ruben Dario Delgado Cruz'); ?></p>
            <a href="../../controlers/auth/logout.php" class="btn-logout"><i class="bi bi-box-arrow-right"></i> Salir</a>
        </div>
    </div>
</div>

<div class="main-content">
    
    <!-- TARJETAS SUPERIORES -->
    <div class="row g-4 mb-4">
        <!-- Clientes -->
        <div class="col-md-3">
            <div class="card-custom d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 55px; height: 55px; background-color: #e0f2fe; color: #0284c7; font-size: 1.6rem;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted" style="font-size: 0.9rem; font-weight: 500;">Clientes</p>
                    <h3 class="mb-0 fw-bold" style="color: #1e293b;">3</h3>
                </div>
            </div>
        </div>
        
        <!-- Vendedores -->
        <div class="col-md-3">
            <div class="card-custom d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 55px; height: 55px; background-color: #f3e8ff; color: #9333ea; font-size: 1.6rem;">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted" style="font-size: 0.9rem; font-weight: 500;">Vendedores</p>
                    <h3 class="mb-0 fw-bold" style="color: #1e293b;">1</h3>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="col-md-3">
            <div class="card-custom d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 55px; height: 55px; background-color: #dcfce7; color: #16a34a; font-size: 1.6rem;">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted" style="font-size: 0.9rem; font-weight: 500;">Productos</p>
                    <h3 class="mb-0 fw-bold" style="color: #1e293b;">0</h3>
                </div>
            </div>
        </div>

        <!-- Pedidos -->
        <div class="col-md-3">
            <div class="card-custom d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 55px; height: 55px; background-color: #ffedd5; color: #ea580c; font-size: 1.6rem;">
                    <i class="bi bi-cart-fill"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted" style="font-size: 0.9rem; font-weight: 500;">Pedidos</p>
                    <h3 class="mb-0 fw-bold" style="color: #1e293b;">0</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN INFERIOR -->
    <div class="row g-4">
        <!-- Accesos Rápidos -->
        <div class="col-md-6">
            <div class="card-custom">
                <h4 class="card-title-custom">Accesos Rápidos</h4>
                
                <div class="row g-3">
                    <div class="col-6">
                        <a href="#" class="btn btn-quick text-dark w-100 d-flex flex-column align-items-center justify-content-center py-4">
                            <i class="bi bi-person-plus-fill mb-2" style="font-size: 1.8rem; color: #2563eb;"></i>
                            <span class="fw-semibold">Nuevo Usuario</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn btn-quick text-dark w-100 d-flex flex-column align-items-center justify-content-center py-4">
                            <i class="bi bi-box-seam-fill mb-2" style="font-size: 1.8rem; color: #16a34a;"></i>
                            <span class="fw-semibold">Productos</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn btn-quick text-dark w-100 d-flex flex-column align-items-center justify-content-center py-4">
                            <i class="bi bi-tags-fill mb-2" style="font-size: 1.8rem; color: #9333ea;"></i>
                            <span class="fw-semibold">Categorías</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn btn-quick text-dark w-100 d-flex flex-column align-items-center justify-content-center py-4">
                            <i class="bi bi-cart-fill mb-2" style="font-size: 1.8rem; color: #ea580c;"></i>
                            <span class="fw-semibold">Ventas</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estado del Sistema -->
        <div class="col-md-6">
            <div class="card-custom">
                <h4 class="card-title-custom">Estado del Sistema</h4>
                
                <ul class="list-group list-group-flush mt-2">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-2 py-4 border-bottom">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-circle-fill me-3" style="font-size: 0.5rem; color: #16a34a;"></i>
                            <span class="fw-semibold text-dark">Base de Datos</span>
                        </div>
                        <span class="badge rounded-pill" style="background-color: #f0fdf4; color: #16a34a; font-weight: 700; font-size: 0.8rem; padding: 6px 12px; border: 1px solid #dcfce7; letter-spacing: 0.5px;">CONECTADO</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-2 py-4 border-bottom">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-clock-fill me-3 text-muted" style="font-size: 1.1rem;"></i>
                            <span class="fw-semibold text-dark">Hora del Servidor</span>
                        </div>
                        <span class="text-muted fw-medium" id="realtime-clock" style="font-size: 0.95rem;">Cargando...</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-2 py-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-shield-fill-check me-3 text-muted" style="font-size: 1.2rem;"></i>
                            <span class="fw-semibold text-dark">Nivel de Acceso</span>
                        </div>
                        <span class="fw-bold text-primary" style="font-size: 0.9rem; letter-spacing: 0.5px; color: #1a56db !important;">ADMINISTRADOR</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>

<?php require_once '../layouts/footer.php'; ?>
