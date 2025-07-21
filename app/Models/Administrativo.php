<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Administrativo
 *
 * @property int $id_administrativo
 * @property int $id_persona
 * @property int $id_oficina
 * @property int $id_cargo
 * @property bool $activo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Persona $persona
 * @property-read \App\Models\Oficina $oficina
 * @property-read \App\Models\CargoAdministrativo $cargo
 */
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
