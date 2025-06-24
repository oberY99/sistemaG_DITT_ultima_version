<div class="step-content">
    <h5 class="mb-4"><i class="fas fa-link text-primary mr-2"></i>Vinculación</h5>
    
    <!-- Sección de ODS -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h6 class="card-title mb-0"><i class="fas fa-globe-americas mr-2"></i>Objetivos de Desarrollo Sostenible (ODS)</h6>
        </div>
        <div class="card-body">
            <p class="text-muted small">Seleccione los ODS relacionados con el proyecto:</p>
            
            <div class="row">
                @foreach($ods ?? [] as $objetivo)
                <div class="col-md-6">
                    <div class="custom-control custom-checkbox mb-2">
                        <input type="checkbox" class="custom-control-input" id="ods_{{ $objetivo->id_ods ?? $loop->index }}" 
                               name="ods[]" value="{{ $objetivo->id_ods ?? $loop->index }}">
                        <label class="custom-control-label" for="ods_{{ $objetivo->id_ods ?? $loop->index }}">
                            {{ $objetivo->nombre ?? 'ODS '.($loop->index + 1) }}
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
            
            @if(empty($ods))
            <div class="alert alert-warning mt-3">
                <i class="fas fa-exclamation-triangle mr-2"></i>No se encontraron objetivos ODS en el sistema.
            </div>
            @endif
        </div>
    </div>
    
    <!-- Sección de Instituciones -->
    <div class="card">
        <div class="card-header bg-light">
            <h6 class="card-title mb-0"><i class="fas fa-building mr-2"></i>Instituciones Vinculadas</h6>
        </div>
        <div class="card-body">
            <!-- Lista de instituciones vinculadas -->
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered" id="tablaInstituciones">
                    <thead class="thead-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Relación</th>
                            <th class="text-center" width="80">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="noInstituciones">
                            <td colspan="4" class="text-center text-muted">No hay instituciones vinculadas</td>
                        </tr>
                        <!-- Se llenará dinámicamente -->
                    </tbody>
                </table>
            </div>
            
            <!-- Formulario para agregar instituciones -->
            <div class="border p-3 rounded">
                <h6 class="mb-3">Agregar Institución:</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="id_institucion">Institución</label>
                            <select class="form-control" id="id_institucion">
                                <option value="">Seleccione...</option>
                                @foreach($instituciones ?? [] as $institucion)
                                <option value="{{ $institucion->id_institucion ?? '' }}">{{ $institucion->nombre ?? 'Institución '.($loop->index + 1) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="tipo_vinculo">Tipo de Vínculo</label>
                            <select class="form-control" id="tipo_vinculo">
                                <option value="colaboracion">Colaboración</option>
                                <option value="financiamiento">Financiamiento</option>
                                <option value="beneficiario">Beneficiario</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-primary btn-block" id="btnAgregarInstitucion">
                                <i class="fas fa-plus mr-1"></i> Agregar
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="text-right mt-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnNuevaInstitucion">
                        <i class="fas fa-building mr-1"></i> Registrar Nueva Institución
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
