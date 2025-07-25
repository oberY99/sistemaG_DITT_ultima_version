<?php

namespace Tests\Feature;

use App\Models\Evento;
use App\Models\Persona;
use App\Models\TipoEvento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class EventosModuleTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear usuario para pruebas
        $this->user = User::factory()->create([
            'username' => 'testuser',
            'password' => bcrypt('password'),
            'id_rol' => 1, // admin
            'estado' => 1,
        ]);
        
        // Crear datos iniciales necesarios
        $this->createInitialData();
    }
    
    /**
     * Crear datos iniciales para las pruebas
     */
    private function createInitialData()
    {
        // Crear tipo de evento
        TipoEvento::create([
            'id_tipo_evento' => 1,
            'nombre' => 'Conferencia',
            'descripcion' => 'Evento de conferencias',
            'estado' => 1
        ]);
        
        // Crear persona responsable
        Persona::create([
            'id_persona' => 1,
            'nombre' => 'John',
            'apellido' => 'Doe',
            'email' => 'john@example.com',
            'id_tipo_persona' => 1,
            'estado' => 1
        ]);
    }

    /**
     * Prueba de acceso a la página principal de eventos
     */
    public function test_puede_ver_pagina_eventos()
    {
        $response = $this->actingAs($this->user)
                         ->get(route('eventos.index'));
        
        $response->assertStatus(200)
                 ->assertSee('Gestión de Eventos');
    }
    
    /**
     * Prueba de creación de evento mediante el controlador
     */
    public function test_puede_crear_evento_via_controlador()
    {
        Storage::fake('public');
        
        $imagen = UploadedFile::fake()->image('evento.jpg');
        
        $eventoData = [
            'codigo' => 'EVT001',
            'nombre' => 'Evento de Prueba',
            'descripcion' => 'Descripción del evento de prueba',
            'fecha_inicio' => '2025-08-01',
            'fecha_fin' => '2025-08-02',
            'ubicacion' => 'Salón Principal',
            'cupo_max' => 50,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'imagen' => $imagen,
            'estado' => 1
        ];
        
        $response = $this->actingAs($this->user)
                         ->post(route('evento.store'), $eventoData);
        
        $response->assertRedirect();
        
        $this->assertDatabaseHas('evento', [
            'codigo' => 'EVT001',
            'nombre' => 'Evento de Prueba'
        ]);
        
        // Verificar que la imagen se haya guardado
        $evento = Evento::where('codigo', 'EVT001')->first();
        if ($evento && $evento->url_imagen) {
            $this->assertFileExists(Storage::disk('public')->path($evento->url_imagen));
        }
    }
    
    /**
     * Prueba de actualización de evento mediante el controlador
     */
    public function test_puede_actualizar_evento_via_controlador()
    {
        // Crear evento para actualizar
        $evento = Evento::create([
            'codigo' => 'EVT002',
            'nombre' => 'Evento para Actualizar',
            'descripcion' => 'Descripción original',
            'fecha_inicio' => '2025-09-01',
            'fecha_fin' => '2025-09-02',
            'ubicacion' => 'Ubicación Original',
            'cupo_max' => 30,
            'inscritos_actual' => 0,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        $updateData = [
            'codigo' => 'EVT002',
            'nombre' => 'Evento Actualizado',
            'descripcion' => 'Nueva descripción',
            'fecha_inicio' => '2025-09-10',
            'fecha_fin' => '2025-09-12',
            'ubicacion' => 'Nueva Ubicación',
            'cupo_max' => 40,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ];
        
        $response = $this->actingAs($this->user)
                         ->put(route('evento.update', $evento->id_evento), $updateData);
        
        $response->assertRedirect();
        
        $this->assertDatabaseHas('evento', [
            'id_evento' => $evento->id_evento,
            'nombre' => 'Evento Actualizado',
            'descripcion' => 'Nueva descripción',
            'ubicacion' => 'Nueva Ubicación'
        ]);
    }
    
    /**
     * Prueba de eliminación de evento mediante el controlador
     */
    public function test_puede_eliminar_evento_via_controlador()
    {
        // Crear evento para eliminar
        $evento = Evento::create([
            'codigo' => 'EVT003',
            'nombre' => 'Evento para Eliminar',
            'descripcion' => 'Descripción para eliminar',
            'fecha_inicio' => '2025-10-01',
            'fecha_fin' => '2025-10-02',
            'ubicacion' => 'Ubicación',
            'cupo_max' => 20,
            'inscritos_actual' => 0,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        $response = $this->actingAs($this->user)
                         ->delete(route('evento.destroy', $evento->id_evento));
        
        $response->assertRedirect();
        
        $this->assertDatabaseMissing('evento', [
            'id_evento' => $evento->id_evento,
            'estado' => 1
        ]);
    }
    
    /**
     * Prueba del componente Livewire para listar eventos
     */
    public function test_componente_livewire_muestra_eventos()
    {
        // Crear varios eventos
        Evento::create([
            'codigo' => 'EVT004',
            'nombre' => 'Evento Livewire 1',
            'descripcion' => 'Descripción 1',
            'fecha_inicio' => '2025-11-01',
            'fecha_fin' => '2025-11-02',
            'ubicacion' => 'Ubicación 1',
            'cupo_max' => 25,
            'inscritos_actual' => 0,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        Evento::create([
            'codigo' => 'EVT005',
            'nombre' => 'Evento Livewire 2',
            'descripcion' => 'Descripción 2',
            'fecha_inicio' => '2025-12-01',
            'fecha_fin' => '2025-12-02',
            'ubicacion' => 'Ubicación 2',
            'cupo_max' => 35,
            'inscritos_actual' => 0,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        Livewire::test('eventos-listado')
            ->assertSee('EVT004')
            ->assertSee('Evento Livewire 1')
            ->assertSee('EVT005')
            ->assertSee('Evento Livewire 2');
    }
    
    /**
     * Prueba de búsqueda en el componente Livewire
     */
    public function test_componente_livewire_permite_busqueda()
    {
        // Crear eventos con nombres diferentes
        Evento::create([
            'codigo' => 'CONF001',
            'nombre' => 'Conferencia Laravel',
            'descripcion' => 'Descripción conferencia',
            'fecha_inicio' => '2025-11-01',
            'fecha_fin' => '2025-11-02',
            'ubicacion' => 'Salón A',
            'cupo_max' => 25,
            'inscritos_actual' => 0,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        Evento::create([
            'codigo' => 'SEM001',
            'nombre' => 'Seminario PHP',
            'descripcion' => 'Descripción seminario',
            'fecha_inicio' => '2025-12-01',
            'fecha_fin' => '2025-12-02',
            'ubicacion' => 'Salón B',
            'cupo_max' => 35,
            'inscritos_actual' => 0,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        // Buscar por nombre "Laravel"
        Livewire::test('eventos-listado')
            ->set('search', 'Laravel')
            ->assertSee('Conferencia Laravel')
            ->assertDontSee('Seminario PHP');
        
        // Buscar por código "SEM"
        Livewire::test('eventos-listado')
            ->set('search', 'SEM')
            ->assertSee('Seminario PHP')
            ->assertDontSee('Conferencia Laravel');
    }
    
    /**
     * Prueba de creación de evento mediante componente Livewire
     */
    public function test_componente_livewire_permite_crear_evento()
    {
        Storage::fake('public');
        
        $imagen = UploadedFile::fake()->image('evento_livewire.jpg');
        
        Livewire::test('eventos-listado')
            ->set('codigo', 'EVT006')
            ->set('nombre', 'Evento Creado con Livewire')
            ->set('descripcion', 'Descripción del evento Livewire')
            ->set('fecha_inicio', '2025-08-15')
            ->set('fecha_fin', '2025-08-16')
            ->set('ubicacion', 'Ubicación Livewire')
            ->set('cupo_max', 45)
            ->set('id_tipo_evento', 1)
            ->set('id_responsable', 1)
            ->set('tempImagen', $imagen)
            ->set('estado', true)
            ->call('createEvento')
            ->assertEmitted('evento-guardado');
        
        $this->assertDatabaseHas('evento', [
            'codigo' => 'EVT006',
            'nombre' => 'Evento Creado con Livewire'
        ]);
    }
    
    /**
     * Prueba de validación en creación de evento con Livewire
     */
    public function test_componente_livewire_valida_datos_evento()
    {
        Livewire::test('eventos-listado')
            ->call('abrirModalCrear')
            ->set('evento.nombre', '')
            ->set('evento.fecha_inicio', '')
            ->set('evento.id_tipo_evento', '')
            ->call('guardarEvento')
            ->assertHasErrors(['evento.nombre', 'evento.fecha_inicio', 'evento.id_tipo_evento']);
    }
    
    /**
     * Prueba de acceso al dashboard de eventos
     */
    public function test_puede_ver_dashboard_eventos()
    {
        $response = $this->actingAs($this->user)
                         ->get(route('eventos.dashboard'));
        
        $response->assertStatus(200)
                 ->assertSee('Panel de Control de Eventos')
                 ->assertSeeLivewire('eventos-estadisticas')
                 ->assertSeeLivewire('eventos-calendario');
    }
    
    /**
     * Prueba del componente Livewire del calendario de eventos
     */
    public function test_componente_calendario_muestra_eventos()
    {
        // Crear evento para el mes actual
        $fechaInicio = now()->startOfMonth()->addDays(5);
        
        Evento::create([
            'codigo' => 'CAL001',
            'nombre' => 'Evento de Calendario',
            'descripcion' => 'Descripción del evento',
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaInicio->copy()->addHours(2),
            'ubicacion' => 'Sala Virtual',
            'cupo_max' => 30,
            'inscritos_actual' => 10,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        Livewire::test('eventos-calendario')
            ->assertSee($fechaInicio->format('d'))
            ->assertSee('Evento');
    }
    
    /**
     * Prueba del componente Livewire de estadísticas de eventos
     */
    public function test_componente_estadisticas_muestra_datos()
    {
        // Crear eventos para generar estadísticas
        $fechaActual = now();
        
        // Evento este mes
        Evento::create([
            'codigo' => 'EST001',
            'nombre' => 'Evento Estadística 1',
            'descripcion' => 'Descripción estadística',
            'fecha_inicio' => $fechaActual->copy()->subDays(5),
            'fecha_fin' => $fechaActual->copy()->subDays(5)->addHours(3),
            'ubicacion' => 'Sala A',
            'cupo_max' => 40,
            'inscritos_actual' => 35,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        // Evento mes pasado
        Evento::create([
            'codigo' => 'EST002',
            'nombre' => 'Evento Estadística 2',
            'descripcion' => 'Descripción estadística 2',
            'fecha_inicio' => $fechaActual->copy()->subMonth(),
            'fecha_fin' => $fechaActual->copy()->subMonth()->addHours(2),
            'ubicacion' => 'Sala B',
            'cupo_max' => 25,
            'inscritos_actual' => 20,
            'id_tipo_evento' => 1,
            'id_responsable' => 1,
            'estado' => 1
        ]);
        
        Livewire::test('eventos-estadisticas')
            ->assertSee('Estadísticas de Eventos')
            ->assertSee('Total de Eventos');
    }
}
