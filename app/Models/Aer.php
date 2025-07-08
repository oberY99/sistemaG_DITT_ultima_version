<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aer extends Model
{
    protected $table = 'aer';
    protected $primaryKey = 'id_aer';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function oer()
    {
        return $this->belongsTo(Oer::class, 'oer_id', 'id_oer');
    }
}
