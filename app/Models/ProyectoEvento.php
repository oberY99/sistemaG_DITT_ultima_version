<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProyectoEvento extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'proyecto_evento';

    /**
     * Clave primaria del modelo.
     *
     * @var string
     */
    protected $primaryKey = 'id_proyecto_evento';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id_proyecto',
        'id_evento',
        'id_situacion',
        'observaciones',
        'puntaje_total',
        'puesto',
        'estado'
    ];

    /**
     * Relación con el proyecto asociado.
     *
     * @return BelongsTo
     */
    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    /**
     * Relación con el evento asociado.
     *
     * @return BelongsTo
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'id_evento', 'id_evento');
    }

    /**
     * Relación con la situación del proyecto en el evento.
     *
     * @return BelongsTo
     */
    public function situacion(): BelongsTo
    {
        return $this->belongsTo(Situacion::class, 'id_situacion', 'id_situacion');
    }

    /**
     * Relación con los jurados asignados al proyecto en el evento.
     *
     * @return HasMany
     */
    public function jurados(): HasMany
    {
        return $this->hasMany(JuradoProyecto::class, 'id_proyecto_evento', 'id_proyecto_evento');
    }

    /**
     * Scope para filtrar proyectos de evento activos.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', 1);
    }

    /**
     * Scope para filtrar por evento.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $eventoId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorEvento($query, $eventoId)
    {
        return $query->where('id_evento', $eventoId);
    }

    /**
     * Scope para filtrar por proyecto.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $proyectoId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorProyecto($query, $proyectoId)
    {
        return $query->where('id_proyecto', $proyectoId);
    }
}
