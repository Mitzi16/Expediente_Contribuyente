<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Contribuyente;

class PerfilAreaController extends Controller
{
    public function industriaComercio()
    {
        $stats = $this->getStats('industria_comercio');
        $contribuyentes = Contribuyente::latest()->take(5)->get();

        return view('admin.perfil.industria-comercio', compact('stats', 'contribuyentes'));
    }

    public function desarrolloUrbano()
    {
        $stats = $this->getStats('desarrollo_urbano');
        $contribuyentes = Contribuyente::latest()->take(5)->get();

        return view('admin.perfil.desarrollo-urbano', compact('stats', 'contribuyentes'));
    }

    public function proteccionCivil()
    {
        $stats = $this->getStats('proteccion_civil');
        $contribuyentes = Contribuyente::latest()->take(5)->get();

        return view('admin.perfil.proteccion-civil', compact('stats', 'contribuyentes'));
    }

    private function getStats(string $area): array
    {
        return [
            'verificados' => Documento::where('area', $area)->where('estatus', 'verificado')->count(),
            'en_revision' => Documento::where('area', $area)->where('estatus', 'en_revision')->count(),
            'vencidos'    => Documento::where('area', $area)->where('estatus', 'vencido')->count(),
        ];
    }
}
