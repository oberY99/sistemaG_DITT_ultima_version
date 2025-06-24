<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oficina extends Model
{
    protected $table = 'oficina_dep';
    protected $primaryKey = 'id_oficina';
    public $timestamps = false;
}
