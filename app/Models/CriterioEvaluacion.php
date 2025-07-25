<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CriterioEvaluacion extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'criterio_evaluacion';

    /**
     * Indica si la clave primaria es autoincremental.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id_evento',
        'nombre',
        'descripcion',
        'ponderacion',
        'orden',
        'activo'
    ];

    /**
     * Relación con el evento al que pertenece este criterio.
     *
     * @return BelongsTo
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'id_evento', 'id_evento');
    }

    /**
     * Relación con los detalles de evaluación de este criterio.
     *
     * @return HasMany
     */
    public function detallesEvaluacion(): HasMany
    {
        return $this->hasMany(DetalleEvaluacion::class, 'id_criterio', 'id');
    }

    /**
     * Scope para filtrar criterios activos.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', 1);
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
     * Scope para ordenar criterios por orden ascendente.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdenados($query)
    {
        return $query->orderBy('orden', 'asc');
    }
}
