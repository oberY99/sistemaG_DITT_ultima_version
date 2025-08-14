<?php

namespace App\Policies;

use App\Models\ActividadFormativa;
use App\Models\Usuario;

class ActividadFormativaPolicy
{
    public function view(Usuario $user, ActividadFormativa $a): bool
    {
        return true;
    }

    public function manage(Usuario $user, ActividadFormativa $a): bool
    {
        $username = strtolower((string)($user->username ?? ''));
        if (($user->id_rol_usuario ?? null) === 5 || in_array($username, ['ober','ever'], true)) return true;
        if (($user->id_rol_usuario ?? null) === 1) return true;
        // Docente del curso/actividad puede gestionar
        $isDoc = \DB::table('actividad_docente')
            ->where('id_actividad_formativa', $a->id_actividad_formativa)
            ->where('id_persona', $user->id_persona)
            ->exists();
        if ($isDoc) return true;
        // Administrativo por área (si aplica un campo area_id o mapping) - omitir si no existe
        if (property_exists($a, 'area_id') && method_exists($user, 'areas')) {
            return $user->areas()->pluck('id')->contains($a->area_id);
        }
        return false;
    }

    public function delete(Usuario $user, ActividadFormativa $a): bool
    {
        $username = strtolower((string)($user->username ?? ''));
        if (($user->id_rol_usuario ?? null) === 5 || in_array($username, ['ober','ever'], true)) return true;
        if (($user->id_rol_usuario ?? null) === 3) return false; // Docente no elimina
        if (($user->id_rol_usuario ?? null) === 1) return true;  // Admin sí
        if (property_exists($a, 'area_id') && method_exists($user, 'areas')) {
            return $user->areas()->pluck('id')->contains($a->area_id);
        }
        return false;
    }
}


