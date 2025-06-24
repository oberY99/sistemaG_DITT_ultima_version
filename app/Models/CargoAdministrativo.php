<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CargoAdministrativo extends Model
{
    protected $table = 'cargo_administrativo';
    protected $primaryKey = 'id_cargo';
    public $timestamps = false;
    protected $fillable = ['nombre'];
}
