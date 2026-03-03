<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
            'activo'   => true,
             
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $user->update(['ultimo_acceso' => now()]);

            return $this->redirectByRole($user);
        }

        return back()->withErrors([
            'username' => 'Las credenciales proporcionadas no coinciden.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectByRole($user)
    {
        return match ($user->role) {
            'administrador' => redirect()->route('admin.dashboard'),
            'jefe_area'     => match ($user->area) {
                'Industria y Comercio' => redirect()->route('perfil.industria'),
                'Desarrollo Urbano'    => redirect()->route('perfil.desarrollo'),
                'Proteccion Civil'     => redirect()->route('perfil.proteccion'),
                default                => redirect()->route('admin.dashboard'),
            },
            default => redirect()->route('admin.dashboard'),
        };
    }
}
