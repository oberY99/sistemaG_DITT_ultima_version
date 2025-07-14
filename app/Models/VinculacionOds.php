<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ods;

class VinculacionOds extends Model
{
    use HasFactory;
    protected $table = 'vinculacion_ods';
    protected $primaryKey = 'id_vinculacion_ods';
    public $timestamps = true;
    protected $guarded = [];

    public function vinculacion() {
        return $this->belongsTo(Vinculacion::class, 'id_vinculacion', 'id_vinculacion');
    }
    
    public function ods() {
        return $this->belongsTo(Ods::class, 'id_ods', 'id_ods');
    }
}
