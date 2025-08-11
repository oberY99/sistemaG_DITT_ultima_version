@extends('layouts.app')

@section('title', 'Editar Semillero')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-edit text-warning"></i> Editar Semillero</h1>
        <a href="{{ route('proyectos.semilleros') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>

    {{-- Subnavegación pegajosa para ordenar la vista --}}
    <div class="subnav-sticky mb-3">
        <ul class="nav nav-pills gap-2 flex-wrap">
            <li class="nav-item"><a class="nav-link active" href="#integ">Integrantes</a></li>
            <li class="nav-item"><a class="nav-link" href="#datos">Datos generales</a></li>
            <li class="nav-item"><a class="nav-link" href="#result">Resultados</a></li>
            <li class="nav-item"><a class="nav-link" href="#docs">Documentos</a></li>
        </ul>
    </div>

    <div id="integ" class="card shadow mt-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Integrantes</h6>
        </div>
        <div class="card-body">
            <form id="formIntegrante" class="row g-3" method="POST" action="{{ route('proyectos.semilleros.integrante.add', $semillero->id_semillero) }}">
                @csrf
                <div class="col-md-5">
                    <label class="form-label">Buscar persona</label>
                    <input type="text" id="personaSearch" name="dni" class="form-control" placeholder="DNI o Nombre...">
                    <input type="hidden" name="persona_id" id="personaIdHidden">
                    <small class="text-muted">Escribe para buscar por DNI o nombre</small>
                    <div id="personaResults" class="list-group mt-1" style="display:none; max-height: 220px; overflow:auto;"></div>
                </div>
                <input type="hidden" name="rol" value="Miembro">
                <div class="col-md-5 d-flex align-items-end justify-content-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-person-plus"></i> Agregar integrante</button>
                </div>
            </form>

            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead class="table-light"><tr><th>DNI</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Inicio</th><th>Estado</th><th>Acciones</th></tr></thead>
                    <tbody>
                        @forelse(($integrantes ?? []) as $i)
                            <tr>
                                <td>{{ $i->persona->nro_doc ?? $i->dni ?? '—' }}</td>
                                <td>{{ $i->persona->nombres ?? $i->nombre ?? '—' }}</td>
                                <td>{{ $i->persona->correo ?? $i->correo ?? '—' }}</td>
                                <td>{{ $i->rol ?? '—' }}</td>
                                <td>
                                    @php
                                        $fi = $i->fecha_ingreso ?? $i->fecha_inicio ?? null;
                                        $fiStr = $fi ? \Illuminate\Support\Carbon::parse($fi)->format('d/m/Y') : optional($i->created_at)->format('d/m/Y');
                                    @endphp
                                    {{ $fiStr }}
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('proyectos.semilleros.integrante.toggle', [$semillero->id_semillero, $i->id_semillero_integrante]) }}">
                                        @csrf
                                        <button class="btn btn-sm rounded-pill {{ $i->activo ? 'btn-success' : 'btn-outline-secondary' }}">{{ $i->activo ? 'Activo' : 'Inactivo' }}</button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('proyectos.semilleros.integrante.delete', [$semillero->id_semillero, $i->id_semillero_integrante]) }}" data-confirm="¿Eliminar integrante definitivamente? Esta acción no se puede deshacer.">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Sin integrantes</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @push('scripts')
            <script>
            document.addEventListener('DOMContentLoaded', function(){
                // semilleroId se omite para evitar errores de compilación en algunos parsers
                var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                // Envío AJAX para agregar integrante y actualizar tabla sin recargar
                const formInt = document.getElementById('formIntegrante');
                if (formInt) {
                    formInt.addEventListener('submit', async function(e){
                        e.preventDefault();
                        try {
                            console.log('[Integrantes] submit AJAX...');
                            const tbody = document.querySelector('table tbody');
                            const res = await fetch(formInt.action, {
                                method: 'POST',
                                body: new FormData(formInt),
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            console.log('[Integrantes] status', res.status);
                            if (!res.ok) {
                                let msg = 'No se pudo agregar integrante';
                                try { const j = await res.json(); if (j && j.message) msg = j.message; } catch (e) {}
                                if (window.Swal) { Swal.fire('Error', msg, 'error'); } else { alert(msg); }
                                return; // no fallback, así ves el error
                            }
                            const data = await res.json();
                            console.log('[Integrantes] respuesta', data);
                            if (!data.success) {
                                const m = data.message || 'No se pudo agregar integrante';
                                if (window.Swal) { Swal.fire('Aviso', m, 'warning'); } else { alert(m); }
                                return;
                            }
                            // Para evitar errores por variables de rutas en JS y garantizar CSRF en formularios,
                            // recargamos la página tras agregar exitosamente.
                            window.location.reload();
                        } catch (err) {
                            console.error('[Integrantes] Error', err);
                            if (window.Swal) { Swal.fire('Error', String(err), 'error'); } else { alert(String(err)); }
                        }
                    });
                }
                // Vincular proyecto
                const pInput = document.getElementById('proyectoSearch');
                const pResults = document.getElementById('proyectoResults');
                const pHidden = document.getElementById('proyectoIdHidden');
                const btnClear = document.getElementById('btnClearProyecto');
                let pController;
                if (pInput) {
                    pInput.addEventListener('input', async function(){
                        const q = pInput.value.trim();
                        pHidden.value = '';
                        if (q.length < 2) { pResults.style.display='none'; pResults.innerHTML=''; return; }
                        try {
                            if (pController) pController.abort();
                            pController = new AbortController();
                            const res = await fetch(`/api/proyectos/buscar?q=${encodeURIComponent(q)}`, {signal: pController.signal});
                            if (!res.ok) throw new Error('Error');
                            const data = await res.json();
                            pResults.innerHTML = '';
                            data.forEach(pr => {
                                const a = document.createElement('a');
                                a.href = '#'; a.className = 'list-group-item list-group-item-action';
                                a.textContent = `${pr.codigo} — ${pr.titulo}`;
                                a.addEventListener('click', (e)=>{
                                    e.preventDefault();
                                    pInput.value = `${pr.codigo} — ${pr.titulo}`;
                                    pHidden.value = pr.id_proyecto;
                                    pResults.style.display='none'; pResults.innerHTML='';
                                });
                                pResults.appendChild(a);
                            });
                            pResults.style.display = data.length ? 'block' : 'none';
                        } catch(e){}
                    });
                }
                if (btnClear) {
                    btnClear.addEventListener('click', ()=>{
                        pInput.value=''; pHidden.value=''; pResults.innerHTML=''; pResults.style.display='none';
                    });
                }
                const input = document.getElementById('personaSearch');
                const results = document.getElementById('personaResults');
                const hiddenId = document.getElementById('personaIdHidden');
                let controller;
                input.addEventListener('input', async function(){
                    const q = input.value.trim();
                    hiddenId.value = '';
                    if (q.length < 2) { results.style.display='none'; results.innerHTML=''; return; }
                    try {
                        if (controller) controller.abort();
                        controller = new AbortController();
                        const res = await fetch(`/api/personas/buscar?q=${encodeURIComponent(q)}`, {signal: controller.signal});
                        if (!res.ok) throw new Error('Error búsqueda');
                        const data = await res.json();
                        results.innerHTML = '';
                        data.forEach(p => {
                            const a = document.createElement('a');
                            a.href = '#';
                            a.className = 'list-group-item list-group-item-action';
                            a.textContent = `${p.nombres} (${p.nro_doc || 's/dni'})`;
                            a.addEventListener('click', (e)=>{
                                e.preventDefault();
                                input.value = `${p.nombres} (${p.nro_doc || ''})`;
                                hiddenId.value = p.id_persona;
                                results.style.display='none';
                                results.innerHTML='';
                            });
                            results.appendChild(a);
                        });
                        results.style.display = data.length ? 'block' : 'none';
                    } catch(e){ /* ignore */ }
                });
                document.addEventListener('click', function(e){
                    if (!results.contains(e.target) && e.target !== input) {
                        results.style.display='none';
                    }
                });
            });
            </script>
            @endpush
        </div>
    </div>

    <div id="datos" class="card shadow">
        <div class="card-body">
            <form method="POST" action="{{ route('proyectos.semilleros.update', $semillero->id_semillero) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $semillero->nombre }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de creación</label>
                        <input type="date" name="fecha_creacion" class="form-control" value="{{ optional($semillero->created_at)->toDateString() }}">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3">{{ $semillero->descripcion }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Misión</label>
                        <textarea name="mision" class="form-control" rows="2">{{ $semillero->mision }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Visión</label>
                        <textarea name="vision" class="form-control" rows="2">{{ $semillero->vision }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email de contacto</label>
                        <input type="email" name="email_contacto" class="form-control" value="{{ $semillero->email_contacto }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Líder</label>
                        <select name="id_coordinador" class="form-select">
                            <option value="">— Seleccione —</option>
                            @foreach($coordinadores as $c)
                                <option value="{{ $c->id_persona }}" @selected($semillero->id_coordinador == $c->id_persona)>{{ $c->nombres }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            @foreach(['Activo','En pausa','Inactivo'] as $op)
                                <option value="{{ $op }}" @selected(($semillero->estado ?? 'Activo') === $op)>{{ $op }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Proyecto vinculado</label>
                        <div class="input-group">
                            <input type="text" id="proyectoSearch" class="form-control" placeholder="Buscar por código o título" value="{{ $semillero->proyecto?->codigo }} {{ $semillero->proyecto?->titulo }}">
                            <input type="hidden" name="id_proyecto" id="proyectoIdHidden" value="{{ $semillero->id_proyecto }}">
                            <button class="btn btn-outline-secondary" type="button" id="btnClearProyecto"><i class="bi bi-x"></i></button>
                        </div>
                        <div id="proyectoResults" class="list-group mt-1" style="display:none; max-height: 220px; overflow:auto;"></div>
                        <small class="text-muted">Vincula cuando el semillero madure y requiera flujo formal de innovación</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Áreas/Disciplinas</label>
                        @php
                            $areasSeleccionadas = $semillero->areas()->pluck('areas.id')->toArray();
                        @endphp
                        <select name="areas[]" class="form-select js-areas-select" multiple data-placeholder="Selecciona áreas">
                            @foreach(\App\Models\Area::orderBy('nombre')->get(['id','nombre']) as $a)
                                <option value="{{ $a->id }}" @selected(in_array($a->id, $areasSeleccionadas))>{{ $a->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('proyectos.semilleros') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card shadow-sm"><div class="card-body text-center">
                <div class="text-muted small">Cursos asistidos</div>
                <div class="h4 mb-0">{{ $kpiCursos }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm"><div class="card-body text-center">
                <div class="text-muted small">Actividades</div>
                <div class="h4 mb-0">{{ $kpiActividades }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm"><div class="card-body text-center">
                <div class="text-muted small">Informes</div>
                <div class="h4 mb-0">{{ $kpiInformes }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm"><div class="card-body text-center">
                <div class="text-muted small">Resultados</div>
                <div class="h4 mb-0">{{ $kpiResultados }}</div>
            </div></div>
        </div>
    </div>

    <div id="result" class="card shadow mt-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Resultados / Logros</h6>
        </div>
        <div class="card-body">
            <form class="row g-3" method="POST" action="{{ route('proyectos.semilleros.resultado.add', $semillero->id_semillero) }}">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select">
                        @foreach(['Publicación','Prototipo','Divulgación','Otro'] as $t)
                            <option value="{{ $t }}">{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="fecha" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Evidencia URL</label>
                    <input type="url" name="evidencia_url" class="form-control" placeholder="https://...">
                </div>
                <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12 text-end">
                    <button class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar resultado</button>
                </div>
            </form>

            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead class="table-light"><tr><th>Título</th><th>Tipo</th><th>Fecha</th><th>Evidencia</th><th>Acciones</th></tr></thead>
                    <tbody>
                        @forelse($resultados as $r)
                            <tr>
                                <td>{{ $r->titulo }}</td>
                                <td>{{ $r->tipo }}</td>
                                <td>{{ optional($r->fecha)->format('d/m/Y') ?? '—'  }}</td>
                                <td>
                                    @if($r->evidencia_url)
                                        <a href="{{ $r->evidencia_url }}" target="_blank">Ver</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('proyectos.semilleros.resultado.delete', [$semillero->id_semillero, $r->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Sin resultados registrados</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="docs" class="card shadow mt-4">
        <div class="card-header py-3 d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
            <h6 class="m-0 font-weight-bold text-primary">Documentos del Semillero</h6>
            <form method="GET" class="d-flex gap-2 align-items-center">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                    <input type="month" name="mes" value="{{ $mes }}" class="form-control" />
                </div>
                <button class="btn btn-outline-primary">Filtrar</button>
                @if($mes)
                    <a class="btn btn-outline-secondary" href="{{ url()->current() }}">Limpiar</a>
                @endif
            </form>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <div class="border rounded p-3 text-center bg-light">
                        <div class="text-muted small">Entregables del período</div>
                        <div class="h5 mb-0">{{ $kpiMes['total'] ?? 0 }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-3 text-center bg-light">
                        <div class="text-muted small">Completados</div>
                        <div class="h5 mb-0">{{ $kpiMes['completados'] ?? 0 }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-3 text-center bg-light">
                        <div class="text-muted small">Avance promedio</div>
                        <div class="h5 mb-0">{{ $kpiMes['promedio_avance'] ?? 0 }}%</div>
                    </div>
                </div>
            </div>
            <form class="row g-3" method="POST" action="{{ route('proyectos.semilleros.documento.upload', $semillero->id_semillero) }}" enctype="multipart/form-data">
                @csrf
                <div class="col-md-2">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="fecha" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control" placeholder="(opcional)">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control" placeholder="Ej. Acta, Estatuto">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Entregable</label>
                    <input type="text" name="entregable" class="form-control" placeholder="Ej. Entrega 01">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        @foreach(['Pendiente','En proceso','Completado','Observado'] as $e)
                            <option value="{{ $e }}">{{ $e }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" class="form-control" min="0" max="100" value="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prioridad</label>
                    <select name="prioridad" class="form-select">
                        @foreach(['Baja','Media','Alta'] as $p)
                            <option value="{{ $p }}">{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Etiquetas</label>
                    <input type="text" name="etiquetas" class="form-control" placeholder="ej: innovación, informe">
                    <small class="text-muted">Separar por comas</small>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Archivo (PDF, máx 5MB)</label>
                    <input type="file" name="archivo" accept="application/pdf" class="form-control" required>
                </div>
                <div class="col-12 text-end">
                    <button class="btn btn-primary"><i class="bi bi-upload"></i> Subir documento</button>
                </div>
            </form>

            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead class="table-light"><tr><th>Fecha</th><th>Título</th><th>Entregable</th><th>Estado</th><th>Avance</th><th>Prioridad</th><th>Etiquetas</th><th>Tipo</th><th>Archivo</th><th>Tamaño</th><th>Acciones</th></tr></thead>
                    <tbody>
                        @forelse(($documentos ?? []) as $d)
                            <tr>
                                <td>{{ optional($d->fecha)->format('d/m/Y') ?? '—' }}</td>
                                <td>{{ $d->titulo ?? '—' }}</td>
                                <td>{{ $d->entregable ?? '—' }}</td>
                                <td>
                                    @php
                                        $estadoValue = $d->estado ?? 'Pendiente';
                                        $map = [
                                            'Completado' => 'success',
                                            'En proceso' => 'warning',
                                            'Observado' => 'danger',
                                        ];
                                        $estadoColor = $map[$estadoValue] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $estadoColor }}">{{ $estadoValue }}</span>
                                </td>
                                <td>{{ $d->avance ?? 0 }}%</td>
                                <td>{{ $d->prioridad ?? 'Media' }}</td>
                                <td>{{ $d->etiquetas ?? '—' }}</td>
                                <td>{{ $d->tipo ?? '—' }}</td>
                                <td>
                                    <a href="#" class="js-view-pdf" data-pdf-url="{{ route('proyectos.semilleros.documento.view', [$semillero->id_semillero, $d->id]) }}" title="Ver PDF">Ver</a>
                                </td>
                                <td>{{ $d->size ? number_format($d->size/1024, 1) . ' KB' : '—' }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('proyectos.semilleros.documento.delete', [$semillero->id_semillero, $d->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Sin documentos</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


