<div class="modal fade" id="modalProyectoWizard" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <!-- Encabezado -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-project-diagram mr-2"></i>
                    <span id="wizardTitle">Registro de Proyecto</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Barra de progreso -->
            <div class="progress rounded-0" style="height: 4px;">
                <div id="wizardProgress" class="progress-bar bg-success" role="progressbar" style="width: 20%"></div>
            </div>

            <!-- Contenido del Wizard -->
            <div class="modal-body p-0">
                <form id="wizardForm" novalidate>
                    @csrf
                    <input type="hidden" name="proyecto_id" id="proyecto_id">

                    <!-- Paso 1: Información Básica -->
                    <div class="wizard-step" id="step1">
                        @include('components.wizards.steps.informacion-basica')
                    </div>

                    <!-- Paso 2: Detalles del Proyecto -->
                    <div class="wizard-step d-none" id="step2">
                        @include('components.wizards.steps.detalles-proyecto')
                    </div>

                    <!-- Paso 3: Integrantes -->
                    <div class="wizard-step d-none" id="step3">
                        @include('components.wizards.steps.integrantes')
                    </div>

                    <!-- Paso 4: Vinculación -->
                    <div class="wizard-step d-none" id="step4">
                        @include('components.wizards.steps.vinculacion')
                    </div>

                    <!-- Paso 5: Revisión -->
                    <div class="wizard-step d-none" id="step5">
                        @include('components.wizards.steps.revision')
                    </div>
                </form>
            </div>

            <!-- Pie del modal con navegación -->
            <div class="modal-footer bg-light border-top">
                <div class="w-100 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnPrevStep" disabled>
                        <i class="fas fa-arrow-left mr-2"></i>Anterior
                    </button>
                    
                    <div class="step-indicator">
                        Paso <span id="currentStep">1</span> de <span id="totalSteps">5</span>
                    </div>
                    
                    <div>
                        <button type="button" class="btn btn-outline-secondary mr-2" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancelar
                        </button>
                        <button type="button" class="btn btn-primary" id="btnNextStep">
                            Siguiente<i class="fas fa-arrow-right ml-2"></i>
                        </button>
                        <button type="button" class="btn btn-success d-none" id="btnSubmit">
                            <i class="fas fa-save mr-2"></i>Guardar Proyecto
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Estilos para el wizard */
.wizard-step {
    padding: 1.5rem;
    min-height: 300px;
}

.step-indicator {
    display: flex;
    align-items: center;
    font-weight: 500;
    color: #6c757d;
}

/* Animaciones suaves */
.wizard-step {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0.5; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Estilos para los campos del formulario */
.form-group.required label:after {
    content: " *";
    color: #dc3545;
}

/* Responsive */
@media (max-width: 768px) {
    .modal-dialog {
        margin: 0.5rem;
        max-width: none;
    }
    
    .wizard-step {
        padding: 1rem;
    }
    
    .step-indicator {
        display: none;
    }
}
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/proyecto-wizard.js') }}"></script>
@endpush
