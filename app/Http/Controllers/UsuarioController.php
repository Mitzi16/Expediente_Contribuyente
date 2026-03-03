<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($role = $request->get('role')) {
            $query->where('role', $role);
        }

        if ($estado = $request->get('estado')) {
            $query->where('activo', $estado === 'activo');
        }

        $usuarios = $query->orderBy('nombre')->paginate(15);

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'    => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'username'  => 'required|string|unique:users,username',
            'password'  => 'required|string|min:8|confirmed',
            'telefono'  => 'nullable|string',
            'role'      => 'required|in:administrador,jefe_area,capturista,consulta',
            'area'      => 'nullable|string',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado exitosamente.');
    }

    public function edit(User $usuario)
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'nombre'    => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'email'     => ['required', 'email', Rule::unique('users')->ignore($usuario->id)],
            'username'  => ['required', 'string', Rule::unique('users')->ignore($usuario->id)],
            'telefono'  => 'nullable|string',
            'role'      => 'required|in:administrador,jefe_area,capturista,consulta',
            'area'      => 'nullable|string',
        ]);

        $usuario->update($validated);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado.');
    }

    public function toggleStatus(User $usuario)
    {
        $usuario->update(['activo' => !$usuario->activo]);
        $status = $usuario->activo ? 'activado' : 'desactivado';
        return back()->with('success', "Usuario {$status} correctamente.");
    }

    public function resetPassword(User $usuario)
    {
        $newPassword = 'Tepeaca' . rand(1000, 9999);
        $usuario->update(['password' => Hash::make($newPassword)]);
        return back()->with('success', "Contrasena restablecida a: {$newPassword}");
    }
}
