<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contribuyente extends Model
{
    protected $fillable = [
        'codigo', 'nombre_negocio', 'propietario', 'rfc', 'curp',
        'telefono', 'email', 'direccion', 'colonia', 'giro_comercial',
        'tipo', 'registrado_por',
    ];

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function registrador()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public function documentosPorArea(string $area)
    {
        return $this->documentos()->where('area', $area)->get();
    }

    public function porcentajeCompleto(): int
    {
        $total     = $this->documentos()->count();
        $verificados = $this->documentos()->where('estatus', 'verificado')->count();
        return $total > 0 ? round(($verificados / $total) * 100) : 0;
    }
}
