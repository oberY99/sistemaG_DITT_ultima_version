<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aer;

class Oer extends Model
{
    protected $table = 'oer';
    protected $primaryKey = 'id_oer';
    public $timestamps = false;

    public function aers()
    {
        return $this->hasMany(Aer::class, 'oer_id', 'id_oer');
    }

}
