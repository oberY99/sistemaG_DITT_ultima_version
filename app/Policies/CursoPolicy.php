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
}


