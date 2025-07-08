<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subvenciones extends Model
{
    use HasFactory;

    // ⭐ CONFIGURACIÓN EXACTA SEGÚN TU BASE DE DATOS
    protected $table = 'proyectos_subvencionados';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // ⭐ CAMPOS FILLABLE EXACTOS DE TU TABLA
    protected $fillable = [
        'id_proyecto',
        'nombre_subvencion',
        'entidad_financiadora', 
        'monto_subvencion',
        'fecha_inicio_subvencion',
        'fecha_fin_subvencion',
        'estado_subvencion',
        'codigo_subvencion',
        'observaciones',
    ];

    // ⭐ CASTS SIN deleted_at
    protected $casts = [
        'fecha_inicio_subvencion' => 'date',
        'fecha_fin_subvencion' => 'date',
        'monto_subvencion' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ⭐ FECHAS SIN deleted_at
    protected $dates = [
        'fecha_inicio_subvencion',
        'fecha_fin_subvencion',
        'created_at',
        'updated_at'
    ];

    // ⭐ RELACIÓN CON PROYECTO
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    // ⭐ SCOPES ÚTILES
    public function scopeActivas($query)
    {
        return $query->where('estado_subvencion', 'Activo');
    }

    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombre_subvencion', 'like', "%{$termino}%")
              ->orWhere('entidad_financiadora', 'like', "%{$termino}%")
              ->orWhere('codigo_subvencion', 'like', "%{$termino}%");
        });
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado_subvencion', $estado);
    }

    public function scopePorEntidadFinanciadora($query, $entidad)
    {
        return $query->where('entidad_financiadora', 'like', "%{$entidad}%");
    }

    // ⭐ GENERAR CÓDIGO ÚNICO
    public static function generarCodigo()
    {
        $year = date('Y');
        $prefix = 'SUB-' . $year . '-';
        
        $ultimo = self::where('codigo_subvencion', 'like', $prefix . '%')
                     ->orderBy('codigo_subvencion', 'desc')
                     ->first();

        if ($ultimo && preg_match('/' . preg_quote($prefix) . '(\d+)/', $ultimo->codigo_subvencion, $matches)) {
            $numero = intval($matches[1]) + 1;
        } else {
            $numero = 1;
        }

        return $prefix . str_pad($numero, 3, '0', STR_PAD_LEFT);
    }

    // ⭐ OBTENER ENTIDADES FINANCIADORAS
    public static function obtenerEntidadesFinanciadoras()
    {
        return self::whereNotNull('entidad_financiadora')
                  ->where('entidad_financiadora', '!=', '')
                  ->distinct()
                  ->pluck('entidad_financiadora')
                  ->sort()
                  ->values();
    }

    // ⭐ ESTADÍSTICAS
    public static function obtenerEstadisticas()
    {
        $total = self::count();
        $activas = self::where('estado_subvencion', 'Activo')->count();
        $monto_total = self::sum('monto_subvencion') ?? 0;
        
        return [
            'total' => $total,
            'activas' => $activas,
            'monto_total_solicitado' => $monto_total,
        ];
    }

    // ⭐ ACCESSORS
    public function getMontoFormateadoAttribute()
    {
        return 'S/. ' . number_format($this->monto_subvencion ?? 0, 2, '.', ',');
    }
}