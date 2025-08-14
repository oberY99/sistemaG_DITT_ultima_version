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
        $username = strtolower((string)($user->username ?? ''));
        if (($user->id_rol_usuario ?? null) === 5 || in_array($username, ['ober','ever'], true)) return true; // superadmin/core
        if (($user->id_rol_usuario ?? null) === 1) return true; // admin
        if ($user->id_persona && $s->id_coordinador && $user->id_persona === $s->id_coordinador) return true; // coordinador
        if (method_exists($user, 'areas')) {
            $uAreas = $user->areas()->pluck('id');
            $sAreas = $s->areas()->pluck('id');
            if ($uAreas->intersect($sAreas)->isNotEmpty()) return true; // administrativo del área
        }
        return false;
    }

    public function delete(Usuario $user, Semillero $s): bool
    {
        $username = strtolower((string)($user->username ?? ''));
        if (($user->id_rol_usuario ?? null) === 5 || in_array($username, ['ober','ever'], true)) return true; // superadmin/core
        if (($user->id_rol_usuario ?? null) === 3) return false; // docente no elimina
        if (($user->id_rol_usuario ?? null) === 1) return true;  // admin sí
        if ($user->id_persona && $s->id_coordinador && $user->id_persona === $s->id_coordinador) return true;
        if (method_exists($user, 'areas')) {
            $uAreas = $user->areas()->pluck('id');
            $sAreas = $s->areas()->pluck('id');
            return $uAreas->intersect($sAreas)->isNotEmpty();
        }
        return false;
    }
}


