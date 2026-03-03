<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $fillable = [
        'contribuyente_id', 'area', 'tipo_documento', 'nombre_archivo',
        'ruta_archivo', 'estatus', 'fecha_vencimiento', 'observaciones',
        'subido_por', 'verificado_por', 'fecha_verificacion',
    ];

    protected $casts = [
        'fecha_vencimiento'  => 'date',
        'fecha_verificacion' => 'datetime',
    ];

    public function contribuyente()
    {
        return $this->belongsTo(Contribuyente::class);
    }

    public function subidoPor()
    {
        return $this->belongsTo(User::class, 'subido_por');
    }

    public function verificadoPor()
    {
        return $this->belongsTo(User::class, 'verificado_por');
    }

    public function estaVencido(): bool
    {
        return $this->fecha_vencimiento && $this->fecha_vencimiento->isPast();
    }
}
