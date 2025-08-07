<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoTransferencia;
use Illuminate\Support\Facades\DB;

class TipoTransferenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tipos_transferencia')->delete();

        $tipos = [
            [
                'id' => 1,
                'nombre' => 'Comercial',
                'descripcion' => 'Transferencia orientada a generar ingresos mediante la aplicación de conocimiento y resultados de investigación en el sector productivo.',
                'modalidades' => json_encode(['Licencia', 'Consultoría', 'Asesoramiento']),
                'activo' => true,
            ],
            [
                'id' => 2,
                'nombre' => 'No Comercial',
                'descripcion' => 'Transferencia que busca compartir y difundir el conocimiento universitario sin fines de lucro directo, con impacto social y formativo.',
                'modalidades' => json_encode(['Acuerdos de colaboración', 'Capacitación y formación', 'Publicaciones y divulgación']),
                'activo' => true,
            ],
            [
                'id' => 3,
                'nombre' => 'Generación de Empresas de Base Tecnológica',
                'descripcion' => 'Transferencia que implica crear empresas para aplicar y comercializar innovaciones desarrolladas en la universidad.',
                'modalidades' => json_encode(['Spin-off', 'Startups']),
                'activo' => true,
            ],
            // Puedes agregar más tipos si es necesario
        ];

        foreach ($tipos as $tipo) {
            TipoTransferencia::create($tipo);
        }
    }
}
