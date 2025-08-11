<?php

namespace App\Livewire;

use App\Models\Curso;
use App\Models\Persona;
use App\Models\Semillero;
use App\Models\SemilleroIntegrante;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ProyectosSemilleros extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public ?int $editingId = null;
    public array $form = [
        'nombre' => '',
        'descripcion' => '',
        'mision' => '',
        'vision' => '',
        'email_contacto' => '',
        'id_coordinador' => null,
        'fecha_creacion' => null,
    ];

    public bool $showModal = false;
    public string $leaderSearch = '';
    public array $leaderOptions = [];
    public string $personaSearch = '';
    public array $personaOptions = [];
    public array $integrantes = [];

    // KPIs
    public int $kpiActivos = 0;
    public int $kpiEnFormacion = 0;
    public int $kpiTotal = 0;
    public int $kpiConIntegrantes = 0;

    public function updatingSearch(): void { $this->resetPage(); }

    public function render()
    {
        $query = Semillero::query()->orderByDesc('created_at');
        if ($this->search) {
            $query->where(function($q){
                $q->where('nombre','like','%'.$this->search.'%')
                  ->orWhere('codigo','like','%'.$this->search.'%');
            });
        }
        $semilleros = $query->with('lider')->paginate($this->perPage);

        // Recomendaciones inteligentes de cursos según contexto del semillero
        $recomendados = $this->getRecomendacionesInteligentes();

        // KPIs
        $this->kpiTotal = Semillero::count();
        $this->kpiActivos = Semillero::where('activo', true)->count();
        $this->kpiConIntegrantes = SemilleroIntegrante::distinct('id_semillero')->count('id_semillero');
        // Definimos "En formación" como semilleros sin integrantes aún
        $this->kpiEnFormacion = max(0, $this->kpiTotal - $this->kpiConIntegrantes);

        return view('livewire.proyectos-semilleros', [
            'semilleros' => $semilleros,
            'recomendados' => $recomendados,
        ]);
    }

    public function openCreate(): void
    {
        Log::info('[Semilleros] openCreate');
        $this->editingId = null;
        $this->form = [
            'nombre' => '',
            'descripcion' => '',
            'mision' => '',
            'vision' => '',
            'email_contacto' => '',
            'id_coordinador' => null,
            'fecha_creacion' => now()->toDateString(),
        ];
        $this->showModal = true;
        $this->dispatch('modal-opened');
    }

    public function openEdit(int $id): void
    {
        Log::info('[Semilleros] openEdit', ['id' => $id]);
        $semillero = Semillero::findOrFail($id);
        $this->editingId = $id;
        $this->form = [
            'nombre' => $semillero->nombre,
            'descripcion' => $semillero->descripcion,
            'mision' => $semillero->mision ?? '',
            'vision' => $semillero->vision ?? '',
            'email_contacto' => $semillero->email_contacto ?? '',
            'id_coordinador' => $semillero->id_coordinador,
            'fecha_creacion' => optional($semillero->fecha_creacion)->toDateString(),
        ];
        $this->showModal = true;
        $this->dispatch('modal-opened');
        $this->refreshIntegrantes();
    }

    public function save(): void
    {
        Log::info('[Semilleros] save', ['editingId' => $this->editingId]);
        $validated = $this->validate([
            'form.nombre' => ['required','string','max:100'],
            'form.descripcion' => ['nullable','string'],
            'form.mision' => ['nullable','string'],
            'form.vision' => ['nullable','string'],
            'form.email_contacto' => ['nullable','email','max:100'],
            'form.id_coordinador' => ['nullable','integer'],
            'form.fecha_creacion' => ['nullable','date'],
        ]);

        if ($this->editingId) {
            $semillero = Semillero::findOrFail($this->editingId);
            $semillero->update($this->form);
        } else {
            $data = $this->form;
            $data['codigo'] = Semillero::generarCodigo();
            // Intentar vincular a documento existente, si no hay, dejar NULL
            try {
                if (Schema::hasTable('documento') && Schema::hasColumn('semillero', 'id_documento_constitucion')) {
                    $docId = DB::table('documento')->value('id_documento');
                    $data['id_documento_constitucion'] = $docId ?: null;
                }
            } catch (\Throwable $e) {
                $data['id_documento_constitucion'] = null;
            }
            $data['activo'] = true;
            Semillero::create($data);
        }

        $this->showModal = false;
        $this->dispatch('modal-closed');
        $this->dispatch('toast', type: 'success', message: 'Semillero guardado correctamente');
    }

    public function toggleEstado(int $id): void
    {
        Log::info('[Semilleros] toggleEstado', ['id' => $id]);
        $s = Semillero::findOrFail($id);
        $s->update(['activo' => !$s->activo]);
        $this->dispatch('toast', type: 'success', message: 'Estado actualizado');
    }

    // Autocompletado de líder (Persona)
    public function updatedLeaderSearch(): void
    {
        $term = trim($this->leaderSearch);
        if ($term === '') { $this->leaderOptions = []; return; }
        $this->leaderOptions = Persona::query()
            ->where('nombres', 'like', "%{$term}%")
            ->orWhere('nro_doc', 'like', "%{$term}%")
            ->orderBy('nombres')
            ->limit(10)
            ->get(['id_persona','nombres','nro_doc'])
            ->map(fn($p) => [
                'id' => $p->id_persona,
                'label' => $p->nombres.' ('.$p->nro_doc.')',
            ])->toArray();
    }

    public function selectLeader(int $personaId): void
    {
        $persona = Persona::find($personaId);
        if (!$persona) return;
        $this->form['id_coordinador'] = $persona->id_persona;
        $this->leaderSearch = $persona->nombres;
        $this->leaderOptions = [];
    }

    // Gestión de integrantes (solo edición)
    public function searchPersona(): void
    {
        $term = trim($this->personaSearch);
        if ($term === '') { $this->personaOptions = []; return; }
        $this->personaOptions = Persona::query()
            ->where('nombres', 'like', "%{$term}%")
            ->orWhere('nro_doc', 'like', "%{$term}%")
            ->orderBy('nombres')
            ->limit(10)
            ->get(['id_persona','nombres','nro_doc','correo'])
            ->map(fn($p) => [
                'id' => $p->id_persona,
                'label' => $p->nombres.' ('.$p->nro_doc.')',
                'correo' => $p->correo,
            ])->toArray();
    }

    public function addIntegrante(int $personaId): void
    {
        if (!$this->editingId) return;
        $semillero = Semillero::findOrFail($this->editingId);
        $persona = Persona::find($personaId);
        if (!$persona) return;
        SemilleroIntegrante::firstOrCreate([
            'id_semillero' => $semillero->id_semillero,
            'id_persona' => $persona->id_persona,
        ], [
            'dni' => $persona->nro_doc ?? null,
            'nombre' => $persona->nombres,
            'correo' => $persona->correo ?? null,
            'rol' => 'Miembro',
            'fecha_inicio' => now()->toDateString(),
            'activo' => true,
        ]);
        $this->personaSearch = '';
        $this->personaOptions = [];
        $this->refreshIntegrantes();
    }

    public function removeIntegrante(int $integranteId): void
    {
        if (!$this->editingId) return;
        $integrante = SemilleroIntegrante::find($integranteId);
        if ($integrante && $integrante->id_semillero === $this->editingId) {
            $integrante->delete();
        }
        $this->refreshIntegrantes();
    }

    // Accion inteligente: iniciar DOI (placeholder de integración con PI)
    public function iniciarDoi(int $id): void
    {
        Log::info('[Semilleros] iniciarDoi', ['id' => $id]);
        $semillero = Semillero::find($id);
        if (!$semillero) return;
        $this->dispatch('doi-iniciar', id: $semillero->id_semillero, codigo: $semillero->codigo, nombre: $semillero->nombre);
    }

    private function refreshIntegrantes(): void
    {
        if (!$this->editingId) { $this->integrantes = []; return; }
        $this->integrantes = SemilleroIntegrante::query()
            ->where('id_semillero', $this->editingId)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get(['id_semillero_integrante','id_persona','dni','nombre','correo','rol','fecha_inicio','activo'])
            ->map(fn($i) => [
                'id' => $i->id_semillero_integrante,
                'persona_id' => $i->id_persona,
                'dni' => $i->dni,
                'nombre' => $i->nombre,
                'correo' => $i->correo,
                'rol' => $i->rol,
                'fecha_inicio' => $i->fecha_inicio,
                'activo' => (bool)$i->activo,
            ])->toArray();
    }

    private function getRecomendacionesInteligentes(): array
    {
        // Si estamos editando un semillero, dar recomendaciones específicas
        if ($this->editingId) {
            $semillero = Semillero::find($this->editingId);
            if ($semillero) {
                $estadoInferido = $semillero->activo ? 'Activo' : 'En formación';
                return $this->getRecomendacionesPorEstado($estadoInferido);
            }
        }

        // Recomendaciones generales para semilleros nuevos (etapa inicial = Innovación)
        return $this->getRecomendacionesPorArea('Innovación');
    }

    private function getRecomendacionesPorEstado(string $estadoSemillero): array
    {
        switch ($estadoSemillero) {
            case 'En formación':
                // Semillero naciente: cursos de metodología y fundamentos
                return $this->getRecomendacionesPorArea('Innovación');
                
            case 'Activo':
                // Semillero maduro: puede estar listo para PI o TT
                $cursosPI = $this->getRecomendacionesPorArea('Propiedad Intelectual');
                $cursosTT = $this->getRecomendacionesPorArea('Transferencia Tecnológica');
                return array_merge($cursosPI, $cursosTT);
                
            default:
                return $this->getRecomendacionesPorArea('Innovación');
        }
    }

    private function getRecomendacionesPorArea(string $area): array
    {
        // Buscar cursos activos relacionados con el área
        $cursos = Curso::query()
            ->where('activo', true)
            ->where('descripcion', 'like', "%{$area}%")
            ->orWhere('nombre', 'like', "%{$area}%")
            ->latest()
            ->take(2)
            ->get(['codigo', 'nombre', 'modalidad', 'duracion_horas'])
            ->toArray();

        // Buscar actividades relacionadas
        $actividades = \App\Models\ActividadFormativa::query()
            ->where('activo', true)
            ->where('descripcion', 'like', "%{$area}%")
            ->orWhere('nombre', 'like', "%{$area}%")
            ->latest()
            ->take(1)
            ->get(['codigo', 'nombre', 'tipo', 'duracion_horas'])
            ->toArray();

        return array_merge($cursos, $actividades);
    }
}
