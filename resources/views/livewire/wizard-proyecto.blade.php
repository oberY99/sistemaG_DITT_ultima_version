
<div>

    <!-- BOTÓN DE PRUEBA TEMPORAL -->
    <button wire:click="mostrarWizard" class="btn btn-warning mb-2">
        Forzar abrir wizard (test Livewire)
    </button>
    @if($mostrarModal)
<div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
  <div class="modal-dialog modal-xl modal-dialog-centered" style="min-width:1100px;">
        <div class="modal-content p-4" style="padding:2rem;">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Proyecto</h5>
                <button type="button" class="btn-close" wire:click="cerrarWizard" aria-label="Close"></button>
            </div>
      <div class="modal-body">
        <h2>Registro y Vinculación de Proyecto (Wizard)</h2>
    <div class="card mt-4">
        <div class="card-header">
            Paso {{ $paso }} de 5
        </div>
        <div class="card-body">
            @if($paso === 1)
                <h4>Datos Generales del Proyecto</h4>
                <form wire:submit.prevent="guardarPaso1">
                    <div class="form-group">
                        <label>Título del Proyecto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @if($errors->has('datosGenerales.titulo')) is-invalid @endif" wire:model.defer="datosGenerales.titulo">
                        @if($errors->has('datosGenerales.titulo'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.titulo') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Línea de Investigación <span class="text-danger">*</span></label>
                        <select class="form-control @if($errors->has('datosGenerales.id_linea_investigacion')) is-invalid @endif" wire:model.defer="datosGenerales.id_linea_investigacion">
                            <option value="">Seleccione una línea...</option>
                            @foreach($lineasInvestigacion as $linea)
                                <option value="{{ $linea->id_linea_investigacion }}">{{ $linea->nombre }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('datosGenerales.id_linea_investigacion'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.id_linea_investigacion') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Nombre Comercial</label>
                        <input type="text" class="form-control @if($errors->has('datosGenerales.nombre_comercial')) is-invalid @endif" wire:model.defer="datosGenerales.nombre_comercial">
                        @if($errors->has('datosGenerales.nombre_comercial'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.nombre_comercial') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Escuela/Carrera Profesional <span class="text-danger">*</span></label>
                        <select class="form-control @if($errors->has('datosGenerales.id_escuela')) is-invalid @endif" wire:model.defer="datosGenerales.id_escuela">
                            <option value="">Seleccione una escuela</option>
                            @foreach($escuelas as $escuela)
                                <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('datosGenerales.id_escuela'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.id_escuela') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Tipo de Proyecto <span class="text-danger">*</span></label>
                        <select class="form-control @if($errors->has('datosGenerales.id_tipo_proyecto')) is-invalid @endif" wire:model.defer="datosGenerales.id_tipo_proyecto">
                            <option value="">Seleccione un tipo</option>
                            @foreach($tiposProyecto as $tipo)
                                <option value="{{ $tipo->id_tipo_proyecto }}">{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('datosGenerales.id_tipo_proyecto'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.id_tipo_proyecto') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Fase/Unidad <span class="text-danger">*</span></label>
                        <select class="form-control @if($errors->has('datosGenerales.id_fase')) is-invalid @endif" wire:model.defer="datosGenerales.id_fase">
                            <option value="">Seleccione una fase</option>
                            @foreach($fases as $fase)
                                <option value="{{ $fase->id }}">{{ $fase->nombre }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('datosGenerales.id_fase'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.id_fase') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>TRL (Technology Readiness Level)</label>
                        <select class="form-control @if($errors->has('datosGenerales.id_trl')) is-invalid @endif" wire:model.defer="datosGenerales.id_trl">
                            <option value="">Seleccione un TRL</option>
                            @foreach($trlNiveles as $num => $desc)
                                <option value="{{ $num }}">{{ $num }} - {{ $desc }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('datosGenerales.id_trl'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.id_trl') }}</div>
                        @endif
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Fecha de Inicio <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @if($errors->has('datosGenerales.fecha_inicio')) is-invalid @endif" wire:model.defer="datosGenerales.fecha_inicio">
                            @if($errors->has('datosGenerales.fecha_inicio'))
                                <div class="invalid-feedback">{{ $errors->first('datosGenerales.fecha_inicio') }}</div>
                            @endif
                        </div>
                        <div class="form-group col-md-6">
                            <label>Fecha de Finalización</label>
                            <input type="date" class="form-control @if($errors->has('datosGenerales.fecha_fin')) is-invalid @endif" wire:model.defer="datosGenerales.fecha_fin">
                            @if($errors->has('datosGenerales.fecha_fin'))
                                <div class="invalid-feedback">{{ $errors->first('datosGenerales.fecha_fin') }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Presupuesto Estimado (S/.)</label>
                        <input type="number" class="form-control @if($errors->has('datosGenerales.presupuesto')) is-invalid @endif" wire:model.defer="datosGenerales.presupuesto" min="0" step="0.01">
                        @if($errors->has('datosGenerales.presupuesto'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.presupuesto') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Resumen Ejecutivo <span class="text-danger">*</span></label>
                        <textarea class="form-control @if($errors->has('datosGenerales.resumen_ejecutivo')) is-invalid @endif" wire:model.defer="datosGenerales.resumen_ejecutivo" rows="4"></textarea>
                        @if($errors->has('datosGenerales.resumen_ejecutivo'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.resumen_ejecutivo') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Problema <span class="text-danger">*</span></label>
                        <textarea class="form-control @if($errors->has('datosGenerales.problema')) is-invalid @endif" wire:model.defer="datosGenerales.problema" rows="4"></textarea>
                        @if($errors->has('datosGenerales.problema'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.problema') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Beneficiario Directo <span class="text-danger">*</span></label>
                        <textarea class="form-control @if($errors->has('datosGenerales.beneficiario')) is-invalid @endif" wire:model.defer="datosGenerales.beneficiario" rows="3"></textarea>
                        @if($errors->has('datosGenerales.beneficiario'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.beneficiario') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Solución Propuesta <span class="text-danger">*</span></label>
                        <textarea class="form-control @if($errors->has('datosGenerales.solucion')) is-invalid @endif" wire:model.defer="datosGenerales.solucion" rows="4"></textarea>
                        @if($errors->has('datosGenerales.solucion'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.solucion') }}</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Descripción Detallada <span class="text-danger">*</span></label>
                        <textarea class="form-control @if($errors->has('datosGenerales.descripcion')) is-invalid @endif" wire:model.defer="datosGenerales.descripcion" rows="5"></textarea>
                        @if($errors->has('datosGenerales.descripcion'))
                            <div class="invalid-feedback">{{ $errors->first('datosGenerales.descripcion') }}</div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Guardar y Siguiente</button>
                    </div>
                </form>

            @elseif($paso === 2)
                <h4>Integrantes del Proyecto</h4>
                <form wire:submit.prevent="agregarIntegrante" class="mb-4 px-3 py-2">
                    <div class="form-row">
                        <div class="form-group col-md-3">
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
                        <div class="form-group col-md-3">
                            <label>Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevoIntegrante.nombre')) is-invalid @endif" wire:model.defer="nuevoIntegrante.nombre" @if($nuevoIntegrante['id_persona']) readonly @endif>
                            @if($errors->has('nuevoIntegrante.nombre'))
                                <div class="invalid-feedback">{{ $errors->first('nuevoIntegrante.nombre') }}</div>
                            @endif
                        </div>
                        <div class="form-group col-md-3">
                            <label>Correo <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @if($errors->has('nuevoIntegrante.correo')) is-invalid @endif" wire:model.defer="nuevoIntegrante.correo" @if($nuevoIntegrante['id_persona']) readonly @endif>
                            @if($errors->has('nuevoIntegrante.correo'))
                                <div class="invalid-feedback">{{ $errors->first('nuevoIntegrante.correo') }}</div>
                            @endif
                        </div>
                        @if($nuevoIntegrante['dni'] && !$nuevoIntegrante['id_persona'])
                            <div class="alert alert-warning py-1 mb-1">DNI no encontrado en la base de datos. Completa los datos manualmente.</div>
                        @endif
                        <div class="form-group col-md-3">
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
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">Agregar Integrante</button>
                    </div>
                </form>

                <!-- Lista de integrantes agregados -->
                @if(count($integrantes) > 0)
                <div class="mt-3">
                    <h5>Integrantes agregados</h5>
                    <table class="table table-bordered table-sm w-100" style="min-width:950px;">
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

                <!-- Resto del paso 2 sin cambios -->

            @elseif($paso === 3)
                <h4>Vinculación (OER, AER, ODS)</h4>
                <form wire:submit.prevent="agregarVinculacionOerAer" class="mb-4">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>OER <span class="text-danger">*</span></label>
                            <select class="form-control" wire:model="oerSeleccionado">
                                <option value="">Seleccione un OER</option>
                                @foreach($oers as $oer)
                                    <option value="{{ $oer->id_oer }}">{{ $oer->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>AER(s) <span class="text-danger">*</span></label>
                            <select class="form-control" wire:model="aersSeleccionados" multiple>
                                @if($oerSeleccionado)
                                    @foreach($aers->where('id_oer', $oerSeleccionado) as $aer)
                                        <option value="{{ $aer->id_aer }}">{{ $aer->nombre }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <small class="form-text text-muted">Mantenga presionado Ctrl (Cmd en Mac) para seleccionar múltiples opciones</small>
                        </div>
                        <div class="form-group col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-success" @if(!$oerSeleccionado || count($aersSeleccionados) == 0) disabled @endif>Agregar Vinculación</button>
                        </div>
                    </div>
                    @if($errors->has('vinculacionesOerAer'))
                        <div class="alert alert-danger">{{ $errors->first('vinculacionesOerAer') }}</div>
                    @endif
                </form>

                <!-- Resto del paso 3 -->

                <div class="form-group">
                    <label>ODS vinculados <span class="text-danger">*</span></label>
                    <select class="form-control @if($errors->has('odsSeleccionados')) is-invalid @endif" wire:model="odsSeleccionados" multiple>
                        @foreach($ods as $odsItem)
                            <option value="{{ $odsItem->id_ods }}">{{ $odsItem->nombre }}</option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Mantenga presionado Ctrl (Cmd en Mac) para seleccionar múltiples opciones</small>
                    @if($errors->has('odsSeleccionados'))
                        <div class="invalid-feedback d-block">{{ $errors->first('odsSeleccionados') }}</div>
                    @endif
                </div>

            @elseif($paso === 4)
                <h4>Instituciones Colaboradoras</h4>
                <form wire:submit.prevent="agregarInstitucion" class="mb-4">
                    <div class="form-row">
                        <div class="form-group col-md-2">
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
                        <div class="form-group col-md-3">
                            <label>Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.nombre')) is-invalid @endif" wire:model.defer="nuevaInstitucion.nombre">
                            @if($errors->has('nuevaInstitucion.nombre'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.nombre') }}</div>
                            @endif
                        </div>
                        <div class="form-group col-md-2">
                            <label>DNI Representante <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.dni_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.dni_representante" maxlength="8">
                            @if($errors->has('nuevaInstitucion.dni_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.dni_representante') }}</div>
                            @endif
                        </div>
                        <div class="form-group col-md-3">
                            <label>Nombre Representante <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @if($errors->has('nuevaInstitucion.nombre_representante')) is-invalid @endif" wire:model.defer="nuevaInstitucion.nombre_representante">
                            @if($errors->has('nuevaInstitucion.nombre_representante'))
                                <div class="invalid-feedback">{{ $errors->first('nuevaInstitucion.nombre_representante') }}</div>
                            @endif
                        </div>
                        <div class="form-group col-md-2">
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

                <!-- Resto del paso 4 -->

            @elseif($paso === 5)
                <h4>Resumen y Finalización</h4>
                <!-- Contenido del paso 5 -->

            @endif
        </div>

        <div class="card-footer d-flex justify-content-between">
            <button class="btn btn-secondary" wire:click="anterior" @if($paso === 1) disabled @endif>
                <i class="fas fa-arrow-left"></i> Anterior
            </button>
            <span class="align-self-center">Paso {{ $paso }} de 5</span>
            <button class="btn btn-primary" wire:click="siguiente" @if($paso === 5) disabled @endif>
                Siguiente <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>
      </div>
    </div>
  </div>
</div>
@endif
</div>
