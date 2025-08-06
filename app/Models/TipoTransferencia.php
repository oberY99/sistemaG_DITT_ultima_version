<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\TransferenciaTecnologica;

class TipoTransferencia extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tipos_transferencia';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'modalidad',
        'activo',
    ];

    /**
     * Obtener las transferencias tecnológicas asociadas a este tipo.
     */
    public function transferenciasTecnologicas()
    {
        return $this->hasMany(TransferenciaTecnologica::class, 'id_tipo_transferencia');
    }

    public $timestamps = false;
}
