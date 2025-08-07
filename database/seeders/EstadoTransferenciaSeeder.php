<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EstadoTransferencia;

class EstadoTransferenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            'Borrador',
            'En Revisión',
            'Aprobada',
            'Activa',
            'Finalizada',
            'Cancelada',
        ];

        foreach ($estados as $estado) {
            EstadoTransferencia::create(['nombre' => $estado]);
        }
    }
}
