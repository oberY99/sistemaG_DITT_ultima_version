<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
    use HasFactory;

    protected $table = 'presupuesto'; // Asegúrate que el nombre coincida con tu tabla real
    protected $primaryKey = 'id_presupuesto'; // Ajusta si tu PK es diferente
    public $timestamps = true;

    protected $fillable = [
        'proyecto_id', // Clave foránea al proyecto
        'descripcion',
        'monto',
        // Agrega aquí otros campos relevantes de tu tabla presupuesto
    ];

    /**
     * Relación: Un presupuesto pertenece a un proyecto.
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id', 'id_proyecto');
    }
}
