<h4>Vinculación con Objetivos de Desarrollo</h4>

<div class="form-group">
    <label for="id_oer">OER vinculado *</label>
    <select name="id_oer" id="id_oer" class="form-control">
        <option value="" disabled selected>Seleccione un OER</option>
        @foreach($oers as $oer)
            <option value="{{ $oer->id }}">{{ $oer->nombre }}</option>
        @endforeach
    </select>
    <div class="invalid-feedback"></div>
</div>

<div class="form-group">
    <label for="id_aer">AER vinculada *</label>
    <select name="id_aer" id="id_aer" class="form-control">
        <option value="" disabled selected>Seleccione una AER</option>
        @foreach($aers as $aer)
            <option value="{{ $aer->id }}">{{ $aer->nombre }}</option>
        @endforeach
    </select>
    <small class="form-text text-muted">Puedes buscar y seleccionar varias AER relacionadas al OER.</small>
    <div class="invalid-feedback"></div>
</div>

<div class="form-group">
    <label for="ods">ODS vinculado *</label>
    <select name="ods[]" id="ods" class="form-control" multiple>
        @foreach($ods as $item)
            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
        @endforeach
    </select>
    <small class="form-text text-muted">Puedes buscar y seleccionar varios ODS relacionados al proyecto.</small>
    <div class="invalid-feedback"></div>
</div>

<hr class="my-4">

</h4>
<div class="card p-3 mb-3">
    <div class="form-row">
        <div class="col-md-4 form-group">
            <label for="dni_asesor">DNI del Asesor *</label>
            <input type="text" maxlength="8" minlength="8" name="dni_asesor" id="dni_asesor" class="form-control" placeholder="Ingrese 8 dígitos">
            <small id="estado_dni_asesor" class="form-text text-muted"></small>
        </div>
        <div class="col-md-8 form-group">
            <label for="nombre_asesor">Nombre del Asesor *</label>
            <input type="text" name="nombre_asesor" id="nombre_asesor" class="form-control" readonly>
        </div>
    </div>
</div>

<script>
(function(){
    // Autocompletar asesor por DNI
    document.addEventListener('input', function(e){
        if(e.target.id !== 'dni_asesor') return;
        const dni = e.target.value.trim();
        const estado = document.getElementById('estado_dni_asesor');
        const nombreInput = document.getElementById('nombre_asesor');
        if(dni.length === 8 && /^\d{8}$/.test(dni)){
            estado.textContent = 'Buscando...';
            fetch(`/api/persona/${dni}`)
                .then(r=>r.ok?r.json():null)
                .then(data=>{
                    if(data && data.nombre){
                        nombreInput.value = data.nombre;
                        nombreInput.readOnly = true;
                        estado.textContent = 'Docente encontrado';
                        estado.className = 'form-text text-success';
                    }else{
                        nombreInput.value = '';
                        nombreInput.readOnly = false;
                        estado.textContent = 'DNI no encontrado, ingrese nombre manualmente';
                        estado.className = 'form-text text-warning';
                    }
                })
                .catch(()=>{
                    estado.textContent = 'Error consultando DNI';
                    estado.className = 'form-text text-danger';
                    nombreInput.value='';
                    nombreInput.readOnly=false;
                });
        }else{
            nombreInput.value='';
            nombreInput.readOnly=true;
            estado.textContent='';
        }
    });
})();


<h4>Instituciones Colaboradoras</h4>

<div id="instituciones-container">
    {{-- Las instituciones agregadas aparecerán aquí --}}
</div>

<div class="card p-3 mb-3">
    <h5>Agregar Institución</h5>
    <div class="form-row">
        <div class="col-md-6 form-group">
            <label for="inst_nombre">Nombre de la institución</label>
            <input type="text" id="inst_nombre" class="form-control">
        </div>
        <div class="col-md-6 form-group">
            <label for="inst_tipo">Tipo</label>
            <select id="inst_tipo" class="form-control">
                <option value="publica">Pública</option>
                <option value="privada">Privada</option>
                <option value="sin_fines_lucro">Sin Fines de Lucro</option>
            </select>
        </div>
    </div>
    <button type="button" class="btn btn-info" onclick="agregarInstitucion()">Agregar Institución</button>
</div>
