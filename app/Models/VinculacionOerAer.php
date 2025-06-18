<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VinculacionOerAer extends Model
{
    use HasFactory;
    protected $table = 'vinculacion_oer_aer';
    protected $primaryKey = 'id_vinculacion_oer_aer';
    public $timestamps = true;
    protected $guarded = [];

    public function vinculacionOer() {
        return $this->belongsTo(VinculacionOer::class, 'id_vinculacion_oer', 'id_vinculacion_oer');
    }
}
