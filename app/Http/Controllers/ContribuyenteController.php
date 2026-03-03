<?php

namespace App\Http\Controllers;

use App\Models\Contribuyente;
use Illuminate\Http\Request;

class ContribuyenteController extends Controller
{
    public function index(Request $request)
    {
        $query = Contribuyente::with('registrador');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre_negocio', 'like', "%{$search}%")
                  ->orWhere('rfc', 'like', "%{$search}%")
                  ->orWhere('propietario', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%");
            });
        }

        $contribuyentes = $query->latest()->paginate(15);

        return view('admin.contribuyentes.index', compact('contribuyentes'));
    }

    public function create()
    {
        return view('admin.contribuyentes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_negocio' => 'required|string|max:255',
            'propietario'    => 'required|string|max:255',
            'rfc'            => 'required|string|unique:contribuyentes,rfc',
            'curp'           => 'nullable|string',
            'telefono'       => 'nullable|string',
            'email'          => 'nullable|email',
            'direccion'      => 'required|string',
            'colonia'        => 'nullable|string',
            'giro_comercial' => 'nullable|string',
            'tipo'           => 'required|in:persona_fisica,persona_moral',
        ]);

        $validated['codigo']         = 'CONT-' . str_pad(Contribuyente::count() + 1, 3, '0', STR_PAD_LEFT);
        $validated['registrado_por'] = auth()->id();

        Contribuyente::create($validated);

        return redirect()->route('contribuyentes.index')
            ->with('success', 'Contribuyente registrado exitosamente.');
    }

    public function show(Contribuyente $contribuyente)
    {
        $contribuyente->load('documentos', 'registrador');
        return view('admin.contribuyentes.show', compact('contribuyente'));
    }
}
