<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyectoCumplimiento extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'cumplimiento'; // ✅ CAMBIADO: cumplimientos → cumplimiento

    /**
     * La clave primaria de la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'id'; // ✅ AGREGADO: según tu tabla

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array
     */
    protected $fillable = [
        'id_proyecto_subvencionado', // ✅ CAMBIADO: según tu tabla
        'titulo',                    // ✅ CAMBIADO: según tu tabla
        'descripcion',               // ✅ CAMBIADO: según tu tabla
        'estado',                    // ✅ CAMBIADO: según tu tabla
        'prioridad',                 // ✅ CAMBIADO: según tu tabla
        'fecha_inicio',              // ✅ CAMBIADO: según tu tabla
        'fecha_vencimiento',         // ✅ CAMBIADO: según tu tabla
        'fecha_completado',          // ✅ CAMBIADO: según tu tabla
        'porcentaje_avance',         // ✅ CAMBIADO: según tu tabla
        'observaciones',             // ✅ CAMBIADO: según tu tabla
        'riesgos_identificados',     // ✅ CAMBIADO: según tu tabla
        'acciones_correctivas',      // ✅ CAMBIADO: según tu tabla
    ];

    /**
     * Los atributos que deben ser convertidos a fechas.
     *
     * @var array
     */
    protected $dates = [
        'fecha_inicio',         // ✅ CAMBIADO
        'fecha_vencimiento',    // ✅ CAMBIADO
        'fecha_completado',     // ✅ CAMBIADO
        'created_at',
        'updated_at',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos específicos.
     *
     * @var array
     */
    protected $casts = [
        'porcentaje_avance' => 'decimal:2', // ✅ CAMBIADO
    ];

    /**
     * Relación con el modelo Proyecto.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto_subvencionado', 'id_proyecto'); // ✅ CORREGIDO
    }

    /**
     * Obtener el título del proyecto relacionado.
     *
     * @return string|null
     */
    public function getProyectoTituloAttribute()
    {
        return optional($this->proyecto)->titulo;
    }

    /**
     * Obtener la descripción del proyecto relacionado.
     *
     * @return string|null
     */
    public function getProyectoDescripcionAttribute()
    {
        return optional($this->proyecto)->descripcion;
    }
}