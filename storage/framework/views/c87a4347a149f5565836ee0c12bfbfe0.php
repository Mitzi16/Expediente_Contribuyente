<?php $__env->startSection('title', 'Permisos y Roles'); ?>
<?php $__env->startSection('page-title', 'Permisos y Roles'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Permisos y Roles</h4>
        <p class="text-muted small mb-0">Definir los roles del sistema y los permisos asociados</p>
    </div>
    <button class="btn btn-wine"><i class="bi bi-lock me-1"></i> Crear Nuevo Rol</button>
</div>

<?php
$allPermisos = ['Ver expedientes','Subir documentos','Verificar documentos','Alta de contribuyentes',
    'Eliminar registros','Generar reportes','Administrar usuarios','Configuracion del sistema'];
?>

<div class="row g-4">
    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-12 col-lg-6">
        <div class="card card-wine h-100">
            <div class="card-header d-flex align-items-center gap-3">
                <div class="rounded p-2" style="background:rgba(107,29,58,0.08);">
                    <i class="bi bi-shield-check" style="font-size:18px;color:var(--wine);"></i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-0"><?php echo e($role['nombre']); ?></h6>
                    <small class="text-muted"><?php echo e($role['descripcion']); ?></small>
                </div>
            </div>
            <div class="card-body">
                <p class="small fw-semibold text-muted text-uppercase mb-2" style="font-size:10px;">Permisos</p>
                <div class="row g-2">
                    <?php $__currentLoopData = $allPermisos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permiso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $activo = in_array($permiso, $role['permisos']); ?>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2 rounded p-2 small <?php echo e($activo ? 'bg-success bg-opacity-10 text-success' : 'bg-light text-muted'); ?>" style="border:1px solid <?php echo e($activo ? 'rgba(22,163,74,0.2)' : '#eee'); ?>;">
                            <i class="bi bi-<?php echo e($activo ? 'check-circle-fill' : 'x-circle'); ?>" style="font-size:14px;"></i>
                            <?php echo e($permiso); ?>

                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Expediente\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>