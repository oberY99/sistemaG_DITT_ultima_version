<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscripcion extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'inscripcion';

    /**
     * El modelo no tiene una clave primaria individual, sino una clave compuesta.
     */
    public $incrementing = false;

    /**
     * Define el formato de la clave primaria como array.
     *
     * @var string
     */
    protected $keyType = 'array';

    /**
     * Clave primaria compuesta.
     *
     * @var array
     */
    protected $primaryKey = ['id_evento', 'id_persona'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id_evento',
        'id_persona',
        'fecha_inscripcion',
        'asistencia',
        'certificado_emitido',
        'observaciones',
        'estado'
    ];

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
     * Relación con la persona inscrita.
     *
     * @return BelongsTo
     */
    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
    }

    /**
     * Scope para filtrar inscripciones activas.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActivas($query)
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
     * Scope para filtrar por persona.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $personaId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorPersona($query, $personaId)
    {
        return $query->where('id_persona', $personaId);
    }

    /**
     * Scope para filtrar por asistencia confirmada.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeConAsistencia($query)
    {
        return $query->where('asistencia', 1);
    }
}
