<?php
// app/Models/TipoPersona.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\TipoPersona
 *
 * @property int $id_tipo_persona
 * @property string $tipo
 * @property string|null $descripcion
 * @property bool $activo
 * @method static \Illuminate\Database\Eloquent\Builder|TipoPersona activos()
 */
class TipoPersona extends Model
{
    protected $table = 'tipo_persona';
    protected $primaryKey = 'id_tipo_persona';
    public $timestamps = false;

    protected $fillable = ['tipo', 'descripcion', 'activo'];
    
    protected $casts = ['activo' => 'boolean'];

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
