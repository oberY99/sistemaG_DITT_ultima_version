<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Usuario;

class SpatieRolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'semilleros.view','semilleros.manage',
            'formacion.cursos.view','formacion.cursos.manage',
            'formacion.actividades.view','formacion.actividades.manage',
            'transferencia.view','transferencia.manage',
            'poi.view','poi.manage',
        ];
        foreach ($permissions as $p) {
            Permission::findOrCreate($p, 'web');
        }
        $super = Role::findOrCreate('superadmin', 'web');
        $super->givePermissionTo($permissions);

        $admin = Role::findOrCreate('admin', 'web');
        $admin->givePermissionTo($permissions);

        $user = Usuario::where('username','ober')->first();
        if ($user) {
            // Nota: requiere que el modelo Usuario use el trait HasRoles en tiempo de ejecución del paquete.
            // Si no lo incluye, Spatie permite asignar roles vía DB, pero para helpers can() necesitarás el trait.
            try {
                $user->syncRoles(['superadmin']);
            } catch (\Throwable $e) {
                // fallback silencioso si el modelo aún no tiene el trait
            }
        }
    }
}


