<div>
    {{-- Contenedor principal para alinear los componentes --}}
    <div class="container-fluid">
        
        {{-- Título de la sección --}}
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0 text-gray-800">Gestión de Proyectos</h1>
                <p class="text-muted">Crea, edita y administra todos los proyectos desde esta interfaz centralizada.</p>
            </div>
        </div>

        {{-- Componente para el listado de proyectos --}}
        <div class="row">
            <div class="col-12">
                {{-- Componente para el listado de proyectos --}}
                @livewire('proyectos-listado')
            </div>
        </div>
    </div>

    {{-- Componente para el Wizard de creación/edición de proyectos --}}
    {{-- Se coloca fuera del contenedor principal para que el modal funcione correctamente --}}
    @livewire('wizard-proyecto')

</div>
