<form wire:submit.prevent="guardarPaso1">
    <!-- Sección: Identificación Básica -->
    <div class="section-card mb-4">
        <h5 class="section-title">
            <i class="fas fa-tag text-primary me-2"></i>
            Identificación del Proyecto
        </h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Título del Proyecto <span class="text-danger">*</span>
                </label>
                <input type="text"
                       class="form-control @error('datosGenerales.titulo') is-invalid @enderror"
                       wire:model.defer="datosGenerales.titulo"
                       placeholder="Ej: Plataforma de Innovación Tecnológica">
                @error('datosGenerales.titulo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Tipo de Proyecto <span class="text-danger">*</span>
                </label>
                <select class="form-select @error('datosGenerales.id_tipo_proyecto') is-invalid @enderror"
                        wire:model.defer="datosGenerales.id_tipo_proyecto">
                    <option value="">Seleccione un tipo de proyecto</option>
                    @foreach($tiposProyecto as $tipo)
                        <option value="{{ $tipo->id_tipo_proyecto }}">{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
                @error('datosGenerales.id_tipo_proyecto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Sección: Configuración y Fechas -->
    <div class="section-card mb-4">
        <h5 class="section-title">
            <i class="fas fa-cog text-primary me-2"></i>
            Configuración y Cronograma
        </h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Fase/Unidad <span class="text-danger">*</span>
                </label>
                <select class="form-select @error('datosGenerales.id_fase') is-invalid @enderror"
                        wire:model.defer="datosGenerales.id_fase">
                    <option value="">Seleccione una fase</option>
                    @foreach($fases as $fase)
                        <option value="{{ $fase->id }}">{{ $fase->nombre }}</option>
                    @endforeach
                </select>
                @error('datosGenerales.id_fase')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    TRL (Technology Readiness Level)
                    <i class="fas fa-question-circle text-info ms-1"
                       data-bs-toggle="tooltip"
                       title="Nivel de madurez tecnológica del proyecto (1-9)"></i>
                </label>
                <select class="form-select @error('datosGenerales.id_trl') is-invalid @enderror"
                        wire:model.defer="datosGenerales.id_trl">
                    <option value="">Seleccione un TRL</option>
                    @foreach($trlNiveles as $num => $desc)
                        <option value="{{ $num }}">TRL {{ $num }} - {{ $desc }}</option>
                    @endforeach
                </select>
                @error('datosGenerales.id_trl')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Fecha de Inicio <span class="text-danger">*</span>
                </label>
                <input type="date"
                       class="form-control @error('datosGenerales.fecha_inicio') is-invalid @enderror"
                       wire:model.defer="datosGenerales.fecha_inicio">
                @error('datosGenerales.fecha_inicio')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Fecha de Finalización
                </label>
                <input type="date"
                       class="form-control @error('datosGenerales.fecha_fin') is-invalid @enderror"
                       wire:model.defer="datosGenerales.fecha_fin">
                @error('datosGenerales.fecha_fin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Presupuesto Estimado (S/.)
                </label>
                <input type="number"
                       class="form-control @error('datosGenerales.presupuesto') is-invalid @enderror"
                       wire:model.defer="datosGenerales.presupuesto"
                       min="0"
                       step="0.01"
                       placeholder="0.00">
                @error('datosGenerales.presupuesto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Sección: Descripción del Proyecto -->
    <div class="section-card mb-4">
        <h5 class="section-title">
            <i class="fas fa-file-alt text-primary me-2"></i>
            Descripción del Proyecto
        </h5>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">
                    Resumen Ejecutivo <span class="text-danger">*</span>
                </label>
                <textarea class="form-control @error('datosGenerales.resumen_ejecutivo') is-invalid @enderror"
                          wire:model.defer="datosGenerales.resumen_ejecutivo"
                          rows="3"
                          placeholder="Describe brevemente el objetivo y alcance del proyecto"></textarea>
                @error('datosGenerales.resumen_ejecutivo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">
                    Objetivo general
                </label>
                <textarea class="form-control @error('datosGenerales.objetivo') is-invalid @enderror"
                          wire:model.defer="datosGenerales.objetivo"
                          rows="3"
                          placeholder="¿Cuál es el objetivo principal del proyecto?"></textarea>
                @error('datosGenerales.objetivo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">
                    Problema que Aborda <span class="text-danger">*</span>
                </label>
                <textarea class="form-control @error('datosGenerales.problema') is-invalid @enderror"
                          wire:model.defer="datosGenerales.problema"
                          rows="3"
                          placeholder="¿Qué necesidad o problema específico aborda el proyecto?"></textarea>
                @error('datosGenerales.problema')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Beneficiario Directo <span class="text-danger">*</span>
                </label>
                <textarea class="form-control @error('datosGenerales.beneficiario') is-invalid @enderror"
                          wire:model.defer="datosGenerales.beneficiario"
                          rows="2"
                          placeholder="¿Quién se beneficia directamente del proyecto?"></textarea>
                @error('datosGenerales.beneficiario')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Solución Propuesta <span class="text-danger">*</span>
                </label>
                <textarea class="form-control @error('datosGenerales.solucion') is-invalid @enderror"
                          wire:model.defer="datosGenerales.solucion"
                          rows="2"
                          placeholder="Describe la solución que plantea el proyecto"></textarea>
                @error('datosGenerales.solucion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-12">
                <label class="form-label fw-semibold">
                    Descripción Detallada <span class="text-danger">*</span>
                </label>
                <textarea class="form-control @error('datosGenerales.descripcion') is-invalid @enderror"
                          wire:model.defer="datosGenerales.descripcion"
                          rows="4"
                          placeholder="Proporciona detalles adicionales sobre la implementación y características del proyecto"></textarea>
                @error('datosGenerales.descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Botón de envío -->
    <div class="d-flex justify-content-end pt-3">
        <button type="submit"
                class="btn btn-primary px-4 py-2 fw-bold"
                wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="guardarPaso1">
                Guardar y Continuar <i class="fas fa-arrow-right ms-2"></i>
            </span>
            <span wire:loading wire:target="guardarPaso1">
                <span class="spinner-border spinner-border-sm me-2"></span>
                Guardando...
            </span>
        </button>
    </div>
</form>
