<?php

namespace App\Policies;

use App\Models\TransferenciaTecnologica;
use App\Models\Usuario;

class TransferenciaTecnologicaPolicy
{
    public function view(Usuario $user, TransferenciaTecnologica $t): bool
    {
        return true;
    }

    public function manage(Usuario $user, TransferenciaTecnologica $t): bool
    {
        if (($user->id_rol_usuario ?? null) === 1) return true;
        // Por área (si el modelo tiene area_id) o por responsable (si hay campo id_responsable)
        if (property_exists($t, 'area_id') && method_exists($user, 'areas') && $user->areas()->pluck('id')->contains($t->area_id)) return true;
        if (property_exists($t, 'id_responsable') && $t->id_responsable && $t->id_responsable === $user->id_usuario) return true;
        return false;
    }
}


