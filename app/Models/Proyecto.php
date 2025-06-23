<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyecto';
    protected $primaryKey = 'id_proyecto';
    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    
    protected $fillable = [
        'codigo',
        'titulo',
        'nombre_comercial',
        'descripcion',
        'resumen_ejecutivo',
        'fecha_inicio',
        'fecha_fin',
        'presupuesto',
        'id_estado_proyecto',
        'id_tipo_proyecto',
        'id_escuela',
        'id_sublinea_investigacion',
        'id_asesor',
        'id_trl',
        'nro_celular',
        'correo',
        'activo'
    ];
    
    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'presupuesto' => 'decimal:2',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ========== RELACIONES EXISTENTES ==========
    
    public function sublineaInvestigacion()
    {
        return $this->belongsTo(SublineaInvestigacion::class, 'id_sublinea_investigacion', 'id');
    }
    
    public function estadoProyecto()
    {
        return $this->belongsTo(EstadoProyecto::class, 'id_estado_proyecto');
    }

    public function tipoProyecto()
    {
        return $this->belongsTo(TipoProyecto::class, 'id_tipo_proyecto');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'id_escuela');
    }

    // ========== RELACIONES CON INTEGRANTES ==========

    public function integrantes()
    {
        return $this->hasMany(Integrante::class, 'proyecto_id', 'id_proyecto');
    }

    public function integrantesActivos()
    {
        return $this->hasMany(Integrante::class, 'proyecto_id', 'id_proyecto')
                    ->where('activo', true)
                    ->orderBy('nombre', 'asc');
    }

    // ========== ✅ RELACIÓN CORREGIDA CON COLABORACIÓN ==========

    /**
     * Relación con la tabla vinculacion (1 a 1)
     */
    public function vinculacion()
    {
        return $this->hasOne(Vinculacion::class, 'id_proyecto', 'id_proyecto');
    }

    /**
     * Verificar si el proyecto tiene vinculación
     */
    public function tieneVinculacion()
    {
        return $this->vinculacion()->exists();
    }

    /**
     * Scope para proyectos con vinculación
     */
    public function scopeConVinculacion($query)
    {
        return $query->whereHas('vinculacion');
    }

    /**
     * Scope para proyectos sin vinculación
     */
    public function scopeSinVinculacion($query)
    {
        return $query->whereDoesntHave('vinculacion');
    }

    // ========== MÉTODOS EXISTENTES ==========

    public static function generarCodigo()
    {
        $ultimo = self::orderBy('id_proyecto', 'desc')->first();
        $numero = $ultimo ? ($ultimo->id_proyecto + 1) : 1;
        return 'PROY-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // ========== MÉTODOS PARA INTEGRANTES ==========

    public function getTotalIntegrantesAttribute()
    {
        return $this->integrantesActivos()->count();
    }

    public function getTieneIntegrantesAttribute()
    {
        return $this->integrantesActivos()->exists();
    }

    public function getNombresIntegrantesAttribute()
    {
        return $this->integrantesActivos()
                    ->pluck('nombre')
                    ->implode(', ');
    }

    public function agregarIntegranteDesdeStorage($datosIntegrante)
    {
        $existe = $this->integrantes()
                      ->where('dni', $datosIntegrante['dni'])
                      ->where('activo', true)
                      ->exists();

        if ($existe) {
            throw new \Exception('El DNI ' . $datosIntegrante['dni'] . ' ya está registrado en este proyecto');
        }

        $integrante = new Integrante();
        $integrante->proyecto_id = $this->id_proyecto;
        $integrante->dni = $datosIntegrante['dni'];
        $integrante->nombre = $datosIntegrante['nombre'];


        $integrante->activo = true;
        $integrante->save();

        return $integrante;
    }

    public function agregarIntegrantesDesdeStorage($listaIntegrantes)
    {
        $integrantesCreados = [];
        $errores = [];

        foreach ($listaIntegrantes as $datosIntegrante) {
            try {
                $integrante = $this->agregarIntegranteDesdeStorage($datosIntegrante);
                $integrantesCreados[] = $integrante;
            } catch (\Exception $e) {
                $errores[] = $e->getMessage();
            }
        }

        return [
            'exitosos' => $integrantesCreados,
            'errores' => $errores,
            'total_exitosos' => count($integrantesCreados),
            'total_errores' => count($errores)
        ];
    }

    public static function validarIntegrante($datos)
    {
        $errores = [];

        if (empty($datos['dni'])) {
            $errores[] = 'El DNI es obligatorio';
        } elseif (!preg_match('/^\d{8}$/', $datos['dni'])) {
            $errores[] = 'El DNI debe tener 8 dígitos';
        }

        if (empty($datos['nombre'])) {
            $errores[] = 'El nombre es obligatorio';
        } elseif (strlen($datos['nombre']) < 3) {
            $errores[] = 'El nombre debe tener al menos 3 caracteres';
        }

        if (empty($datos['correo'])) {
            $errores[] = 'El correo electrónico es obligatorio';
        } elseif (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no es válido';
        }

        if (!empty($datos['celular'])) {
            if (!preg_match('/^9\d{8}$/', $datos['celular'])) {
                $errores[] = 'El celular debe tener 9 dígitos y empezar con 9';
            }
        }

        return $errores;
    }

    public function getEstadisticasIntegrantes()
    {
        return [
            'total' => $this->integrantes()->count(),
            'activos' => $this->integrantesActivos()->count(),
            'inactivos' => $this->integrantes()->where('activo', false)->count(),
            'con_celular' => $this->integrantesActivos()
                                 ->whereNotNull('celular')
                                 ->where('celular', '!=', '')
                                 ->count(),
            'ultimo_agregado' => $this->integrantesActivos()
                                     ->latest('created_at')
                                     ->first()
        ];
    }

    /**
     * Verificar si el proyecto tiene vinculación registrada
     */
    public function getTieneVinculacionAttribute()
    {
        return $this->tieneVinculacion();
    }

    /**
     * Obtener detalles de vinculación (si existe)
     */
    public function getDetallesVinculacionAttribute()
    {
        return $this->vinculacion ? $this->vinculacion->toArray() : null;
    }
}