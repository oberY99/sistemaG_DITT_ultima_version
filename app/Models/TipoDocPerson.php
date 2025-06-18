<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocPerson extends Model
{
    protected $table = 'tipo_doc_person';
    protected $primaryKey = 'id_tipo_doc_person';
    public $timestamps = false;

    protected $fillable = ['tipo_documento', 'descripcion', 'activo'];
    
    protected $casts = ['activo' => 'boolean'];
}