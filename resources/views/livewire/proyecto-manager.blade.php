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
        <div class="col-md-12"><strong>Objetivo:</strong> {{ $proyecto->objetivo ?? '—' }}</div>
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
      <div class="row">
        <!-- Columna izquierda: Árbol OER→AER y ODS (estilo wizard) -->
        <div class="col-lg-7">
          <div class="card mb-2 shadow-sm border">
            <div class="card-header bg-primary bg-opacity-10">
              <i class="fas fa-sitemap me-2 text-primary"></i>
              <strong>Seleccione OER y AER</strong> <span class="text-danger">*</span>
            </div>
            <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
              <div class="p-2">
                @foreach($oersTree as $oer)
                  <div class="border-bottom" wire:key="oer-{{ $oer['id_oer'] }}">
                    <div class="d-flex align-items-center py-2">
                      <input type="checkbox" class="form-check-input me-2" value="{{ $oer['id_oer'] }}" wire:model.lazy="oersSeleccionados">
                      <div class="fw-semibold">{{ $oer['nombre'] }}</div>
                    </div>
                    <div class="ps-4 pb-1">
                      @forelse($oer['aers'] as $aer)
                        <div class="form-check py-1" wire:key="aer-{{ $aer['id_aer'] }}">
                          <input type="checkbox" class="form-check-input" value="{{ $aer['id_aer'] }}" wire:model.lazy="aersSeleccionados">
                          <label class="form-check-label">{{ $aer['label'] }}</label>
                        </div>
                      @empty
                        <div class="text-muted fst-italic small py-1">No hay AERs disponibles.</div>
                      @endforelse
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
          <div class="card mb-2 shadow-sm border">
            <div class="card-header bg bg-opacity-10">
              <i class="fas fa-globe me-2 text-success"></i>
              <strong>Objetivos de Desarrollo Sostenible</strong> <span class="text-danger">*</span>
            </div>
            <div class="card-body p-0" style="max-height: 220px; overflow-y: auto;">
              <div class="p-2 row">
                @foreach($odsList as $odsItem)
                  <div class="col-md-6 mb-2">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="{{ $odsItem['id_ods'] }}" wire:model.lazy="odsSeleccionados">
                      <label class="form-check-label">{{ $odsItem['nombre'] }}</label>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
        <!-- Columna derecha: Resumen y acción -->
        <div class="col-lg-5">
          <div class="card h-100 shadow-sm border">
            <div class="card-header bg-opacity-10">
              <i class="fas fa-link me-2 text-info"></i>
              <strong>Resumen de selección</strong>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <p class="mb-2 fw-bold">OERs seleccionados: <span class="badge bg-primary">{{ count($oersSeleccionados) }}</span></p>
              </div>
              <div class="mb-3">
                <p class="mb-2 fw-bold">AERs seleccionados: <span class="badge bg-primary">{{ count($aersSeleccionados) }}</span></p>
              </div>
              <div class="mb-3">
                <p class="mb-2 fw-bold">ODS seleccionados: <span class="badge bg-success">{{ count($odsSeleccionados) }}</span></p>
              </div>
            </div>
            <div class="card-footer">
              <div class="d-grid gap-2">
                <button type="button" class="btn btn-primary" wire:click="agregarVinculacionWizard" @if(count($oersSeleccionados)===0 || count($aersSeleccionados)===0) disabled @endif>
                  <i class="fas fa-plus me-1"></i>Agregar OER + AER
                </button>
                <button type="button" class="btn btn-success btn-sm" wire:click="agregarOdsATemporal" @if(count($odsSeleccionados)===0) disabled @endif>
                  <i class="fas fa-globe me-1"></i>Agregar solo ODS
                </button>
              </div>
              @error('wizard')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>


      @if(!empty($vincTemp))
        <hr/>
        <h5>Vinculaciones agregadas</h5>
        <hr/>

        <!-- Tabla de OER → AER -->
        <div class="table-responsive mb-3">
          <table class="table align-middle">
            <thead><tr><th>OER</th><th>AER(s)</th><th>Acciones</th></tr></thead>
            <tbody>
              @foreach($vincTemp as $vo)
                <tr>
                  <td><strong>{{ $vo['oer_label'] }}</strong></td>
                  <td>
                    @foreach($vo['aers'] as $a)
                      <span class="badge bg-secondary me-1">
                        {{ $a['label'] }}
                        <a href="#" class="text-white ms-1" wire:click.prevent="quitarAerTemporal({{ $vo['id_oer'] }}, {{ $a['id_aer'] }})">×</a>
                      </span>
                    @endforeach
                  </td>
                  <td>
                    <button class="btn btn-sm btn-outline-danger" wire:click="quitarOerTemporal({{ $vo['id_oer'] }})" title="Quitar OER">
                      <i class="bi bi-trash"></i> Quitar
                    </button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- ODS seleccionados (una sola vez) -->
        @php
          $odsParaMostrar = collect();
          if (!empty($formVinc['ods'])) {
            $odsParaMostrar = collect($formVinc['ods'])->map(fn($id) => \App\Models\Ods::find($id))->filter();
          } elseif (!empty($odsSeleccionados)) {
            $odsParaMostrar = collect($odsSeleccionados)->map(fn($id) => \App\Models\Ods::find($id))->filter();
          }
        @endphp
        @if($odsParaMostrar->isNotEmpty())
          <div class="card">
            <div class="card-body bg-opacity-10">
              <strong><i class="fas fa-globe me-2"></i>ODS seleccionados</strong>
            </div>
            <div class="card-body">
                            @foreach($odsParaMostrar as $ods)
                <span class="badge bg-success me-2 mb-1">
                  {{ $ods->nombre }}
                  <a href="#" class="text-white ms-1" wire:click.prevent="quitarOdsSeleccionado({{ $ods->id_ods }})">×</a>
                </span>
              @endforeach
            </div>
          </div>
        @endif
      @endif
    </div></div>
         <div class="d-flex justify-content-between align-items-center mt-3">
       <div class="text-muted small">
         <i class="fas fa-info-circle me-1"></i>
         Puedes guardar solo ODS, solo OER+AER, o ambos
       </div>
       <button type="button" wire:click="guardarVinculacionRapida" class="btn btn-success">
         <i class="fas fa-save me-1"></i>Guardar vinculación
       </button>
     </div>
  </div>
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
                // Cargar AER desde API para una UX consistente
                const selAer = jQuery('.js-aer-select');
                selAer.prop('disabled', true).empty();
                if (v) {
                  fetch(`${window.location.origin}/api/oers/${v}/aers`, { headers: { 'Accept':'application/json' } })
                    .then(r => r.ok ? r.json() : [])
                    .then(list => {
                      selAer.empty();
                      (list || []).forEach(o => selAer.append(new Option(o.label, o.id_aer)));
                      selAer.prop('disabled', (list||[]).length === 0).trigger('change');
                    })
                    .catch((e) => { console.error('API AER error', e); selAer.prop('disabled', true).empty(); });
                }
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
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nombre de institución <span class="text-danger">*</span></label>
          <input type="text" class="form-control" wire:model.defer="formInstitucion.nombre_institucion" placeholder="Ej: ARFISH" />
          @error('formInstitucion.nombre_institucion')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
          <label class="form-label">Tipo</label>
          <select class="form-select" wire:model.defer="formInstitucion.tipo">
            <option value="Pública">Pública</option>
            <option value="Privada">Privada</option>
            <option value="Sin fines de lucro">Sin fines de lucro</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">DNI Representante</label>
          <input type="text" class="form-control" wire:model.defer="formInstitucion.dni_representante" placeholder="12345678" maxlength="15" />
          @error('formInstitucion.dni_representante')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">Nombre Representante</label>
          <input type="text" class="form-control" wire:model.defer="formInstitucion.nombre_representante" placeholder="Juan Pérez" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Cargo Representante</label>
          <input type="text" class="form-control" wire:model.defer="formInstitucion.cargo_representante" placeholder="Director, Coordinador, etc." />
        </div>
        <div class="col-md-4">
          <label class="form-label">Correo Representante</label>
          <input type="email" class="form-control" wire:model.defer="formInstitucion.correo_representante" placeholder="correo@institucion.edu" />
          @error('formInstitucion.correo_representante')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
          <button class="btn btn-primary" type="button" wire:click="agregarInstitucion">
            <i class="fas fa-plus me-1"></i>Agregar Institución
          </button>
        </div>
      </div>
      <hr/>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Institución</th>
              <th>Tipo</th>
              <th>Representante</th>
              <th>DNI</th>
              <th>Cargo</th>
              <th>Correo</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @foreach(($proyecto->vinculacion->institucionesColaboradoras ?? []) as $inst)
              <tr>
                <td>
                  <input type="text" class="form-control form-control-sm" value="{{ $inst->nombre_institucion ?? '' }}"
                         wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'nombre_institucion', $event.target.value)" />
                </td>
                <td>
                  <select class="form-select form-select-sm"
                          wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'tipo', $event.target.value)">
                    <option value="Pública" @selected(($inst->tipo ?? '')==='Pública')>Pública</option>
                    <option value="Privada" @selected(($inst->tipo ?? '')==='Privada')>Privada</option>
                    <option value="Sin fines de lucro" @selected(($inst->tipo ?? '')==='Sin fines de lucro')>Sin fines de lucro</option>
                  </select>
                </td>
                <td>
                  <input type="text" class="form-control form-control-sm" value="{{ $inst->nombre_representante ?? '' }}"
                         wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'nombre_representante', $event.target.value)" />
                </td>
                <td>
                  <input type="text" class="form-control form-control-sm" value="{{ $inst->dni_representante ?? '' }}"
                         maxlength="15" placeholder="DNI externo"
                         wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'dni_representante', $event.target.value)" />
                </td>
                <td>
                  <input type="text" class="form-control form-control-sm" value="{{ $inst->cargo_representante ?? '' }}"
                         wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'cargo_representante', $event.target.value)" />
                </td>
                <td>
                  <input type="email" class="form-control form-control-sm" value="{{ $inst->correo_representante ?? '' }}"
                         wire:change="updateInstitucionInline({{ $inst->id_institucion_colaboradora }}, 'correo_representante', $event.target.value)" />
                </td>
                <td>
                  <button class="btn btn-sm btn-outline-danger" wire:click="quitarInstitucion({{ $inst->id_institucion_colaboradora }})" title="Eliminar">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
            @endforeach
            @if(!($proyecto->vinculacion?->institucionesColaboradoras?->count()))
              <tr><td colspan="7" class="text-center text-muted">Sin instituciones colaboradoras</td></tr>
            @endif
          </tbody>
        </table>
      </div>
    </div></div>
  @elseif($tab==='documentos')
    <div class="card"><div class="card-body">
      <h6 class="mb-3">Documentos</h6>
      @livewire('proyecto-documentos', ['proyectoId' => $proyecto->id_proyecto])
    </div></div>
  @endif
</div>


