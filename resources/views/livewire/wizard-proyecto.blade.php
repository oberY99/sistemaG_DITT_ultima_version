<div class="wizard-proyecto-content p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Datos Generales del Proyecto</h2>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-header bg-white border-0 pb-0">
            <div class="d-flex align-items-center mb-2">
                <div class="progress flex-grow-1" style="height: 6px; background: #e5e7eb;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ 100 * $paso / 5 }}%; transition: width 0.4s;" aria-valuenow="{{ $paso }}" aria-valuemin="1" aria-valuemax="5"></div>
                </div>
                <span class="ms-3 small text-muted">Paso {{ $paso }} de 5</span>
            </div>
        </div>

        <div class="card-body" style="max-height: 80vh; overflow-y: auto;">
            @if($paso === 1)
                <!-- Paso 1: Datos Generales del Proyecto -->
                <form wire:submit.prevent="guardarPaso1">
                    <!-- Bloque 1: Identificación -->
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Título del Proyecto <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @if($errors->has('datosGenerales.titulo')) is-invalid @endif" wire:model.defer="datosGenerales.titulo" placeholder="Ej: Plataforma de Innovación" aria-describedby="error-titulo">
                                    @if($errors->has('datosGenerales.titulo'))
                                        <div class="invalid-feedback" id="error-titulo">{{ $errors->first('datosGenerales.titulo') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Tipo de Proyecto <span class="text-danger">*</span></label>
                                    <select class="form-control @if($errors->has('datosGenerales.id_tipo_proyecto')) is-invalid @endif" wire:model.defer="datosGenerales.id_tipo_proyecto" aria-describedby="error-tipo-proyecto">
                                        <option value="">Seleccione un tipo de proyecto</option>
                                        @foreach($tiposProyecto as $tipo)
                                            <option value="{{ $tipo->id_tipo_proyecto }}">{{ $tipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('datosGenerales.id_tipo_proyecto'))
                                        <div class="invalid-feedback" id="error-tipo-proyecto">{{ $errors->first('datosGenerales.id_tipo_proyecto') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bloque para Categorías/Etiquetas con Árbol de Checkboxes -->
                    <div class="form-group mb-3">
                        <label>Categorías y Subcategorías</label>
                        <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;" x-data="{ openCategories: [] }">
                            @forelse($todasCategorias as $index => $categoria)
                                <div class="mb-2" wire:key="categoria-{{ $index }}">
                                    <div @click="openCategories.includes({{ $index }}) ? openCategories = openCategories.filter(i => i !== {{ $index }}) : openCategories.push({{ $index }})" class="d-flex justify-content-between align-items-center" style="cursor: pointer; user-select: none;">
                                        <strong class="text-primary">{{ $categoria->nombre }}</strong>
                                        <span x-show="!openCategories.includes({{ $index }})" class="text-muted">&#9660;</span> <!-- Flecha abajo -->
                                        <span x-show="openCategories.includes({{ $index }})" class="text-muted">&#9650;</span> <!-- Flecha arriba -->
                                    </div>
                                    <div class="pl-4 mt-2" x-show="openCategories.includes({{ $index }})" x-transition x-cloak>
                                        @forelse($categoria->children as $subcategoria)
                                            <div class="form-check" wire:key="subcategoria-{{ $subcategoria->id }}">
                                                <input class="form-check-input" type="checkbox" value="{{ $subcategoria->id }}" id="subcat-{{ $subcategoria->id }}" wire:model.lazy="categoriasSeleccionadas">
                                                <label class="form-check-label" for="subcat-{{ $subcategoria->id }}">
                                                    {{ $subcategoria->nombre }}
                                                </label>
                                            </div>
                                        @empty
                                            <small class="text-muted">No hay subcategorías disponibles.</small>
                                        @endforelse
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">No hay categorías para mostrar.</p>
                            @endforelse
                        </div>
                        @error('categoriasSeleccionadas')
                            <div class="text-danger mt-1 fst-italic">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Bloque 2: Alcance y Fechas -->
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Fase/Unidad <span class="text-danger">*</span></label>
                                    <select class="form-control @if($errors->has('datosGenerales.id_fase')) is-invalid @endif" wire:model.defer="datosGenerales.id_fase" aria-describedby="error-fase">
                                        <option value="">Seleccione una fase</option>
                                        @foreach($fases as $fase)
                                            <option value="{{ $fase->id }}">{{ $fase->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('datosGenerales.id_fase'))
                                        <div class="invalid-feedback" id="error-fase">{{ $errors->first('datosGenerales.id_fase') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>TRL (Technology Readiness Level)
                                        <i class="fas fa-question-circle text-info ms-1" tabindex="0" data-bs-toggle="tooltip" title="Nivel de madurez tecnológica del proyecto. Consulta la guía TRL para más información."></i>
                                    </label>
                                    <select class="form-control @if($errors->has('datosGenerales.id_trl')) is-invalid @endif" wire:model.defer="datosGenerales.id_trl" aria-describedby="error-trl">
                                        <option value="">Seleccione un TRL</option>
                                        @foreach($trlNiveles as $num => $desc)
                                            <option value="{{ $num }}">{{ $num }} - {{ $desc }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('datosGenerales.id_trl'))
                                        <div class="invalid-feedback" id="error-trl">{{ $errors->first('datosGenerales.id_trl') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Fecha de Inicio <span class="text-danger">*</span>
                                        <i class="fas fa-calendar-alt text-info ms-1" tabindex="0" data-bs-toggle="tooltip" title="Fecha en la que inicia oficialmente el proyecto."></i>
                                    </label>
                                    <input type="date" class="form-control @if($errors->has('datosGenerales.fecha_inicio')) is-invalid @endif" wire:model.defer="datosGenerales.fecha_inicio" aria-describedby="error-fecha-inicio">
                                    @if($errors->has('datosGenerales.fecha_inicio'))
                                        <div class="invalid-feedback" id="error-fecha-inicio">{{ $errors->first('datosGenerales.fecha_inicio') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Fecha de Finalización
                                        <i class="fas fa-calendar-check text-info ms-1" tabindex="0" data-bs-toggle="tooltip" title="Fecha prevista de finalización."></i>
                                    </label>
                                    <input type="date" class="form-control @if($errors->has('datosGenerales.fecha_fin')) is-invalid @endif" wire:model.defer="datosGenerales.fecha_fin" aria-describedby="error-fecha-fin">
                                    @if($errors->has('datosGenerales.fecha_fin'))
                                        <div class="invalid-feedback" id="error-fecha-fin">{{ $errors->first('datosGenerales.fecha_fin') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Presupuesto Estimado (S/.)
                                        <i class="fas fa-question-circle text-info ms-1" tabindex="0" data-bs-toggle="tooltip" title="Monto aproximado destinado al proyecto."></i>
                                    </label>
                                    <input type="number" class="form-control @if($errors->has('datosGenerales.presupuesto')) is-invalid @endif" wire:model.defer="datosGenerales.presupuesto" min="0" step="0.01" aria-describedby="error-presupuesto">
                                    @if($errors->has('datosGenerales.presupuesto'))
                                        <div class="invalid-feedback" id="error-presupuesto">{{ $errors->first('datosGenerales.presupuesto') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bloque 3: Resumen y Problema -->
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>Resumen Ejecutivo <span class="text-danger">*</span></label>
                                    <textarea class="form-control @if($errors->has('datosGenerales.resumen_ejecutivo')) is-invalid @endif" wire:model.defer="datosGenerales.resumen_ejecutivo" rows="3" aria-describedby="error-resumen-ejecutivo" placeholder="Describe brevemente el objetivo y alcance del proyecto"></textarea>
                                    @if($errors->has('datosGenerales.resumen_ejecutivo'))
                                        <div class="invalid-feedback" id="error-resumen-ejecutivo">{{ $errors->first('datosGenerales.resumen_ejecutivo') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>Problema <span class="text-danger">*</span></label>
                                    <textarea class="form-control @if($errors->has('datosGenerales.problema')) is-invalid @endif" wire:model.defer="datosGenerales.problema" rows="3" aria-describedby="error-problema" placeholder="¿Qué necesidad o problema aborda el proyecto?"></textarea>
                                    @if($errors->has('datosGenerales.problema'))
                                        <div class="invalid-feedback" id="error-problema">{{ $errors->first('datosGenerales.problema') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bloque 4: Beneficiarios y Solución -->
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Beneficiario Directo <span class="text-danger">*</span></label>
                                    <textarea class="form-control @if($errors->has('datosGenerales.beneficiario')) is-invalid @endif" wire:model.defer="datosGenerales.beneficiario" rows="2" aria-describedby="error-beneficiario" placeholder="¿Quién se beneficia directamente?"></textarea>
                                    @if($errors->has('datosGenerales.beneficiario'))
                                        <div class="invalid-feedback" id="error-beneficiario">{{ $errors->first('datosGenerales.beneficiario') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Solución Propuesta <span class="text-danger">*</span></label>
                                    <textarea class="form-control @if($errors->has('datosGenerales.solucion')) is-invalid @endif" wire:model.defer="datosGenerales.solucion" rows="2" aria-describedby="error-solucion" placeholder="Describe brevemente la solución planteada"></textarea>
                                    @if($errors->has('datosGenerales.solucion'))
                                        <div class="invalid-feedback" id="error-solucion">{{ $errors->first('datosGenerales.solucion') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label>Descripción Detallada <span class="text-danger">*</span></label>
                                    <textarea class="form-control @if($errors->has('datosGenerales.descripcion')) is-invalid @endif" wire:model.defer="datosGenerales.descripcion" rows="4" aria-describedby="error-descripcion" placeholder="Agrega detalles relevantes del proyecto"></textarea>
                                    @if($errors->has('datosGenerales.descripcion'))
                                        <div class="invalid-feedback" id="error-descripcion">{{ $errors->first('datosGenerales.descripcion') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            @elseif($paso === 2)
                <!-- Paso 2: Integrantes del Proyecto -->
                <form wire:submit.prevent="agregarIntegrante" class="mb-4 px-3 py-2">
                    <div class="d-flex justify-content-between">
                        <h4>Integrantes del Proyecto</h4>
                        <button type="submit" class="btn btn-success">Agregar Integrante</button>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <label>DNI <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control @if($errors->has('nuevoIntegrante.dni')) is-invalid @endif" wire:model.defer="nuevoIntegrante.dni" maxlength="8">
                                <button class="btn btn-outline-secondary" type="button" wire:click="buscarDni" title="Buscar DNI">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                            @if($errors->has('nuevoIntegrante.dni'))
                                <div class="invalid-feedback">{{ $errors->first('nuevoIntegrante.dni') }}</div>
                            @endif
                        </div>

                        <div class="col-md-3">
                            <label>Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevoIntegrante.nombre')) is-invalid @endif" wire:model.defer="nuevoIntegrante.nombre" @if($nuevoIntegrante['id_persona']) readonly @endif>
                            @if($errors->has('nuevoIntegrante.nombre'))
                                <div class="invalid-feedback">{{ $errors->first('nuevoIntegrante.nombre') }}</div>
                            @endif
                        </div>

                        <div class="col-md-3">
                            <label>Correo <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @if($errors->has('nuevoIntegrante.correo')) is-invalid @endif" wire:model.defer="nuevoIntegrante.correo" @if($nuevoIntegrante['id_persona']) readonly @endif>
                            @if($errors->has('nuevoIntegrante.correo'))
                                <div class="invalid-feedback">{{ $errors->first('nuevoIntegrante.correo') }}</div>
                            @endif
                        </div>

                        @if($nuevoIntegrante['dni'] && !$nuevoIntegrante['id_persona'])
                            <div class="alert alert-warning py-1 mb-1">DNI no encontrado en la base de datos. Completa los datos manualmente.</div>
                        @endif

                        <div class="col-md-3">
                            <label>Rol <span class="text-danger">*</span></label>
                            <select class="form-control @if($errors->has('nuevoIntegrante.rol')) is-invalid @endif" wire:model.defer="nuevoIntegrante.rol">
                                <option value="">Seleccione un rol</option>
                                @foreach($rolesProyecto as $rol)
                                    <option value="{{ $rol }}">{{ $rol }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('nuevoIntegrante.rol'))
                                <div class="invalid-feedback">{{ $errors->first('nuevoIntegrante.rol') }}</div>
                            @endif
                        </div>
                    </div>
                </form>

                <!-- Lista de integrantes agregados -->
                @if(count($integrantes) > 0)
                    <div class="mt-3">
                        <h5>Integrantes agregados</h5>
                        <table class="table table-bordered table-sm w-100" style="min-width:725px;">
                            <thead>
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Rol</th>
                                    <th style="width:90px;">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($integrantes as $i)
                                    <tr>
                                        <td>{{ $i['dni'] }}</td>
                                        <td>{{ $i['nombre'] }}</td>
                                        <td>{{ $i['correo'] }}</td>
                                        <td>{{ $i['rol'] }}</td>
                                        <td>
                                            <button class="btn btn-danger btn-sm" wire:click="eliminarIntegrante({{ $loop->index }})" title="Eliminar"><i class="fa fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            @elseif($paso === 3)
                <!-- Paso 3: Vinculación (OER, AER, ODS) con UI moderna -->
                <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
                <!--<link rel="stylesheet" href="{{ asset('css/vinculacion.css') }}">-->
                <style>
                    .select2-container--default .select2-selection--multiple {
                        border-radius: 8px;
                        border: 1px solid #d1d5db;
                        padding: 6px;
                    }
                    .select2-container--default .select2-selection--single {
                        border-radius: 8px;
                        border: 1px solid #d1d5db;
                        padding: 6px;
                    }
                    .badge {
                        font-weight: 500;
                        padding: 6px 10px;
                        border-radius: 20px;
                    }
                </style>
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-link text-primary"></i> Vinculación con Objetivos de Desarrollo
                    </div>
                    <form wire:submit.prevent="agregarVinculacion" class="mb-4">
                        <div class="row g-3">
                            <div class="col-lg-7">
                                <!-- Árbol de OER con checkboxes de AER anidados -->
                                <div class="card mb-2 shadow-sm border">
                                    <div class="card-header bg-primary bg-opacity-10">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>
                                                <i class="fas fa-sitemap me-2 text-primary"></i> <strong>Seleccione OER y AERs</strong>
                                                <span class="text-danger">*</span>
                                            </span>
                                            <i class="fas fa-info-circle" title="Seleccione un OER y sus AERs relacionadas para vincular al proyecto"></i>
                                        </div>
                                    </div>
                                    <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
                                        <div class="p-2" x-data="{ openOER: null }">
                                            @forelse($oers as $oer)
                                                <div class="mb-2 border-bottom pb-1" wire:key="oer-{{ $oer->id_oer }}">
                                                    <!-- Cabecera del OER expandible -->
                                                    <div
                                                        @click="openOER === {{ $oer->id_oer }} ? openOER = null : openOER = {{ $oer->id_oer }}"
                                                        class="d-flex justify-content-between align-items-center p-1"
                                                        style="cursor: pointer; user-select: none;"
                                                        :class="{'bg-light rounded': openOER === {{ $oer->id_oer }}}"
                                                    >
                                                        <div class="d-flex align-items-center">
                                                            <div class="form-check me-2 mb-0">
                                                                <input class="form-check-input text-primary"
                                                                    type="radio"
                                                                    id="oer-{{ $oer->id_oer }}"
                                                                    name="oerSeleccionado"
                                                                    wire:model.lazy="oerSeleccionado"
                                                                    value="{{ $oer->id_oer }}"
                                                                >
                                                            </div>
                                                            <label for="oer-{{ $oer->id_oer }}" class="mb-0 fw-semibold" @click.stop>
                                                                {{ $oer->nombre ?? 'Sin nombre' }}
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <span x-show="openOER !== {{ $oer->id_oer }}" class="badge bg-secondary">{{ $oer->aers ? count($oer->aers) : 0 }} AERs</span>
                                                            <span x-show="openOER === {{ $oer->id_oer }}" class="text-primary"><i class="fas fa-chevron-up"></i></span>
                                                            <span x-show="openOER !== {{ $oer->id_oer }}" class="text-muted"><i class="fas fa-chevron-down"></i></span>
                                                        </div>
                                                    </div>

                                                    <!-- Lista de AERs con checkboxes -->
                                                    <div x-show="openOER === {{ $oer->id_oer }}" class="ps-4 pt-2" x-transition>
                                                        @if($oer->aers && count($oer->aers) > 0)
                                                            @foreach($oer->aers as $aer)
                                                                <div class="form-check mb-2" wire:key="aer-{{ $aer->id_aer }}">
                                                                    <input
                                                                        class="form-check-input"
                                                                        type="checkbox"
                                                                        id="aer-{{ $aer->id_aer }}"
                                                                        value="{{ $aer->id_aer }}"
                                                                        wire:model.lazy="aersSeleccionados"
                                                                    >
                                                                    <label class="form-check-label" for="aer-{{ $aer->id_aer }}">
                                                                        {{ $aer->nombre }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <div class="text-muted fst-italic small mb-2">No hay AERs disponibles para este OER.</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="p-3 text-center text-muted">No hay OERs disponibles para seleccionar.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                    @if($errors->has('oerSeleccionado') || $errors->has('aersSeleccionados'))
                                        <div class="card-footer p-2 bg-danger bg-opacity-10 text-danger">
                                            @if($errors->has('oerSeleccionado'))
                                                <div>{{ $errors->first('oerSeleccionado') }}</div>
                                            @endif
                                            @if($errors->has('aersSeleccionados'))
                                                <div>{{ $errors->first('aersSeleccionados') }}</div>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Sección de ODS con checkboxes -->
                                <div class="card mb-2 shadow-sm border">
                                    <div class="card-header bg-success bg-opacity-10">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>
                                                <i class="fas fa-globe me-2 text-success"></i> <strong>Objetivos de Desarrollo Sostenible</strong>
                                                <span class="text-danger">*</span>
                                            </span>
                                            <i class="fas fa-info-circle" title="Seleccione uno o más ODS relacionados al proyecto"></i>
                                        </div>
                                    </div>
                                    <div class="card-body p-0" style="max-height: 200px; overflow-y: auto;">
                                        <div class="p-2 row">
                                            @forelse($ods as $odsItem)
                                                <div class="col-md-6 mb-2" wire:key="ods-{{ $odsItem->id_ods }}">
                                                    <div class="form-check">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            id="ods-{{ $odsItem->id_ods }}"
                                                            value="{{ $odsItem->id_ods }}"
                                                            wire:model.lazy="odsSeleccionados"
                                                        >
                                                        <label class="form-check-label" for="ods-{{ $odsItem->id_ods }}">
                                                            {{ $odsItem->nombre }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="p-3 text-center text-muted">No hay ODS disponibles para seleccionar.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                    @if($errors->has('odsSeleccionados'))
                                        <div class="card-footer p-2 bg-danger bg-opacity-10 text-danger">
                                            {{ $errors->first('odsSeleccionados') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <!-- Tarjeta de resumen y acción -->
                                <div class="card h-100 shadow-sm border">
                                    <div class="card-header bg-info bg-opacity-10">
                                        <i class="fas fa-link me-2 text-info"></i> <strong>Resumen de vinculación</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <p class="mb-2 fw-bold">OER seleccionado:</p>
                                            @if($oerSeleccionado)
                                                @foreach($oers as $oer)
                                                    @if($oer->id_oer == $oerSeleccionado)
                                                        <div class="p-2 border rounded bg-primary bg-opacity-10 mb-1">
                                                            <strong>{{ $oer->nombre ?? 'Sin nombre' }}</strong>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            @else
                                                <div class="p-2 border-bottom text-muted fst-italic">Ninguno seleccionado</div>
                                            @endif
                                        </div>

                                        <div class="mb-3">
                                            <p class="mb-2 fw-bold">AERs seleccionadas: <span class="badge bg-primary">{{ count($aersSeleccionados) }}</span></p>
                                            <div class="border rounded p-2" style="max-height: 500px; overflow-y: auto;">
                                                @if(count($aersSeleccionados) > 0)
                                                    @php
                                                        $aersNames = [];
                                                        foreach($oers as $oer) {
                                                            if($oer->id_oer == $oerSeleccionado && $oer->aers) {
                                                                foreach($oer->aers as $aer) {
                                                                    if(in_array($aer->id_aer, $aersSeleccionados)) {
                                                                        $aersNames[] = $aer->nombre;
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    @endphp

                                                    @foreach($aersNames as $aerName)
                                                        <div class="badge bg-secondary mb-1 d-inline-block me-1">{{ $aerName }}</div>
                                                    @endforeach
                                                @else
                                                    <div class="text-muted fst-italic">Ninguna seleccionada</div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <p class="mb-2 fw-bold">ODS seleccionados: <span class="badge bg-success">{{ count($odsSeleccionados) }}</span></p>
                                            <div class="border rounded p-2" style="max-height: 100px; overflow-y: auto;">
                                                @if(count($odsSeleccionados) > 0)
                                                    @foreach($ods as $odsItem)
                                                        @if(in_array($odsItem->id_ods, $odsSeleccionados))
                                                            <div class="badge bg-success mb-1 d-inline-block me-1">{{ $odsItem->nombre }}</div>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <div class="text-muted fst-italic">Ninguno seleccionado</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center shadow-sm"
                                                @if(!$oerSeleccionado || count($aersSeleccionados) == 0 || count($odsSeleccionados) == 0) disabled @endif>
                                            <i class="fas fa-plus-circle me-2"></i> <span><strong>Agregar Vinculación</strong></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    @if(count($vinculaciones) > 0)
                        <div class="mt-4">
                            <h5 class="mb-3"><i class="fas fa-link text-primary me-2"></i><strong>Vinculaciones agregadas</strong></h5>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered table-sm shadow-sm">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th width="25%">OER</th>
                                            <th width="30%">AER(s)</th>
                                            <th width="30%">ODS</th>
                                            <th width="15%" class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($vinculaciones as $idx => $vinc)
                                            <tr>
                                                <td>
                                                    <div class="badge bg-primary bg-opacity-75 p-2 mb-1 d-inline-block w-100 text-start">
                                                        <i class="fas fa-sitemap me-1"></i> <strong>{{ $vinc['oer'] ? $vinc['oer']->codigo : '' }}</strong>
                                                    </div>
                                                    <div class="small">{{ $vinc['oer'] ? $vinc['oer']->nombre : '' }}</div>
                                                </td>
                                                <td>
                                                    @foreach($vinc['aers'] as $aer)
                                                        <span class="badge bg-secondary mb-1 d-inline-block me-1 p-2">
                                                            <i class="fas fa-crosshairs"></i> {{ $aer->codigo ?? '' }}
                                                        </span>
                                                        <div class="small mb-1">{{ $aer->nombre }}</div>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach($vinc['ods'] as $ods)
                                                        <span class="badge bg-success rounded-pill mb-1 d-inline-block">
                                                            <i class="fas fa-globe"></i> {{ $ods->nombre }}
                                                        </span>
                                                    @endforeach
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" wire:click="eliminarVinculacion({{ $idx }})"
                                                            class="btn btn-danger btn-sm" title="Eliminar vinculación">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            @elseif($paso === 4)
                <!-- Paso 4: Instituciones Colaboradoras -->
                <h4>Instituciones Colaboradoras</h4>
                <form wire:submit.prevent="agregarInstitucion" class="mb-4">
                    <div class="row">
                        <div class="col-md-2">
                            <label>Tipo <span class="text-danger">*</span></label>
                            <select class="form-control @if($errors->has('nuevaInstitucion.tipo')) is-invalid @endif" wire:model.defer="nuevaInstitucion.tipo">
                                <option value="">Seleccione</option>
                                @foreach($tiposInstitucion as $key => $tipo)
                                    <option value="{{ $key }}">{{ $tipo }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('nuevaInstitucion.tipo'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.tipo') }}</div>
                            @endif
                        </div>

                        <div class="col-md-3">
                            <label>Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.nombre')) is-invalid @endif" wire:model.defer="nuevaInstitucion.nombre">
                            @if($errors->has('nuevaInstitucion.nombre'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.nombre') }}</div>
                            @endif
                        </div>

                        <div class="col-md-2">
                            <label>DNI Representante <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.dni_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.dni_representante" maxlength="8">
                            @if($errors->has('nuevaInstitucion.dni_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.dni_representante') }}</div>
                            @endif
                        </div>

                        <div class="col-md-3">
                            <label>Nombre Representante <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.nombre_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.nombre_representante">
                            @if($errors->has('nuevaInstitucion.nombre_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.nombre_representante') }}</div>
                            @endif
                        </div>

                        <div class="col-md-2">
                            <label>Correo Representante <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @if($errors->has('nuevaInstitucion.correo_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.correo_representante">
                            @if($errors->has('nuevaInstitucion.correo_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.correo_representante') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Cargo Representante <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @if($errors->has('nuevaInstitucion.cargo_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.cargo_representante">
                        @if($errors->has('nuevaInstitucion.cargo_representante'))
                            <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.cargo_representante') }}</div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">Agregar Institución</button>
                    </div>
                </form>

            @elseif($paso === 5)
                <!-- Paso 5: Resumen y Finalización -->
                <h4>Resumen y Finalización</h4>
                <!-- Contenido del paso 5 -->
            @endif
        </div>
    </div>

    <div class="card-footer d-flex justify-content-between sticky-bottom" style="position:sticky; bottom:0; z-index:20; background:#fff; border-top:1px solid #eee;">
        <button class="btn btn-secondary" wire:click="anterior" @if($paso === 1) disabled @endif>
            <i class="fas fa-arrow-left"></i> Anterior
        </button>
        <span class="align-self-center">Paso {{ $paso }} de 5</span>
        <button class="btn btn-primary" wire:click="siguiente" @if($paso === 5) disabled @endif>
            Siguiente <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>

@push('scripts')
    {{-- Scripts específicos para el wizard de proyecto --}}
    {{-- La lógica de Select2 ha sido reemplazada por el árbol de checkboxes con Alpine.js --}}
    <script src="{{ asset('js/wizard-oer-aer.js') }}"></script>
@endpush

