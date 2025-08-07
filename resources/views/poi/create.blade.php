{{-- resources/views/poi/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nueva Tarea POI')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h4 class="mb-0">Nueva Tarea POI</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('poi.store') }}" method="POST">
                @csrf
                @include('poi.partials.form')
                <div class="text-right">
                    <a href="{{ route('poi.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Tarea</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

