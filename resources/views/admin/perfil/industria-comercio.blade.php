@extends('layouts.admin')
@section('title', 'Industria y Comercio')
@section('page-title', 'Industria y Comercio')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <div class="rounded p-2" style="background:rgba(107,29,58,0.08);">
        <i class="bi bi-shop" style="font-size:24px;color:var(--wine);"></i>
    </div>
    <div>
        <h4 class="fw-bold mb-0">Industria y Comercio</h4>
        <p class="text-muted small mb-0">Alta de contribuyentes y gestion de 12 servicios</p>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card card-wine">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <i class="bi bi-check-circle-fill" style="font-size:24px;color:var(--status-verified);"></i>
                <div>
                    <h4 class="fw-bold mb-0">{{ $stats['verificados'] }}</h4>
                    <small class="text-muted">Verificados</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card card-wine">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <i class="bi bi-clock-fill" style="font-size:24px;color:var(--status-pending);"></i>
                <div>
                    <h4 class="fw-bold mb-0">{{ $stats['en_revision'] }}</h4>
                    <small class="text-muted">En Revision</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card card-wine">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <i class="bi bi-exclamation-triangle-fill" style="font-size:24px;color:var(--status-expired);"></i>
                <div>
                    <h4 class="fw-bold mb-0">{{ $stats['vencidos'] }}</h4>
                    <small class="text-muted">Vencidos</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="card card-wine mb-4">
    <div class="card-header">Buscar Contribuyente para Subir Documentos</div>
    <div class="card-body">
        <form method="GET" class="d-flex gap-2">
            <div class="input-group flex-grow-1">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" placeholder="Buscar por nombre, RFC o ID...">
            </div>
            <button class="btn btn-wine">Buscar</button>
        </form>
    </div>
</div>

<!-- Servicios 1-3: Requisitos PDF -->
<h5 class="fw-semibold mb-3">Servicios con Requisitos Documentales (PDF)</h5>

@php
$serviciosPDF = [
    ['id'=>'regularizacion','titulo'=>'1. Regularizacion de Comercios','desc'=>'Registro y regularizacion de comercios existentes',
     'requisitos'=>['Copia de Cedula Comercial y/o Licencia de Funcionamiento Inmediato Anterior','Copia de Factura de Pago Inmediato Anterior','Constancia de Situacion Fiscal RFC Actualizada','Comprobante de Domicilio del Comercio (Recibo de Luz)','Copia de Constancia de Proteccion Civil Actualizado','Licencia de Uso Especifico de Suelo Actualizado','Licencia de Alineamiento y Numero Oficial','Copia de Contrato de Arrendamiento del Local Comercial','Copia de INE del Propietario del Comercio']],
    ['id'=>'cedulas','titulo'=>'2. Cobro y Expedicion de Cedulas Comerciales','desc'=>'Tramite de cedulas comerciales',
     'requisitos'=>['Copia de Cedula Comercial y/o Licencia de Funcionamiento Inmediato Anterior','Copia de Factura de Pago Inmediato Anterior','Constancia de Situacion Fiscal RFC Actualizada','Comprobante de Domicilio del Comercio (Recibo de Luz)','Copia de Constancia de Proteccion Civil Actualizado','Licencia de Uso Especifico de Suelo Actualizado','Licencia de Alineamiento y Numero Oficial','Copia de Contrato de Arrendamiento del Local Comercial','Copia de INE del Propietario del Comercio']],
    ['id'=>'licencias','titulo'=>'3. Cobro y Expedicion de Licencias de Funcionamiento','desc'=>'Licencia con venta de bebidas alcoholicas',
     'requisitos'=>['Solicitud de Refrendo y/o Empadronamiento','Copia de Cedula Comercial y/o Licencia Anterior','Copia de Factura de Pago Inmediato Anterior','Constancia de Situacion Fiscal RFC Actualizada','Comprobante de Domicilio del Comercio (Recibo de Luz)','Copia de Constancia de Proteccion Civil Actualizado','Licencia de Uso Especifico de Suelo Actualizado','Licencia de Alineamiento y Numero Oficial','Copia de Contrato de Arrendamiento del Local Comercial','Copia de INE del Propietario del Comercio','Cedula Sanitaria para Venta de Bebidas Alcoholicas']],
];
@endphp

