@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Banner Institucional -->
<section class="mb-4" aria-label="Banner institucional">
    <div class="rounded-3 overflow-hidden border shadow-sm">
        <img src="{{ asset('images/tepeaca-banner.jpeg') }}"
             alt="H. Ayuntamiento de Tepeaca 2024-2027 - Hacer Equipo, Servir a Tepeaca"
             class="w-100" style="height:auto; object-fit:cover;">
    </div>
</section>

<!-- Acceso Rapido -->
<section class="mb-4" aria-labelledby="acceso-rapido">
    <h5 id="acceso-rapido" class="fw-semibold mb-3">Acceso Rapido</h5>
    <div class="row g-3">
        @php
        $quickCards = [
            ['title'=>'Perfiles de Usuario','desc'=>'Consultar y gestionar perfiles de usuarios','icon'=>'bi-people-fill','href'=>route('usuarios.index'),'bg'=>'var(--wine)'],
            ['title'=>'Permisos de Usuario','desc'=>'Administrar permisos de acceso por area','icon'=>'bi-lock-fill','href'=>route('roles.index'),'bg'=>'var(--wine-light)'],
            ['title'=>'Roles de Usuario','desc'=>'Configurar roles: Administrador, Jefe de Area, Capturista','icon'=>'bi-shield-check','href'=>route('roles.index'),'bg'=>'var(--wine)'],
            ['title'=>'Agregar Nuevo Perfil','desc'=>'Crear nuevo perfil de area','icon'=>'bi-person-plus-fill','href'=>route('usuarios.create'),'bg'=>'var(--wine-light)'],
            ['title'=>'Agregar Nuevo Usuario','desc'=>'Registrar un nuevo usuario con credenciales y rol','icon'=>'bi-person-gear','href'=>route('usuarios.create'),'bg'=>'var(--wine)'],
        ];
        @endphp
        @foreach($quickCards as $card)
        <div class="col-12 col-sm-6 col-xl">
            <a href="{{ $card['href'] }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100" style="overflow:hidden;">
                    <div class="p-3 d-flex align-items-center gap-3" style="background:{{ $card['bg'] }};">
                        <div class="rounded p-2" style="background:rgba(255,255,255,0.2);">
                            <i class="{{ $card['icon'] }} text-white" style="font-size:20px;"></i>
                        </div>
                        <span class="text-white fw-bold small">{{ $card['title'] }}</span>
                    </div>
                    <div class="card-body py-2">
                        <small class="text-muted">{{ $card['desc'] }}</small>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>

<!-- Acciones del Administrador -->
<section class="mb-4" aria-labelledby="acciones-admin">
    <h5 id="acciones-admin" class="fw-semibold mb-3">Acciones del Administrador</h5>
    <div class="row g-3">
        @php
        $actions = [
            ['title'=>'Administrar Usuarios y Permisos','desc'=>'Gestionar cuentas, roles y permisos por area','icon'=>'bi-person-gear','href'=>route('usuarios.index')],
            ['title'=>'Consultar Expediente','desc'=>'Buscar y revisar expedientes de contribuyentes','icon'=>'bi-search','href'=>route('contribuyentes.index')],
            ['title'=>'Crear Usuarios','desc'=>'Dar de alta nuevos usuarios para las areas','icon'=>'bi-person-plus','href'=>route('usuarios.create')],
            ['title'=>'Activar o Desactivar Cuentas','desc'=>'Habilitar o deshabilitar acceso de usuarios','icon'=>'bi-toggles','href'=>route('usuarios.index')],
            ['title'=>'Restablecer Contrasenas','desc'=>'Generar nueva contrasena para usuarios','icon'=>'bi-key','href'=>route('usuarios.index')],
            ['title'=>'Configuracion del Sistema','desc'=>'Ajustes generales y parametros del sistema','icon'=>'bi-gear','href'=>route('configuracion.index')],
        ];
        @endphp
        @foreach($actions as $action)
        <div class="col-12 col-sm-6 col-lg-4">
            <a href="{{ $action['href'] }}" class="text-decoration-none">
                <div class="card card-wine h-100" style="transition:all 0.15s;">
                    <div class="card-body d-flex align-items-start gap-3">
                        <div class="rounded p-2 flex-shrink-0" style="background:rgba(107,29,58,0.08);">
                            <i class="{{ $action['icon'] }}" style="font-size:20px;color:var(--wine);"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-1 small text-dark">{{ $action['title'] }}</h6>
                            <small class="text-muted">{{ $action['desc'] }}</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>

