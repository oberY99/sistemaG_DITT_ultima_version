<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use App\Models\Area;

class AdminSuperusersSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Asegurar rol 5 en tabla rol_usuario
        if (DB::table('rol_usuario')->where('id_rol_usuario', 5)->doesntExist()) {
            DB::table('rol_usuario')->insert([
                'id_rol_usuario' => 5,
                'nombre_rol' => 'Superadmin',
                'descripcion' => 'Acceso total al sistema para soporte',
                'nivel_permisos' => 5,
                'activo' => 1,
            ]);
        }

        // 2) Mapear usuarios y roles deseados
        $roleByUsername = [
            // Superadmins
            'ober' => 5,
            'ever' => 5,
            // Administradores
            'nerida' => 1,
            'gabriela' => 1,
            'ronald' => 1,
            'ivet' => 1,
            'manuel' => 1,
            // Coordinadores
            'alejandro' => 2,
            'betsy' => 2,
            'dair' => 2,
            'diana' => 2,
            'alvaro' => 2,
        ];

        foreach ($roleByUsername as $username => $idRol) {
            $u = Usuario::where('username', $username)->first();
            if ($u) {
                $u->update(['id_rol_usuario' => $idRol, 'estado' => 'Activo']);
            }
        }

        // 3) Vincular coordinadores a sus áreas internas (si existen)
        $coordinadorAreas = [
            'alejandro' => 'PROPINT', // Propiedad Intelectual
            'betsy' => 'PROPINT',
            'dair' => 'TRANSF', // Transferencia Tecnológica
            'alvaro' => 'INNOV', // Innovación
            'diana' => 'PROPINT',
        ];

        foreach ($coordinadorAreas as $username => $codigoArea) {
            $u = Usuario::where('username', $username)->first();
            $area = Area::where('codigo', $codigoArea)->first();
            if ($u && $area && method_exists($u, 'areas')) {
                $u->areas()->syncWithoutDetaching([$area->id]);
            }
        }
    }
}


