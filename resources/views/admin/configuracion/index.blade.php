@extends('layouts.admin')
@section('title', 'Configuracion')
@section('page-title', 'Configuracion')

@section('content')
<h4 class="fw-bold mb-1">Configuracion</h4>
<p class="text-muted small mb-4">Configuracion general del sistema</p>

<form method="POST" action="{{ route('configuracion.update') }}">
    @csrf @method('PUT')

    <div class="card card-wine mb-4">
        <div class="card-header"><i class="bi bi-building me-2" style="color:var(--wine);"></i>Datos del Municipio</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-medium">Nombre del Municipio</label>
                    <input type="text" class="form-control" value="H. Ayuntamiento de Tepeaca">
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-medium">Periodo de Gobierno</label>
                    <input type="text" class="form-control" value="2024 - 2027">
                </div>
            </div>
        </div>
    </div>

    <div class="card card-wine mb-4">
        <div class="card-header"><i class="bi bi-file-earmark-pdf me-2" style="color:var(--wine);"></i>Documentos y Vencimiento</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="form-label small fw-medium">Dias de anticipacion para alerta de vencimiento</label>
                    <input type="number" class="form-control" value="30">
                </div>
                <div class="col-sm-6">
                    <label class="form-label small fw-medium">Tamano maximo de archivo (MB)</label>
                    <input type="number" class="form-control" value="10">
                </div>
            </div>
            <div class="mt-3">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" checked id="alertVencimiento">
                    <label class="form-check-label small" for="alertVencimiento">Notificacion automatica de vencimiento</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" checked id="blockNoPdf">
                    <label class="form-check-label small" for="blockNoPdf">Bloquear archivos que no sean PDF</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" checked id="reqVerif">
                    <label class="form-check-label small" for="reqVerif">Requerir verificacion de documentos</label>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary">Restablecer Valores</button>
        <button type="submit" class="btn btn-wine"><i class="bi bi-save me-1"></i> Guardar Configuracion</button>
    </div>
</form>
@endsection
