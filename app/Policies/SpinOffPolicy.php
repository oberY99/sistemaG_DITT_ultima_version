<?php

namespace App\Policies;

use App\Models\SpinOff;
use App\Models\Usuario;

class SpinOffPolicy
{
    public function view(Usuario $user, SpinOff $s): bool
    {
        return true;
    }

    public function manage(Usuario $user, SpinOff $s): bool
    {
        if (($user->id_rol_usuario ?? null) === 1) return true;
        if (property_exists($s, 'area_id') && method_exists($user, 'areas')) {
            return $user->areas()->pluck('id')->contains($s->area_id);
        }
        return false;
    }
}


