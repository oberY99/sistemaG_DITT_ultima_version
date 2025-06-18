<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoProyecto extends Model
{
    use HasFactory;

    protected $table = 'tipo_proyecto';
    protected $primaryKey = 'id_tipo_proyecto';
    public $timestamps = false; // Tu tabla no tiene timestamps

    // Campos según tu tabla exacta
    protected $fillable = [
        'nombre',
        'descripcion',
        'requiere_fondos',
        'requiere_comite',
        'activo'
    ];

    protected $casts = [
        'requiere_fondos' => 'boolean',
        'requiere_comite' => 'boolean',
        'activo' => 'boolean'
    ];

    // Relaciones
    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'id_tipo_proyecto');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Accessor para mostrar información completa
    public function getDescripcionCompletaAttribute()
    {
        $extras = [];
        if ($this->requiere_fondos) $extras[] = 'Requiere fondos';
        if ($this->requiere_comite) $extras[] = 'Requiere comité';
        
        return $this->nombre . (!empty($extras) ? ' (' . implode(', ', $extras) . ')' : '');
    }
}