<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Escuela extends Model
{
    use HasFactory;

    protected $table = 'escuela';
    protected $primaryKey = 'id_escuela';
    public $timestamps = true;

    // Campos según tu tabla exacta
    protected $fillable = [
        'codigo',
        'nombre', 
        'abreviatura',
        'descripcion',
        'id_director',
        'id_facultad',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'id_director' => 'integer',
        'id_facultad' => 'integer'
    ];

    // Relaciones
    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'id_escuela');
    }

    public function director()
    {
        return $this->belongsTo(Persona::class, 'id_director');
    }

    public function facultad()
    {
        return $this->belongsTo(Facultad::class, 'id_facultad');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Accessor para mostrar nombre completo
    public function getNombreCompletoAttribute()
    {
        return $this->abreviatura ? $this->nombre . ' (' . $this->abreviatura . ')' : $this->nombre;
    }
}