<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CargoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cargo')->insert([
            ['nombre' => 'Director', 'descripcion' => 'Director general', 'activo' => 1],
            ['nombre' => 'Secretario', 'descripcion' => 'Secretario administrativo', 'activo' => 1],
            ['nombre' => 'Analista', 'descripcion' => 'Analista de sistemas', 'activo' => 1],
            ['nombre' => 'Asistente', 'descripcion' => 'Asistente de oficina', 'activo' => 1],
        ]);
    }
}
