@extends('layouts.app')

@section('title', 'Nuevo Semillero')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-plus text-primary"></i> Nuevo Semillero</h1>
        <a href="{{ route('proyectos.semilleros') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST" action="{{ route('proyectos.semilleros.store') }}">
                @csrf
                
                {{-- Sección 1: Información Básica --}}
                <h5 class="mb-3">1. Información Básica</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Código</label>
                        <input type="text" class="form-control" value="Se generará al guardar (SEM-{{ now()->year }}-####)" disabled>
                        <small class="text-muted">Identificador único del semillero</small>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" required placeholder="Ej. Semillero de Robótica Aplicada">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha de creación</label>
                        <input type="date" name="fecha_creacion" class="form-control" value="{{ now()->toDateString() }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="Activo" selected>Activo</option>
                            <option value="En pausa">En pausa</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>

                {{-- Sección 2: Enfoque --}}
                <h5 class="mb-3">2. Áreas de Enfoque y Descripción</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Áreas/Disciplinas</label>
                        <select name="areas[]" class="form-select js-areas-select" multiple data-placeholder="Selecciona áreas">
                            @foreach(\App\Models\Area::orderBy('nombre')->get(['id','nombre']) as $a)
                                <option value="{{ $a->id }}">{{ $a->nombre }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Mantén Ctrl/⌘ para seleccionar varias</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Descripción del Enfoque</label>
                        <textarea name="descripcion" class="form-control" rows="3" placeholder="Breve descripción de qué busca lograr el semillero"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Misión</label>
                        <textarea name="mision" class="form-control" rows="2" placeholder="Misión del semillero"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Visión</label>
                        <textarea name="vision" class="form-control" rows="2" placeholder="Visión del semillero"></textarea>
                    </div>
                </div>

                {{-- Sección 3: Asesor y Contacto --}}
                <h5 class="mb-3">3. Asesor/Líder y Contacto</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Líder / Asesor</label>
                        <select name="id_coordinador" class="form-select">
                            <option value="">— Seleccione —</option>
                            @foreach($coordinadores as $c)
                                <option value="{{ $c->id_persona }}">{{ $c->nombres }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Persona responsable del semillero</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email de contacto</label>
                        <input type="email" name="email_contacto" class="form-control" placeholder="email@example.com">
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('proyectos.semilleros') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


