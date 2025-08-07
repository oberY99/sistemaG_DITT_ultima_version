{{-- resources/views/poi/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Editar Tarea POI')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h4 class="mb-0">Editar Tarea POI</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('poi.update', $poiTarea) }}" method="POST">
                @csrf
                @method('PUT')
                @include('poi.partials.form', ['tarea' => $poiTarea])
                <div class="text-right">
                    <a href="{{ route('poi.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Tarea</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

