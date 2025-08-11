<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CursoDocumento extends Model
{
    use HasFactory;

    protected $table = 'curso_documento';
    protected $primaryKey = 'id_curso_documento';

    protected $fillable = [
        'id_curso', 'nombre', 'path', 'tipo', 'visible_a_inscritos'
    ];

    protected $casts = [
        'visible_a_inscritos' => 'boolean',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }
}


