<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    
    // 🔧 SOLUCIÓN: Desactivar timestamps automáticos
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

    // 🔧 SOLUCIÓN: Mapear correctamente el campo password
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthIdentifierName()
    {
        return 'username';
    }

    // 🔧 SOLUCIÓN CRÍTICA: Interceptar intentos de actualización de password
    public function setAttribute($key, $value)
    {
        // Si Laravel intenta setear 'password', convertirlo a 'password_hash'
        if ($key === 'password') {
            $key = 'password_hash';
        }
        
        return parent::setAttribute($key, $value);
    }

    // 🔧 SOLUCIÓN: Prevenir actualizaciones automáticas problemáticas
    public function save(array $options = [])
    {
        // Remover 'password' si existe en los datos
        if (isset($this->attributes['password'])) {
            $this->attributes['password_hash'] = $this->attributes['password'];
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
        if ($this->persona) {
            return $this->persona->nombres . ' ' . $this->persona->apellidos;
        }
        return 'Sin nombre';
    }

    public function getEmailAttribute()
    {
        return $this->persona ? $this->persona->correo : null;
    }

    public function scopeActive($query)
    {
        return $query->where('estado', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('estado', false);
    }

    public function updateLastAccess()
    {
        $this->update(['ultimo_acceso' => now()]);
    }
}