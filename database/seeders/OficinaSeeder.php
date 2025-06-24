<?php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OficinaSeeder extends Seeder
{
    public function run()
    {
        $oficinas = [
            'Dirección Universitaria de Administración',
            'Dirección Universitaria Académica',
            'Dirección Universitaria de Bienestar',
            'Dirección Universitaria de Investigación',
            'Dirección Universitaria de Extensión',
            'Dirección Universitaria de Tecnologías de la Información',
            'Oficina de Personal',
            'Oficina de Abastecimiento',
            'Oficina de Contabilidad',
            'Oficina de Tesorería',
            'Oficina de Planificación',
            'Oficina de Calidad',
            'Oficina de Servicios Generales',
            'Oficina de Imagen Institucional',
            'Oficina de Asesoría Jurídica',
            'Área de Mantenimiento',
            'Área de Seguridad',
            'Área de Soporte Técnico',
        ];
        foreach ($oficinas as $nombre) {
            DB::table('oficina')->insert([
                'nombre' => $nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
