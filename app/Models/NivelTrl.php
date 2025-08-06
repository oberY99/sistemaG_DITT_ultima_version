<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NivelTrl extends Model
{
    use HasFactory;

    protected $table = 'niveles_trl';
    protected $primaryKey = 'id_nivel_trl';
    public $timestamps = true;

    protected $fillable = [
        'nivel',
        'nombre',
        'descripcion',
        'criterios_evaluacion',
        'indicadores_clave',
        'ejemplos',
        'activo'
    ];

    protected $casts = [
        'indicadores_clave' => 'array',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relaciones
     */
    public function transferencias()
    {
        return $this->hasMany(TransferenciaTecnologica::class, 'nivel_trl', 'nivel');
    }

    /**
     * Scopes
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeOrdenados($query)
    {
        return $query->orderBy('nivel');
    }

    public function scopeBasicos($query)
    {
        return $query->where('nivel', '<=', 3);
    }

    public function scopeIntermedios($query)
    {
        return $query->whereBetween('nivel', [4, 6]);
    }

    public function scopeAvanzados($query)
    {
        return $query->where('nivel', '>=', 7);
    }

    /**
     * Métodos de utilidad
     */
    public function esBasico()
    {
        return $this->nivel <= 3;
    }

    public function esIntermedio()
    {
        return $this->nivel >= 4 && $this->nivel <= 6;
    }

    public function esAvanzado()
    {
        return $this->nivel >= 7;
    }

    public function getColorAttribute()
    {
        if ($this->esBasico()) {
            return 'danger';
        } elseif ($this->esIntermedio()) {
            return 'warning';
        } else {
            return 'success';
        }
    }

    public function getCategoriaAttribute()
    {
        if ($this->esBasico()) {
            return 'Investigación Básica';
        } elseif ($this->esIntermedio()) {
            return 'Desarrollo Tecnológico';
        } else {
            return 'Comercialización';
        }
    }
}
