<?php

namespace App\Http\Controllers;

class RolController extends Controller
{
    public function index()
    {
        $roles = [
            [
                'nombre'      => 'Administrador General',
                'descripcion' => 'Acceso completo a todo el sistema',
                'permisos'    => ['Ver expedientes', 'Subir documentos', 'Verificar documentos',
                    'Alta de contribuyentes', 'Eliminar registros', 'Generar reportes',
                    'Administrar usuarios', 'Configuracion del sistema'],
            ],
            [
                'nombre'      => 'Jefe de Area',
                'descripcion' => 'Gestion completa de su area asignada',
                'permisos'    => ['Ver expedientes', 'Subir documentos', 'Verificar documentos', 'Generar reportes'],
            ],
            [
                'nombre'      => 'Capturista',
                'descripcion' => 'Puede subir y editar documentos en su area',
                'permisos'    => ['Ver expedientes', 'Subir documentos'],
            ],
            [
                'nombre'      => 'Solo Consulta',
                'descripcion' => 'Solo puede ver expedientes sin modificar',
                'permisos'    => ['Ver expedientes'],
            ],
        ];

        return view('admin.roles.index', compact('roles'));
    }
}