<!-- Paneles de Area -->
<section class="mb-4" aria-labelledby="paneles-area">
    <h5 id="paneles-area" class="fw-semibold mb-3">Paneles de Area</h5>
    <div class="row g-3">
        @php
        $panels = [
            ['title'=>'Panel Industria y Comercio','desc'=>'Registrar contribuyentes, agregar datos, consultar informacion y verificar vigencia','icon'=>'bi-shop','href'=>route('perfil.industria'),'cases'=>['Registrar Contribuyente','Agregar Datos','Consultar Informacion','Vigencia de Documentos']],
            ['title'=>'Panel Desarrollo Urbano','desc'=>'Agregar datos, consultar informacion y verificar vigencia de uso de suelo','icon'=>'bi-building','href'=>route('perfil.desarrollo'),'cases'=>['Agregar Datos','Consultar Informacion','Vigencia de Documentos']],
            ['title'=>'Panel Proteccion Civil','desc'=>'Agregar datos, consultar informacion y verificar vigencia de constancias','icon'=>'bi-shield-check','href'=>route('perfil.proteccion'),'cases'=>['Agregar Datos','Consultar Informacion','Vigencia de Documentos']],
        ];
        @endphp
        @foreach($panels as $panel)
        <div class="col-12 col-lg-4">
            <a href="{{ $panel['href'] }}" class="text-decoration-none">
                <div class="card card-wine h-100">
                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="rounded p-2 text-white" style="background:var(--wine);">
                            <i class="{{ $panel['icon'] }}" style="font-size:18px;"></i>
                        </div>
                        <span class="fw-bold small text-dark">{{ $panel['title'] }}</span>
                    </div>
                    <div class="card-body">
                        <small class="text-muted d-block mb-2">{{ $panel['desc'] }}</small>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($panel['cases'] as $uc)
                                <span class="badge rounded-pill" style="background:rgba(107,29,58,0.1);color:var(--wine);font-size:10px;">{{ $uc }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>

<!-- Tabla de Verificacion -->
<section class="mb-4">
    <a href="{{ route('verificacion.index') }}" class="text-decoration-none">
        <div class="card card-wine">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="rounded p-2 text-white flex-shrink-0" style="background:var(--wine);">
                    <i class="bi bi-clipboard-check" style="font-size:24px;"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-semibold mb-0 text-dark">Tabla de Verificacion de Documentos</h6>
                    <small class="text-muted">Revisar el estatus de documentos completos y actualizados de todos los contribuyentes</small>
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
            </div>
        </div>
    </a>
</section>

<!-- Actividad Reciente -->
<section aria-labelledby="actividad-reciente">
    <div class="card card-wine">
        <div class="card-header">
            <i class="bi bi-clock-history me-2" style="color:var(--wine);"></i>
            Actividad Reciente
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" aria-label="Actividad reciente">
                    <thead class="table-light">
                        <tr>
                            <th class="small fw-semibold text-muted">Contribuyente</th>
                            <th class="small fw-semibold text-muted">Area</th>
                            <th class="small fw-semibold text-muted">Documento</th>
                            <th class="small fw-semibold text-muted">Estatus</th>
                            <th class="small fw-semibold text-muted">Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documentosRecientes as $doc)
                        <tr>
                            <td class="small fw-medium">{{ $doc->contribuyente->nombre_negocio ?? '-' }}</td>
                            <td class="small text-muted">{{ str_replace('_', ' ', ucfirst($doc->area)) }}</td>
                            <td class="small text-muted">{{ $doc->tipo_documento }}</td>
                            <td>
                                @if($doc->estatus === 'verificado')
                                    <span class="badge badge-verified">Verificado</span>
                                @elseif($doc->estatus === 'en_revision')
                                    <span class="badge badge-pending">En Revision</span>
                                @else
                                    <span class="badge badge-expired">Vencido</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $doc->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size:24px;"></i>
                                <p class="mb-0 mt-2 small">No hay actividad reciente</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
