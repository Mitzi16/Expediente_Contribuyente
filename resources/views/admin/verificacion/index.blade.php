@extends('layouts.admin')
@section('title', 'Tabla de Verificacion')
@section('page-title', 'Tabla de Verificacion')

@section('content')
<h4 class="fw-bold mb-1">Tabla de Verificacion de Documentos</h4>
<p class="text-muted small mb-4">Visualiza el estatus de documentos de cada contribuyente por area</p>

<!-- Legend -->
<div class="d-flex flex-wrap align-items-center gap-3 p-3 rounded mb-4" style="background:#fff;border:1px solid #e5d5da;">
    <span class="small fw-semibold text-muted text-uppercase" style="font-size:10px;">Leyenda:</span>
    <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded" style="width:16px;height:16px;background:var(--status-verified);"></span><small>Verificado</small></span>
    <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded" style="width:16px;height:16px;background:var(--status-pending);"></span><small>En Revision</small></span>
    <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded" style="width:16px;height:16px;background:var(--status-expired);"></span><small>Vencido</small></span>
    <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded" style="width:16px;height:16px;background:#eee;border:1px solid #ddd;"></span><small>Faltante</small></span>
</div>

<!-- Filters -->
<div class="card card-wine mb-4">
    <div class="card-body">
        <form method="GET" class="d-flex flex-column flex-sm-row gap-3">
            <div class="input-group flex-grow-1">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, RFC o ID..." value="{{ request('search') }}">
            </div>
            <button class="btn btn-wine">Buscar</button>
            <a href="{{ route('verificacion.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-download me-1"></i> Exportar
            </a>
        </form>
    </div>
</div>

<!-- Verification Table -->
<div class="card card-wine">
    <div class="card-header">Estatus de Documentos por Contribuyente ({{ $contribuyentes->total() }})</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" aria-label="Tabla de verificacion de documentos">
                <thead class="table-light">
                    <tr>
                        <th class="small fw-semibold text-muted">Contribuyente</th>
                        <th class="small fw-semibold text-muted text-center">Industria y Comercio</th>
                        <th class="small fw-semibold text-muted text-center">Desarrollo Urbano</th>
                        <th class="small fw-semibold text-muted text-center">Proteccion Civil</th>
                        <th class="small fw-semibold text-muted text-center">General</th>
                        <th class="small fw-semibold text-muted text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contribuyentes as $c)
                    @php
                        $docsIC = $c->documentos->where('area', 'industria_comercio');
                        $docsDU = $c->documentos->where('area', 'desarrollo_urbano');
                        $docsPC = $c->documentos->where('area', 'proteccion_civil');
                        $allDocs = $c->documentos;
                        $total = $allDocs->count();
                        $verificados = $allDocs->where('estatus', 'verificado')->count();
                        $percent = $total > 0 ? round(($verificados / $total) * 100) : 0;
                        $hasVencidos = $allDocs->where('estatus', 'vencido')->count() > 0;
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-medium small">{{ $c->nombre_negocio }}</div>
                            <div class="text-muted" style="font-size:11px;">{{ $c->rfc }}</div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                @foreach($docsIC as $doc)
                                    @php
                                    $color = match($doc->estatus) {
                                        'verificado' => 'var(--status-verified)',
                                        'en_revision' => 'var(--status-pending)',
                                        'vencido' => 'var(--status-expired)',
                                        default => '#eee'
                                    };
                                    @endphp
                                    <span class="d-inline-block rounded" style="width:12px;height:12px;background:{{ $color }};"
                                          title="{{ $doc->tipo_documento }}: {{ $doc->estatus }}"></span>
                                @endforeach
                            </div>
                            <small class="text-muted">{{ $docsIC->where('estatus','verificado')->count() }}/{{ $docsIC->count() }}</small>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                @foreach($docsDU as $doc)
                                    @php $color = match($doc->estatus) { 'verificado' => 'var(--status-verified)', 'en_revision' => 'var(--status-pending)', 'vencido' => 'var(--status-expired)', default => '#eee' }; @endphp
                                    <span class="d-inline-block rounded" style="width:12px;height:12px;background:{{ $color }};" title="{{ $doc->tipo_documento }}"></span>
                                @endforeach
                            </div>
                            <small class="text-muted">{{ $docsDU->where('estatus','verificado')->count() }}/{{ $docsDU->count() }}</small>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                @foreach($docsPC as $doc)
                                    @php $color = match($doc->estatus) { 'verificado' => 'var(--status-verified)', 'en_revision' => 'var(--status-pending)', 'vencido' => 'var(--status-expired)', default => '#eee' }; @endphp
                                    <span class="d-inline-block rounded" style="width:12px;height:12px;background:{{ $color }};" title="{{ $doc->tipo_documento }}"></span>
                                @endforeach
                            </div>
                            <small class="text-muted">{{ $docsPC->where('estatus','verificado')->count() }}/{{ $docsPC->count() }}</small>
                        </td>
                        <td class="text-center">
                            <div class="progress mb-1" style="height:8px;width:80px;margin:0 auto;">
                                <div class="progress-bar {{ $hasVencidos ? 'bg-danger' : ($percent === 100 ? 'bg-success' : 'bg-warning') }}"
                                     style="width:{{ $percent }}%"></div>
                            </div>
                            <small class="fw-bold {{ $hasVencidos ? 'text-danger' : ($percent === 100 ? 'text-success' : 'text-warning') }}">{{ $percent }}%</small>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('expediente.show', $c->codigo) }}" class="btn btn-sm btn-outline-wine">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size:24px;"></i>
                            <p class="mb-0 mt-2 small">No se encontraron contribuyentes</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">{{ $contribuyentes->links() }}</div>
@endsection
