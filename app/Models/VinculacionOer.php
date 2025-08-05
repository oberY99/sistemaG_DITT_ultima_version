<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Oer;

class VinculacionOer extends Model
{
        use HasFactory;
    protected $table = 'vinculacion_oer';
    protected $primaryKey = 'id_vinculacion_oer';
    public $timestamps = true;
    protected $guarded = [];

    public function vinculacion() {
        return $this->belongsTo(Vinculacion::class, 'id_vinculacion', 'id_vinculacion');
    }

    public function aer() {
        return $this->belongsTo(Aer::class, 'id_aer', 'id_aer');
    }


    public function vinculacionOerAer() {
        return $this->hasMany(VinculacionOerAer::class, 'id_vinculacion_oer', 'id_vinculacion_oer');
    }
    
    public function oer() {
        return $this->belongsTo(Oer::class, 'id_oer', 'id_oer');
    }
}
