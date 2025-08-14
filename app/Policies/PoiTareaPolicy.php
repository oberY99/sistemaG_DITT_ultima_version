<?php

namespace App\Policies;

use App\Models\PoiTarea;
use App\Models\Usuario;

class PoiTareaPolicy
{
    public function view(Usuario $user, PoiTarea $t): bool
    {
        return true;
    }

    public function manage(Usuario $user, PoiTarea $t): bool
    {
        $username = strtolower((string)($user->username ?? ''));
        if (($user->id_rol_usuario ?? null) === 5 || in_array($username, ['ober','ever'], true)) return true;
        if (($user->id_rol_usuario ?? null) === 1) return true;
        if (method_exists($user, 'areas')) {
            $ids = $user->areas()->pluck('id');
            return $ids->contains($t->area_id);
        }
        return false;
    }
}


