<div x-data="{ showModal: @entangle('showModal').live }">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --info-color: #17a2b8;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --border-color: #bdc3c7;
            --hover-color: #f8f9fa;
            --shadow: 0 2px 4px rgba(0,0,0,0.1);
            --border-radius: 8px;
            --transition: all 0.3s ease;
        }

        .card-modern {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-bottom: none;
            padding: 1.5rem;
        }

        .card-title-modern {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .btn-new-modern {
            background: linear-gradient(135deg, var(--success-color), #2ecc71);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .btn-new-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: white;
        }

        .form-modern {
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 0.75rem;
            transition: var(--transition);
            background: white;
        }

        .form-modern:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
            outline: none;
        }

        .btn-search {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            padding: 0.75rem 1rem;
            transition: var(--transition);
        }

        .btn-search:hover {
            background: var(--secondary-color);
            color: white;
        }

        .controls-section {
            background: var(--light-color);
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .table-modern {
            margin-bottom: 0;
            background: white;
        }

        .table-modern thead th {
            background: linear-gradient(135deg, var(--light-color), #f8f9fa);
            color: var(--dark-color);
            font-weight: 600;
            border: none;
            padding: 1rem 0.75rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-modern tbody td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
            border-top: none;
        }

        .table-modern tbody tr:hover {
            background-color: var(--hover-color);
            transition: var(--transition);
        }

        .badge-modern {
            padding: 0.5rem 0.75rem;
            border-radius: var(--border-radius);
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }

        .badge-activo {
            background: linear-gradient(135deg, var(--success-color), #2ecc71) !important;
            color: white !important;
        }

        .badge-inactivo {
            background: linear-gradient(135deg, var(--danger-color), #c0392b) !important;
            color: white !important;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: none;
            margin: 0 2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--info-color), #3498db);
            color: white;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #3498db, var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, var(--warning-color), #e67e22);
            color: white;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #e67e22, var(--danger-color));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: white;
        }

        .empty-state {
            padding: 2rem;
            text-align: center;
        }

        .pagination-section {
            background: var(--light-color);
            padding: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .pagination-info {
            font-size: 0.9rem;
        }

        .pagination-controls .pagination {
            margin: 0;
        }

        .pagination-controls .page-link {
            color: var(--primary-color);
            border: 1px solid var(--border-color);
            padding: 0.5rem 0.75rem;
            margin: 0 2px;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .pagination-controls .page-link:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .pagination-controls .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-color: var(--primary-color);
        }
    </style>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-chalkboard-teacher me-2" style="color: var(--primary-color);"></i>
                        Gestión de Docentes
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('personas.listado') }}">Personas</a></li>
                        <li class="breadcrumb-item active">Docentes</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card card-modern">
                <div class="card-header card-header-modern">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title-modern">
                            <i class="fas fa-users-cog me-2"></i>
                            Listado de Docentes
                        </h5>
                        <button class="btn btn-new-modern" wire:click="crearDocente">
                            <i class="fas fa-user-plus me-2"></i>Nuevo Docente
                        </button>
                    </div>
                </div>
                
                <div class="controls-section">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <input wire:model.debounce.300ms="busqueda" type="text" class="form-modern" 
                                       placeholder="🔍 Buscar por nombre, documento, correo..." style="border-radius: var(--border-radius) 0 0 var(--border-radius);">
                                <button class="btn btn-search" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-search w-100" wire:click="buscarPorDNI" title="Búsqueda específica por DNI">
                                <i class="fas fa-id-card me-1"></i>DNI
                            </button>
                        </div>
                        <div class="col-md-3">
                            <select wire:model.live="filtroEscuela" class="form-modern">
                                <option value="">🏫 Todas las escuelas</option>
                                @foreach($escuelas as $escuela)
                                    <option value="{{ $escuela->id_escuela }}">{{ $escuela->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select wire:model.live="filtroActivo" class="form-modern">
                                <option value="">📊 Todos</option>
                                <option value="1">✅ Activos</option>
                                <option value="0">❌ Inactivos</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <div class="text-center">
                                <small class="text-muted">Total: {{ $docentes->total() }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                    <!-- TABLA MODERNA DE DOCENTES -->
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">
                                        <i class="fas fa-hashtag me-1"></i>ID
                                    </th>
                                    <th>
                                        <i class="fas fa-chalkboard-teacher me-1"></i>Docente
                                    </th>
                                    <th>
                                        <i class="fas fa-id-card me-1"></i>Documento
                                    </th>
                                    <th>
                                        <i class="fas fa-envelope me-1"></i>Correo
                                    </th>
                                    <th>
                                        <i class="fas fa-university me-1"></i>Escuela
                                    </th>
                                    <th>
                                        <i class="fas fa-briefcase me-1"></i>Cargo
                                    </th>
                                    <th>
                                        <i class="fas fa-calendar-alt me-1"></i>Fecha Inicio
                                    </th>
                                    <th style="width: 100px;">
                                        <i class="fas fa-toggle-on me-1"></i>Estado
                                    </th>
                                    <th style="width: 120px;">
                                        <i class="fas fa-cogs me-1"></i>Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($docentes as $docente)
                                    <tr>
                                        <td>
                                            <span class="badge badge-modern" style="background: var(--info-color); color: white;">
                                                {{ $docente->id_docente_escuela }}
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong style="color: var(--dark-color);">{{ $docente->persona->nombres }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-venus-mars me-1"></i>{{ $docente->persona->genero->descripcion ?? 'N/A' }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="badge badge-modern" style="background: var(--secondary-color); color: white;">
                                                    {{ $docente->persona->tipoDocumento->descripcion ?? 'N/A' }}
                                                </span>
                                                <br>
                                                <strong>{{ $docente->persona->nro_doc }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <i class="fas fa-at" style="color: var(--info-color);"></i>
                                                <small>{{ $docente->persona->correo }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <i class="fas fa-university" style="color: var(--warning-color);"></i>
                                                <strong>{{ $docente->escuela->nombre ?? 'Sin asignar' }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="badge badge-modern" style="background: var(--warning-color); color: white;">
                                                    <i class="fas fa-user-tie me-1"></i>{{ $docente->cargo ?? 'Sin cargo' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <i class="fas fa-calendar-check" style="color: var(--success-color);"></i>
                                                <small>{{ $docente->fecha_inicio ? $docente->fecha_inicio->format('d/m/Y') : 'Sin fecha' }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-modern {{ $docente->activo ? 'badge-activo' : 'badge-inactivo' }}">
                                                <i class="fas {{ $docente->activo ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                                {{ $docente->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <button class="btn-action btn-edit" wire:click="editarDocente({{ $docente->id_docente }})" title="Editar Docente"> 
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-action {{ $docente->activo ? 'btn-delete' : 'btn-edit' }}" 
                                                        wire:click="cambiarEstado({{ $docente->id_docente_escuela }})" 
                                                        title="{{ $docente->activo ? 'Desactivar' : 'Activar' }}">
                                                    <i class="fas {{ $docente->activo ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-chalkboard-teacher" style="font-size: 3rem; color: var(--border-color); margin-bottom: 1rem;"></i>
                                                <h5 style="color: var(--secondary-color);">No se encontraron docentes</h5>
                                                <p class="text-muted">No hay docentes registrados que coincidan con los criterios de búsqueda.</p>
                                                <button class="btn btn-new-modern" wire:click="abrirModal">
                                                    <i class="fas fa-user-plus me-2"></i>Registrar Primer Docente
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- PAGINACIÓN MODERNA -->
                    @if($docentes->hasPages())
                        <div class="pagination-section">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="pagination-info">
                                    <span class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Mostrando {{ $docentes->firstItem() ?? 0 }} - {{ $docentes->lastItem() ?? 0 }} 
                                        de {{ $docentes->total() }} docentes
                                    </span>
                                </div>
                                <div class="pagination-controls">
                                    {{ $docentes->links() }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL MODERNO PARA DOCENTES -->
    <div class="modal fade" :class="{ 'show': showModal }" id="docenteModal" tabindex="-1" aria-labelledby="docenteModalLabel" aria-hidden="true" 
         x-show="showModal" @keydown.escape.window="showModal = false" x-trap.inert.noscroll="showModal" style="display: none;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content" style="border-radius: var(--border-radius); border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                @livewire('wizard-docente')
            </div>
        </div>
    </div>
            <div class="modal-backdrop fade" :class="{ 'show': showModal }" x-show="showModal" style="display: none;"></div>

    @script
    <script>
                        document.addEventListener('livewire:initialized', () => {
            Livewire.on('mostrarAlerta', ({ mensaje, tipo }) => {
                Swal.fire({
                    title: tipo === 'success' ? '¡Éxito!' : 'Error',
                    text: mensaje,
                    icon: tipo,
                    confirmButtonText: 'Aceptar',
                    timer: 3000,
                    timerProgressBar: true
                });
            });

            Livewire.on('cerrarModal', () => {
                @this.set('showModal', false);
            });
        });
    </script>
    @endscript
</div>
