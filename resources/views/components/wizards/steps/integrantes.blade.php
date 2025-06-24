<div class="step-content">
    <h5 class="mb-3"><i class="fas fa-users text-primary mr-2"></i>Integrantes del Proyecto</h5>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle mr-2"></i> Agregue los integrantes del proyecto. Debe incluir al menos un integrante.
    </div>

    <!-- Tabla de integrantes -->
    <div class="table-responsive mb-4">
        <table class="table table-sm table-hover table-bordered" id="tablaIntegrantes">
            <thead class="thead-light">
                <tr>
                    <th class="text-center" width="120">DNI</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th class="text-center" width="140">Rol</th>
                    <th class="text-center" width="90">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Se llenará dinámicamente -->
                <tr id="noIntegrantes">
                    <td colspan="5" class="text-center text-muted">No hay integrantes registrados</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Formulario para agregar integrantes -->
    <div class="card">
        <div class="card-header bg-light">
            <h6 class="card-title mb-0"><i class="fas fa-user-plus mr-2"></i>Agregar Integrante</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="dni_integrante">DNI</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="dni_integrante" maxlength="8" placeholder="Ingrese DNI">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="btnBuscarDni">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div id="resultadoBusquedaPersona"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nombres_integrante">Nombres</label>
                        <input type="text" class="form-control" id="nombres_integrante" placeholder="Nombres">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="apellidos_integrante">Apellidos</label>
                        <input type="text" class="form-control" id="apellidos_integrante" placeholder="Apellidos">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="telefono_integrante">Teléfono</label>
                        <input type="text" class="form-control" id="telefono_integrante" placeholder="Teléfono">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="email_integrante">Email</label>
                        <input type="email" class="form-control" id="email_integrante" placeholder="Email">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="rol_integrante">Rol</label>
                        <select class="form-control" id="rol_integrante">
                            <option value="miembro">Miembro</option>
                            <option value="lider">Líder del Proyecto</option>
                            <option value="asesor">Asesor</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-12 text-right">
                    <input type="hidden" id="persona_id_integrante" value="">
                    <button type="button" class="btn btn-primary" id="btnAgregarIntegrante">
                        <i class="fas fa-plus mr-1"></i> Agregar Integrante
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-3 text-right">
        <button type="button" class="btn btn-outline-primary" id="btnRegistroRapido" data-toggle="modal" data-target="#modalRegistroRapido">
            <i class="fas fa-user-plus mr-1"></i> Registro Rápido de Persona
        </button>
    </div>
</div>
