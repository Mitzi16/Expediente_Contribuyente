@extends('layouts.admin')
@section('title', 'Administrar Usuarios')
@section('page-title', 'Administrar Usuarios')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Administrar Usuarios</h4>
        <p class="text-muted small mb-0">Gestionar usuarios, roles y permisos del sistema</p>
    </div>
    <a href="{{ route('usuarios.create') }}" class="btn btn-wine">
        <i class="bi bi-person-plus me-1"></i> Agregar Usuario
    </a>
</div>

<!-- Summary -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-wine">
            <div class="card-body p-3">
                <h3 class="fw-bold mb-0">{{ $usuarios->total() }}</h3>
                <small class="text-muted">Total de usuarios</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-wine">
            <div class="card-body p-3">
                <h3 class="fw-bold mb-0" style="color:var(--status-verified);">
                    {{ $usuarios->getCollection()->where('activo', true)->count() }}
                </h3>
                <small class="text-muted">Activos</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card card-wine mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-12 col-sm">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, email o usuario..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <select name="role" class="form-select">
                    <option value="">Todos los roles</option>
                    <option value="administrador" {{ request('role')==='administrador'?'selected':'' }}>Administrador</option>
                    <option value="jefe_area" {{ request('role')==='jefe_area'?'selected':'' }}>Jefe de Area</option>
                    <option value="capturista" {{ request('role')==='capturista'?'selected':'' }}>Capturista</option>
                    <option value="consulta" {{ request('role')==='consulta'?'selected':'' }}>Solo Consulta</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-wine">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card card-wine">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-person-gear" style="color:var(--wine);"></i>
        Usuarios Registrados ({{ $usuarios->total() }})
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" aria-label="Usuarios del sistema">
                <thead class="table-light">
                    <tr>
                        <th class="small fw-semibold text-muted">Usuario</th>
                        <th class="small fw-semibold text-muted d-none d-md-table-cell">Rol</th>
                        <th class="small fw-semibold text-muted d-none d-lg-table-cell">Area</th>
                        <th class="small fw-semibold text-muted">Estado</th>
                        <th class="small fw-semibold text-muted d-none d-lg-table-cell">Ultimo Acceso</th>
                        <th class="small fw-semibold text-muted text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $user)
                    <tr>
                        <td>
                            <div class="fw-medium small">{{ $user->nombre_completo }}</div>
                            <div class="text-muted" style="font-size:12px;">{{ $user->email }}</div>
                        </td>
                        <td class="d-none d-md-table-cell">
                            @php
                            $roleColors = [
                                'administrador' => 'background:rgba(107,29,58,0.1);color:var(--wine);',
                                'jefe_area'     => 'background:rgba(59,130,246,0.1);color:#2563eb;',
                                'capturista'    => 'background:rgba(245,158,11,0.1);color:#d97706;',
                                'consulta'      => 'background:rgba(156,163,175,0.15);color:#6b7280;',
                            ];
                            @endphp
                            <span class="badge rounded-pill" style="{{ $roleColors[$user->role] ?? '' }}">
                                {{ str_replace('_', ' ', ucfirst($user->role)) }}
                            </span>
                        </td>
                        <td class="d-none d-lg-table-cell small">{{ $user->area ?? 'Todas' }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $user->activo ? 'bg-success' : 'bg-danger' }}">
                                {{ $user->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="d-none d-lg-table-cell small text-muted">
                            {{ $user->ultimo_acceso ? $user->ultimo_acceso->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" data-bs-toggle="dropdown" aria-label="Acciones para {{ $user->nombre }}">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item small" href="{{ route('usuarios.edit', $user) }}"><i class="bi bi-pencil me-2"></i>Editar</a></li>
                                    <li>
                                        <form action="{{ route('usuarios.toggle', $user) }}" method="POST">
                                            @csrf
                                            <button class="dropdown-item small" type="submit">
                                                <i class="bi bi-{{ $user->activo ? 'shield-x' : 'shield-check' }} me-2"></i>
                                                {{ $user->activo ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('usuarios.resetPassword', $user) }}" method="POST">
                                            @csrf
                                            <button class="dropdown-item small" type="submit">
                                                <i class="bi bi-key me-2"></i>Restablecer Contrasena
                                            </button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('usuarios.destroy', $user) }}" method="POST" onsubmit="return confirm('Estas seguro?')">
                                            @csrf @method('DELETE')
                                            <button class="dropdown-item small text-danger" type="submit">
                                                <i class="bi bi-trash me-2"></i>Eliminar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">{{ $usuarios->links() }}</div>
@endsection
