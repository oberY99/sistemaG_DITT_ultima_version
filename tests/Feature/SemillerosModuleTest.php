<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SemillerosModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pantalla_semilleros_carga(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/proyectos/semilleros');
        $response->assertStatus(200);
    }
}
