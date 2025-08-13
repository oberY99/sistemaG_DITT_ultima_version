<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuario';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $primaryKey = 'id_usuario';


    // Desactivar timestamps automáticos (ya que los manejas manualmente)
    public $timestamps = false;

    protected $fillable = [
        'id_persona',
        'username',
        'password_hash',
        'id_rol_usuario',
        'created_at',
        'updated_at',
        'ultimo_acceso',
        'intentos_fallidos',
        'estado',
        'token_recuperacion',
        'fecha_token'
    ];

    protected $hidden = [
        'password_hash',
        'token_recuperacion',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'ultimo_acceso' => 'datetime',
        'fecha_token' => 'datetime',
        'estado' => 'boolean',
        'intentos_fallidos' => 'integer',
    ];

    // Mapear correctamente el campo password
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthIdentifierName()
    {
        return 'username';
    }

    // Interceptar intentos de actualización de password
    public function setAttribute($key, $value)
    {
        if ($key === 'password') {
            $key = 'password_hash';
            $value = bcrypt($value); // Asegúrate de hashear la contraseña
        }

        return parent::setAttribute($key, $value);
    }

    // Prevenir actualizaciones automáticas problemáticas
    public function save(array $options = [])
    {
        if (isset($this->attributes['password'])) {
            $this->attributes['password_hash'] = bcrypt($this->attributes['password']);
            unset($this->attributes['password']);
        }

        return parent::save($options);
    }

    // Relación con persona
    public function persona()
    {
        return $this->belongsTo(\App\Models\Persona::class, 'id_persona', 'id_persona');
    }

    public function getNombreCompletoAttribute()
    {
        return $this->persona ? $this->persona->nombres . ' ' . $this->persona->apellidos : 'Sin nombre';
    }

    public function getEmailAttribute()
    {
        return $this->persona ? $this->persona->correo : null;
    }

    public function scopeActive($query)
    {
        return $query->where('estado', 'Activo');
    }

    public function scopeInactive($query)
    {
        return $query->where('estado', false);
    }

    public function updateLastAccess()
    {
        $this->update(['ultimo_acceso' => now()]);
    }

    // Relación con POI Tareas
    public function poiTareas()
    {
        return $this->hasMany(\App\Models\PoiTarea::class, 'usuario_id', 'id_usuario');
    }

    // Relación con áreas a través de una tabla pivote (se creará después)
    public function areas()
    {
        return $this->belongsToMany(\App\Models\Area::class, 'area_usuario', 'usuario_id', 'area_id', 'id_usuario');
    }
}
