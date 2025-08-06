<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpinOff extends Model
{
    use HasFactory;

    protected $table = 'spin_offs';

    protected $fillable = [
        'id_transferencia',
        'nombre_empresa',
        'ruc',
        'fecha_creacion',
        'descripcion',
        'objetivos',
        'id_lider_emprendedor',
        'estado',
        'creado_por',
        'activo',
    ];

    /**
     * Get the transferencia tecnologica that owns the spin-off.
     */
    public function transferenciaTecnologica()
    {
        return $this->belongsTo(TransferenciaTecnologica::class, 'id_transferencia');
    }

    /**
     * Get the lider emprendedor (persona) for the spin-off.
     */
    public function liderEmprendedor()
    {
        return $this->belongsTo(Persona::class, 'id_lider_emprendedor');
    }
}

