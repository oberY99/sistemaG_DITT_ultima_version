<div class="step-content">
    <h5 class="mb-4"><i class="fas fa-check-circle text-primary mr-2"></i>Revisión Final</h5>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle mr-2"></i> Por favor, revise la información del proyecto antes de guardar.
    </div>
    
    <div class="revision-container p-2">
        <div class="card mb-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Información Básica</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="wizardGoToStep(1)">
                    <i class="fas fa-edit"></i> Editar
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Título:</strong> <span id="review-titulo"></span></p>
                        <p class="mb-1"><strong>Escuela:</strong> <span id="review-escuela"></span></p>
                        <p class="mb-1"><strong>Tipo de Proyecto:</strong> <span id="review-tipo-proyecto"></span></p>
                        <p class="mb-1"><strong>TRL:</strong> <span id="review-trl"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Nombre Comercial:</strong> <span id="review-nombre-comercial"></span></p>
                        <p><strong>Descripción:</strong> <span id="review-descripcion"></span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Fechas y Detalles Técnicos</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="wizardGoToStep(2)">
                    <i class="fas fa-edit"></i> Editar
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Fecha de Inicio:</strong> <span id="review-fecha-inicio"></span></p>
                        <p class="mb-1"><strong>Fecha de Fin:</strong> <span id="review-fecha-fin"></span></p>
                        <p class="mb-1"><strong>Presupuesto:</strong> <span id="review-presupuesto"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Objetivos:</strong> <span id="review-objetivos"></span></p>
                        <p class="mb-1"><strong>Alcance:</strong> <span id="review-alcance"></span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-users mr-2"></i>Integrantes</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="wizardGoToStep(3)">
                    <i class="fas fa-edit"></i> Editar
                </button>
            </div>
            <div class="card-body">
                <div id="review-integrantes">
                    <p class="text-muted">No hay integrantes registrados.</p>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-link mr-2"></i>Vinculación</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="wizardGoToStep(4)">
                    <i class="fas fa-edit"></i> Editar
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>ODS vinculados:</strong></p>
                        <div id="review-ods">
                            <p class="text-muted">No hay ODS seleccionados.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Instituciones vinculadas:</strong></p>
                        <div id="review-instituciones">
                            <p class="text-muted">No hay instituciones vinculadas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-group mt-4">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="confirmar-revision" required>
                <label class="custom-control-label" for="confirmar-revision">
                    Confirmo que toda la información es correcta y estoy listo para guardar el proyecto
                </label>
            </div>
        </div>
    </div>
</div>
