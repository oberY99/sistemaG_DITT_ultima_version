<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class TransferenciaTecnologica extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transferencias_tecnologicas';
    protected $primaryKey = 'id_transferencia';
    public $timestamps = true; // Asumiendo que tienes created_at y updated_at

    protected $fillable = [
        'id_proyecto',
        'id_tipo_transferencia',
        'id_sector_aplicacion',
        'titulo',
        'descripcion',
        'fecha_transferencia',
        'estado',
        'creado_por',
        'activo',
        // 'actualizado_por' // Se manejará con el evento updating
    ];

    protected $casts = [
        'fecha_transferencia' => 'date',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Relaciones
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto');
    }

    public function tipoTransferencia()
    {
        return $this->belongsTo(TipoTransferencia::class, 'id_tipo_transferencia');
    }

    public function sectorAplicacion()
    {
        return $this->belongsTo(SectorAplicacion::class, 'id_sector_aplicacion');
    }

    public function creadoPor()
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }

    public function actualizadoPor()
    {
        return $this->belongsTo(Usuario::class, 'actualizado_por');
    }

    public function contratos()
    {
        return $this->hasMany(ContratoTransferencia::class, 'id_transferencia');
    }

    public function spinOffs()
    {
        return $this->hasMany(SpinOff::class, 'id_transferencia');
    }

    /**
     * Eventos del modelo
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (Auth::check()) {
                $model->creado_por = Auth::id();
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->actualizado_por = Auth::id();
            }
        });
    }
}
