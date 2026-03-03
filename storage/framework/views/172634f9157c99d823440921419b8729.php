<?php $__env->startSection('title', 'Agregar Usuario'); ?>
<?php $__env->startSection('page-title', 'Agregar Usuario'); ?>

<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-1">Agregar Usuario</h4>
<p class="text-muted small mb-4">Registrar un nuevo usuario con su rol y permisos</p>

<form method="POST" action="<?php echo e(route('usuarios.store')); ?>">
    <?php echo csrf_field(); ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Datos Personales -->
    <div class="card card-wine mb-4">
        <div class="card-header"><i class="bi bi-person me-2" style="color:var(--wine);"></i>Datos Personales</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="nombre" class="form-label small fw-medium">Nombre(s)</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo e(old('nombre')); ?>" required>
                </div>
                <div class="col-sm-6">
                    <label for="apellidos" class="form-label small fw-medium">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos" class="form-control" value="<?php echo e(old('apellidos')); ?>" required>
                </div>
                <div class="col-sm-6">
                    <label for="email" class="form-label small fw-medium">Correo Electronico</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                </div>
                <div class="col-sm-6">
                    <label for="telefono" class="form-label small fw-medium">Telefono</label>
                    <input type="tel" name="telefono" id="telefono" class="form-control" value="<?php echo e(old('telefono')); ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- Acceso al Sistema -->
    <div class="card card-wine mb-4">
        <div class="card-header"><i class="bi bi-key me-2" style="color:var(--wine);"></i>Acceso al Sistema</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="username" class="form-label small fw-medium">Nombre de Usuario</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?php echo e(old('username')); ?>" required>
                </div>
                <div class="col-sm-6">
                    <label for="password" class="form-label small fw-medium">Contrasena</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Minimo 8 caracteres" required>
                </div>
                <div class="col-sm-6">
                    <label for="password_confirmation" class="form-label small fw-medium">Confirmar Contrasena</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                </div>
            </div>
        </div>
    </div>

    <!-- Rol y Area -->
    <div class="card card-wine mb-4">
        <div class="card-header"><i class="bi bi-shield me-2" style="color:var(--wine);"></i>Rol y Area Asignada</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="role" class="form-label small fw-medium">Rol del Usuario</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">Seleccionar rol</option>
                        <option value="administrador">Administrador General</option>
                        <option value="jefe_area">Jefe de Area</option>
                        <option value="capturista">Capturista</option>
                        <option value="consulta">Solo Consulta</option>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label for="area" class="form-label small fw-medium">Area Asignada</label>
                    <select name="area" id="area" class="form-select">
                        <option value="">Seleccionar area</option>
                        <option value="Industria y Comercio">Industria y Comercio</option>
                        <option value="Desarrollo Urbano">Desarrollo Urbano</option>
                        <option value="Proteccion Civil">Proteccion Civil</option>
                        <option value="Ingresos">Ingresos</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="<?php echo e(route('usuarios.index')); ?>" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-wine">
            <i class="bi bi-person-plus me-1"></i> Registrar Usuario
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Expediente\resources\views/admin/usuarios/create.blade.php ENDPATH**/ ?>