<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Semillero extends Model
{
    use HasFactory;

    protected $table = 'semillero';
    protected $primaryKey = 'id_semillero';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'mision',
        'vision',
        'fecha_creacion',
        'email_contacto',
        'id_coordinador',
        'estado',
        'id_proyecto',
        'id_documento_constitucion',
        'activo',
    ];

    protected $casts = [
        'fecha_creacion' => 'date',
        'activo' => 'boolean',
    ];

    public function integrantes()
    {
        return $this->hasMany(SemilleroIntegrante::class, 'id_semillero', 'id_semillero')
            ->where('activo', true);
    }

    public function integrantesTodos()
    {
        return $this->hasMany(SemilleroIntegrante::class, 'id_semillero', 'id_semillero');
    }

    public function proyectos()
    {
        return $this->belongsToMany(Proyecto::class, 'semillero_proyecto', 'id_semillero', 'id_proyecto')
            ->withPivot(['rol', 'activo'])
            ->withTimestamps();
    }

    // Áreas/disciplinas
    public function areas()
    {
        return $this->belongsToMany(Area::class, 'semillero_area', 'id_semillero', 'id_area');
    }

    // Resultados / logros
    public function resultados()
    {
        return $this->hasMany(\App\Models\SemilleroResultado::class, 'id_semillero');
    }

    public function documentos()
    {
        return $this->hasMany(\App\Models\SemilleroDocumento::class, 'id_semillero', 'id_semillero');
    }

    // Formación cursada
    public function cursos()
    {
        return $this->belongsToMany(\App\Models\Curso::class, 'semillero_curso', 'id_semillero', 'id_curso')->withTimestamps();
    }

    public function actividadesFormativas()
    {
        return $this->belongsToMany(\App\Models\ActividadFormativa::class, 'semillero_actividad', 'id_semillero', 'id_actividad')->withTimestamps();
    }

    public function coordinador()
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('persona')) {
                return $this->belongsTo(Persona::class, 'id_coordinador', 'id_persona');
            }
        } catch (\Exception $e) {}
        return $this->belongsTo(__CLASS__, 'id', 'id')->whereRaw('1=0');
    }

    // Alias para compatibilidad
    public function lider()
    {
        return $this->coordinador();
    }

    public function proyecto()
    {
        return $this->belongsTo(\App\Models\Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public static function generarCodigo(): string
    {
        $ultimo = static::orderBy('id_semillero', 'desc')->first();
        $numero = $ultimo ? ($ultimo->id_semillero + 1) : 1;
        return 'SEM-' . date('Y') . '-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }
}
