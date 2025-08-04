<div>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-table mr-2"></i> Constructor de Reportes Personalizados</h5>
                    <button wire:click="refrescarModelos" class="btn btn-sm btn-primary">
                        <i class="fas fa-sync-alt"></i> Refrescar Modelos..
                    </button>

                    {{-- Menú de reportes guardados --}}
                    @if(!empty($reportesGuardados))
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-folder-open mr-1"></i> Cargar Reporte
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                @foreach($reportesGuardados as $reporte)
                                    <a class="dropdown-item d-flex justify-content-between align-items-center" href="#" wire:click.prevent="cargarReporteGuardado({{ $reporte['id'] }})">
                                        <span>
                                            <i class="fas {{ $reporte['es_publico'] ? 'fa-users' : 'fa-user' }} text-muted mr-1"></i>
                                            {{ $reporte['titulo'] }}
                                        </span>
                                        <button class="btn btn-sm btn-outline-danger" wire:click.stop.prevent="eliminarReporteGuardado({{ $reporte['id'] }})" title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="card-body">
                    {{-- Paso 1: Selección del Módulo --}}
                    <div class="step-container mb-4">
                        <h5 class="step-title"><span class="step-number">1</span> Seleccione el Módulo Principal</h5>
                        <div class="form-group">
                            <select id="modelo" class="form-control form-control-lg" wire:model.live="modeloSeleccionado">
                                <option value="">-- Seleccione un módulo --</option>
                                @foreach($modelosDisponibles as $clase => $nombre)
                                    <option value="{{ $clase }}">{{ $nombre }}</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">El módulo principal determina qué tipo de registros aparecerán en su reporte.</small>
                        </div>
                    </div>

                    @if($modeloSeleccionado)
                        <div class="row">
                            {{-- Columnas principales --}}
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-columns mr-1"></i> Columnas del Módulo</h6>
                                    </div>
                                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                        @if(!empty($columnasDisponibles))
                                            @foreach($columnasDisponibles as $columna)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="{{ $columna }}"
                                                        id="col-{{ $columna }}" wire:model.live="columnasSeleccionadas">
                                                    <label class="form-check-label" for="col-{{ $columna }}">
                                                        {{ Str::title(str_replace('_', ' ', $columna)) }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted">No hay columnas disponibles para este módulo.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Relaciones disponibles --}}
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-project-diagram mr-1"></i> Relaciones Disponibles</h6>
                                    </div>
                                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                        @if(!empty($relacionesDisponibles))
                                            @foreach($relacionesDisponibles as $relacion => $info)
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" value="{{ $relacion }}"
                                                        id="rel-{{ $relacion }}" wire:model.live="relacionesSeleccionadas">
                                                    <label class="form-check-label" for="rel-{{ $relacion }}">
                                                        <strong>{{ Str::title(str_replace('_', ' ', $relacion)) }}</strong>
                                                        <span class="text-muted">({{ $info['tipo'] }})</span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted">No hay relaciones disponibles para este módulo.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Columnas de relaciones seleccionadas --}}
                        @if(!empty($relacionesParaSeleccion))
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-link mr-1"></i> Columnas de Relaciones</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($relacionesParaSeleccion as $relacion)
                                            <div class="col-md-6 mb-3">
                                                <h6>{{ Str::title(str_replace('_', ' ', $relacion)) }}</h6>
                                                <hr class="my-2">
                                                @if(isset($columnasRelacion[$relacion]) && !empty($columnasRelacion[$relacion]))
                                                    @foreach($columnasRelacion[$relacion] as $columnaRel)
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="{{ $relacion }}.{{ $columnaRel }}"
                                                                id="rel-{{ $relacion }}-{{ $columnaRel }}"
                                                                wire:model.live="columnasSeleccionadas">
                                                            <label class="form-check-label" for="rel-{{ $relacion }}-{{ $columnaRel }}">
                                                                {{ Str::title(str_replace('_', ' ', $columnaRel)) }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <p class="text-muted">Cargando columnas...</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Filtros --}}
                        <div class="card mb-3">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="fas fa-filter mr-1"></i> Filtros</h6>
                                <button class="btn btn-sm btn-outline-primary" wire:click="agregarFiltro">
                                    <i class="fas fa-plus mr-1"></i> Agregar Filtro
                                </button>
                            </div>
                            <div class="card-body">
                                @foreach($filtros as $index => $filtro)
                                    <div class="row align-items-end mb-2" wire:key="filtro-{{ $index }}">
                                        <div class="col-md-4">
                                            <label>Campo</label>
                                            <select class="form-control" wire:model.live="filtros.{{ $index }}.campo">
                                                <option value="">-- Seleccionar campo --</option>
                                                @foreach($columnasDisponibles as $columna)
                                                    <option value="{{ $columna }}">{{ Str::title(str_replace('_', ' ', $columna)) }}</option>
                                                @endforeach
                                                @foreach($relacionesSeleccionadas as $relacion)
                                                    @if(isset($columnasRelacion[$relacion]))
                                                        <optgroup label="{{ Str::title($relacion) }}">
                                                            @foreach($columnasRelacion[$relacion] as $columnaRel)
                                                                <option value="{{ $relacion }}.{{ $columnaRel }}">{{ Str::title($relacion) }}: {{ Str::title(str_replace('_', ' ', $columnaRel)) }}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Operador</label>
                                            <select class="form-control" wire:model.live="filtros.{{ $index }}.operador">
                                                @foreach($operadoresDisponibles as $op => $opLabel)
                                                    <option value="{{ $op }}">{{ $opLabel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label>Valor</label>
                                            <input type="text" class="form-control" wire:model.live="filtros.{{ $index }}.valor"
                                                placeholder="Valor de comparación">
                                        </div>
                                        <div class="col-md-1">
                                            @if(count($filtros) > 1)
                                                <button class="btn btn-danger" wire:click="eliminarFiltro({{ $index }})">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Botones de acciones --}}
                        @if(!empty($columnasSeleccionadas))
                            <div class="d-flex justify-content-between mb-4">
                                <div>
                                    <button class="btn btn-primary mr-2" wire:click="generarReporte">
                                        <span wire:loading.remove wire:target="generarReporte">
                                            <i class="fas fa-search mr-1"></i> Generar Reporte
                                        </span>
                                        <span wire:loading wire:target="generarReporte">
                                            <i class="fas fa-spinner fa-spin mr-1"></i> Procesando...
                                        </span>
                                    </button>
                                </div>
                                <div>
                                    <button class="btn btn-success mr-2" wire:click="$toggle('mostrarFormGuardar')">
                                        <i class="fas fa-save mr-1"></i> Guardar Reporte
                                    </button>
                                </div>
                            </div>

                            {{-- Formulario para guardar el reporte --}}
                            @if($mostrarFormGuardar)
                                <div class="card mb-4">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="fas fa-save mr-1"></i> Guardar Configuración del Reporte</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Título del Reporte <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" wire:model="tituloReporte" placeholder="Ej: Proyectos por Escuela">
                                                    @error('tituloReporte') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Descripción</label>
                                                    <input type="text" class="form-control" wire:model="descripcionReporte" placeholder="Descripción opcional">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="esPublico" wire:model="esPublico">
                                            <label class="form-check-label" for="esPublico">
                                                Hacer público (visible para todos los usuarios)
                                            </label>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button class="btn btn-secondary mr-2" wire:click="$toggle('mostrarFormGuardar')">Cancelar</button>
                                            <button class="btn btn-success" wire:click="guardarReporte">
                                                <i class="fas fa-save mr-1"></i> {{ $reporteId ? 'Actualizar' : 'Guardar' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Mensaje de Error --}}
    @if($errorMensaje)
        <div class="alert alert-danger mt-4">
            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> ¡Ocurrió un error!</h5>
            <p>{{ $errorMensaje }}</p>
            <hr>
            <p class="mb-0">Por favor, revise los detalles del error y ajuste la configuración del reporte. Si el problema persiste, contacte al soporte técnico.</p>
        </div>
    @endif

    {{-- Resultados del reporte --}}
    @if(!empty($resultados))
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-table mr-1"></i>
                            {{ $tituloReporte ?: 'Resultados del Reporte' }}
                            <span class="badge badge-light ml-2">{{ $totalRegistros }} {{ $totalRegistros == 1 ? 'registro' : 'registros' }}</span>
                        </h5>
                        <div>
                            <button class="btn btn-light mr-1" wire:click="exportarExcel">
                                <i class="fas fa-file-excel mr-1"></i> Excel
                            </button>
                            <button class="btn btn-light" wire:click="exportarPDF">
                                <i class="fas fa-file-pdf mr-1"></i> PDF
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        @foreach($columnasSeleccionadas as $columna)
                                            <th wire:click="ordenar('{{ $columna }}')" style="cursor:pointer">
                                                {{ strpos($columna, '.') !== false ?
                                                    Str::title(str_replace('_', ' ', explode('.', $columna)[0])).': '.Str::title(str_replace('_', ' ', explode('.', $columna)[1])) :
                                                    Str::title(str_replace('_', ' ', $columna)) }}

                                                @if($ordenarPor === $columna)
                                                    <i class="fas fa-sort-{{ $ordenDireccion === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                                @else
                                                    <i class="fas fa-sort text-muted ml-1"></i>
                                                @endif
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                @if(count($resultados) > 0)
                                    @foreach ($resultados as $index => $resultado)
                                        <tbody x-data="{ expanded: {} }" wire:key="resultado-{{ $index }}">
                                            <tr class="hover:bg-gray-100">
                                                @foreach ($columnasSeleccionadas as $columna)
                                                    <td class="p-2 align-middle">
                                                        @php
                                                            $valor = $resultado[$columna] ?? null;
                                                            $esColeccion = $valor instanceof \Illuminate\Support\Collection && $valor->isNotEmpty();
                                                        @endphp

                                                        @if ($esColeccion)
                                                            <button @click="expanded['{{ $columna }}'] = !expanded['{{ $columna }}']" type="button" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-plus-circle mr-1" x-show="!expanded['{{ $columna }}']"></i>
                                                                <i class="fas fa-minus-circle mr-1" x-show="expanded['{{ $columna }}']"></i>
                                                                Ver {{ Str::title(str_replace('_', ' ', $columna)) }} ({{ $valor->count() }})
                                                            </button>
                                                        @else
                                                            {!! is_array($valor) ? json_encode($valor) : $valor ?? 'N/A' !!}
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                            @foreach ($columnasSeleccionadas as $columna)
                                                @php
                                                    $valor = $resultado[$columna] ?? null;
                                                    $esColeccion = $valor instanceof \Illuminate\Support\Collection && $valor->isNotEmpty();
                                                @endphp
                                                @if($esColeccion)
                                                    <tr x-show="expanded['{{ $columna }}']" x-cloak class="bg-light">
                                                        <td colspan="{{ count($columnasSeleccionadas) }}" class="p-3">
                                                            @php
                                                                $items = $valor;
                                                                $subColumnas = $items->isNotEmpty() ? array_keys((array)$items->first()) : [];
                                                            @endphp
                                                            <h6 class="font-weight-bold mb-2">Detalles de {{ Str::title(str_replace('_', ' ', $columna)) }}:</h6>
                                                            <div class="table-responsive">
                                                                <table class="table table-sm table-bordered table-striped mb-0">
                                                                    <thead class="thead-light">
                                                                        <tr>
                                                                            @foreach($subColumnas as $subCol)
                                                                                <th class="p-2">{{ Str::title(str_replace('_', ' ', $subCol)) }}</th>
                                                                            @endforeach
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($items as $item)
                                                                            <tr>
                                                                                @foreach($subColumnas as $subCol)
                                                                                    <td class="p-2">{{ data_get($item, $subCol, 'N/A') }}</td>
                                                                                @endforeach
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    @endforeach
                                @else
                                <tbody>
                                    <tr>
                                        <td colspan="{{ count($columnasSeleccionadas) > 0 ? count($columnasSeleccionadas) : 1 }}" class="text-center p-4">
                                            @if(empty($modeloSeleccionado))
                                                <i class="fas fa-info-circle mr-1"></i> Seleccione un módulo para empezar.
                                            @else
                                                <i class="fas fa-search mr-1"></i> No se encontraron resultados.
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                                @endif
                            </table>
                        </div>

                        {{-- Paginación --}}
                        @if($totalRegistros > 0)
                            <div class="d-flex justify-content-between align-items-center bg-light p-2">
                                <div>
                                    <span class="text-muted">Mostrando registros {{ ($paginaActual - 1) * $porPagina + 1 }} a {{ min($paginaActual * $porPagina, $totalRegistros) }} de {{ $totalRegistros }}</span>
                                </div>
                                <div>
                                    <nav>
                                        <ul class="pagination mb-0">
                                            @php
                                                $totalPaginas = ceil($totalRegistros / $porPagina);
                                            @endphp

                                            <li class="page-item {{ $paginaActual <= 1 ? 'disabled' : '' }}">
                                                <a class="page-link" href="#" wire:click.prevent="cambiarPagina({{ $paginaActual - 1 }})">
                                                    <i class="fas fa-chevron-left"></i>
                                                </a>
                                            </li>

                                            @for($i = max(1, $paginaActual - 2); $i <= min($totalPaginas, $paginaActual + 2); $i++)
                                                <li class="page-item {{ $paginaActual == $i ? 'active' : '' }}">
                                                    <a class="page-link" href="#" wire:click.prevent="cambiarPagina({{ $i }})">{{ $i }}</a>
                                                </li>
                                            @endfor

                                            <li class="page-item {{ $paginaActual >= $totalPaginas ? 'disabled' : '' }}">
                                                <a class="page-link" href="#" wire:click.prevent="cambiarPagina({{ $paginaActual + 1 }})">
                                                    <i class="fas fa-chevron-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
