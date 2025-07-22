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

        <div class="card-body" style="max-height: 55vh; overflow-y: auto;">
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
                                    <label>Nombre Comercial <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @if($errors->has('datosGenerales.nombre_comercial')) is-invalid @endif" wire:model.defer="datosGenerales.nombre_comercial" placeholder="Nombre comercial del proyecto" aria-describedby="error-nombre-comercial">
                                    @if($errors->has('datosGenerales.nombre_comercial'))
                                        <div class="invalid-feedback" id="error-nombre-comercial">{{ $errors->first('datosGenerales.nombre_comercial') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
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

                        <!-- Fila para Línea y Sublínea de Investigación -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <div class="form-group mb-3">
                                        <label for="linea_investigacion">Línea de Investigación <span class="text-danger">*</span></label>
                                        <select id="linea_investigacion" class="form-control @if($errors->has('datosGenerales.id_linea_investigacion')) is-invalid @endif" wire:model.live="datosGenerales.id_linea_investigacion" aria-describedby="error-linea">
                                            <option value="">Seleccione una línea</option>
                                            @foreach($lineasInvestigacion as $linea)
                                                <option value="{{ $linea->id_linea_investigacion }}">{{ $linea->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @if($errors->has('datosGenerales.id_linea_investigacion'))
                                            <div class="invalid-feedback" id="error-linea">{{ $errors->first('datosGenerales.id_linea_investigacion') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="sublinea_investigacion">Sublínea de Investigación <span class="text-danger">*</span></label>
                                        <select id="sublinea_investigacion" class="form-control @if($errors->has('datosGenerales.id_sublinea_investigacion')) is-invalid @endif" wire:model.defer="datosGenerales.id_sublinea_investigacion" wire:change="registrarSublinea($event.target.value)" @if(empty($subLineasInvestigacion)) disabled @endif aria-describedby="error-sublinea">
                                            <option value="">Seleccione una sublínea</option>
                                            @if(!empty($subLineasInvestigacion))
                                                @foreach($subLineasInvestigacion as $sublinea)
                                                    <option value="{{ $sublinea->id }}" title="{{ $sublinea->nombre }}">
                                                        {{ Str::limit($sublinea->nombre, 50, '...') }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @if($errors->has('datosGenerales.id_sublinea_investigacion'))
                                             <div class="invalid-feedback" id="error-sublinea">{{ $errors->first('datosGenerales.id_sublinea_investigacion') }}</div>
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
                                    <select class="form-control @if($errors->has('datosGenerales.id_fase')) is-invalid @endif" wire:model="datosGenerales.id_fase" aria-describedby="error-fase">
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
                                    <select class="form-control @if($errors->has('datosGenerales.id_trl')) is-invalid @endif" wire:model="datosGenerales.id_trl" aria-describedby="error-trl">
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
                                    <input type="date" class="form-control @if($errors->has('datosGenerales.fecha_inicio')) is-invalid @endif" wire:model="datosGenerales.fecha_inicio" aria-describedby="error-fecha-inicio">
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
                                    <input type="date" class="form-control @if($errors->has('datosGenerales.fecha_fin')) is-invalid @endif" wire:model="datosGenerales.fecha_fin" aria-describedby="error-fecha-fin">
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
                                    <input type="number" class="form-control @if($errors->has('datosGenerales.presupuesto')) is-invalid @endif" wire:model="datosGenerales.presupuesto" min="0" step="0.01" aria-describedby="error-presupuesto">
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
                                    <label for="resumen_ejecutivo">Resumen ejecutivo <span class="text-danger">*</span>
                                        <x-tooltip
                                            title="Resumen ejecutivo"
                                            content="Breve descripción del proyecto que capture su esencia, objetivos principales y resultados esperados. Debe ser conciso pero informativo."
                                            position="top"
                                        />
                                    </label>
                                    <div wire:ignore.self x-data="{ count: 0, maxLength: 600 }" x-init="$nextTick(() => { count = $refs.textarea.value.length });">
    <textarea id="resumen_ejecutivo" class="form-control" rows="3" maxlength="600"
        wire:model.defer="datosGenerales.resumen_ejecutivo"
        placeholder="Describe brevemente el objetivo y alcance del proyecto"
        x-ref="textarea"
        @input="count = $el.value.length"></textarea>
    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
        <span></span>
        <span :class="{'text-danger': count >= maxLength, 'text-warning': count > (maxLength - 100) && count < maxLength}" style="font-size: 13px;">
            <span x-text="count"></span> / <span x-text="maxLength"></span> caracteres
        </span>
    </div>
</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="problema">Problema <span class="text-danger">*</span>
                                        <x-tooltip
                                            title="Problema"
                                            content="Describe de manera clara y precisa el problema real y concreto que busca resolver el proyecto. Evita generalidades y asegúrate de que esté alineado con los desafíos del entorno o sector al que se dirige."
                                            position="top"
                                        />
                                    </label>
                                    <div wire:ignore.self x-data="{ count: 0, maxLength: 600 }" x-init="$nextTick(() => { count = $refs.textarea.value.length });">
    <textarea id="problema" class="form-control" rows="3" maxlength="600"
        wire:model.defer="datosGenerales.problema"
        placeholder="¿Qué necesidad o problema aborda el proyecto?"
        x-ref="textarea"
        @input="count = $el.value.length"></textarea>
    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
        <span></span>
        <span :class="{'text-danger': count >= maxLength, 'text-warning': count > (maxLength - 100) && count < maxLength}" style="font-size: 13px;">
            <span x-text="count"></span> / <span x-text="maxLength"></span> caracteres
        </span>
    </div>
</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bloque 4: Beneficiarios y Solución -->
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="beneficiario">Beneficiario <span class="text-danger">*</span>
                                        <x-tooltip
                                            title="Beneficiario"
                                            content="Indica quiénes serán las personas, grupos u organizaciones que se beneficiarán directamente con la implementación del proyecto. Sé específico y cuantificable si es posible."
                                            position="top"
                                        />
                                    </label>
                                    <div wire:ignore.self x-data="{ count: 0, maxLength: 600 }" x-init="$nextTick(() => { count = $refs.textarea.value.length });">
    <textarea class="form-control @if($errors->has('datosGenerales.beneficiario')) is-invalid @endif"
        wire:model.defer="datosGenerales.beneficiario"
        rows="2" maxlength="600" aria-describedby="error-beneficiario"
        placeholder="¿Quién se beneficia directamente?"
        x-ref="textarea"
        @input="count = $el.value.length"></textarea>
    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
        <span></span>
        <span :class="{'text-danger': count >= maxLength, 'text-warning': count > (maxLength - 100) && count < maxLength}" style="font-size: 13px;">
            <span x-text="count"></span> / <span x-text="maxLength"></span> caracteres
        </span>
    </div>
</div>
                                    @if($errors->has('datosGenerales.beneficiario'))
                                        <div class="invalid-feedback" id="error-beneficiario">{{ $errors->first('datosGenerales.beneficiario') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="solucion">Solución propuesta <span class="text-danger">*</span>
                                        <x-tooltip
                                            title="Solución propuesta"
                                            content="Describe cómo el proyecto abordará el problema identificado. Enfoca en la innovación, viabilidad y eficacia de la solución propuesta."
                                            position="top"
                                        />
                                    </label>
                                    <div wire:ignore.self x-data="{ count: 0, maxLength: 600 }" x-init="$nextTick(() => { count = $refs.textarea.value.length });">
    <textarea class="form-control @if($errors->has('datosGenerales.solucion')) is-invalid @endif"
        wire:model.defer="datosGenerales.solucion"
        rows="2" maxlength="600" aria-describedby="error-solucion"
        placeholder="Describe brevemente la solución planteada"
        x-ref="textarea"
        @input="count = $el.value.length"></textarea>
    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
        <span></span>
        <span :class="{'text-danger': count >= maxLength, 'text-warning': count > (maxLength - 100) && count < maxLength}" style="font-size: 13px;">
            <span x-text="count"></span> / <span x-text="maxLength"></span> caracteres
        </span>
    </div>
</div>
                                    @if($errors->has('datosGenerales.solucion'))
                                        <div class="invalid-feedback" id="error-solucion">{{ $errors->first('datosGenerales.solucion') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="descripcion">Descripción del proyecto <span class="text-danger">*</span>
                                        <x-tooltip
                                            title="Descripción del proyecto"
                                            content="Detalla en qué consiste el proyecto, sus componentes principales y cómo se llevará a cabo. Esta descripción debe ser más extensa que el resumen ejecutivo."
                                            position="top"
                                        />
                                    </label>
                                    <div wire:ignore.self x-data="{ count: 0, maxLength: 600 }" x-init="$nextTick(() => { count = $refs.textarea.value.length });">
    <textarea id="descripcion" class="form-control" rows="3" maxlength="600"
        wire:model.defer="datosGenerales.descripcion"
        placeholder="Agrega detalles relevantes del proyecto"
        x-ref="textarea"
        @input="count = $el.value.length"></textarea>
    <div class="form-help" style="display: flex; justify-content: space-between; align-items: center;">
        <span></span>
        <span :class="{'text-danger': count >= maxLength, 'text-warning': count > (maxLength - 100) && count < maxLength}" style="font-size: 13px;">
            <span x-text="count"></span> / <span x-text="maxLength"></span> caracteres
        </span>
    </div>
</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            @elseif($paso === 2)
                <!-- Paso 2: Integrantes del Proyecto -->
                <form wire:submit.prevent="agregarIntegrante" class="mb-4 border rounded bg-white shadow-sm">
                    <div class="card-header bg-light py-3 px-4 d-flex flex-wrap justify-content-between align-items-center">
                        <h4 class="m-0 me-3 mb-2 mb-md-0">Agregar Nuevo Integrante</h4>
                        <div class="d-flex align-items-center">
                            <div class="input-group" style="width: 250px;">
                                <input type="text" id="dni-input-top" class="form-control border-start-0"
                                    wire:model.debounce.500ms="nuevoIntegrante.dni" maxlength="8" placeholder="Ingrese 8 dígitos">
                                <button class="btn btn-primary px-3" type="button" wire:click="buscarDni" title="Buscar persona por DNI">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        @if($errors->has('nuevoIntegrante.dni'))
                            <div class="alert alert-danger py-2 mb-3">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ $errors->first('nuevoIntegrante.dni') }}
                            </div>
                        @endif

                        @if($dniEncontrado)
                        <div class="row gx-4 gy-3">
                            <div class="col-md-4">
                                <label for="nombre-input" class="form-label fw-bold">Nombre <span class="text-danger">*</span></label>
                                <input type="text" id="nombre-input" class="form-control @if($errors->has('nuevoIntegrante.nombre')) is-invalid @endif" wire:model="nuevoIntegrante.nombre" readonly placeholder="Nombre completo">
                                @if($errors->has('nuevoIntegrante.nombre'))
                                    <div class="invalid-feedback d-block">{{ $errors->first('nuevoIntegrante.nombre') }}</div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <label for="correo-input" class="form-label fw-bold">Correo <span class="text-danger">*</span></label>
                                <input type="email" id="correo-input" class="form-control @if($errors->has('nuevoIntegrante.correo')) is-invalid @endif" wire:model="nuevoIntegrante.correo" readonly placeholder="ejemplo@dominio.com">
                                @if($errors->has('nuevoIntegrante.correo'))
                                    <div class="invalid-feedback d-block">{{ $errors->first('nuevoIntegrante.correo') }}</div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <label for="rol-select" class="form-label fw-bold">Rol <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <select id="rol-select"
                                        class="form-select py-2 px-2 shadow-sm @if($errors->has('nuevoIntegrante.rol')) is-invalid @endif"
                                        wire:model.defer="nuevoIntegrante.rol"
                                        style="appearance: none; -webkit-appearance: none;">
                                        @foreach($rolesProyecto as $rol)
                                            <option value="{{ $rol }}" @if($rol == 'Estudiante') selected @endif>{{ $rol }}</option>
                                        @endforeach
                                    </select>
                                    <span class="position-absolute end-0 top-50 translate-middle-y pe-3 text-secondary" style="pointer-events:none;">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                    @if($errors->has('nuevoIntegrante.rol'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('nuevoIntegrante.rol') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button type="button" class="btn btn-success px-4" wire:click="agregarIntegrante" @if($dniYaAgregado) disabled @endif>
                                <i class="fas fa-user-plus me-2"></i> Agregar Integrante
                            </button>
                        </div>
                        @endif

                        @if($dniBuscado)
                            @if($dniYaAgregado)
                                <div class="alert alert-danger d-flex align-items-center py-2 mt-3 mb-0">
                                    <i class="fas fa-ban me-2"></i>
                                    <div><strong>Ya existe un integrante con el DNI {{ $dniBuscado }}.</strong></div>
                                </div>
                            @elseif($dniEncontrado)
                                <div class="alert alert-success d-flex align-items-center py-2 mt-3 mb-0">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <div><strong>Persona encontrada: {{ $nuevoIntegrante['nombre'] }}.</strong> Puede agregarla a la lista.</div>
                                </div>
                            @else
                                <div class="alert alert-warning d-flex align-items-center py-2 mt-3 mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div><strong>DNI no encontrado.</strong> Por favor, complete los datos manualmente para agregarlo.</div>
                                </div>
                            @endif
                        @endif
                    </div> <!-- cierre de card-body -->
                </form>

                <!-- Lista de integrantes agregados -->
                <div class="mt-4">
                    <h4 class="mb-3">Integrantes del Proyecto</h4>

                    @if(count($integrantes) > 0)
                        <div class="card shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Integrantes Registrados</span>
                                <span class="badge bg-primary">{{ count($integrantes) }}</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 100px;">DNI</th>
                                            <th>Nombre</th>
                                            <th>Correo</th>
                                            <th class="text-center" style="width: 120px;">Rol</th>
                                            <th class="text-center" style="width: 50px;">A</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($integrantes as $i)
                                            <tr>
                                                <td class="text-center fw-bold">{{ $i['dni'] }}</td>
                                                <td>{{ $i['nombre'] }}</td>
                                                <td>
                                                    <a href="mailto:{{ $i['correo'] }}" class="text-decoration-none">
                                                        <i class="fas fa-envelope text-muted me-1 small"></i>{{ $i['correo'] }}
                                                    </a>
                                                </td>
                                                <td class="text-center align-middle p-1">
                                                    @php
                                                        $rolCompleto = $i['rol'];
                                                        $rolAbreviado = $rolCompleto;
                                                        $claseBadge = 'bg-secondary';

                                                        switch ($rolCompleto) {
                                                            case 'Investigador Principal':
                                                                $rolAbreviado = 'Inv. P.';
                                                                $claseBadge = 'bg-primary';
                                                                break;
                                                            case 'Responsable Técnico':
                                                                $rolAbreviado = 'Resp. T.';
                                                                $claseBadge = 'bg-success';
                                                                break;
                                                            case 'Estudiante':
                                                                $rolAbreviado = 'Estud.';
                                                                break;
                                                            case 'Colaborador':
                                                                $rolAbreviado = 'Colab.';
                                                                break;
                                                        }
                                                    @endphp
                                                    <span class="badge {{ $claseBadge }} fw-normal" title="{{ $rolCompleto }}">{{ $rolAbreviado }}</span>
                                                </td>
                                                <td class="text-center align-middle p-1">
                                                    <button class="btn btn-danger btn-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; padding: 0;" wire:click="eliminarIntegrante({{ $loop->index }})" title="Eliminar integrante">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No hay integrantes registrados. Utilice el formulario superior para agregar integrantes al proyecto.
                        </div>
                    @endif
                </div>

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
                                         <div class="p-2" x-data="{ openOER: null, selectedOERs: @entangle('oersSeleccionados') }" @oer-seleccionado-auto.window="selectedOERs = $event.detail.oers">
                                             @forelse($oers as $oer)
                                                 <div class="border-bottom" wire:key="oer-{{ $oer->id_oer }}">
                                                     <!-- OER Row -->
                                                     <div class="d-flex justify-content-between align-items-center py-2" style="cursor: pointer; user-select: none;" @click="openOER = (openOER === {{ $oer->id_oer }} ? null : {{ $oer->id_oer }})">
                                                         <div class="form-check">
                                                             <input class="form-check-input" type="checkbox"
                                                                    id="oer-{{ $oer->id_oer }}"
                                                                    name="oersSeleccionados[]"
                                                                    wire:model.lazy="oersSeleccionados"
                                                                    value="{{ $oer->id_oer }}"
                                                                    :checked="selectedOERs.includes({{ $oer->id_oer }})"
                                                                    @click.stop
                                                             >
                                                             <label class="form-check-label fw-semibold" for="oer-{{ $oer->id_oer }}" @click.stop>
                                                                 {{ $oer->descripcion }}
                                                             </label>
                                                         </div>
                                                         <div class="ms-auto ps-2 text-nowrap">
                                                             <span x-show="openOER !== {{ $oer->id_oer }}" class="badge bg-secondary">{{ $oer->aers ? count($oer->aers) : 0 }} AERs</span>
                                                             <span x-show="openOER === {{ $oer->id_oer }}" class="text-primary"><i class="fas fa-chevron-up"></i></span>
                                                             <span x-show="openOER !== {{ $oer->id_oer }}" class="text-muted"><i class="fas fa-chevron-down"></i></span>
                                                         </div>
                                                     </div>

                                                     <!-- AERs container (collapsible) -->
                                                     <div class="ps-4 pb-1" x-show="openOER === {{ $oer->id_oer }}" x-collapse>
                                                         @forelse($oer->aers as $aer)
                                                             <div class="form-check py-1" wire:key="aer-{{ $aer->id_aer }}">
                                                                 <input class="form-check-input" type="checkbox"
                                                                        id="aer-{{ $aer->id_aer }}"
                                                                        value="{{ $aer->id_aer }}"
                                                                        wire:model.lazy="aersSeleccionados"
                                                                 >
                                                                 <label class="form-check-label" for="aer-{{ $aer->id_aer }}">
                                                                     {{ $aer->descripcion }}
                                                                 </label>
                                                             </div>
                                                         @empty
                                                             <div class="text-muted fst-italic small py-1">No hay AERs disponibles.</div>
                                                         @endforelse
                                                     </div>
                                                 </div>
                                             @empty
                                                 <div class="p-3 text-muted fst-italic">No hay OERs disponibles.</div>
                                             @endforelse
                                         </div>
                                    </div>
                                    @if($errors->has('oerSeleccionado') || $errors->has('aersSeleccionados'))
                                        <div class="card-footer p-2 bg-danger bg-opacity-10 ">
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
                                        <div class="card-footer p-2 bg-danger bg-opacity-10 ">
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
                                            <p class="mb-2 fw-bold">OERs seleccionados: <span class="badge bg-primary">{{ count($oersSeleccionados) }}</span></p>
                                            <div class="border rounded p-2" style="max-height: 250px; overflow-y: auto;">
                                                @if(count($oersSeleccionados) > 0)
                                                    <div class="d-flex flex-wrap">
                                                        @foreach($oers as $oer)
                                                            @if(in_array($oer->id_oer, $oersSeleccionados))
                                                                <div class="badge bg-primary me-1 mb-1 p-2">
                                                                    <i class="fas fa-sitemap"></i>
                                                                    <span class="fw-bold">{{ $oer->codigo ?? $oer->id_oer }}</span>
                                                                    <div class="small">{{ $oer->nombre ?? 'Sin nombre' }}</div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="text-muted fst-italic">Ninguno seleccionado</div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <p class="mb-2 fw-bold">AERs seleccionadas: <span class="badge bg-primary">{{ count($aersSeleccionados) }}</span></p>
                                            <div class="border rounded p-2" style="max-height: 500px; overflow-y: auto;">
                                                @if(count($aersSeleccionados) > 0)
                                                    @php
                                                        $aersInfo = collect($oers)->flatMap(function ($oer) {
                                                            return collect($oer->aers)->map(function ($aer) use ($oer) {
                                                                return (object)['id' => $aer->id_aer, 'codigo' => $aer->codigo, 'nombre' => $aer->nombre, 'oer_codigo' => $oer->codigo];
                                                            });
                                                        });

                                                        $aersSeleccionadosInfo = collect($aersSeleccionados)->map(function ($id) use ($aersInfo) {
                                                            return $aersInfo->firstWhere('id', $id);
                                                        })->filter()->groupBy('oer_codigo');
                                                    @endphp

                                                    @foreach($aersSeleccionadosInfo as $oer_codigo => $aers)
                                                        <div class="mb-2">
                                                            <div class="fw-bold text-primary mb-1">{{ $oer_codigo }}</div>
                                                            <div class="ps-2">
                                                                @foreach($aers as $aer)
                                                                    <div class="badge bg-secondary mb-1 d-inline-block me-1">
                                                                        <i class="fas fa-crosshairs"></i> {{ $aer->codigo }} - {{ $aer->nombre }}
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        @if(!$loop->last)
                                                            <hr class="my-1">
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <div class="text-muted fst-italic">Ninguna seleccionada</div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <p class="mb-2 fw-bold">ODS seleccionados: <span class="badge bg-success">{{ count($odsSeleccionados) }}</span></p>
                                             <div class="border rounded p-2">
                                                 @if(count($odsSeleccionados) > 0)
                                                     <div class="d-flex flex-wrap gap-1">
                                                         @foreach($ods as $odsItem)
                                                             @if(in_array($odsItem->id_ods, $odsSeleccionados))
                                                                 <span class="badge p-2" style="background-color: #22c55e ; color: white !important; margin: 4px !important; white-space: normal; text-align: left;">
                                                                     <i class="{{ $odsItem->icono }}"></i> {{ $odsItem->nombre }}
                                                                 </span>
                                                             @endif
                                                         @endforeach
                                                     </div>
                                                 @else
                                                     <div class="text-muted fst-italic small">No hay ODS seleccionados.</div>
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
                                    <thead class="thead-light">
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
                                                    @if(isset($vinc['oers']))
                                                        <div style="max-height: 200px; overflow-y: auto;">
                                                            @foreach($vinc['oers'] as $oer)
                                                                <div class="badge bg-primary bg-opacity-75 p-2 mb-1 d-inline-block w-100 text-start">
                                                                    <i class="fas fa-sitemap me-1"></i> <strong>{{ $oer->codigo }}</strong>
                                                                </div>
                                                                <div class="small mb-2">{{ $oer->nombre }}</div>
                                                            @endforeach
                                                        </div>
                                                    @elseif(isset($vinc['oer']))
                                                        <!-- Para compatibilidad con datos existentes -->
                                                        <div class="badge bg-primary bg-opacity-75 p-2 mb-1 d-inline-block w-100 text-start">
                                                            <i class="fas fa-sitemap me-1"></i> <strong>{{ $vinc['oer']->codigo ?? '' }}</strong>
                                                        </div>
                                                        <div class="small">{{ $vinc['oer']->nombre ?? '' }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($vinc['aers']))
                                                        @foreach($vinc['aers'] as $aer)
                                                            <span class="badge bg-secondary mb-1 d-inline-block me-1 p-2">
                                                                <i class="fas fa-crosshairs"></i> {{ $aer->codigo ?? '' }}
                                                            </span>
                                                            <div class="small mb-1">{{ $aer->nombre ?? '' }}</div>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted small">Sin AERs asignados</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($vinc['ods']))
                                                        @foreach($vinc['ods'] as $ods)
                                                            <span class="badge bg-success rounded-pill mb-1 d-inline-block">
                                                                <i class="fas fa-globe"></i> {{ $ods->nombre ?? '' }}
                                                            </span>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted small">Sin ODS asignados</span>
                                                    @endif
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
                        <div class="col-md-3">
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
                        <div class="col-md-9">
                            <label>Nombre de la Institución <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.nombre_institucion')) is-invalid @endif" wire:model.defer="nuevaInstitucion.nombre_institucion">
                            @if($errors->has('nuevaInstitucion.nombre_institucion'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.nombre_institucion') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3">
                            <label>DNI Representante</label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.dni_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.dni_representante" maxlength="8" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            @if($errors->has('nuevaInstitucion.dni_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.dni_representante') }}</div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label>Nombre Representante <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.nombre_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.nombre_representante">
                            @if($errors->has('nuevaInstitucion.nombre_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.nombre_representante') }}</div>
                            @endif
                        </div>
                        <div class="col-md-5">
                            <label>Correo Representante <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @if($errors->has('nuevaInstitucion.correo_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.correo_representante">
                            @if($errors->has('nuevaInstitucion.correo_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.correo_representante') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="row mt-3 align-items-end">
                        <div class="col-md-9">
                            <label>Cargo Representante <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.cargo_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.cargo_representante">
                            @if($errors->has('nuevaInstitucion.cargo_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.cargo_representante') }}</div>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100">Agregar Institución</button>
                        </div>
                    </div>
                </form>

                @if(count($institucionesColaboradoras) > 0)
                    <div class="table-responsive mt-4">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Tipo</th>
                                    <th>Institución</th>
                                    <th>Representante</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($institucionesColaboradoras as $index => $institucion)
                                <tr>
                                    <td>{{ $institucion['tipo'] ?? '' }}</td>
                                    <td>{{ $institucion['nombre_institucion'] ?? '' }}</td>
                                    <td>{{ $institucion['nombre_representante'] ?? '' }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm" wire:click="eliminarInstitucion({{ $index }})" title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            @elseif($paso === 5)
                <!-- Paso 5: Resumen y Finalización -->
                <h4>Resumen y Finalización</h4>
                <!-- Contenido del paso 5 -->
            @endif
        </div>
    </div>

    <div class="card-footer d-flex justify-content-between sticky-bottom" style="position:sticky; bottom:0; z-index:20; background:#fff; border-top:1px solid #eee;">
        <button class="btn btn-secondary" wire:click="pasoAnterior" @if($paso === 1) disabled @endif>
            <i class="fas fa-arrow-left"></i> Anterior
        </button>
        <span class="align-self-center">Paso {{ $paso }} de 5</span>

        @if($paso === 5)
            <button type="button" class="btn btn-success" wire:click="guardarWizardCompleto" wire:loading.attr="disabled" wire:key="guardar-btn">
                <i class="fas fa-save"></i> Finalizar y Guardar
                <span wire:loading wire:target="guardarWizardCompleto" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            </button>
        @else
            <button class="btn btn-primary" wire:click="siguientePaso">
                Siguiente <i class="fas fa-arrow-right"></i>
            </button>
        @endif
    </div>
</div>

@push('scripts')
    {{-- Scripts específicos para el wizard de proyecto --}}
    <script src="{{ asset('js/wizard-oer-aer.js') }}"></script>

    <script>
        // Script de depuración simplificado al máximo
        document.addEventListener('livewire:initialized', () => {
            console.log('Livewire inicializado correctamente');

            // Mostrar un mensaje cuando se cargue la página
            console.log('Script de wizard-proyecto cargado');

            // Escuchar cualquier mensaje de Livewire
            Livewire.hook('message.processed', (message, component) => {
                console.log('Mensaje de Livewire procesado:', message);
            });

            // Escuchar errores de Livewire
            Livewire.hook('message.failed', (message, component) => {
                console.error('Error en Livewire:', message);
                alert('Error en Livewire: ' + (message.response.message || 'Error desconocido'));
            });

            // Escuchar el evento de cierre de modal
            Livewire.on('cerrar-modal-wizard', () => {
                console.log('Cerrando modal desde Livewire');
                // Cerrar el modal usando jQuery (si está disponible)
                if (window.jQuery) {
                    $('#modalWizard').modal('hide');
                }
            });
        });
    </script>
@endpush

