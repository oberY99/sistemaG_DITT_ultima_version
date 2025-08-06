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
    public $timestamps = true;

    protected $fillable = [
        'id_proyecto',
        'id_investigador_principal',
        'id_tipo_transferencia',
        'id_sector_aplicacion',
        'titulo',
        'descripcion',
        'resumen',
        'objetivos',
        'metodologia',
        'resultados_esperados',
        'impacto_esperado',
        'palabras_clave',
        'nivel_trl',
        'fecha_inicio',
        'fecha_fin',
        'presupuesto',
        'estado',
        'modalidad',
        'observaciones',
        'creado_por',
        'actualizado_por',
        'activo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'palabras_clave' => 'array',
        'presupuesto' => 'decimal:2',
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
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id');
    }

    public function investigadorPrincipal()
    {
        return $this->belongsTo(Persona::class, 'id_investigador_principal', 'id_persona');
    }

    public function tipoTransferencia()
    {
        return $this->belongsTo(TipoTransferencia::class, 'id_tipo_transferencia');
    }

    public function sectorAplicacion()
    {
        return $this->belongsTo(SectorAplicacion::class, 'id_sector_aplicacion', 'id_sector');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function actualizadoPor()
    {
        return $this->belongsTo(User::class, 'actualizado_por');
    }

    public function contratos()
    {
        return $this->hasMany(ContratoTransferencia::class, 'id_transferencia');
    }

    public function spinOffs()
    {
        return $this->hasMany(SpinOff::class, 'id_transferencia');
    }

    public function evaluacionesTrl()
    {
        return $this->hasMany(EvaluacionTrl::class, 'id_transferencia');
    }

    public function nivelTrlActual()
    {
        return $this->belongsTo(NivelTrl::class, 'nivel_trl', 'nivel');
    }

    /**
     * Scopes
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopePorModalidad($query, $modalidad)
    {
        return $query->where('modalidad', $modalidad);
    }

    public function scopePorNivelTrl($query, $nivel)
    {
        return $query->where('nivel_trl', $nivel);
    }

    /**
     * Mutators y Accessors
     */
    public function getEstadoBadgeAttribute()
    {
        $badges = [
            'Borrador' => 'secondary',
            'En Evaluación' => 'warning',
            'Aprobado' => 'success',
            'En Proceso' => 'info',
            'Completado' => 'primary',
            'Cancelado' => 'danger'
        ];
        
        return $badges[$this->estado] ?? 'secondary';
    }

    public function getModalidadBadgeAttribute()
    {
        $badges = [
            'Comercial' => 'success',
            'No Comercial' => 'info',
            'Mixta' => 'warning'
        ];
        
        return $badges[$this->modalidad] ?? 'secondary';
    }

    public function getDuracionMesesAttribute()
    {
        if (!$this->fecha_inicio || !$this->fecha_fin) {
            return null;
        }
        
        return $this->fecha_inicio->diffInMonths($this->fecha_fin);
    }

    public function getProgresoPorcentajeAttribute()
    {
        if (!$this->fecha_inicio || !$this->fecha_fin) {
            return 0;
        }
        
        $total = $this->fecha_inicio->diffInDays($this->fecha_fin);
        $transcurrido = $this->fecha_inicio->diffInDays(now());
        
        if ($transcurrido <= 0) return 0;
        if ($transcurrido >= $total) return 100;
        
        return round(($transcurrido / $total) * 100, 1);
    }

    /**
     * Eventos del modelo para registrar automáticamente el usuario que crea o modifica.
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
