<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SemilleroIntegranteDocumento extends Model
{
    use HasFactory;

    protected $table = 'semillero_integrante_documento';

    protected $fillable = [
        'id_semillero_integrante',
        'titulo',
        'tipo',
        'path',
        'original_name',
        'mime',
        'size',
    ];

    public function integrante()
    {
        return $this->belongsTo(SemilleroIntegrante::class, 'id_semillero_integrante', 'id_semillero_integrante');
    }
}


