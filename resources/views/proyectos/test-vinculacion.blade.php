@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Formulario de Prueba Mínimo Vinculación</h2>
    @if(session('success') ?? $success ?? false)
    <div class="alert alert-success">
        {{ session('success') ?? $success }}
    </div>
    @else
    <div class="alert alert-warning">
        No hay mensaje de éxito en la sesión.
    </div>
    @endif
    <form method="POST" action="{{ route('vinculacion.store', $proyecto->id_proyecto ?? 1) }}">
        @csrf
        <input type="hidden" name="oer[0][id_oer]" value="1">
        <input type="hidden" name="oer[0][aer][]" value="1">
        <input type="hidden" name="ods[]" value="1">
        <input type="hidden" name="instituciones[0][tipo]" value="privada">
        <input type="hidden" name="instituciones[0][nombre_institucion]" value="Test S.A.">
        <input type="hidden" name="instituciones[0][id_representante]" value="1">
        <input type="hidden" name="instituciones[0][nombre_representante]" value="Juan Perez">
        <input type="hidden" name="instituciones[0][dni_representante]" value="12345678">
        <button type="submit" class="btn btn-success">Probar Vinculación 1</button>
    </form>
</div>
@endsection
