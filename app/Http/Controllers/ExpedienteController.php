<?php

namespace App\Http\Controllers;

use App\Models\Contribuyente;

class ExpedienteController extends Controller
{
    public function show(string $id)
    {
        $contribuyente = Contribuyente::where('codigo', $id)
            ->with(['documentos.subidoPor', 'registrador'])
            ->firstOrFail();

        return view('admin.expediente.show', compact('contribuyente'));
    }
}
