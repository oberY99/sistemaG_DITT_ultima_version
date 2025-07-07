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
    protected $table = 'cumplimientos';

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array
     */
    protected $fillable = [
        'id_proyecto',
        'subsidized',
        'description',
        'state',
        'priority',
        'start_date',
        'end_date',
        'completion_date',
        'percentage',
        'advance',
        'observations',
        'identified_issues',
        'corrective_actions',
    ];

    /**
     * Los atributos que deben ser convertidos a fechas.
     *
     * @var array
     */
    protected $dates = [
        'start_date',
        'end_date',
        'completion_date',
        'created_at',
        'updated_at',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos específicos.
     *
     * @var array
     */
    protected $casts = [
        'subsidized' => 'boolean',
        'percentage' => 'integer',
    ];

    /**
     * Relación con el modelo Proyecto.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto');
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