<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SemilleroDocumento extends Model
{
    use HasFactory;

    protected $table = 'semillero_documento';

    protected $fillable = [
        'id_semillero',
        'fecha',
        'titulo',
        'entregable',
        'estado',
        'avance',
        'prioridad',
        'etiquetas',
        'id_integrante',
        'id_proyecto',
        'tipo',
        'path',
        'original_name',
        'mime',
        'size',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function semillero()
    {
        return $this->belongsTo(Semillero::class, 'id_semillero', 'id_semillero');
    }

    public function integrante()
    {
        return $this->belongsTo(SemilleroIntegrante::class, 'id_integrante', 'id_semillero_integrante');
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }
}


