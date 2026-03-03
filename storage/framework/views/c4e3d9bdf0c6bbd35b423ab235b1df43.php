<?php $__env->startSection('title', 'Desarrollo Urbano'); ?>
<?php $__env->startSection('page-title', 'Desarrollo Urbano'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-3 mb-4">
    <div class="rounded p-2" style="background:rgba(107,29,58,0.08);">
        <i class="bi bi-building" style="font-size:24px;color:var(--wine);"></i>
    </div>
    <div>
        <h4 class="fw-bold mb-0">Desarrollo Urbano</h4>
        <p class="text-muted small mb-0">Tramites de alineamiento, numero oficial y uso de suelo</p>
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
    ['id'=>'alineamiento','titulo'=>'1. Tramite de Alineamiento, Numero Oficial y Uso de Suelo',
     'desc'=>'Requisitos para alineamiento y numero oficial con uso de suelo',
     'requisitos'=>['Escritura o titulo de propiedad inscrita al Registro Publico (original y copia)','Copia de identificacion oficial vigente del propietario','Copia del recibo predial del ano en curso','Copia del recibo de agua potable actualizado','Croquis de medidas y colindancias con coordenadas UTM','4 fotografias del predio a color impresas en hojas tamano carta']],
    ['id'=>'uso-suelo','titulo'=>'2. Tramite de Uso de Suelo Especifico',
     'desc'=>'Licencia de uso de suelo especifico para actividades comerciales',
     'requisitos'=>['Alineamiento y numero oficial','Escritura o titulo de propiedad y/o contrato de arrendamiento','Copia de identificacion oficial vigente','Copia del recibo predial del ano en curso','Copia del recibo de agua potable actualizado','Croquis de medidas y colindancias con coordenadas UTM','4 fotografias del predio a color','Memoria descriptiva de anuncios']],
];
?>

<div class="accordion mb-4" id="tramitesDU">
    <?php $__currentLoopData = $tramites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="accordion-item border rounded mb-2" style="border-color:#e5d5da !important;">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed small fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#t-<?php echo e($t['id']); ?>">
                <span class="badge rounded-pill me-2" style="background:rgba(107,29,58,0.1);color:var(--wine);"><?php echo e(count($t['requisitos'])); ?> requisitos</span>
                <?php echo e($t['titulo']); ?>

            </button>
        </h2>
        <div id="t-<?php echo e($t['id']); ?>" class="accordion-collapse collapse" data-bs-parent="#tramitesDU">
            <div class="accordion-body">
                <p class="text-muted small mb-3"><?php echo e($t['desc']); ?></p>
                <form action="<?php echo e(route('documentos.upload')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="area" value="desarrollo_urbano">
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Expediente\resources\views/admin/perfil/desarrollo-urbano.blade.php ENDPATH**/ ?>