<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class SpinOff extends Model
{
    use HasFactory;

    protected $table = 'spin_offs';
    protected $primaryKey = 'id_spin_off'; // Especificar la clave primaria no estándar

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre_empresa',
        'ruc',
        'fecha_creacion',
        'tipo', // Spin-Off, Startup
        'estado_spin_off_id', // Nueva clave foránea
        'id_emprendedor_lider',
        'id_transferencia',
        'descripcion_actividades',
        'sector_industrial',
        'participacion_unheval',
        'valorizacion_empresa',
        'inversion_total',
        'pagina_web',
        'email_contacto',
        'telefono_contacto',
        'direccion_fiscal',
        'hitos_relevantes',
        'documentos_adjuntos',
        'creado_por'
    ];

    /**
     * Los atributos que deben ser casteados.
     *
     * @var array
     */
    protected $casts = [
        'fecha_creacion' => 'date',
        'documentos_adjuntos' => 'array',
    ];

    /**
     * Define la relación con el estado del Spin-off.
     */
    public function estado()
    {
        return $this->belongsTo(EstadoSpinOff::class, 'estado_spin_off_id');
    }
    
    /**
     * Get the transferencia tecnologica that owns the spin-off.
     * Note: Changed relationship name for clarity.
     */
    public function transferencia()
    {
        return $this->belongsTo(TransferenciaTecnologica::class, 'id_transferencia', 'id_transferencia');
    }

    /**
     * Get the lider emprendedor (persona) for the spin-off.
     */
    public function liderEmprendedor()
    {
        return $this->belongsTo(Persona::class, 'id_emprendedor_lider', 'id_persona');
    }

    /**
     * Accesor para leer el nombre del estado a través de la relación.
     * Esto permite usar $spinOff->estado_nombre en las vistas.
     */
    public function getEstadoNombreAttribute(): string
    {
        return $this->estado->nombre ?? $this->estado_deprecated ?? 'N/A';
    }
}
