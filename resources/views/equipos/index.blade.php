@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            @include('components.equipos-tabla', ['proyectos' => $proyectos])
        </div>
    </div>
</div>
@endsection
