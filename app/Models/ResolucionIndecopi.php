<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResolucionIndecopi extends Model
{
    protected $table = 'resolucion_indecopi';

    public function solicitud()
    {
        return $this->belongsTo(SolicitudPi::class, 'id_solicitud_pi', 'id_solicitud_pi'); // Especificando FK y PK
    }

}
