<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstitucionColaboradora extends Model
{
    use HasFactory;
    protected $table = 'institucion_colaboradora';
    protected $primaryKey = 'id_institucion_colaboradora';
    public $timestamps = true;
    protected $guarded = [];

    public function vinculacion() {
        return $this->belongsTo(Vinculacion::class, 'id_vinculacion', 'id_vinculacion');
    }
    public function representante() {
        return $this->belongsTo(Persona::class, 'id_representante', 'id_persona');
    }
}
