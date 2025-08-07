<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoPropiedadIntelectual;

class TipoPropiedadIntelectualSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            'Sin Protección',
            'Patente',
            'Modelo de Utilidad',
            'Marca',
            'Copyright',
        ];

        foreach ($tipos as $tipo) {
            TipoPropiedadIntelectual::create(['nombre' => $tipo]);
        }
    }
}
