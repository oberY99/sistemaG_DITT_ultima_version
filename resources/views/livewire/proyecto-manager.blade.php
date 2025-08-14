<div>
  <div class="subnav-sticky mb-3">
    <ul class="nav nav-pills gap-2">
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='general' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('general')">General</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='integrantes' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('integrantes')">Integrantes</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='vinculacion' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('vinculacion')">Vinculación</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='instituciones' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('instituciones')">Instituciones</button></li>
      <li class="nav-item"><button class="btn btn-sm {{ $tab==='documentos' ? 'btn-primary' : 'btn-outline-primary' }}" wire:click="setTab('documentos')">Documentos</button></li>
    </ul>
  </div>

  @if($tab==='general')
    <div class="card"><div class="card-body">
      <h6 class="mb-3">Datos generales</h6>
      <div class="row g-3 mb-3">
        <div class="col-md-3">
          <div class="stats-card">
            <div class="stats-number">{{ $proyecto->presupuesto ? number_format($proyecto->presupuesto, 2) : '0.00' }}</div>
            <div class="stats-label">Presupuesto (S/.)</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stats-card">
            <div class="stats-number">{{ ($proyecto->integrantes ?? collect())->count() }}</div>
            <div class="stats-label">Integrantes</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stats-card">
            <div class="stats-number">{{ $proyecto->fecha_inicio ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') : '-' }}</div>
            <div class="stats-label">Inicio</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stats-card">
            <div class="stats-number">{{ $proyecto->estadoProyecto->nombre ?? '—' }}</div>
            <div class="stats-label">Estado</div>
          </div>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-md-6"><strong>Título:</strong> {{ $proyecto->titulo }}</div>
        <div class="col-md-6"><strong>Código:</strong> {{ $proyecto->codigo }}</div>
        <div class="col-md-12"><strong>Descripción:</strong> {{ $proyecto->descripcion }}</div>
        <div class="col-md-4"><strong>Tipo:</strong> {{ $proyecto->tipoProyecto->nombre ?? '—' }}</div>
        <div class="col-md-4"><strong>Estado:</strong> {{ $proyecto->estadoProyecto->nombre ?? '—' }}</div>
        <div class="col-md-4"><strong>Unidad:</strong> {{ $proyecto->fase->nombre ?? '—' }}</div>
        <div class="col-md-12"><strong>Escuelas:</strong>
          @php $nombres = $proyecto->escuelas?->pluck('nombre')->filter()->values() ?? collect(); @endphp
          {{ $nombres->isNotEmpty() ? $nombres->implode(', ') : ($proyecto->escuela->nombre ?? '—') }}
        </div>
        <div class="col-md-4"><strong>Línea de Investigación:</strong> {{ $proyecto->lineaInvestigacion->nombre ?? '—' }}</div>
        <div class="col-md-4"><strong>Sublínea:</strong> {{ $proyecto->sublineaInvestigacion->nombre ?? '—' }}</div>

        <div class="col-md-4"><strong>TRL:</strong> {{ $proyecto->trl->nombre ?? '—' }}</div>
        <div class="col-md-4"><strong>Fecha Inicio:</strong> {{ $proyecto->fecha_inicio ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') : '—' }}</div>
        <div class="col-md-4"><strong>Fecha Fin:</strong> {{ $proyecto->fecha_fin ? \Carbon\Carbon::parse($proyecto->fecha_fin)->format('d/m/Y') : '—' }}</div>
        <div class="col-md-4"><strong>Presupuesto (S/.):</strong> {{ $proyecto->presupuesto ? number_format($proyecto->presupuesto,2) : '—' }}</div>
        <div class="col-md-6"><strong>Resumen ejecutivo:</strong> <div class="text-muted">{{ $proyecto->resumen_ejecutivo ?? '—' }}</div></div>
        <div class="col-md-6"><strong>Contacto:</strong> <div class="text-muted">{{ $proyecto->correo ?? '—' }} {{ $proyecto->nro_celular ? ' / '.$proyecto->nro_celular : '' }}</div></div>
      </div>
    </div></div>
  @elseif($tab==='integrantes')
    <div class="card"><div class="card-body">
      <h6 class="mb-3">Gestionar integrantes</h6>
      <div class="row g-2 align-items-end" x-data>
        <div class="col-md-6 position-relative">
          <label class="form-label">Buscar persona (DNI o nombre)</label>
          <input id="input-buscar-integrante" x-ref="buscarInput" type="text" class="form-control" wire:model.live.debounce.300ms="busquedaIntegrante" placeholder="Ej.: 12345678 o Juan" autocomplete="off" />
          @if(!empty($sugerenciasIntegrante))
            <div class="list-group mt-1 position-absolute w-100" style="max-height:240px; overflow:auto; z-index:1050;">
              @foreach($sugerenciasIntegrante as $s)
                <button type="button" class="list-group-item list-group-item-action" x-on:click="$refs.buscarInput.value = @js($s['label'])" wire:click.prevent="seleccionarIntegrante({{ $s['id'] }}, @js($s['label']))">{{ $s['label'] }}</button>
              @endforeach
            </div>
          @endif
        </div>
        <div class="col-md-3">
          <label class="form-label">Vínculo</label>
          <select class="form-select" wire:model="formIntegrante.vinculo">
            <option value="Interno">Interno</option>
            <option value="Externo">Externo</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Rol</label>
          <select class="form-select" wire:model="formIntegrante.rol">
            <option>Investigador Principal</option>
            <option>Investigador</option>
            <option>Colaborador</option>
            <option>Estudiante</option>
            <option>Responsable Técnico</option>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="button" wire:click="agregarIntegrante">Agregar</button>
        </div>
      </div>
      <hr/>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead><tr><th>DNI</th><th>Nombre</th><th>Vínculo</th><th>Rol</th><th>Acciones</th></tr></thead>
          <tbody>
            @foreach(($proyecto->integrantes ?? []) as $i)
              <tr>
                <td>{{ $i->persona?->nro_doc ?? $i->dni }}</td>
                <td>
                  <input type="text" class="form-control form-control-sm" value="{{ $i->persona?->nombres ?? $i->nombre }}"
                         wire:change="updateIntegranteInline({{ $i->id_integrante }}, 'nombre', $event.target.value)" />
                </td>
                <td>
                  <select class="form-select form-select-sm"
                          wire:change="updateIntegranteInline({{ $i->id_integrante }}, 'vinculo', $event.target.value)">
                    <option value="Interno" @selected(($i->vinculo ?? '')==='Interno')>Interno</option>
                    <option value="Externo" @selected(($i->vinculo ?? '')==='Externo')>Externo</option>
                  </select>
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    @if(($i->rol ?? '')==='Investigador Principal')
                      <span class="badge bg-primary">IP</span>
                    @endif
                    <select class="form-select form-select-sm" style="min-width:180px"
                            wire:change="updateIntegranteInline({{ $i->id_integrante }}, 'rol', $event.target.value)">
                      <option @selected(($i->rol ?? '')==='Investigador Principal')>Investigador Principal</option>
                      <option @selected(($i->rol ?? '')==='Investigador')>Investigador</option>
                      <option @selected(($i->rol ?? '')==='Colaborador')>Colaborador</option>
                      <option @selected(($i->rol ?? '')==='Estudiante')>Estudiante</option>
                      <option @selected(($i->rol ?? '')==='Responsable Técnico')>Responsable Técnico</option>
                    </select>
                  </div>
                </td>
                <td><button class="btn btn-sm btn-outline-danger" wire:click="quitarIntegrante({{ $i->id_integrante }})"><i class="bi bi-trash"></i></button></td>
              </tr>
            @endforeach
            @if(($proyecto->integrantes ?? collect())->isEmpty())
              <tr><td colspan="5" class="text-center text-muted">Sin integrantes</td></tr>
            @endif
          </tbody>
        </table>
      </div>

    </div></div>
  @elseif($tab==='vinculacion')
    <div class="card"><div class="card-body">
      <h6 class="mb-3">Vinculación</h6>
      <a href="{{ route('vinculacion.create', ['id' => $proyecto->id_proyecto]) }}" class="btn btn-outline-primary mb-3">Administrar Vinculación</a>

      <div class="alert alert-info">Registro rápido: selecciona un OER, sus AER y ODS y guarda. Para opciones avanzadas usa "Administrar Vinculación".</div>

      <div class="row g-3 align-items-end">
        <div class="col-lg-4">
          <label class="form-label">OER</label>
          <div wire:ignore>
            <select class="form-select js-oer-select" data-placeholder="Seleccione un OER">
              <option value="">Seleccione...</option>
              @foreach(\App\Models\Oer::orderBy('nombre')->get() as $o)
                <option value="{{ $o->id_oer }}" data-code="{{ $o->codigo }}">{{ ($o->codigo ? $o->codigo.' - ' : '') . ($o->nombre ?? 'Sin nombre') }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-lg-4">
          <label class="form-label">AER (múltiples)</label>
          <div wire:ignore>
            <select class="form-select js-aer-select" multiple data-placeholder="Seleccione AER relacionadas"></select>
          </div>
        </div>
        <div class="col-lg-4">
          <label class="form-label">ODS (múltiples)</label>
          <select class="form-select js-ods-select" wire:model.defer="formVinc.ods" multiple data-placeholder="Seleccione ODS">
            @foreach(\App\Models\Ods::orderBy('nombre')->get() as $o)
              <option value="{{ $o->id_ods }}">{{ ($o->codigo ? $o->codigo.' - ' : '') . $o->nombre }}</option>
            @endforeach
          </select>
          @error('formVinc.ods')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-12 d-flex justify-content-between">
          <button type="button" class="btn btn-outline-secondary" wire:click="agregarOerAerTemporal">+ Agregar OER/AER a la lista</button>
          <button type="button" wire:click="guardarVinculacionRapida" class="btn btn-primary">Guardar vinculación</button>
        </div>
      </div>
      @error('vincTemp')
        <div class="alert alert-danger mt-2">{{ $message }}</div>
      @enderror

      @if(!empty($vincTemp))
        <hr/>
        <h6>Vinculaciones agregadas</h6>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>OER</th><th>AER(s)</th><th>ODS</th></tr></thead>
            <tbody>
              @foreach($vincTemp as $vo)
                <tr>
                  <td>
                    <strong>{{ $vo['oer_label'] }}</strong>
                    <button class="btn btn-sm btn-link text-danger" wire:click="quitarOerTemporal({{ $vo['id_oer'] }})" title="Quitar OER">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                  <td>
                    @foreach($vo['aers'] as $a)
                      <span class="badge bg-secondary me-1">
                        {{ $a['label'] }}
                        <a href="#" class="text-white ms-1" wire:click.prevent="quitarAerTemporal({{ $vo['id_oer'] }}, {{ $a['id_aer'] }})">×</a>
                      </span>
                    @endforeach
                  </td>
                  <td>
                    @foreach(collect($formVinc['ods'] ?? [])->map(fn($id) => \App\Models\Ods::find($id))->filter() as $ods)
                      <span class="badge bg-success me-1">
                        {{ $ods->nombre }}
                        <a href="#" class="text-white ms-1" wire:click.prevent="quitarOdsSeleccionado({{ $ods->id_ods }})">×</a>
                      </span>
                    @endforeach
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div></div>
    @push('scripts')
      <script>
        (function(){
          function waitForSelect2(callback){
            if (window.jQuery && jQuery().select2) { callback(); return; }
            setTimeout(() => waitForSelect2(callback), 100);
          }
          function applySelect2(){
            if (!window.jQuery || !jQuery().select2) return;
            jQuery('.js-oer-select').not('.select2-hidden-accessible').select2({ width:'100%', placeholder: jQuery('.js-oer-select').data('placeholder') || 'Seleccione un OER' });
            jQuery('.js-aer-select').not('.select2-hidden-accessible').select2({ width:'100%', placeholder: jQuery('.js-aer-select').data('placeholder') || 'Seleccione AER relacionadas' });
            jQuery('.js-ods-select').not('.select2-hidden-accessible').select2({ width:'100%', placeholder: jQuery('.js-ods-select').data('placeholder') || 'Seleccione ODS' });
          }
          function init(){
            waitForSelect2(() => {
              applySelect2();
              Livewire.hook('message.processed', () => applySelect2());
              // Sincronizar cambios de Select2 con Livewire
              const compId = @js($lwId ?? ($this->id ?? null));
              const setProp = (name, value) => {
                try {
                  const c = window.Livewire && window.Livewire.find ? window.Livewire.find(compId) : null;
                  if (c && c.set) { c.set(name, value); }
                } catch (e) { console.warn('[Vinculacion] setProp error', e); }
              };
              jQuery(document).off('change.pmgr.oer select2:select.pmgr.oer').on('change.pmgr.oer select2:select.pmgr.oer', '.js-oer-select', function(){
                const v = jQuery(this).val() || null;
                setProp('formVinc.id_oer', v);
              });
              jQuery(document).off('change.pmgr.aer select2:select.pmgr.aer').on('change.pmgr.aer select2:select.pmgr.aer', '.js-aer-select', function(){
                const v = jQuery(this).val() || [];
                setProp('formVinc.aers', v);
              });
              jQuery(document).off('change.pmgr.ods select2:select.pmgr.ods').on('change.pmgr.ods select2:select.pmgr.ods', '.js-ods-select', function(){
                const v = jQuery(this).val() || [];
                setProp('formVinc.ods', v);
              });
              window.addEventListener('aers-options', (e) => {
                const sel = jQuery('.js-aer-select');
                const prev = sel.val() || [];
                sel.empty();
                const opts = (e.detail && e.detail.options ? e.detail.options : []);
                if (opts.length === 0) {
                  sel.prop('disabled', true);
                } else {
                  sel.prop('disabled', false);
                  opts.forEach(o => sel.append(new Option(o.label, o.id_aer)));
                }
                sel.val(prev.filter(v => opts.some(o => String(o.id_aer) === String(v)))).trigger('change');
                applySelect2();
              });
              window.addEventListener('debug-aers', (e) => {
                console.log('[DEBUG AER]', e.detail?.data || e.detail);
              });
              console.log('[Vinculacion] Select2 puente Livewire listo. compId=', compId);
            });
          }
          document.addEventListener('livewire:initialized', init);
          document.addEventListener('DOMContentLoaded', init);
        })();
      </script>
    @endpush
  @elseif($tab==='instituciones')
    <div class="card"><div class="card-body">
      <h6 class="mb-3">Instituciones colaboradoras</h6>
      <div class="row g-2 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Nombre de institución</label>
          <input type="text" class="form-control" wire:model.defer="formInstitucion.nombre" />
        </div>
        <div class="col-md-3">
          <label class="form-label">Tipo</label>
          <select class="form-select" wire:model.defer="formInstitucion.tipo">
            <option>Convenio</option>
            <option>Aliado</option>
            <option>Financiador</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Representante</label>
          <input type="text" class="form-control" wire:model.defer="formInstitucion.representante" />
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="button" wire:click="agregarInstitucion">Agregar</button>
        </div>
      </div>
      <hr/>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead><tr><th>Nombre</th><th>Tipo</th><th>Representante</th><th>Acciones</th></tr></thead>
          <tbody>
            @foreach(($proyecto->vinculacion->institucionesColaboradoras ?? []) as $inst)
              <tr>
                <td>
                  <input type="text" class="form-control form-control-sm" value="{{ $inst->nombre ?? '' }}"
                         wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'nombre', $event.target.value)" />
                </td>
                <td>
                  <select class="form-select form-select-sm"
                          wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'tipo', $event.target.value)">
                    <option value="Convenio" @selected(($inst->tipo ?? '')==='Convenio')>Convenio</option>
                    <option value="Aliado" @selected(($inst->tipo ?? '')==='Aliado')>Aliado</option>
                    <option value="Financiador" @selected(($inst->tipo ?? '')==='Financiador')>Financiador</option>
                  </select>
                </td>
                <td>
                  <input type="text" class="form-control form-control-sm" value="{{ $inst->representante ?? '' }}"
                         wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'representante', $event.target.value)" />
                </td>
                <td><button class="btn btn-sm btn-outline-danger" wire:click="quitarInstitucion({{ $inst->id_institucion_colaboradora }})"><i class="bi bi-trash"></i></button></td>
              </tr>
            @endforeach
            @if(!($proyecto->vinculacion?->institucionesColaboradoras?->count()))
              <tr><td colspan="4" class="text-center text-muted">Sin instituciones</td></tr>
            @endif
          </tbody>
        </table>
      </div>
    </div></div>
  @elseif($tab==='documentos')
    <div class="card"><div class="card-body">
      <h6 class="mb-3">Documentos</h6>
      <p class="text-muted">Pendiente de integrar (según almacenamiento disponible).</p>
    </div></div>
  @endif
</div>


