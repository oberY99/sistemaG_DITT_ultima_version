<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aer;

class Oer extends Model
{
    protected $table = 'oer';
    protected $primaryKey = 'id_oer';
    public $timestamps = false;

    /**
     * Define la relación muchos a muchos con el modelo Aer.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function aers()
    {
        // Se asume que la tabla pivote es 'aer_oer' y las claves foráneas son 'id_oer' y 'id_aer'.
        return $this->belongsToMany(Aer::class, 'aer_oer', 'id_oer', 'id_aer');
    }
}
