<?php
/* ============================================================
 *  ROUTES — web.php
 *  Sistema de Expediente Unico del Contribuyente
 *  Municipio de Tepeaca — Laravel 10 / PHP 8.0
 * ============================================================ */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContribuyenteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\PerfilAreaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\VerificacionController;
use App\Http\Controllers\ExpedienteController;

/* ---------- Auth ---------- */
Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ---------- Panel (auth required) ---------- */
Route::middleware(['auth'])->prefix('admin')->group(function () {

    /* Dashboard */
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    /* Contribuyentes */
    Route::resource('contribuyentes', ContribuyenteController::class);

    /* Expediente unico */
    Route::get('expediente/{id}', [ExpedienteController::class, 'show'])->name('expediente.show');

    /* Tabla de verificacion */
    Route::get('verificacion', [VerificacionController::class, 'index'])->name('verificacion.index');

    /* --- Administracion (solo admin) --- */
    Route::middleware(['role:administrador'])->group(function () {
        Route::resource('usuarios', UsuarioController::class);
        Route::post('usuarios/{usuario}/toggle', [UsuarioController::class, 'toggleStatus'])->name('usuarios.toggle');
        Route::post('usuarios/{usuario}/reset-password', [UsuarioController::class, 'resetPassword'])->name('usuarios.resetPassword');
        Route::resource('roles', RolController::class);
        Route::get('configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::put('configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');
    });

    /* --- Perfiles de area --- */
    Route::get('perfil/industria-comercio', [PerfilAreaController::class, 'industriaComercio'])->name('perfil.industria');
    Route::get('perfil/desarrollo-urbano', [PerfilAreaController::class, 'desarrolloUrbano'])->name('perfil.desarrollo');
    Route::get('perfil/proteccion-civil', [PerfilAreaController::class, 'proteccionCivil'])->name('perfil.proteccion');

    /* --- Documentos (subir / listar) --- */
    Route::post('documentos/upload', [DocumentoController::class, 'upload'])->name('documentos.upload');
    Route::get('documentos/{area}', [DocumentoController::class, 'porArea'])->name('documentos.area');
});
