<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SemilleroProyecto extends Model
{
<<<<<<< Current (Your changes)
    //
=======
    use HasFactory;

    protected $table = 'semillero_proyecto';
    protected $primaryKey = 'id_semillero_proyecto';

    protected $fillable = [
        'id_semillero',
        'id_proyecto',
        'rol',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function semillero()
    {
        return $this->belongsTo(Semillero::class, 'id_semillero', 'id_semillero');
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }
>>>>>>> Incoming (Background Agent changes)
}
