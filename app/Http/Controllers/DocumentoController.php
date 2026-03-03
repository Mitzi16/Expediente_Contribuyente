<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Contribuyente;
use Illuminate\Http\Request;

class DocumentoController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'contribuyente_id' => 'required|exists:contribuyentes,id',
            'area'             => 'required|string',
            'tipo_documento'   => 'required|string',
            'archivo'          => 'required|file|mimes:pdf|max:10240',
            'fecha_vencimiento'=> 'nullable|date',
            'observaciones'    => 'nullable|string',
        ]);

        $archivo = $request->file('archivo');
        $ruta    = $archivo->store('documentos/' . $request->area, 'public');

        Documento::create([
            'contribuyente_id'  => $request->contribuyente_id,
            'area'              => $request->area,
            'tipo_documento'    => $request->tipo_documento,
            'nombre_archivo'    => $archivo->getClientOriginalName(),
            'ruta_archivo'      => $ruta,
            'estatus'           => 'en_revision',
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'observaciones'     => $request->observaciones,
            'subido_por'        => auth()->id(),
        ]);

        return back()->with('success', 'Documento subido exitosamente.');
    }

    public function porArea(string $area)
    {
        $documentos = Documento::with(['contribuyente', 'subidoPor'])
            ->where('area', $area)
            ->latest()
            ->paginate(20);

        return view('admin.documentos.area', compact('documentos', 'area'));
    }
}
