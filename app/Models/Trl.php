<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trl extends Model
{
    use HasFactory;

    protected $table = 'trl';
    protected $primaryKey = 'id_trl';
    
    protected $fillable = [
        'nivel',
        'nombre',
        'descripcion', 
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeOrdenadoPorNivel($query)
    {
        return $query->orderBy('nivel');
    }
}