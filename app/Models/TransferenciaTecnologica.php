<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransferenciaTecnologica extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transferencias_tecnologicas';
    protected $primaryKey = 'id'; // o no poner nada, ya que Laravel lo asume por defecto

    protected $fillable = [
        'titulo',
        'resumen',
        'antecedentes',
        'problema_soluciona',
        'descripcion_tecnologia',
        'id_proyecto',
        'id_investigador_principal',
        'id_tipo_transferencia',
        'modalidad',
        'nivel_trl',
        'id_area_investigacion',
        'id_sector_aplicacion',
        'id_solicitud_pi',
        'fecha_solicitud',
        'fecha_aprobacion',
        'creado_por',
        'activo',
        'estado_desarrollo_id',
        'propiedad_intelectual_id',
        'estado_id',
    ];

    protected $casts = [
        'fecha_solicitud' => 'date',
        'fecha_aprobacion' => 'date',
    ];

    // --- Relaciones con Tablas de Catálogo ---
    public function estadoDesarrollo()
    {
        return $this->belongsTo(EstadoDesarrollo::class, 'estado_desarrollo_id');
    }

    public function propiedadIntelectual()
    {
        return $this->belongsTo(TipoPropiedadIntelectual::class, 'propiedad_intelectual_id');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoTransferencia::class, 'estado_id');
    }

    public function investigador()
    {
        return $this->belongsTo(Persona::class, 'id_investigador_principal', 'id_persona');
    }

    // --- Otras Relaciones ---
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
    
    public function solicitudPi()
    {
        return $this->belongsTo(SolicitudPi::class, 'id_solicitud_pi', 'id_solicitud_pi');
    }

    public function spinOffs()
    {
        return $this->hasMany(SpinOff::class, 'id_transferencia', 'id');
    }

    public function contratos()
    {
        return $this->hasMany(ContratoTransferencia::class, 'id_transferencia', 'id');
    }
    
    public function evaluacionesTrl()
    {
        return $this->hasMany(EvaluacionTrl::class, 'id_transferencia', 'id');
    }
}
