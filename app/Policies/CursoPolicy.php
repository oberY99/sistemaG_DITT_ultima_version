<?php

namespace App\Policies;

use App\Models\Curso;
use App\Models\Usuario;

class CursoPolicy
{
    public function view(Usuario $user, Curso $c): bool
    {
        return true;
    }

    public function manage(Usuario $user, Curso $c): bool
    {
        $username = strtolower((string)($user->username ?? ''));
        if (($user->id_rol_usuario ?? null) === 5 || in_array($username, ['ober','ever'], true)) return true;
        if (($user->id_rol_usuario ?? null) === 1) return true;
        // Docente del curso puede gestionar
        $isDoc = \DB::table('curso_docente')
            ->where('id_curso', $c->id_curso)
            ->where('id_persona', $user->id_persona)
            ->exists();
        if ($isDoc) return true;
        if (property_exists($c, 'area_id') && method_exists($user, 'areas')) {
            return $user->areas()->pluck('id')->contains($c->area_id);
        }
        return false;
    }

    public function delete(Usuario $user, Curso $c): bool
    {
        $username = strtolower((string)($user->username ?? ''));
        if (($user->id_rol_usuario ?? null) === 5 || in_array($username, ['ober','ever'], true)) return true;
        // Docente (rol 3) puede gestionar pero no eliminar
        if (($user->id_rol_usuario ?? null) === 3) return false;
        // Admin (1) puede eliminar
        if (($user->id_rol_usuario ?? null) === 1) return true;
        // Coordinadores por área pueden eliminar si pertenece a su área
        if (property_exists($c, 'area_id') && method_exists($user, 'areas')) {
            return $user->areas()->pluck('id')->contains($c->area_id);
        }
        return false;
    }
}


