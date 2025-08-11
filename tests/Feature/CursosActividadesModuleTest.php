<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CursosActividadesModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pantalla_cursos_carga(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/proyectos/cursos');
        $response->assertStatus(200);
    }

    public function test_pantalla_actividades_carga(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/proyectos/actividades');
        $response->assertStatus(200);
    }
}
