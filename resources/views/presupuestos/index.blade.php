@extends('layouts.app')

@section('content')
<div class="container">
    @component('components.presupuestos-tabla', ['proyectos' => $proyectos])
    @endcomponent
</div>
@endsection
