<?php

namespace App\Policies;

use App\Models\ContratoTransferencia;
use App\Models\Usuario;

class ContratoTransferenciaPolicy
{
    public function view(Usuario $user, ContratoTransferencia $c): bool
    {
        return true;
    }

    public function manage(Usuario $user, ContratoTransferencia $c): bool
    {
        if (($user->id_rol_usuario ?? null) === 1) return true;
        if (property_exists($c, 'area_id') && method_exists($user, 'areas')) {
            return $user->areas()->pluck('id')->contains($c->area_id);
        }
        return false;
    }
}


