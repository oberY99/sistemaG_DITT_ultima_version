<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumenProyecto extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada al modelo
     *
     * @var string
     */
    protected $table = 'resumen_proyecto';

    /**
     * Clave primaria del modelo
     *
     * @var string
     */
    protected $primaryKey = 'id_resumen';

    /**
     * Atributos asignables masivamente
     *
     * @var array
     */
    protected $fillable = [
        'id_proyecto',
        'problema',
        'beneficiario',
        'solucion_propuesta',
        'activo',
    ];

    /**
     * Relación con el modelo Proyecto
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }
}
