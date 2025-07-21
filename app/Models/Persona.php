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
        'id_tipo_doc_person',
        'nro_doc',
        'correo',
        'telefono',
        'direccion',
        'fecha_nacimiento',
        'id_genero',
        'url_foto',
        'id_tipo_persona',
        'activo'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
    
    // Relación con Estudiante
    public function estudiante()
    {
        return $this->hasOne(Estudiante::class, 'id_persona', 'id_persona');
    }
    
    // Relación con Administrativo
    public function administrativo()
    {
        return $this->hasOne(Administrativo::class, 'id_persona', 'id_persona');
    }
    
    // Relación con Tipo de Documento
    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocPerson::class, 'id_tipo_doc_person', 'id_tipo_doc_person');
    }
    
    // Relación con Tipo de Persona
    public function tipoPersona()
    {
        return $this->belongsTo(TipoPersona::class, 'id_tipo_persona', 'id_tipo_persona');
    }
    
    // Relación con Género
    public function genero()
    {
        return $this->belongsTo(Genero::class, 'id_genero', 'id_genero');
    }
    
    // Método para verificar si es estudiante
    public function esEstudiante()
    {
        return $this->id_tipo_persona && $this->tipoPersona && $this->tipoPersona->descripcion === 'Estudiante';
    }
    
    // Método para verificar si es docente
    public function esDocente()
    {
        return $this->id_tipo_persona && $this->tipoPersona && $this->tipoPersona->descripcion === 'Docente';
    }
    
    // Método para verificar si es administrativo
    public function esAdministrativo()
    {
        return $this->id_tipo_persona && $this->tipoPersona && $this->tipoPersona->descripcion === 'Administrativo';
    }
    
    // Método para obtener nombre completo (solo nombres ya que no hay apellidos separados)
    public function getNombreCompletoAttribute()
    {
        return $this->nombres;
    }
    
    // Método para obtener nombre para mostrar (alias del nombre completo)
    public function getNombreParaMostrarAttribute()
    {
        return $this->nombres;
    }
}