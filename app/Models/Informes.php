<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes; // ❌ QUITAR ESTA LÍNEA

class Informes extends Model
{
    use HasFactory; // ❌ QUITAR SoftDeletes de aquí

    protected $table = 'informes';

    protected $fillable = [
        'id_cumplimiento',
        'id_proyecto',
        'mes',
        'informes_tecnicos',
        'informes_financieros',
        'responsable',
        'gasto',
        'estado',
        'comentarios',
        'observaciones',
        'fecha_informe',
        'enlace_drive_principal',
        'documentos_anexos',
        'carpeta_drive',
        'id_documento_drive',
    ];

    protected $casts = [
        'fecha_informe' => 'date',
        'fecha_creacion' => 'datetime',
        'fecha_modificacion' => 'datetime',
        // 'deleted_at' => 'datetime', // ❌ QUITAR ESTA LÍNEA
        'gasto' => 'decimal:2',
    ];

    /**
     * Relación con el modelo Proyecto
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    // ... resto de métodos
}