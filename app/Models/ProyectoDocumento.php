<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyectoDocumento extends Model
{
    use HasFactory;

    protected $table = 'proyecto_documento';
    protected $primaryKey = 'id_proyecto_documento';

    protected $fillable = [
        'id_proyecto', 'nombre', 'path', 'tipo', 'visible'
    ];

    protected $casts = [
        'visible' => 'boolean',
    ];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }
}
