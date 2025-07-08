<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Informes extends Model
{
    use HasFactory;

    protected $table = 'informes';
    protected $primaryKey = 'id';
    
    // ✅ IMPORTANTE: Desactivar timestamps porque tu tabla no los tiene
    public $timestamps = false;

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
        'id_documento_drive'
    ];

    protected $casts = [
        'fecha_informe' => 'date',
        'gasto' => 'decimal:2',
    ];

    /**
     * Relación con proyecto
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    /**
     * Relación con cumplimiento
     */
    public function cumplimiento()
    {
        return $this->belongsTo(ProyectoCumplimiento::class, 'id_cumplimiento', 'id');
    }
}