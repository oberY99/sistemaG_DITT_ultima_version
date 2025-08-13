<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        // Áreas internas fijas
        $internas = [
            ['nombre' => 'Innovación', 'codigo' => 'INNOV'],
            ['nombre' => 'Transferencia Tecnológica', 'codigo' => 'TRANSF'],
            ['nombre' => 'Propiedad Intelectual', 'codigo' => 'PROPINT'],
        ];
        foreach ($internas as $i => $a) {
            Area::updateOrCreate(
                ['nombre' => $a['nombre']],
                [
                    'codigo' => $a['codigo'],
                    'tipo' => 'interna',
                    'activo' => true,
                    'orden' => $i + 1,
                ]
            );
        }

        // Ejemplo de áreas temáticas
        $tematicas = [
            ['nombre' => 'Ciencias de la Salud', 'codigo' => 'SALUD'],
            ['nombre' => 'Ciencias de la Educación, Humanidades y Sociales', 'codigo' => 'EDU'],
            ['nombre' => 'Ciencias Económicas Empresariales', 'codigo' => 'ECO'],
        ];
        foreach ($tematicas as $i => $a) {
            Area::updateOrCreate(
                ['nombre' => $a['nombre']],
                [
                    'codigo' => $a['codigo'],
                    'tipo' => 'tematica',
                    'activo' => true,
                    'orden' => $i + 10,
                ]
            );
        }
    }
}


