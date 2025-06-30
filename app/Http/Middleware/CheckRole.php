<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Obtener el rol del usuario, con manejo de caso nulo
        $userRole = $user->id_rol_usuario ?? null;

        if ($userRole === null) {
            return redirect()->route('inicio')->with('error', 'Rol de usuario no definido.');
        }

        // Mapear roles a secciones permitidas
        $allowedRoutes = [
            1 => ['*'], // Acceso total
            2 => ['*', '!propiedad'], // Todo menos Propiedad Intelectual
            3 => ['personas', 'proyectos', 'indicadores'], // Solo estas secciones
        ];

        // Verificar si el rol existe en los allowedRoutes
        if (!array_key_exists($userRole, $allowedRoutes)) {
            return redirect()->route('inicio')->with('error', 'Rol no reconocido.');
        }

        $currentRoute = $request->route()->getName() ?? $request->path(); // Usar path() en lugar de segment(1) para mayor precisión

        // Verificar si la ruta actual está permitida
        $hasAccess = false;
        foreach ($allowedRoutes[$userRole] as $allowed) {
            if ($allowed === '*') {
                $hasAccess = true;
                break;
            } elseif ($allowed === "!{$currentRoute}") {
                $hasAccess = false;
                break;
            } elseif (strpos($currentRoute, $allowed) === 0) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            return redirect()->route('inicio')->with('error', 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}