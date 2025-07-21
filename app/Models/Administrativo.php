<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrativo extends Model
{
    protected $table = 'administrativo';
    protected $primaryKey = 'id_administrativo';
    public $timestamps = true;

    protected $fillable = [
        'id_persona',
        'id_oficina',
        'id_cargo',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // Relación con Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
    }

    // Relación con Oficina
    public function oficina()
    {
        return $this->belongsTo(Oficina::class, 'id_oficina', 'id_oficina');
    }

    // Relación con Cargo
    public function cargo()
    {
        return $this->belongsTo(CargoAdministrativo::class, 'id_cargo', 'id_cargo');
    }
}
