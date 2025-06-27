<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Escuela extends Model
{
    use HasFactory;

    protected $table = 'escuela';
    protected $primaryKey = 'id_escuela';
    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    // Campos según tu tabla exacta
    protected $fillable = [
        'codigo',
        'nombre', 
        'abreviatura',
        'descripcion',
        'id_director',
        'id_facultad',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'id_director' => 'integer',
        'id_facultad' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ========== RELACIONES ==========

    /**
     * Relación: Una escuela tiene muchos proyectos
     */
    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'id_escuela', 'id_escuela');
    }

    /**
     * Relación: Una escuela tiene proyectos activos
     */
    public function proyectosActivos()
    {
        return $this->hasMany(Proyecto::class, 'id_escuela', 'id_escuela')
                    ->where('activo', true);
    }

    /**
     * Relación: Una escuela tiene proyectos de innovación
     */
    public function proyectosInnovacion()
    {
        return $this->hasMany(Proyecto::class, 'id_escuela', 'id_escuela')
                    ->innovacion()
                    ->activos();
    }

    /**
     * Relación: Una escuela pertenece a un director (Persona) - SEGURA
     */
    public function director()
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('persona') && 
                DB::getSchemaBuilder()->hasColumn('escuela', 'id_director')) {
                return $this->belongsTo(Persona::class, 'id_director', 'id_persona');
            }
        } catch (\Exception $e) {
            // Si hay error, retornar una relación vacía
        }
        
        // Retornar una relación dummy para evitar errores
        return $this->belongsTo(__CLASS__, 'id_escuela', 'id_escuela')->whereRaw('1 = 0');
    }

    /**
     * Relación: Una escuela pertenece a una facultad - SEGURA
     */
    public function facultad()
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('facultad') && 
                DB::getSchemaBuilder()->hasColumn('escuela', 'id_facultad')) {
                return $this->belongsTo(Facultad::class, 'id_facultad', 'id_facultad');
            }
        } catch (\Exception $e) {
            // Si hay error, retornar una relación vacía
        }
        
        // Retornar una relación dummy para evitar errores
        return $this->belongsTo(__CLASS__, 'id_escuela', 'id_escuela')->whereRaw('1 = 0');
    }

    // ========== SCOPES ==========

    /**
     * Scope para escuelas activas
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para búsqueda por nombre o abreviatura
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function($q) use ($termino) {
            $q->where('nombre', 'like', "%{$termino}%")
              ->orWhere('abreviatura', 'like', "%{$termino}%")
              ->orWhere('codigo', 'like', "%{$termino}%");
        });
    }

    /**
     * Scope para filtrar por facultad
     */
    public function scopePorFacultad($query, $facultadId)
    {
        return $query->where('id_facultad', $facultadId);
    }

    /**
     * Scope para escuelas con proyectos activos
     */
    public function scopeConProyectos($query)
    {
        return $query->whereHas('proyectosActivos');
    }

    /**
     * Scope para escuelas con proyectos de innovación
     */
    public function scopeConProyectosInnovacion($query)
    {
        return $query->whereHas('proyectosInnovacion');
    }

    /**
     * Scope para ordenar por nombre
     */
    public function scopeOrdenadoPorNombre($query)
    {
        return $query->orderBy('nombre', 'asc');
    }

    // ========== ACCESSORS ==========

    /**
     * Accessor para mostrar nombre completo con abreviatura
     */
    public function getNombreCompletoAttribute()
    {
        return $this->abreviatura ? $this->nombre . ' (' . $this->abreviatura . ')' : $this->nombre;
    }

    /**
     * Accessor para mostrar solo la abreviatura o nombre corto
     */
    public function getNombreCortoAttribute()
    {
        return $this->abreviatura ?: \Str::limit($this->nombre, 20);
    }

    /**
     * Accessor para contar proyectos activos
     */
    public function getTotalProyectosActivosAttribute()
    {
        try {
            return $this->proyectosActivos()->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Accessor para contar proyectos de innovación
     */
    public function getTotalProyectosInnovacionAttribute()
    {
        try {
            return $this->proyectosInnovacion()->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Accessor para obtener el nombre del director
     */
    public function getNombreDirectorAttribute()
    {
        try {
            return $this->director ? $this->director->nombres_completos : 'Sin director';
        } catch (\Exception $e) {
            return 'Sin director';
        }
    }

    /**
     * Accessor para obtener el nombre de la facultad
     */
    public function getNombreFacultadAttribute()
    {
        try {
            return $this->facultad ? $this->facultad->nombre : 'Sin facultad';
        } catch (\Exception $e) {
            return 'Sin facultad';
        }
    }

    /**
     * Accessor para verificar si tiene proyectos
     */
    public function getTieneProyectosAttribute()
    {
        try {
            return $this->proyectosActivos()->exists();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Accessor para color del estado en UI
     */
    public function getEstadoColorAttribute()
    {
        return $this->activo ? 'success' : 'secondary';
    }

    /**
     * Accessor para texto del estado
     */
    public function getEstadoTextoAttribute()
    {
        return $this->activo ? 'Activa' : 'Inactiva';
    }

    // ========== MÉTODOS ESTÁTICOS ==========

    /**
     * Generar código automático para nueva escuela
     */
    public static function generarCodigo()
    {
        try {
            $ultima = self::orderBy('id_escuela', 'desc')->first();
            $numero = $ultima ? ($ultima->id_escuela + 1) : 1;
            return 'ESC-' . str_pad($numero, 3, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            return 'ESC-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        }
    }

    /**
     * Obtener estadísticas generales de escuelas
     */
    public static function obtenerEstadisticas()
    {
        try {
            return [
                'total' => self::count(),
                'activas' => self::where('activo', true)->count(),
                'inactivas' => self::where('activo', false)->count(),
                'con_proyectos' => self::conProyectos()->count(),
                'con_innovacion' => self::conProyectosInnovacion()->count(),
                'sin_proyectos' => self::activos()->whereDoesntHave('proyectosActivos')->count(),
                'ultimo_registro' => self::latest('created_at')->first(),
            ];
        } catch (\Exception $e) {
            return [
                'total' => 0,
                'activas' => 0,
                'inactivas' => 0,
                'con_proyectos' => 0,
                'con_innovacion' => 0,
                'sin_proyectos' => 0,
                'ultimo_registro' => null,
            ];
        }
    }

    /**
     * Obtener lista para select/dropdown
     */
    public static function paraSelect()
    {
        try {
            return self::activos()
                      ->ordenadoPorNombre()
                      ->pluck('nombre_completo', 'id_escuela');
        } catch (\Exception $e) {
            return collect();
        }
    }

    /**
     * Buscar escuelas por término
     */
    public static function buscarEscuelas($termino, $limite = 10)
    {
        try {
            return self::activos()
                      ->buscar($termino)
                      ->ordenadoPorNombre()
                      ->limit($limite)
                      ->get();
        } catch (\Exception $e) {
            return collect();
        }
    }

    // ========== MÉTODOS DE INSTANCIA ==========

    /**
     * Verificar si puede ser eliminada
     */
    public function puedeEliminarse()
    {
        try {
            return !$this->tieneProyectos;
        } catch (\Exception $e) {
            return true;
        }
    }

    /**
     * Activar/Desactivar escuela
     */
    public function cambiarEstado()
    {
        try {
            $this->activo = !$this->activo;
            return $this->save();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Obtener resumen de proyectos
     */
    public function getResumenProyectos()
    {
        try {
            return [
                'total_activos' => $this->proyectosActivos()->count(),
                'innovacion' => $this->proyectosInnovacion()->count(),
                'completados' => $this->proyectosActivos()
                                     ->whereHas('estadoProyecto', function($q) {
                                         $q->where('nombre', 'Completado');
                                     })->count(),
                'en_proceso' => $this->proyectosActivos()
                                    ->whereHas('estadoProyecto', function($q) {
                                        $q->whereIn('nombre', ['Iniciado', 'En proceso']);
                                    })->count(),
                'ultimo_proyecto' => $this->proyectosActivos()
                                         ->latest('created_at')
                                         ->first(),
            ];
        } catch (\Exception $e) {
            return [
                'total_activos' => 0,
                'innovacion' => 0,
                'completados' => 0,
                'en_proceso' => 0,
                'ultimo_proyecto' => null,
            ];
        }
    }

    /**
     * Obtener proyectos recientes
     */
    public function getProyectosRecientes($limite = 5)
    {
        try {
            return $this->proyectosActivos()
                        ->with(['estadoProyecto'])
                        ->latest('created_at')
                        ->limit($limite)
                        ->get();
        } catch (\Exception $e) {
            return collect();
        }
    }

    // ========== MÉTODOS DE VALIDACIÓN ==========

    /**
     * Validar datos de escuela
     */
    public static function validarDatos($datos)
    {
        $errores = [];

        if (empty($datos['nombre'])) {
            $errores[] = 'El nombre es obligatorio';
        } elseif (strlen($datos['nombre']) < 3) {
            $errores[] = 'El nombre debe tener al menos 3 caracteres';
        }

        if (empty($datos['abreviatura'])) {
            $errores[] = 'La abreviatura es obligatoria';
        } elseif (strlen($datos['abreviatura']) > 10) {
            $errores[] = 'La abreviatura no puede tener más de 10 caracteres';
        }

        // Verificar duplicados
        if (!empty($datos['codigo'])) {
            $existe = self::where('codigo', $datos['codigo']);
            if (isset($datos['id_escuela'])) {
                $existe = $existe->where('id_escuela', '!=', $datos['id_escuela']);
            }
            if ($existe->exists()) {
                $errores[] = 'El código ya existe';
            }
        }

        return $errores;
    }

    /**
     * Verificar si el código está disponible
     */
    public static function codigoDisponible($codigo, $excluirId = null)
    {
        try {
            $query = self::where('codigo', $codigo);
            if ($excluirId) {
                $query = $query->where('id_escuela', '!=', $excluirId);
            }
            return !$query->exists();
        } catch (\Exception $e) {
            return false;
        }
    }
}