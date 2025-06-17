<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class CrearUsuario extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'usuarios:crear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea usuarios de prueba rápidamente';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creando usuarios de prueba...');

        // Crear usuario admin
        $admin = Usuario::create([
            'username' => 'admin',
            'password_hash' => Hash::make('123456'),
            'estado' => true,
            'fecha_creacion' => now(),
            'intentos_fallidos' => 0,
            'id_persona' => 1,
            'id_rol_usuario' => 1
        ]);

        $this->info('Usuario admin creado con ID: ' . $admin->id_usuario);

        // Crear usuario test
        $test = Usuario::create([
            'username' => 'test',
            'password_hash' => Hash::make('123456'),
            'estado' => true,
            'fecha_creacion' => now(),
            'intentos_fallidos' => 0,
            'id_persona' => 2,
            'id_rol_usuario' => 1
        ]);

        $this->info('Usuario test creado con ID: ' . $test->id_usuario);

        $this->info('¡Usuarios creados exitosamente!');
        $this->info('Username: admin | Password: 123456');
        $this->info('Username: test | Password: 123456');
        
        return 0;
    }
}