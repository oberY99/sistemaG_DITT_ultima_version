<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vinculacion extends Model
{
    use HasFactory;
    protected $table = 'vinculacion';
    protected $primaryKey = 'id_vinculacion';
    public $timestamps = true;
    protected $guarded = [];

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'id_proyecto'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relación con el proyecto
    public function proyecto()
    {
        // La clave foránea en la tabla vinculacion es id_proyecto
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    // --- RELACIONES ANTERIORES ---

    public function vinculacionOer()
    {
        return $this->hasMany(VinculacionOer::class, 'id_vinculacion');
    }

    public function vinculacionOds()
    {
        return $this->hasMany(VinculacionOds::class, 'id_vinculacion');
    }




    public function institucionesColaboradoras()
    {
        return $this->hasMany(InstitucionColaboradora::class, 'id_vinculacion', 'id_vinculacion');
    }

}
