<?php

namespace App\Policies;

use App\Models\Semillero;
use App\Models\Usuario;

class SemilleroPolicy
{
    public function view(Usuario $user, Semillero $s): bool
    {
        return true; // listado/lectura permitido a usuarios autenticados
    }

    public function manage(Usuario $user, Semillero $s): bool
    {
        if (($user->id_rol_usuario ?? null) === 1) return true; // admin/superadmin
        if ($user->id_persona && $s->id_coordinador && $user->id_persona === $s->id_coordinador) return true; // coordinador
        if (method_exists($user, 'areas')) {
            $uAreas = $user->areas()->pluck('id');
            $sAreas = $s->areas()->pluck('id');
            if ($uAreas->intersect($sAreas)->isNotEmpty()) return true; // administrativo del área
        }
        return false;
    }
}


