@extends('layouts.app')

@section('title','Registrar Proyecto')

@section('content')
<div >
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0"><i class="bi bi-plus-circle"></i> Registrar Proyecto</h1>
    <a href="{{ route('proyectos.listado') }}" class="btn btn-outline-secondary">Volver al listado</a>
  </div>

  <div class="card"><div class="card-body">
    <form method="POST" action="{{ route('proyectos.store') }}">
      @csrf
      <input type="hidden" name="redirect_to" value="listar">
      <input type="hidden" name="modo_simple" value="0">
      <div class="row g-3">
        <div class="col-md-12">
          <label class="form-label">Título *</label>
          <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Tipo de proyecto *</label>
          <select name="id_tipo_proyecto" class="form-select" required>
            <option value="">Seleccione...</option>
            @foreach(\App\Models\TipoProyecto::orderBy('nombre')->get() as $t)
              <option value="{{ $t->id_tipo_proyecto }}">{{ $t->nombre }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Línea de investigación *</label>
          <select id="lineaSelect" name="id_linea_investigacion" class="form-select" required>
            <option value="">Seleccione...</option>
            @foreach(\App\Models\LineaInvestigacion::orderBy('nombre')->get() as $l)
              <option value="{{ $l->id_linea_investigacion }}">{{ $l->nombre }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Sublínea de investigación *</label>
          <select id="sublineaSelect" name="id_sublinea_investigacion" class="form-select" required></select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Nombre comercial</label>
          <input type="text" name="nombre_comercial" class="form-control">
        </div>
        <div class="col-md-3">
          <label class="form-label">Fecha inicio *</label>
          <input type="date" name="fecha_inicio" class="form-control" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Fecha fin</label>
          <input type="date" name="fecha_fin" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">TRL</label>
          <select name="id_trl" class="form-select">
            <option value="">Seleccione un TRL</option>
            @foreach(\App\Models\NivelTrl::ordenados()->activos()->get() as $trl)
              <option value="{{ $trl->id_nivel_trl }}">{{ $trl->nivel }} - {{ $trl->nombre }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Unidad *</label>
          <select name="id_fase" class="form-select" required>
            @foreach(($fases ?? \App\Models\Fase::orderBy('nombre')->get()) as $f)
              <option value="{{ $f->id }}">{{ $f->nombre }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Descripción</label>
          <textarea name="descripcion" class="form-control" rows="4"></textarea>
        </div>
        <div class="col-12">
          <label class="form-label">Objetivo general</label>
          <textarea name="objetivo" class="form-control" rows="3" placeholder="¿Cuál es el objetivo principal del proyecto?"></textarea>
        </div>
        <div class="col-12">
          <label class="form-label">Escuelas (puede seleccionar varias)</label>
          <select name="escuelas_asociadas[]" class="form-select js-select2-multiple" multiple data-placeholder="Selecciona escuelas">
            @foreach($escuelas as $e)
              <option value="{{ $e->id_escuela }}">{{ $e->nombre }}</option>
            @endforeach
          </select>
          <small class="text-muted">Se guarda en una tabla pivote, sin afectar otros datos.</small>
        </div>
        <div class="col-md-4">
          <label class="form-label">Presupuesto (S/.)</label>
          <input type="number" step="0.01" min="0" name="presupuesto" class="form-control">
        </div>
        <div class="col-12">
          <label class="form-label">Resumen ejecutivo *</label>
          <textarea name="resumen_ejecutivo" class="form-control" rows="3" placeholder="Objetivo y alcance"></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Problema *</label>
          <textarea name="problema" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Beneficiario *</label>
          <textarea name="beneficiario" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Solución propuesta *</label>
          <textarea name="solucion" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="mt-4 d-flex justify-content-end gap-2">
        <a href="{{ route('proyectos.listado') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </div></div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const lineaSelect = document.getElementById('lineaSelect');
    const sublineaSelect = document.getElementById('sublineaSelect');
    async function cargarSublineas(lineaId){
      sublineaSelect.innerHTML = '<option value="">Cargando...</option>';
      if(!lineaId){ sublineaSelect.innerHTML = '<option value="">Seleccione...</option>'; return; }
      try {
        const res = await fetch(`{{ route('lineas.sublineas', ['linea'=>':id']) }}`.replace(':id', lineaId));
        const data = await res.json();
        sublineaSelect.innerHTML = '<option value="">Seleccione...</option>';
        data.forEach(s => {
          const opt = document.createElement('option'); opt.value=s.id; opt.textContent=s.nombre; sublineaSelect.appendChild(opt);
        });
      } catch (e) {
        sublineaSelect.innerHTML = '<option value="">Error al cargar</option>';
      }
    }
    lineaSelect?.addEventListener('change', e => cargarSublineas(e.target.value));

    // Select2 en escuelas asociadas si está disponible
    if (window.jQuery && jQuery().select2) {
      jQuery('.js-select2-multiple').select2({ width: '100%', allowClear: true, placeholder: function(){ return jQuery(this).data('placeholder') || 'Selecciona'; } });
    }
  });
</script>
@endpush


