<?php $__env->startSection('title', 'Proteccion Civil'); ?>
<?php $__env->startSection('page-title', 'Proteccion Civil'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-3 mb-4">
    <div class="rounded p-2" style="background:rgba(107,29,58,0.08);">
        <i class="bi bi-shield-check" style="font-size:24px;color:var(--wine);"></i>
    </div>
    <div>
        <h4 class="fw-bold mb-0">Proteccion Civil</h4>
        <p class="text-muted small mb-0">Programas internos y medidas de seguridad</p>
    </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card card-wine"><div class="card-body d-flex align-items-center gap-3 p-3">
            <i class="bi bi-check-circle-fill" style="font-size:24px;color:var(--status-verified);"></i>
            <div><h4 class="fw-bold mb-0"><?php echo e($stats['verificados']); ?></h4><small class="text-muted">Verificados</small></div>
        </div></div>
    </div>
    <div class="col-sm-4">
        <div class="card card-wine"><div class="card-body d-flex align-items-center gap-3 p-3">
            <i class="bi bi-clock-fill" style="font-size:24px;color:var(--status-pending);"></i>
            <div><h4 class="fw-bold mb-0"><?php echo e($stats['en_revision']); ?></h4><small class="text-muted">En Revision</small></div>
        </div></div>
    </div>
    <div class="col-sm-4">
        <div class="card card-wine"><div class="card-body d-flex align-items-center gap-3 p-3">
            <i class="bi bi-exclamation-triangle-fill" style="font-size:24px;color:var(--status-expired);"></i>
            <div><h4 class="fw-bold mb-0"><?php echo e($stats['vencidos']); ?></h4><small class="text-muted">Vencidos</small></div>
        </div></div>
    </div>
</div>

<!-- Search -->
<div class="card card-wine mb-4">
    <div class="card-header">Buscar Contribuyente</div>
    <div class="card-body">
        <form class="d-flex gap-2">
            <div class="input-group flex-grow-1">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" placeholder="Buscar por nombre, RFC o ID...">
            </div>
            <button class="btn btn-wine">Buscar</button>
        </form>
    </div>
</div>

<!-- Tramites -->
<h5 class="fw-semibold mb-3">Tramites y Requisitos Documentales</h5>

<?php
$tramites = [
    ['id'=>'programas','titulo'=>'1. Programas Internos de Proteccion Civil',
     'desc'=>'Requisitos completos para programas internos',
     'requisitos'=>['Solicitud de ingreso','Registro de perito o 3er acreditado','Dictamen estructural por un DRO con cedula','Dictamen electrico','Constancia de Capacitaciones con evidencia fotografica','Seguro de danos a terceros','Uso de suelo actualizado','Constancia de bomberos','Constancia de retardante']],
    ['id'=>'medidas','titulo'=>'2. Medidas de Seguridad en Materia de Proteccion Civil',
     'desc'=>'Requisitos minimos de seguridad para establecimientos',
     'requisitos'=>['Solicitud de ingreso','Uso de suelo actualizado']],
];
?>

<div class="accordion mb-4" id="tramitesPC">
    <?php $__currentLoopData = $tramites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="accordion-item border rounded mb-2" style="border-color:#e5d5da !important;">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed small fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#pc-<?php echo e($t['id']); ?>">
                <span class="badge rounded-pill me-2" style="background:rgba(107,29,58,0.1);color:var(--wine);"><?php echo e(count($t['requisitos'])); ?> requisitos</span>
                <?php echo e($t['titulo']); ?>

            </button>
        </h2>
        <div id="pc-<?php echo e($t['id']); ?>" class="accordion-collapse collapse" data-bs-parent="#tramitesPC">
            <div class="accordion-body">
                <p class="text-muted small mb-3"><?php echo e($t['desc']); ?></p>
                <form action="<?php echo e(route('documentos.upload')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="area" value="proteccion_civil">
                    <?php $__currentLoopData = $t['requisitos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="upload-card mb-2 d-flex align-items-start gap-3">
                        <div class="num-circle"><?php echo e($idx + 1); ?></div>
                        <div class="flex-grow-1">
                            <p class="small fw-medium mb-1"><?php echo e($req); ?></p>
                            <label class="upload-btn">
                                <i class="bi bi-upload"></i> Subir PDF
                                <input type="file" name="archivo" accept=".pdf">
                            </label>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                        <button type="button" class="btn btn-outline-secondary btn-sm">Cancelar</button>
                        <button type="submit" class="btn btn-wine btn-sm">Enviar Tramite</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Expediente\resources\views/admin/perfil/proteccion-civil.blade.php ENDPATH**/ ?>