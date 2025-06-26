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

    public function oers()
    {
        return $this->belongsToMany(Oer::class, 'aer_oer', 'id_aer', 'id_oer');
    }
}
