<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function oer() {
        return $this->belongsTo(Oer::class, 'id_oer', 'id_oer');
    }
}
