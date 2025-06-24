<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'persona';
    protected $primaryKey = 'id_persona';
    
    protected $fillable = [
        'nombres',
        'apellidos', 
        'id_tipo_doc_person',
        'nro_doc',
        'correo',
        'telefono',
        'direccion',
        'fecha_nacimiento',
        'id_genero',
        'url_foto',
        'fecha_registro',
        'id_tipo_persona',
        'activo'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_registro' => 'datetime',
        'activo' => 'boolean',
    ];

    // Relación inversa con usuario
    public function usuario()
    {
        return $this->hasOne(Usuario::class, 'id_persona', 'id_persona');
    }

    // Relación con DocenteEscuela (un docente puede estar en varias escuelas)
    public function docenteEscuela()
    {
        return $this->hasMany(DocenteEscuela::class, 'id_persona', 'id_persona');
    }
}