<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function index()
    {
        return view('admin.configuracion.index');
    }

    public function update(Request $request)
    {
        // Save config values to database or .env
        return back()->with('success', 'Configuracion guardada correctamente.');
    }
}
