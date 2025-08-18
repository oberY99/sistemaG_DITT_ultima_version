@extends('layouts.app')

@section('title', 'Dashboard Gerencial - Transferencia Tecnológica')

@section('content')
<div class="container-fluid">
    @livewire('dashboard-gerencial')
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
@endpush
