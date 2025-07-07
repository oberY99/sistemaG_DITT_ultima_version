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
                <link rel="stylesheet" href="{{ asset('css/vinculacion.css') }}">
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
                        <i class="fas fa-target"></i> Vinculación con Objetivos de Desarrollo
                    </div>
                    <form wire:submit.prevent="agregarVinculacion" class="mb-4">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label for="oer-select">OER vinculado <span class="text-danger">*</span>
                                    <i class="fas fa-info-circle" title="Seleccione el OER principal. Al seleccionar, se filtrarán las AER disponibles."></i>
                                </label>
                                <pre>{{ json_encode($oers) }}</pre>
                                <select id="oer-select" class="form-control select2-oer oer-select">
                                    <option value="">Seleccione un OER</option>
                                    @foreach($oers as $oer)
                                        <option value="{{ $oer->id_oer }}">
                                            {{ $oer->nombre ?? 'Sin nombre' }} ({{ $oer->descripcion ?? '' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <pre>{{ json_encode($aers) }}</pre>
                                <label for="aer-select">AER(s) vinculadas <span class="text-danger">*</span>
                                    <i class="fas fa-info-circle" title="Seleccione una o varias AER relacionadas. La lista depende del OER seleccionado."></i>
                                </label>
                                <select id="aer-select" class="form-control select2-aer aer-select" multiple style="width:100%" aria-describedby="error-aers">
                                    <option value="">Primero seleccione un OER</option>
                                </select>
                                <small class="form-text text-muted">Puede buscar y seleccionar varias AER relacionadas al OER.</small>
                                @if($errors->has('aersSeleccionados'))
                                    <div class="invalid-feedback d-block" id="error-aers">{{ $errors->first('aersSeleccionados') }}</div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <label class="d-block text-white">_</label>
                                <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center"
                                        @if(!$oerSeleccionado || count($aersSeleccionados) == 0 || count($odsSeleccionados) == 0) disabled @endif>
                                    <i class="fas fa-plus-circle me-2"></i> <span>Agregar Vinculación</span>
                                </button>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label for="ods-select">ODS vinculados <span class="text-danger">*</span></label>
                                <select id="ods-select" class="form-control select2-ods @if($errors->has('odsSeleccionados')) is-invalid @endif" wire:model="odsSeleccionados" multiple>
                                    @foreach($ods as $odsItem)
                                        <option value="{{ $odsItem->id_ods }}">{{ $odsItem->nombre }}</option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Puede buscar y seleccionar varios ODS relacionados al proyecto.</small>
                                @if($errors->has('odsSeleccionados'))
                                    <div class="invalid-feedback d-block">{{ $errors->first('odsSeleccionados') }}</div>
                                @endif
                            </div>
                        </div>
                    </form>
                    @if(count($vinculaciones) > 0)
                        <div class="mt-4">
                            <h5 class="mb-3"><i class="fas fa-link"></i> Vinculaciones agregadas</h5>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered table-sm">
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
                                                    <span class="fw-bold">{{ $vinc['oer'] ? $vinc['oer']->codigo : '' }}</span><br>
                                                    <small>{{ $vinc['oer'] ? $vinc['oer']->nombre : '' }}</small>
                                                </td>
                                                <td>
                                                    @foreach($vinc['aers'] as $aer)
                                                        <span class="badge bg-primary rounded-pill mb-1 d-inline-block">
                                                            <i class="fas fa-crosshairs"></i> {{ $aer->nombre }}
                                                        </span>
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
                <!-- Scripts de Select2 y lógica para AJAX y sincronización con Livewire -->
                <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
                <script>
                    document.addEventListener('livewire:initialized', function () {
                        // Inicializar Select2
                        initSelect2();

                        // Reinicializar Select2 después de actualizaciones de DOM por Livewire
                        Livewire.on('morph.updated', () => {
                            destroySelect2();
                            initSelect2();
                        });
                    });

                    function destroySelect2() {
                        $('#oer-select').select2('destroy');
                        $('#aer-select').select2('destroy');
                        $('#ods-select').select2('destroy');
                    }

                    function initSelect2() {
                        // OER Select2
                        $('#oer-select').select2({ width: '100%' }).on('change', function() {
                            const oerId = $(this).val();
                            @this.set('oerSeleccionado', oerId);

                            if (oerId) {
                                $.ajax({
                                    url: `/api/oers/${oerId}/aers`,
                                    type: 'GET',
                                    dataType: 'json',
                                    success: function(data) {
                                        const aerSelect = $('#aer-select');
                                        aerSelect.empty();
                                        if (data.length > 0) {
                                            $.each(data, function(i, aer) {
                                                aerSelect.append(new Option(aer.nombre, aer.id_aer));
                                            });
                                        } else {
                                            aerSelect.append(new Option('No AERs disponibles', ''));
                                        }
                                        aerSelect.trigger('change');
                                    },
                                    error: function(xhr, status, error) {
                                        console.error('[ERROR] Error cargando AERs:', status, error);
                                        $('#aer-select').empty().append(new Option('Error al cargar AERs', ''));
                                    }
                                });
                            } else {
                                $('#aer-select').empty().append(new Option('Primero seleccione un OER', ''));
                            }
                        });

                        // AER Select2 (múltiple)
                        $('#aer-select').select2({
                            width: '100%',
                            placeholder: 'Seleccione AER(s)',
                            allowClear: true
                        }).on('change', function() {
                            @this.set('aersSeleccionados', $(this).val());
                        });

                        // ODS Select2 (múltiple)
                        $('#ods-select').select2({
                            width: '100%',
                            placeholder: 'Seleccione ODS',
                            allowClear: true
                        }).on('change', function() {
                            @this.set('odsSeleccionados', $(this).val());
                        });
                    }
                </script>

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
<script>
    $(document).ready(function() {
        // Inicializa Select2 para todos los selects
        $('.oer-select').select2({ theme: 'bootstrap4', width: '100%' });
        $('.aer-select').select2({ theme: 'bootstrap4', width: '100%' });
        $('#ods-select').select2({ theme: 'bootstrap4', width: '100%' });

        // Evento para cambio de OER (funciona con Select2 y normal)
        $('.oer-select').on('change', function() {
            const oerId = $(this).val();
            console.log('[DEBUG] OER seleccionado:', oerId);
            console.log('Enlazando evento a .oer-select, count:', $('.oer-select').length);
            const $aerSelect = $(this).closest('.row').find('.aer-select').first();
            $aerSelect.empty().prop('disabled', true).append('<option>Cargando AERs...</option>');

            if (oerId) {
                $.getJSON(`/api/oers/${oerId}/aers`)
                    .done(function(data) {
                        $aerSelect.empty().prop('disabled', false);
                        if (data.length > 0) {
                            data.forEach(a => $aerSelect.append(new Option(a.nombre, a.id_aer)));
                        } else {
                            $aerSelect.append('<option value="">No hay AERs disponibles para este OER</option>');
                        }
                        $aerSelect.select2('destroy');
                        $aerSelect.select2({ theme: 'bootstrap4', width: '100%' });
                        $aerSelect.trigger('change');
                    })
                    .fail(function(jq, s, e) {
                        console.error('[STEP] Ajax FAIL', s, e, jq.responseText);
                        $aerSelect.empty().prop('disabled', false).append('<option>Error al cargar AERs</option>');
                    });
            } else {
                $aerSelect.empty().prop('disabled', true).append('<option value="">Primero seleccione un OER</option>');
            }
        });
    });
console.log('Script de OER/AER cargado');
</script>
@endpush
