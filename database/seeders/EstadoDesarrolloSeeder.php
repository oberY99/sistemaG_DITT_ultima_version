<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EstadoDesarrollo;

class EstadoDesarrolloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            'Idea',
            'Prototipo',
            'Producto',
            'Comercialización',
        ];

        foreach ($estados as $estado) {
            EstadoDesarrollo::create(['nombre' => $estado]);
        }
    }
}
