<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\Usuario;

class AreaUsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $codigos = Area::where('tipo','interna')->pluck('id','codigo');
        $map = [
            'admin' => ['INNOV','TRANSF','PROPINT'],
            // Agrega aquí los ~15 administrativos con sus áreas internas
        ];
        foreach ($map as $username => $areasCod) {
            $u = Usuario::where('username',$username)->first();
            if (!$u) continue;
            $areaIds = collect($areasCod)->map(fn($c)=>$codigos[$c] ?? null)->filter()->values();
            $u->areas()->syncWithoutDetaching($areaIds);
        }
    }
}


