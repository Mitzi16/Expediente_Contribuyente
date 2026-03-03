<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Contribuyente;
use App\Models\Documento;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsuarios       = User::count();
        $usuariosActivos     = User::where('activo', true)->count();
        $totalContribuyentes = Contribuyente::count();
        $documentosRecientes = Documento::with(['contribuyente', 'subidoPor'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsuarios', 'usuariosActivos', 'totalContribuyentes', 'documentosRecientes'
        ));
    }
}
