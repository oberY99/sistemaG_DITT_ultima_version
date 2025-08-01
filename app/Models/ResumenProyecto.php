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
        // LOG: Acceso a la relación inversa desde ResumenProyecto hacia Proyecto
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] ResumenProyecto - Accediendo a relación proyecto', [
            'resumen_id' => $this->id_resumen ?? 'no disponible',
            'proyecto_id' => $this->id_proyecto ?? 'no disponible'
        ]);
        
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }
}
