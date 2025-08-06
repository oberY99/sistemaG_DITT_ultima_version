<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContratoTransferencia extends Model
{
    use HasFactory;

    protected $table = 'contratos_transferencia';

    protected $fillable = [
        'id_transferencia',
        'id_tipo_contrato',
        'numero_contrato',
        'objeto_contrato',
        'fecha_firma',
        'fecha_inicio',
        'fecha_fin',
        'valor_economico',
        'condiciones_pago',
        'confidencialidad',
        'id_documento_adjunto',
        'estado',
        'creado_por',
        'activo',
    ];

    /**
     * Get the transferencia tecnologica that owns the contrato.
     */
    public function transferenciaTecnologica()
    {
        return $this->belongsTo(TransferenciaTecnologica::class, 'id_transferencia');
    }

    /**
     * Get the tipo de contrato for the transferencia.
     */
    public function tipoContrato()
    {
        return $this->belongsTo(TipoContrato::class, 'id_tipo_contrato');
    }

    /**
     * Get the documento adjunto for the contrato.
     */
    public function documentoAdjunto()
    {
        return $this->belongsTo(Documento::class, 'id_documento_adjunto');
    }
}
