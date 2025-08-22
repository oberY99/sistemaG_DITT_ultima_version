@extends('layouts.app')

@section('title', 'Editar Semillero')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-edit text-warning"></i> Editar Semillero</h1>
        <a href="{{ route('proyectos.semilleros') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>

    {{-- Subnavegación pegajosa para ordenar la vista --}}
    <div class="subnav-sticky mb-3">
        <ul class="nav nav-pills gap-2 flex-wrap">
            <li class="nav-item"><a class="nav-link" href="#datos">Datos generales</a></li>
        </ul>
    </div>
    <div id="datos" class="card shadow">
        <div class="card-body">
            <form method="POST" action="{{ route('proyectos.semilleros.update', $semillero->id_semillero) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $semillero->nombre }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de creación</label>
                        <input type="date" name="fecha_creacion" class="form-control" value="{{ optional($semillero->created_at)->toDateString() }}">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3">{{ $semillero->descripcion }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Misión</label>
                        <textarea name="mision" class="form-control" rows="2">{{ $semillero->mision }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Visión</label>
                        <textarea name="vision" class="form-control" rows="2">{{ $semillero->vision }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email de contacto</label>
                        <input type="email" name="email_contacto" class="form-control" value="{{ $semillero->email_contacto }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Líder</label>
                        <select name="id_coordinador" class="form-select">
                            <option value="">— Seleccione —</option>
                            @foreach($coordinadores as $c)
                                <option value="{{ $c->id_persona }}" @selected($semillero->id_coordinador == $c->id_persona)>{{ $c->nombres }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            @foreach(['Activo','En pausa','Inactivo'] as $op)
                                <option value="{{ $op }}" @selected(($semillero->estado ?? 'Activo') === $op)>{{ $op }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Proyecto vinculado</label>
                        <div class="input-group">
                            <input type="text" id="proyectoSearch" class="form-control" placeholder="Buscar por código o título" value="{{ $semillero->proyecto?->codigo }} {{ $semillero->proyecto?->titulo }}">
                            <input type="hidden" name="id_proyecto" id="proyectoIdHidden" value="{{ $semillero->id_proyecto }}">
                            <button class="btn btn-outline-secondary" type="button" id="btnClearProyecto"><i class="bi bi-x"></i></button>
                        </div>
                        <div id="proyectoResults" class="list-group mt-1" style="display:none; max-height: 220px; overflow:auto;"></div>
                        <small class="text-muted">Vincula cuando el semillero madure y requiera flujo formal de innovación</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Áreas/Disciplinas</label>
                        @php
                            $areasSeleccionadas = $semillero->areas()->pluck('areas.id')->toArray();
                        @endphp
                        <select name="areas[]" class="form-select js-areas-select" multiple data-placeholder="Selecciona áreas">
                            @foreach(\App\Models\Area::orderBy('nombre')->get(['id','nombre']) as $a)
                                <option value="{{ $a->id }}" @selected(in_array($a->id, $areasSeleccionadas))>{{ $a->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('proyectos.semilleros') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


