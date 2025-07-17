<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    use HasFactory;

    protected $table = 'reportes';
    protected $fillable = [
        'titulo', 
        'descripcion', 
        'modelo', 
        'columnas', 
        'filtros', 
        'usuario_id', 
        'es_publico'
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'columnas' => 'array',
        'filtros' => 'array',
        'es_publico' => 'boolean',
    ];

    /**
     * Obtiene el usuario que creó el reporte
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Determina si un usuario tiene permiso para modificar o eliminar este reporte
     */
    public function puedeModificar($userId)
    {
        // El creador siempre puede modificar sus reportes
        if ($this->usuario_id == $userId) {
            return true;
        }

        // Un administrador puede modificar cualquier reporte
        $user = User::find($userId);
        if ($user && in_array($user->rol, ['admin', 'super_admin'])) {
            return true;
        }

        return false;
    }
}
