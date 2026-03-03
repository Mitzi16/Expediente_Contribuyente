<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesion - Expediente Unico | Municipio de Tepeaca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --wine: #6b1d3a; --wine-light: #8b2f52; --wine-muted: #f5eef0; }
        body { font-family: 'Inter', sans-serif; background: #faf5f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 480px;">
        <!-- Banner -->
        <div class="mb-4 rounded-3 overflow-hidden shadow-sm">
            <img src="<?php echo e(asset('images/tepeaca-banner.jpeg')); ?>"
                 alt="H. Ayuntamiento de Tepeaca 2024-2027"
                 class="w-100" style="height:auto; object-fit:cover;">
        </div>

        <!-- Login Card -->
        <div class="card border shadow">
            <div class="card-header text-center py-4" style="background:var(--wine);">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                     style="width:64px;height:64px;background:rgba(255,255,255,0.15);border:2px solid rgba(255,255,255,0.3);">
                    <i class="bi bi-building text-white" style="font-size:28px;"></i>
                </div>
                <h4 class="text-white fw-bold mb-1">Expediente Unico del Contribuyente</h4>
                <p class="text-white-50 small mb-0">Municipio de Tepeaca - Iniciar Sesion</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?php echo e(route('login.post')); ?>">
                    <?php echo csrf_field(); ?>

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger py-2" role="alert">
                            <small><?php echo e($errors->first()); ?></small>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-medium small">Usuario</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" id="username"
                                   class="form-control" placeholder="Ingresa tu usuario"
                                   value="<?php echo e(old('username')); ?>" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium small">Contrasena</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password"
                                   class="form-control" placeholder="Ingresa tu contrasena" required>
                        </div>
                    </div>

                    <button type="submit" class="btn w-100 fw-semibold text-white py-2"
                            style="background:var(--wine);">
                        Iniciar Sesion
                    </button>
                </form>

                <!-- Credentials help -->
                <div class="mt-4 p-3 rounded-3" style="background:var(--wine-muted);">
                    <p class="mb-2 small fw-semibold text-uppercase" style="font-size:10px;letter-spacing:0.05em;color:#888;">
                        Credenciales de prueba
                    </p>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="bg-white rounded p-2">
                                <small class="fw-semibold d-block" style="color:var(--wine);">Administrador</small>
                                <small class="text-muted">admin / admin123</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded p-2">
                                <small class="fw-semibold d-block" style="color:var(--wine);">Industria y Com.</small>
                                <small class="text-muted">industria / industria123</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded p-2">
                                <small class="fw-semibold d-block" style="color:var(--wine);">Desarrollo Urbano</small>
                                <small class="text-muted">desarrollo / desarrollo123</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded p-2">
                                <small class="fw-semibold d-block" style="color:var(--wine);">Proteccion Civil</small>
                                <small class="text-muted">proteccion / proteccion123</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-center small text-muted mt-3">
            Municipio de Tepeaca 2024-2028. Todos los derechos reservados.
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Expediente\resources\views/auth/login.blade.php ENDPATH**/ ?>