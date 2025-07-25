<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evento extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'evento';

    /**
     * Clave primaria del modelo.
     *
     * @var string
     */
    protected $primaryKey = 'id_evento';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'ubicacion',
        'cupo_max',
        'inscritos_actual',
        'id_tipo_evento',
        'url_imagen',
        'id_responsable',
        'estado'
    ];

    /**
     * Relación con el tipo de evento.
     *
     * @return BelongsTo
     */
    public function tipoEvento(): BelongsTo
    {
        return $this->belongsTo(TipoEvento::class, 'id_tipo_evento', 'id_tipo_evento');
    }

    /**
     * Relación con el responsable del evento (persona).
     *
     * @return BelongsTo
     */
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_responsable', 'id_persona');
    }

    /**
     * Relación con los proyectos asociados a este evento.
     *
     * @return HasMany
     */
    public function proyectosEvento(): HasMany
    {
        return $this->hasMany(ProyectoEvento::class, 'id_evento', 'id_evento');
    }

    /**
     * Relación con las inscripciones al evento.
     *
     * @return HasMany
     */
    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'id_evento', 'id_evento');
    }

    /**
     * Relación con los criterios de evaluación del evento.
     *
     * @return HasMany
     */
    public function criteriosEvaluacion(): HasMany
    {
        return $this->hasMany(CriterioEvaluacion::class, 'id_evento', 'id_evento');
    }

    /**
     * Scope para filtrar eventos activos.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', 1);
    }

    /**
     * Scope para filtrar eventos próximos.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeProximos($query)
    {
        return $query->where('fecha_inicio', '>=', now())->orderBy('fecha_inicio', 'asc');
    }

    /**
     * Scope para filtrar eventos en curso.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEnCurso($query)
    {
        return $query->where('fecha_inicio', '<=', now())
                     ->where('fecha_fin', '>=', now())
                     ->orderBy('fecha_inicio', 'asc');
    }
}
