<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EstadoSpinOff;

class EstadoSpinOffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            ['nombre' => 'Idea', 'orden' => 1, 'color_badge' => 'light text-dark', 'descripcion' => 'Fase inicial de concepción del modelo de negocio.'],
            ['nombre' => 'Prototipo', 'orden' => 2, 'color_badge' => 'info', 'descripcion' => 'Desarrollo de un producto mínimo viable (MVP).'],
            ['nombre' => 'Validación', 'orden' => 3, 'color_badge' => 'primary', 'descripcion' => 'Validación del producto y modelo de negocio en el mercado.'],
            ['nombre' => 'Constitución', 'orden' => 4, 'color_badge' => 'warning text-dark', 'descripcion' => 'Proceso de formalización legal de la empresa.'],
            ['nombre' => 'Operación', 'orden' => 5, 'color_badge' => 'success', 'descripcion' => 'La empresa está operando y generando ventas iniciales.'],
            ['nombre' => 'Escalamiento', 'orden' => 6, 'color_badge' => 'purple', 'descripcion' => 'Crecimiento acelerado en mercado y operaciones.'],
            ['nombre' => 'Consolidado', 'orden' => 7, 'color_badge' => 'dark', 'descripcion' => 'Empresa madura con posición estable en el mercado.'],
        ];

        foreach ($estados as $estado) {
            EstadoSpinOff::create($estado);
        }
    }
}
