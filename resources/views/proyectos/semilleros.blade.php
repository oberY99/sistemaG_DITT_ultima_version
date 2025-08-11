@extends('layouts.app')

@section('title', 'Semilleros de Investigación')

@section('content')
@livewire('proyectos-semilleros')
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof Livewire !== 'undefined') {
    Livewire.on('modal-opened', () => { document.body.style.overflow = 'hidden'; });
    Livewire.on('modal-closed', () => { document.body.style.overflow = ''; });
  }
});
</script>
@endpush