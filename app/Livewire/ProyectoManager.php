<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Proyecto;
use App\Models\Persona;
use App\Models\Integrante;
use App\Models\Vinculacion;
use App\Models\InstitucionColaboradora;
use Illuminate\Support\Facades\DB;
use App\Services\VinculacionService;

class ProyectoManager extends Component
{
    public int $proyectoId;
    public string $tab = 'general';
    public string $lwId = '';

    // Campos para Integrantes (búsqueda simple como cursos)
    public string $busquedaIntegrante = '';
    public array $sugerenciasIntegrante = [];
    public array $formIntegrante = [
        'id_persona' => null,
        'vinculo' => 'Interno',
        'rol' => 'Investigador',
        'observaciones' => null,
    ];

    // Campos para Instituciones
    public array $formInstitucion = [
        'nombre' => '',
        'tipo' => 'Convenio',
        'representante' => '',
        'contacto' => '',
    ];

    public function mount(int $proyectoId): void
    {
        $this->proyectoId = $proyectoId;
        // Identificador del componente para JS (Livewire v3)
        if (method_exists($this, 'getId')) {
            $this->lwId = (string) $this->getId();
        }
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function updatedBusquedaIntegrante(): void
    {
        $q = trim($this->busquedaIntegrante);
        if ($q === '') { $this->sugerenciasIntegrante = []; return; }
        $this->sugerenciasIntegrante = Persona::query()
            ->when(is_numeric($q), function($qq) use ($q) {
                $qq->where('nro_doc', 'like', "%$q%");
            }, function($qq) use ($q) {
                $qq->where('nombres', 'like', "%$q%");
            })
            ->orderByRaw("(CASE WHEN nro_doc LIKE ? THEN 0 ELSE 1 END), nro_doc", ["%$q%"])
            ->limit(15)
            ->get(['id_persona','nro_doc','nombres'])
            ->map(fn($p) => ['id' => $p->id_persona, 'label' => $p->nro_doc.' - '.$p->nombres])
            ->toArray();
    }

    public function seleccionarIntegrante(int $id, string $label = ''): void
    {
        $this->formIntegrante['id_persona'] = $id;
        $this->busquedaIntegrante = $label !== '' ? $label : (Persona::find($id)?->nro_doc . ' - ' . (Persona::find($id)?->nombres ?? ''));
        $this->sugerenciasIntegrante = [];
        // Nada más: la vista muestra el valor de busquedaIntegrante
    }

    public function agregarIntegrante(): void
    {
        $this->validate([
            'formIntegrante.id_persona' => ['required','integer','exists:persona,id_persona'],
        ]);
        $proyecto = Proyecto::findOrFail($this->proyectoId);
        $persona = Persona::findOrFail($this->formIntegrante['id_persona']);

        // Regla: solo un Investigador Principal por proyecto
        $rolSeleccionado = $this->formIntegrante['rol'] ?? 'Investigador';
        if ($rolSeleccionado === 'Investigador Principal') {
            $yaExisteIP = Integrante::where('proyecto_id', $proyecto->id_proyecto)
                ->where('activo', true)
                ->where('rol', 'Investigador Principal')
                ->exists();
            if ($yaExisteIP) {
                $this->dispatch('toast', type: 'error', message: 'Ya existe un Investigador Principal en este proyecto.');
                return;
            }
        }
        $nuevo = Integrante::firstOrCreate([
            'proyecto_id' => $proyecto->id_proyecto,
            'id_persona' => $persona->id_persona,
        ], [
            'dni' => $persona->nro_doc,
            'nombre' => $persona->nombres,
            'vinculo' => $this->formIntegrante['vinculo'] ?? 'Interno',
            'rol' => $this->formIntegrante['rol'] ?? 'Investigador',
            'activo' => true,
        ]);
        // Si ya existía, asegurar que quede activo y actualizar vínculo si cambió
        $nuevo->activo = true;
        if (!empty($this->formIntegrante['vinculo'])) { $nuevo->vinculo = $this->formIntegrante['vinculo']; }
        if (!empty($this->formIntegrante['rol'])) { $nuevo->rol = $this->formIntegrante['rol']; }
        $nuevo->save();
        $this->reset(['formIntegrante','busquedaIntegrante','sugerenciasIntegrante']);
        $this->formIntegrante = ['id_persona'=>null,'vinculo'=>'Interno','rol'=>'Investigador','observaciones'=>null];
        $this->dispatch('set-busqueda-integrante', label: '');
        $this->dispatch('toast', type: 'success', message: 'Integrante agregado');
    }

    public function quitarIntegrante(int $integranteId): void
    {
        $i = Integrante::findOrFail($integranteId);
        $i->delete();
        $this->dispatch('toast', type: 'success', message: 'Integrante removido');
    }

    public function updateIntegranteInline(int $id, string $campo, $valor): void
    {
        $permitidos = ['vinculo','nombre','rol'];
        if (!in_array($campo, $permitidos, true)) return;
        $i = Integrante::find($id);
        if (!$i) return;
        // Regla para rol: solo un Investigador Principal por proyecto
        if ($campo === 'rol' && $valor === 'Investigador Principal') {
            $existeOtro = Integrante::where('proyecto_id', $i->proyecto_id)
                ->where('id_integrante', '!=', $i->id_integrante)
                ->where('activo', true)
                ->where('rol', 'Investigador Principal')
                ->exists();
            if ($existeOtro) {
                $this->dispatch('toast', type: 'error', message: 'Solo puede haber un Investigador Principal.');
                return;
            }
        }
        $i->update([$campo => $valor]);
        $this->dispatch('toast', type: 'success', message: 'Integrante actualizado');
    }

    // Instituciones (ligero): asegura vinculacion y crea fila básica
    public function agregarInstitucion(): void
    {
        $this->validate([
            'formInstitucion.nombre' => ['required','string','max:255'],
        ]);
        $proyecto = Proyecto::findOrFail($this->proyectoId);
        $vinc = Vinculacion::firstOrCreate(['id_proyecto' => $proyecto->id_proyecto]);
        InstitucionColaboradora::create([
            'id_vinculacion' => $vinc->id_vinculacion,
            'nombre' => $this->formInstitucion['nombre'],
            'tipo' => $this->formInstitucion['tipo'] ?? 'Convenio',
            'representante' => $this->formInstitucion['representante'] ?? null,
            'contacto' => $this->formInstitucion['contacto'] ?? null,
        ]);
        $this->formInstitucion = ['nombre'=>'','tipo'=>'Convenio','representante'=>'','contacto'=>''];
        $this->dispatch('toast', type: 'success', message: 'Institución agregada');
    }

    public function quitarInstitucion(int $id): void
    {
        $inst = InstitucionColaboradora::findOrFail($id);
        $inst->delete();
        $this->dispatch('toast', type: 'success', message: 'Institución removida');
    }

    public function updateInstitucionInline(int $id, string $campo, $valor): void
    {
        $permitidos = ['nombre','tipo','representante','contacto'];
        if (!in_array($campo, $permitidos, true)) return;
        $inst = InstitucionColaboradora::find($id);
        if (!$inst) return;
        $inst->update([$campo => $valor]);
        $this->dispatch('toast', type: 'success', message: 'Institución actualizada');
    }

    // ==========================
    // Vinculación (registro rápido)
    // ==========================
    public array $formVinc = [
        'id_oer' => null,
        'aers' => [],
        'ods' => [],
    ];
    public array $aersDisponibles = [];
    public array $vincTemp = [];
    public bool $vincTempInit = false;

    // Datos para UI estilo wizard (árbol OER→AER + ODS)
    public array $oersTree = [];
    public array $odsList = [];
    public array $oersSeleccionados = [];
    public array $aersSeleccionados = [];
    public array $odsSeleccionados = [];
    public bool $oerSeleccionado = false;

    public function updatedFormVincIdOer($value): void
    {
        $this->formVinc['aers'] = [];
        $this->aersDisponibles = [];
        if (empty($value)) {
            // Limpiar y notificar al frontend para vaciar/deshabilitar AER
            $this->dispatch('aers-options', options: []);
            \Log::info('[Vinculacion] OER vacío: limpiando AER');
            return;
        }
        try {
            $schema = DB::getSchemaBuilder();
            $idOer = (int)$value;
            $oerRow = DB::table('oer')->where('id_oer', $idOer)->first(['id_oer','codigo','nombre']);
            $options = [];
            $debug = ['oer' => $idOer, 'oer_codigo' => $oerRow->codigo ?? null];

            // 1) Intentar pivot aer_oer si existe
            if ($schema->hasTable('aer_oer')) {
                $options = DB::table('aer_oer as ao')
                    ->join('aer as a', 'a.id_aer', '=', 'ao.id_aer')
                    ->where('ao.id_oer', $idOer)
                    ->orderBy('a.nombre')
                    ->get(['a.id_aer','a.codigo','a.nombre','a.descripcion'])
                    ->map(fn($r) => ['id_aer' => (int)$r->id_aer, 'label' => trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))])
                    ->toArray();
            $debug['via_pivot_count'] = isset($options) ? count($options) : 0;
            }

            // 2) Si no hay resultados, intentar columna directa aer.oer_id
            if (empty($options) && $schema->hasColumn('aer', 'oer_id')) {
                $options = DB::table('aer')
                    ->where('oer_id', $idOer)
                    ->orderBy('nombre')
                    ->get(['id_aer','codigo','nombre','descripcion'])
                    ->map(fn($r) => ['id_aer' => (int)$r->id_aer, 'label' => trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))])
                    ->toArray();
            $debug['via_direct_count'] = empty($options) ? 0 : count($options);
            }

            // 3) Si sigue vacío y existe código, inferir por prefijo (AER.xx.*)
            if (empty($options) && $oerRow && !empty($oerRow->codigo) && $schema->hasColumn('aer','codigo')) {
                $prefix = preg_replace('/^OER\./', 'AER.', (string)$oerRow->codigo);
                $like = $prefix.'%';
                $options = DB::table('aer')
                    ->where('codigo', 'like', $like)
                    ->orderBy('nombre')
                    ->get(['id_aer','codigo','nombre','descripcion'])
                    ->map(fn($r) => ['id_aer' => (int)$r->id_aer, 'label' => trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))])
                    ->toArray();
            $debug['via_codigo_like'] = empty($options) ? 0 : count($options);
            }

            $this->aersDisponibles = $options;
            // Notificar al navegador para refrescar Select2 de AER
            $this->dispatch('aers-options', options: $this->aersDisponibles);
            $debug['final_count'] = count($options);
            \Log::info('[Vinculacion] AER cargados', $debug);
            $this->dispatch('debug-aers', data: $debug);
        } catch (\Throwable $e) {
            // Si falla, dejar lista vacía y permitir todos los AER como fallback
            $this->dispatch('aers-options', options: []);
            \Log::error('[Vinculacion] Error cargando AER', ['oer'=>$value, 'error'=>$e->getMessage()]);
            $this->dispatch('toast', type: 'error', message: 'No se pudieron cargar las AER. Revisa logs.');
        }
    }

    private function fetchAersByOer(int $idOer): array
    {
        $schema = DB::getSchemaBuilder();
        $options = [];
        if ($schema->hasTable('aer_oer')) {
            $options = DB::table('aer_oer as ao')
                ->join('aer as a', 'a.id_aer', '=', 'ao.id_aer')
                ->where('ao.id_oer', $idOer)
                ->orderBy('a.nombre')
                ->get(['a.id_aer','a.codigo','a.nombre','a.descripcion'])
                ->map(fn($r) => ['id_aer' => (int)$r->id_aer, 'label' => trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))])
                ->toArray();
        }
        if (empty($options) && $schema->hasColumn('aer','oer_id')) {
            $options = DB::table('aer')
                ->where('oer_id', $idOer)
                ->orderBy('nombre')
                ->get(['id_aer','codigo','nombre','descripcion'])
                ->map(fn($r) => ['id_aer' => (int)$r->id_aer, 'label' => trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))])
                ->toArray();
        }
        if (empty($options) && $schema->hasColumn('aer','codigo')) {
            $oerCode = DB::table('oer')->where('id_oer', $idOer)->value('codigo');
            if ($oerCode) {
                $like = preg_replace('/^OER\./', 'AER.', (string)$oerCode).'%';
                $options = DB::table('aer')
                    ->where('codigo','like',$like)
                    ->orderBy('nombre')
                    ->get(['id_aer','codigo','nombre','descripcion'])
                    ->map(fn($r) => ['id_aer' => (int)$r->id_aer, 'label' => trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))])
                    ->toArray();
            }
        }
        return $options;
    }

    private function ensureWizardDataLoaded(): void
    {
        if (!empty($this->oersTree) && !empty($this->odsList)) return;
        $oers = DB::table('oer')->orderBy('nombre')->get(['id_oer','codigo','nombre','descripcion']);
        $this->oersTree = collect($oers)->map(function($o) {
            return [
                'id_oer' => (int)$o->id_oer,
                'codigo' => $o->codigo,
                'nombre' => $o->nombre ?? $o->descripcion,
                'aers' => $this->fetchAersByOer((int)$o->id_oer),
            ];
        })->values()->toArray();
        $this->odsList = DB::table('ods')->orderBy('nombre')->get(['id_ods','nombre'])->map(fn($r)=>['id_ods'=>(int)$r->id_ods,'nombre'=>$r->nombre])->toArray();
    }

    public function agregarVinculacionWizard(): void
    {
        $selOers = collect($this->oersSeleccionados)->map(fn($id)=>(int)$id)->unique()->values();
        $selAers = collect($this->aersSeleccionados)->map(fn($id)=>(int)$id)->unique()->values();
        $selOds = collect($this->odsSeleccionados)->map(fn($id)=>(int)$id)->unique()->values();
        if ($selOers->isEmpty() || $selAers->isEmpty() || $selOds->isEmpty()) {
            $this->addError('wizard', 'Seleccione al menos un OER, sus AER y ODS.');
            return;
        }
        foreach ($selOers as $idOer) {
            $validAerIds = collect($this->fetchAersByOer($idOer))->pluck('id_aer')->all();
            $aersToAdd = $selAers->filter(fn($id) => in_array($id, $validAerIds))->values();
            if ($aersToAdd->isEmpty()) continue;
            $idx = collect($this->vincTemp)->search(fn($v) => (int)$v['id_oer'] === $idOer);
            $aerRows = DB::table('aer')->whereIn('id_aer', $aersToAdd->all())->get(['id_aer','codigo','nombre','descripcion']);
            $newAers = $aerRows->map(fn($r) => ['id_aer'=>(int)$r->id_aer,'label'=>trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))])->toArray();
            if ($idx === false) {
                $oer = DB::table('oer')->where('id_oer', $idOer)->first();
                $this->vincTemp[] = [
                    'id_oer' => $idOer,
                    'oer_label' => trim(($oer->codigo ?? '').' '.($oer->nombre ?? $oer->descripcion ?? '')),
                    'aers' => $newAers,
                ];
            } else {
                $exist = collect($this->vincTemp[$idx]['aers']);
                $this->vincTemp[$idx]['aers'] = $exist->concat($newAers)->unique('id_aer')->values()->toArray();
            }
        }
        $this->formVinc['ods'] = $selOds->all();
        // Reset selección
        $this->oersSeleccionados = [];
        $this->aersSeleccionados = [];
        $this->oerSeleccionado = false;
        $this->clearValidation(['wizard']);
    }

    public function agregarOerAerTemporal(): void
    {
        $this->validate([
            'formVinc.id_oer' => ['required','integer','exists:oer,id_oer'],
            'formVinc.aers' => ['required','array','min:1'],
            'formVinc.aers.*' => ['integer','exists:aer,id_aer'],
        ]);

        $idOer = (int)$this->formVinc['id_oer'];
        $oer = DB::table('oer')->where('id_oer', $idOer)->first();
        $aersSel = collect($this->formVinc['aers'])->map(fn($id) => (int)$id)->unique()->values();
        $aerRows = DB::table('aer')->whereIn('id_aer', $aersSel)->get(['id_aer','nombre','descripcion']);

        // Buscar si ya existe OER en temporal
        $idx = collect($this->vincTemp)->search(fn($v) => (int)$v['id_oer'] === $idOer);
        $newAers = $aerRows->map(fn($r) => ['id_aer' => (int)$r->id_aer, 'label' => trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))])->toArray();
        if ($idx === false) {
            $this->vincTemp[] = [
                'id_oer' => $idOer,
                'oer_label' => trim(($oer->codigo ?? '').' '.($oer->nombre ?? $oer->descripcion ?? '')),
                'aers' => $newAers,
            ];
        } else {
            // Merge sin duplicados
            $exist = collect($this->vincTemp[$idx]['aers']);
            $merged = $exist->concat($newAers)
                            ->unique('id_aer')
                            ->values()
                            ->toArray();
            $this->vincTemp[$idx]['aers'] = $merged;
        }
        // Limpiar selección de aers
        $this->formVinc['aers'] = [];
    }

    public function quitarOerTemporal(int $idOer): void
    {
        $this->vincTemp = collect($this->vincTemp)
            ->reject(fn($v) => (int)$v['id_oer'] === (int)$idOer)
            ->values()->toArray();
    }

    public function quitarAerTemporal(int $idOer, int $idAer): void
    {
        $this->vincTemp = collect($this->vincTemp)->map(function($v) use ($idOer, $idAer){
            if ((int)$v['id_oer'] === (int)$idOer) {
                $v['aers'] = collect($v['aers'])
                    ->reject(fn($a) => (int)$a['id_aer'] === (int)$idAer)
                    ->values()->toArray();
            }
            return $v;
        })->toArray();
    }

    public function quitarOdsSeleccionado(int $idOds): void
    {
        $this->formVinc['ods'] = collect($this->formVinc['ods'])
            ->reject(fn($o) => (int)$o === (int)$idOds)
            ->values()->toArray();
    }

    public function guardarVinculacionRapida(VinculacionService $service): void
    {
        // Tomar también la selección actual (si existe) y fusionarla con la lista, para que "Guardar" funcione igual que el externo
        if (!empty($this->formVinc['id_oer']) && !empty($this->formVinc['aers'])) {
            $idOer = (int)$this->formVinc['id_oer'];
            $oer = DB::table('oer')->where('id_oer', $idOer)->first(['id_oer','codigo','nombre','descripcion']);
            $newAers = collect($this->formVinc['aers'])->map(function($id){
                $r = DB::table('aer')->where('id_aer', (int)$id)->first(['id_aer','codigo','nombre','descripcion']);
                return ['id_aer' => (int)($r->id_aer ?? $id), 'label' => trim(($r->codigo ?? '').' '.($r->nombre ?? $r->descripcion ?? ''))];
            })->toArray();

            $idx = collect($this->vincTemp)->search(fn($v) => (int)$v['id_oer'] === $idOer);
            if ($idx === false) {
                $this->vincTemp[] = [
                    'id_oer' => $idOer,
                    'oer_label' => trim(($oer->codigo ?? '').' '.($oer->nombre ?? $oer->descripcion ?? '')),
                    'aers' => $newAers,
                ];
            } else {
                $exist = collect($this->vincTemp[$idx]['aers']);
                $merged = $exist->concat($newAers)->unique('id_aer')->values()->toArray();
                $this->vincTemp[$idx]['aers'] = $merged;
            }
        }

        // Validación: al menos un OER con AER(s) en la lista y ODS seleccionados
        if (empty($this->vincTemp)) {
            $this->addError('vincTemp', 'Debe agregar al menos un OER con AER(s) a la lista.');
            return;
        }
        $this->validate([
            'formVinc.ods' => ['required','array','min:1'],
            'formVinc.ods.*' => ['integer','exists:ods,id_ods'],
        ]);

        // Preparar payloads para servicio
        $oerAerList = collect($this->vincTemp)->map(function($v){
            return [
                'id_oer' => (int)$v['id_oer'],
                'aers' => collect($v['aers'] ?? [])->map(fn($a)=>['id_aer'=>(int)$a['id_aer']])->values()->toArray(),
            ];
        })->values()->toArray();
        $odsIds = collect($this->formVinc['ods'])->map(fn($id)=>(int)$id)->values()->toArray();

        $service->sync($this->proyectoId, $oerAerList, $odsIds);

        // Limpiar selección puntual, conservar la lista (ya representa BD)
        $this->formVinc['id_oer'] = null;
        $this->formVinc['aers'] = [];
        $this->dispatch('toast', type: 'success', message: 'Vinculación registrada');
    }

    public function render()
    {
        $proyecto = Proyecto::with([
                'escuela',
                'estadoProyecto',
                'tipoProyecto',
                'lineaInvestigacion',
                'sublineaInvestigacion',
                'fase',
                'trl',
                'integrantes.persona',
                'vinculacion.institucionesColaboradoras'
            ])
            ->findOrFail($this->proyectoId);

        if ($this->tab === 'vinculacion') {
            $this->ensureWizardDataLoaded();
        }

        // Inicializar listado temporal desde BD solo una vez
        if (!$this->vincTempInit && ($proyecto->vinculacion)) {
            $temp = [];
            $vinc = $proyecto->vinculacion->load(['vinculacionOer.oer','vinculacionOer.vinculacionOerAer.aer','vinculacionOds']);
            foreach ($vinc->vinculacionOer as $vo) {
                $temp[] = [
                    'id_oer' => (int)$vo->id_oer,
                    'oer_label' => (($vo->oer->codigo ?? '').' '.($vo->oer->nombre ?? '')),
                    'aers' => collect($vo->vinculacionOerAer)->map(function($a){
                        return ['id_aer' => (int)$a->id_aer, 'label' => (($a->aer->codigo ?? '').' '.($a->aer->nombre ?? ''))];
                    })->toArray(),
                ];
            }
            // Merge por OER si hubiera filas duplicadas en BD
            $this->vincTemp = collect($temp)
                ->groupBy('id_oer')
                ->map(function($items){
                    $first = $items->first();
                    $aers = $items->flatMap(fn($it) => $it['aers'] ?? [])
                                  ->unique('id_aer')
                                  ->values()
                                  ->toArray();
                    return [
                        'id_oer' => $first['id_oer'],
                        'oer_label' => $first['oer_label'],
                        'aers' => $aers,
                    ];
                })
                ->values()
                ->toArray();
            // Precargar ODS guardados
            $this->formVinc['ods'] = $vinc->vinculacionOds->pluck('id_ods')->map(fn($id)=>(int)$id)->values()->toArray();
            $this->vincTempInit = true;
        }
        return view('livewire.proyecto-manager', compact('proyecto'));
    }
}


