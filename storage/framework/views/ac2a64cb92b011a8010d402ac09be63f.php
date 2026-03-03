<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Expediente Unico'); ?> - Municipio de Tepeaca</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --wine: #6b1d3a;
            --wine-dark: #3c0f22;
            --wine-light: #8b2f52;
            --wine-muted: #f5eef0;
            --status-verified: #16a34a;
            --status-pending: #d97706;
            --status-expired: #dc2626;
        }
        body { font-family: 'Inter', sans-serif; background: #faf5f5; }
        /* Sidebar */
        .sidebar {
            width: 260px; min-height: 100vh; background: var(--wine-dark);
            position: fixed; left: 0; top: 0; z-index: 1040;
            transition: width 0.3s; overflow-y: auto;
        }
        .sidebar .brand {
            height: 56px; display: flex; align-items: center; gap: 12px;
            padding: 0 16px; border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand-icon {
            width: 32px; height: 32px; background: var(--wine-light);
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
        }
        .sidebar .brand-text { color: #fff; font-weight: 700; font-size: 14px; }
        .sidebar .brand-sub { color: rgba(255,255,255,0.5); font-size: 10px; }
        .sidebar .nav-section {
            padding: 8px 12px 4px; font-size: 10px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em;
            color: rgba(255,255,255,0.35);
        }
        .sidebar .nav-link {
            display: flex; align-items: center; gap: 10px; padding: 8px 12px;
            margin: 1px 8px; border-radius: 6px; color: rgba(255,255,255,0.8);
            font-size: 13px; font-weight: 500; transition: all 0.15s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: var(--wine-light); color: #fff;
        }
        .sidebar .nav-link i { font-size: 16px; width: 20px; text-align: center; }
        /* Content */
        .main-content { margin-left: 260px; min-height: 100vh; }
        .topbar {
            height: 56px; background: #fff; border-bottom: 1px solid #e5d5da;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px; position: sticky; top: 0; z-index: 1030;
        }
        .content-body { padding: 24px; }
        /* Cards with wine accent */
        .card-wine { border: 1px solid #e5d5da; border-radius: 8px; }
        .card-wine .card-header {
            background: rgba(107,29,58,0.05); border-bottom: 1px solid #e5d5da;
            font-weight: 600; font-size: 14px;
        }
        /* Buttons */
        .btn-wine {
            background: var(--wine); color: #fff; border: none;
        }
        .btn-wine:hover { background: var(--wine-light); color: #fff; }
        .btn-outline-wine {
            border: 1px solid var(--wine); color: var(--wine); background: transparent;
        }
        .btn-outline-wine:hover { background: var(--wine); color: #fff; }
        /* Status badges */
        .badge-verified { background: var(--status-verified); color: #fff; }
        .badge-pending  { background: var(--status-pending); color: #fff; }
        .badge-expired  { background: var(--status-expired); color: #fff; }
        /* Upload card */
        .upload-card {
            border: 1px solid #e5d5da; border-radius: 8px; padding: 16px;
            transition: all 0.15s;
        }
        .upload-card:hover { border-color: rgba(107,29,58,0.3); background: rgba(107,29,58,0.03); }
        .upload-btn {
            display: inline-flex; align-items: center; gap: 6px;
            border: 1px solid rgba(107,29,58,0.3); border-radius: 6px;
            padding: 4px 12px; font-size: 13px; font-weight: 500;
            color: var(--wine); background: #fff; cursor: pointer;
            transition: all 0.15s;
        }
        .upload-btn:hover { background: rgba(107,29,58,0.08); }
        .upload-btn input[type="file"] { display: none; }
        /* Number circle */
        .num-circle {
            width: 32px; height: 32px; border-radius: 50%;
            border: 2px solid #ccc; display: flex; align-items: center;
            justify-content: center; font-size: 13px; font-weight: 500; color: #888;
            flex-shrink: 0;
        }
        .num-circle.done { border-color: var(--status-verified); color: var(--status-verified); }
        /* Footer */
        .main-footer {
            padding: 16px 24px; border-top: 1px solid #e5d5da;
            text-align: center; font-size: 12px; color: #888;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" role="navigation" aria-label="Menu principal">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-building text-white"></i></div>
            <div>
                <div class="brand-text">
                    <?php if(Auth::user()->esAdmin()): ?> Administrador
                    <?php else: ?> <?php echo e(Auth::user()->area); ?>

                    <?php endif; ?>
                </div>
                <div class="brand-sub">Municipio de Tepeaca</div>
            </div>
        </div>

        <div class="py-2">
            <?php if(Auth::user()->esAdmin()): ?>
                
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="<?php echo e(route('contribuyentes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('contribuyentes.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people-fill"></i> Contribuyentes
                </a>
                <a href="<?php echo e(route('verificacion.index')); ?>" class="nav-link <?php echo e(request()->routeIs('verificacion.*') ? 'active' : ''); ?>">
                    <i class="bi bi-clipboard-check"></i> Tabla de Verificacion
                </a>

                <div class="nav-section mt-2">Perfiles de Area</div>
                <a href="<?php echo e(route('perfil.industria')); ?>" class="nav-link <?php echo e(request()->routeIs('perfil.industria') ? 'active' : ''); ?>">
                    <i class="bi bi-shop"></i> Panel Industria y Comercio
                </a>
                <a href="<?php echo e(route('perfil.desarrollo')); ?>" class="nav-link <?php echo e(request()->routeIs('perfil.desarrollo') ? 'active' : ''); ?>">
                    <i class="bi bi-building"></i> Panel Desarrollo Urbano
                </a>
                <a href="<?php echo e(route('perfil.proteccion')); ?>" class="nav-link <?php echo e(request()->routeIs('perfil.proteccion') ? 'active' : ''); ?>">
                    <i class="bi bi-shield-check"></i> Panel Proteccion Civil
                </a>

                <div class="nav-section mt-2">Administracion</div>
                <a href="<?php echo e(route('usuarios.create')); ?>" class="nav-link <?php echo e(request()->routeIs('usuarios.create') ? 'active' : ''); ?>">
                    <i class="bi bi-person-plus"></i> Agregar Usuario
                </a>
                <a href="<?php echo e(route('usuarios.index')); ?>" class="nav-link <?php echo e(request()->routeIs('usuarios.index') ? 'active' : ''); ?>">
                    <i class="bi bi-person-gear"></i> Administrar Usuarios
                </a>
                <a href="<?php echo e(route('roles.index')); ?>" class="nav-link <?php echo e(request()->routeIs('roles.*') ? 'active' : ''); ?>">
                    <i class="bi bi-lock"></i> Permisos y Roles
                </a>
                <a href="<?php echo e(route('configuracion.index')); ?>" class="nav-link <?php echo e(request()->routeIs('configuracion.*') ? 'active' : ''); ?>">
                    <i class="bi bi-gear"></i> Configuracion
                </a>

            <?php elseif(Auth::user()->area === 'Industria y Comercio'): ?>
                <a href="<?php echo e(route('perfil.industria')); ?>" class="nav-link <?php echo e(request()->routeIs('perfil.industria') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i> Mi Perfil
                </a>
                <a href="<?php echo e(route('contribuyentes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('contribuyentes.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people-fill"></i> Alta de Contribuyentes
                </a>
                <a href="<?php echo e(route('verificacion.index')); ?>" class="nav-link <?php echo e(request()->routeIs('verificacion.*') ? 'active' : ''); ?>">
                    <i class="bi bi-clipboard-check"></i> Tabla de Verificacion
                </a>

            <?php elseif(Auth::user()->area === 'Desarrollo Urbano'): ?>
                <a href="<?php echo e(route('perfil.desarrollo')); ?>" class="nav-link <?php echo e(request()->routeIs('perfil.desarrollo') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i> Mi Perfil
                </a>
                <a href="<?php echo e(route('verificacion.index')); ?>" class="nav-link <?php echo e(request()->routeIs('verificacion.*') ? 'active' : ''); ?>">
                    <i class="bi bi-clipboard-check"></i> Tabla de Verificacion
                </a>

            <?php elseif(Auth::user()->area === 'Proteccion Civil'): ?>
                <a href="<?php echo e(route('perfil.proteccion')); ?>" class="nav-link <?php echo e(request()->routeIs('perfil.proteccion') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i> Mi Perfil
                </a>
                <a href="<?php echo e(route('verificacion.index')); ?>" class="nav-link <?php echo e(request()->routeIs('verificacion.*') ? 'active' : ''); ?>">
                    <i class="bi bi-clipboard-check"></i> Tabla de Verificacion
                </a>
            <?php endif; ?>
        </div>

        <div class="mt-auto p-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
            <p class="text-center mb-0" style="font-size:10px; color:rgba(255,255,255,0.35);">
                Municipio de Tepeaca 2024-2028
            </p>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <h6 class="mb-0 fw-semibold"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h6>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:36px;height:36px;background:var(--wine-muted);">
                        <i class="bi bi-person-fill" style="color:var(--wine);font-size:18px;"></i>
                    </div>
                    <div>
                        <span class="d-block" style="font-size:13px;font-weight:600;">
                            <?php echo e(Auth::user()->nombre_completo); ?>

                        </span>
                        <span class="d-block" style="font-size:11px;color:#888;">
                            <?php echo e(Auth::user()->area ?? 'Administracion'); ?>

                        </span>
                    </div>
                </div>
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-sm btn-outline-wine">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Content -->
        <div class="content-body">
            
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>

        <footer class="main-footer">
            Municipio de Tepeaca 2024-2028. Todos los derechos reservados.
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Expediente\resources\views/layouts/admin.blade.php ENDPATH**/ ?>