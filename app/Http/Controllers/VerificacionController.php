<?php

namespace App\Http\Controllers;

use App\Models\Contribuyente;
use Illuminate\Http\Request;

class VerificacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Contribuyente::with('documentos');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre_negocio', 'like', "%{$search}%")
                  ->orWhere('rfc', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%");
            });
        }

        $contribuyentes = $query->latest()->paginate(20);

        return view('admin.verificacion.index', compact('contribuyentes'));
    }
}
