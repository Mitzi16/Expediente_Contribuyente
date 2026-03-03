@extends('layouts.admin')
@section('title', 'Permisos y Roles')
@section('page-title', 'Permisos y Roles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Permisos y Roles</h4>
        <p class="text-muted small mb-0">Definir los roles del sistema y los permisos asociados</p>
    </div>
    <button class="btn btn-wine"><i class="bi bi-lock me-1"></i> Crear Nuevo Rol</button>
</div>

@php
$allPermisos = ['Ver expedientes','Subir documentos','Verificar documentos','Alta de contribuyentes',
    'Eliminar registros','Generar reportes','Administrar usuarios','Configuracion del sistema'];
@endphp

<div class="row g-4">
    @foreach($roles as $role)
    <div class="col-12 col-lg-6">
        <div class="card card-wine h-100">
            <div class="card-header d-flex align-items-center gap-3">
                <div class="rounded p-2" style="background:rgba(107,29,58,0.08);">
                    <i class="bi bi-shield-check" style="font-size:18px;color:var(--wine);"></i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-0">{{ $role['nombre'] }}</h6>
                    <small class="text-muted">{{ $role['descripcion'] }}</small>
                </div>
            </div>
            <div class="card-body">
                <p class="small fw-semibold text-muted text-uppercase mb-2" style="font-size:10px;">Permisos</p>
                <div class="row g-2">
                    @foreach($allPermisos as $permiso)
                    @php $activo = in_array($permiso, $role['permisos']); @endphp
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2 rounded p-2 small {{ $activo ? 'bg-success bg-opacity-10 text-success' : 'bg-light text-muted' }}" style="border:1px solid {{ $activo ? 'rgba(22,163,74,0.2)' : '#eee' }};">
                            <i class="bi bi-{{ $activo ? 'check-circle-fill' : 'x-circle' }}" style="font-size:14px;"></i>
                            {{ $permiso }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