<div class="accordion mb-4" id="serviciosPDF">
    @foreach($serviciosPDF as $srv)
    <div class="accordion-item border rounded mb-2" style="border-color:#e5d5da !important;">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed small fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#srv-{{ $srv['id'] }}">
                <span class="badge rounded-pill me-2" style="background:rgba(107,29,58,0.1);color:var(--wine);">{{ count($srv['requisitos']) }} requisitos</span>
                {{ $srv['titulo'] }}
            </button>
        </h2>
        <div id="srv-{{ $srv['id'] }}" class="accordion-collapse collapse" data-bs-parent="#serviciosPDF">
            <div class="accordion-body">
                <p class="text-muted small mb-3">{{ $srv['desc'] }}</p>
                <form action="{{ route('documentos.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="area" value="industria_comercio">
                    @foreach($srv['requisitos'] as $idx => $req)
                    <div class="upload-card mb-2 d-flex align-items-start gap-3">
                        <div class="num-circle">{{ $idx + 1 }}</div>
                        <div class="flex-grow-1">
                            <p class="small fw-medium mb-1">{{ $req }}</p>
                            <label class="upload-btn">
                                <i class="bi bi-upload"></i> Subir PDF
                                <input type="file" name="archivo" accept=".pdf">
                            </label>
                        </div>
                    </div>
                    @endforeach
                    <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                        <button type="button" class="btn btn-outline-secondary btn-sm">Cancelar</button>
                        <button type="submit" class="btn btn-wine btn-sm">Enviar Tramite</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Servicios 4-12: Captura de datos -->
<h5 class="fw-semibold mb-3">Servicios con Captura de Datos</h5>

@php
$serviciosCampos = [
    ['id'=>'ambulante','titulo'=>'4. Cobro Ambulante','campos'=>['Direccion','Que producto vende','Nombre de la persona']],
    ['id'=>'mercado','titulo'=>'5. Administracion de Mercado Municipal','campos'=>['Direccion','Que producto vende','Nombre de la persona']],
    ['id'=>'inspecciones','titulo'=>'7. Inspecciones','campos'=>['Nombre','Fecha','Ubicacion']],
    ['id'=>'notif-retiro','titulo'=>'8. Notificaciones Retiro de Mercancia','campos'=>['Nombre','Fecha','Ubicacion']],
    ['id'=>'notif-reg','titulo'=>'9. Notificacion de Regularizacion','campos'=>['Nombre','Fecha','Ubicacion']],
    ['id'=>'carga','titulo'=>'10. Cobro de Carga y Descarga','campos'=>['Numero de placas','Fecha','Nombre de la empresa']],
    ['id'=>'anuncios','titulo'=>'11. Cobro de Anuncios o Volantes','campos'=>['Nombre','Direccion','Tipo de actividad','Tipo de publicidad']],
    ['id'=>'temporada','titulo'=>'12. Cobros de Temporada','campos'=>['Nombre','Giro comercial','Direccion']],
];
@endphp

<div class="accordion mb-4" id="serviciosCampos">
    @foreach($serviciosCampos as $srv)
    <div class="accordion-item border rounded mb-2" style="border-color:#e5d5da !important;">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed small fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#campo-{{ $srv['id'] }}">
                <span class="badge rounded-pill me-2 bg-light text-dark">{{ count($srv['campos']) }} campos</span>
                {{ $srv['titulo'] }}
            </button>
        </h2>
        <div id="campo-{{ $srv['id'] }}" class="accordion-collapse collapse" data-bs-parent="#serviciosCampos">
            <div class="accordion-body">
                <div class="row g-3">
                    @foreach($srv['campos'] as $campo)
                    <div class="col-sm-6">
                        <label class="form-label small fw-medium">{{ $campo }}</label>
                        <input type="text" class="form-control" placeholder="Ingresar {{ strtolower($campo) }}...">
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                    <button class="btn btn-outline-secondary btn-sm">Cancelar</button>
                    <button class="btn btn-wine btn-sm">Guardar Registro</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
