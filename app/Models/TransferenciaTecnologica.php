<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferenciaTecnologica extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $table = 'transferencias_tecnologicas';
    protected $primaryKey = 'id';

    protected $fillable = [
        'titulo',
        'resumen',
        'antecedentes',
        'problema_soluciona',
        'descripcion_tecnologia',
        'estado_desarrollo',
        'propiedad_intelectual',
        'id_proyecto',
        'id_investigador_principal',
        'id_tipo_transferencia',
        'id_area_investigacion',
        'id_sector_aplicacion',
        'fecha_solicitud',
        'fecha_aprobacion',
        'estado',
        'creado_por',
        'activo',
    ];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    public function investigadorPrincipal()
    {
        return $this->belongsTo(Persona::class, 'id_investigador_principal', 'id_persona');
    }

    public function tipoTransferencia()
    {
        return $this->belongsTo(TipoTransferencia::class, 'id_tipo_transferencia', 'id');
    }

    public function sectorAplicacion()
    {
        return $this->belongsTo(SectorAplicacion::class, 'id_sector_aplicacion', 'id');
    }

    public function spinOffs()
    {
        return $this->hasMany(SpinOff::class, 'id_transferencia', 'id_transferencia');
    }

    public function evaluacionesTrl()
    {
        return $this->hasMany(EvaluacionTrl::class, 'id_transferencia', 'id_transferencia');
    }
}
