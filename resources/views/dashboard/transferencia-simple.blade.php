@extends('layouts.app')

@section('title', 'Dashboard de Transferencia Tecnológica')

@section('content')
<div class="container-fluid py-4">
    @livewire('dashboard-transferencia-simple')
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background-color: #f8f9fa;
}
</style>
@endpush
