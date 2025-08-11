<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            TipoTransferenciaSeeder::class,
            EstadoDesarrolloSeeder::class,
            TipoPropiedadIntelectualSeeder::class,
            EstadoTransferenciaSeeder::class,
            EstadoSpinOffSeeder::class,
            SemillerosSeeder::class,
            FormacionSeeder::class,
        ]);
    }
}
