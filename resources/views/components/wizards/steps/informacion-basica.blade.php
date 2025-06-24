<div class="step-content">
    <h5 class="mb-4"><i class="fas fa-info-circle text-primary mr-2"></i>Información Básica del Proyecto</h5>
    
    <div class="row">
        <div class="col-md-12">
            <div class="form-group required">
                <label for="titulo">Título del Proyecto</label>
                <input type="text" class="form-control" id="titulo" name="titulo" required
                       placeholder="Ingrese el título del proyecto" maxlength="255">
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group required">
                <label for="id_escuela">Escuela</label>
                <select name="id_escuela" id="id_escuela" class="form-control" required>
                    <option value="">Seleccione...</option>
                    @foreach($escuelas ?? [] as $escuela)
                        <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}@if($escuela->abreviatura) ({{ $escuela->abreviatura }})@endif</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group">
                <label for="id_tipo_proyecto">Tipo de Proyecto</label>
                <select name="id_tipo_proyecto" id="id_tipo_proyecto" class="form-control">
                    <option value="">Seleccione...</option>
                    @foreach($tiposProyecto ?? [] as $tipo)
                        <option value="{{ $tipo->id_tipo_proyecto }}">{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group">
                <label for="id_trl">TRL (Technology Readiness Level)</label>
                <select name="id_trl" id="id_trl" class="form-control">
                    <option value="">Seleccione...</option>
                    @for($i=1;$i<=9;$i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="nombre_comercial">Nombre Comercial</label>
                <input type="text" class="form-control" id="nombre_comercial" name="nombre_comercial" 
                       placeholder="Nombre comercial (opcional)" maxlength="255">
            </div>
        </div>
        
        <div class="col-12">
            <div class="form-group required">
                <label for="descripcion">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" 
                         rows="4" required placeholder="Describa el proyecto..."></textarea>
            </div>
        </div>
    </div>
</div>
