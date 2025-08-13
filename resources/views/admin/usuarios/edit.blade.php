@extends('layouts.app')

@section('title','Editar Usuario')

@section('content')
<div class="container">
  <div class="card shadow-sm">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.usuarios.update', $usuario->id_usuario) }}">
        @csrf
        @method('PUT')
        <!-- Campos existentes -->

        <div class="row g-3 mt-2">
          <div class="col-12">
            <label class="form-label">Áreas internas</label>
            <select name="areas[]" class="form-select" multiple>
              @foreach(\App\Models\Area::where('tipo','interna')->orderBy('orden')->get() as $a)
                <option value="{{ $a->id }}" @selected($usuario->areas()->pluck('id')->contains($a->id))>{{ $a->nombre }}</option>
              @endforeach
            </select>
            <small class="text-muted">Seleccione una o más áreas internas para este usuario administrativo.</small>
          </div>
        </div>

        <div class="text-end mt-3">
          <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
          <button class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection


