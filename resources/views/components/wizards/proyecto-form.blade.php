@php
/*
 |---------------------------------------------------------------
 | components.wizards.proyecto-form
 | Formulario Paso 1 del Wizard de Registro de Proyecto
 | Contiene únicamente los campos de información general, fechas,
 | presupuesto y narrativa. NO incluye secciones de integrantes ni
 | scripts. Bootstrap 4 markup.
 |---------------------------------------------------------------
*/
@endphp
<div class="form-section card-info">
    <div class="section-title"><i class="fas fa-info-circle"></i> Información General del Proyecto</div>
    <div class="form-row">
        <div class="form-group col-12">
            <label for="titulo">Título del Proyecto <span class="required">*</span></label>
            <input type="text" name="titulo" id="titulo" class="form-control" maxlength="255" required>
        </div>
        <div class="form-group col-md-6">
            <label for="id_linea_investigacion">Línea de Investigación <span class="required">*</span></label>
            <select name="id_linea_investigacion" id="id_linea_investigacion" class="form-control" required>
                <option value="">Seleccione...</option>
                @foreach($lineasInvestigacion ?? [] as $linea)
                    <option value="{{ $linea->id_linea_investigacion }}">{{ $linea->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="nombre_comercial">Nombre Comercial</label>
            <input type="text" name="nombre_comercial" id="nombre_comercial" class="form-control" maxlength="255" placeholder="Ejemplo: Innovación S.A.C, Soluciones XYZ, etc.">
        </div>
        <div class="form-group col-md-6">
            <label for="id_escuela">Escuela/Carrera Profesional <span class="required">*</span></label>
            <select name="id_escuela" id="id_escuela" class="form-control" required>
                <option value="">Seleccione...</option>
                @foreach($escuelas ?? [] as $escuela)
                    <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}@if($escuela->abreviatura) ({{ $escuela->abreviatura }})@endif</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="id_tipo_proyecto">Tipo de Proyecto</label>
            <select name="id_tipo_proyecto" id="id_tipo_proyecto" class="form-control">
                <option value="">Seleccione...</option>
                @foreach($tiposProyecto ?? [] as $tipo)
                    <option value="{{ $tipo->id_tipo_proyecto }}">{{ $tipo->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="id_trl">TRL (Technology Readiness Level)</label>
            <select name="id_trl" id="id_trl" class="form-control">
                <option value="">Seleccione...</option>
                @for($i=1;$i<=9;$i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>
    </div>
</div>
@include('components.wizards.asesor-form')

<div class="form-section card-info">
    <div class="section-title"><i class="fas fa-calendar-alt"></i> Fechas y Presupuesto</div>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="fecha_inicio">Fecha de Inicio <span class="required">*</span></label>
            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
        </div>
        <div class="form-group col-md-4">
            <label for="fecha_fin">Fecha de Finalización</label>
            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control">
        </div>
        <div class="form-group col-md-4">
            <label for="presupuesto">Presupuesto Estimado (S/.)</label>
            <input type="number" step="0.01" min="0" name="presupuesto" id="presupuesto" class="form-control">
        </div>
    </div>
</div>

<div class="form-section card-info">
    <div class="section-title"><i class="fas fa-file-alt"></i> Descripción del Proyecto</div>
    <div class="form-group">
        <label for="problema">Problema <span class="required">*</span></label>
        <textarea name="problema" id="problema" rows="2" maxlength="500" class="form-control" required></textarea>
    </div>
    <div class="form-group">
        <label for="beneficiario">Beneficiario Directo <span class="required">*</span></label>
        <textarea name="beneficiario" id="beneficiario" rows="2" maxlength="500" class="form-control" required></textarea>
    </div>
    <div class="form-group">
        <label for="solucion">Solución Propuesta <span class="required">*</span></label>
        <textarea name="solucion" id="solucion" rows="2" maxlength="500" class="form-control" required></textarea>
    </div>
    <div class="form-group">
        <label for="descripcion">Descripción Detallada <span class="required">*</span></label>
        <textarea name="descripcion" id="descripcion" rows="6" maxlength="2000" class="form-control" required></textarea>
    </div>
</div>
