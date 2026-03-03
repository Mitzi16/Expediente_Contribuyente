<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nombre', 'apellidos', 'email', 'username', 'password',
        'telefono', 'role', 'area', 'activo', 'ultimo_acceso',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'activo'        => 'boolean',
        'ultimo_acceso' => 'datetime',
    ];

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellidos}";
    }

    public function esAdmin(): bool
    {
        return $this->role === 'administrador';
    }

    public function contribuyentesRegistrados()
    {
        return $this->hasMany(Contribuyente::class, 'registrado_por');
    }

    public function documentosSubidos()
    {
        return $this->hasMany(Documento::class, 'subido_por');
    }
}
