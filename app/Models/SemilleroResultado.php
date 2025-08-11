<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SemilleroResultado extends Model
{
    protected $table = 'semillero_resultado';
    protected $fillable = [
        'id_semillero', 'titulo', 'tipo', 'descripcion', 'fecha', 'evidencia_url'
    ];

    protected $casts = [
        'fecha' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function semillero()
    {
        return $this->belongsTo(Semillero::class, 'id_semillero');
    }
}


