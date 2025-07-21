<div>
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
            border-bottom: 2px solid var(--border-color);
            padding: 1rem 0.75rem;
            text-align: center;
            vertical-align: middle;
        }

        .table-modern tbody td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f1f1;
        }

        .table-modern tbody tr:hover {
            background-color: var(--hover-color);
            transition: var(--transition);
        }

        .badge-modern {
            padding: 0.5rem 0.75rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-action {
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 2px;
            transition: var(--transition);
            font-size: 0.875rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--info-color), #20a2b8);
            color: white;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #138496, var(--info-color));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: white;
        }

        .btn-toggle {
            background: linear-gradient(135deg, var(--warning-color), #e67e22);
            color: white;
        }

        .btn-toggle:hover {
            background: linear-gradient(135deg, #e67e22, var(--warning-color));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: white;
        }

        .btn-toggle.btn-activate {
            background: linear-gradient(135deg, var(--success-color), #2ecc71);
        }

        .btn-toggle.btn-activate:hover {
            background: linear-gradient(135deg, #2ecc71, var(--success-color));
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }

        .pagination-section {
            background: var(--light-color);
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .pagination-info {
            color: var(--dark-color);
            font-weight: 500;
        }

        /* Estilos para formularios modernos */
        .form-section {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .section-header {
            background: linear-gradient(135deg, var(--light-color), #f8f9fa);
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .section-header h6 {
            margin: 0;
            color: var(--dark-color);
            font-weight: 600;
            font-size: 1rem;
        }

        .section-content {
            padding: 1.5rem;
        }

        .form-group-modern {
            margin-bottom: 1rem;
        }

        .form-label-modern {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .form-control-modern {
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 0.75rem 1rem;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .form-control-modern:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
            outline: none;
        }

        .form-switch-modern {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: var(--hover-color);
            border-radius: var(--border-radius);
            border: 2px solid var(--border-color);
        }

        .form-check-input-modern {
            width: 3rem;
            height: 1.5rem;
            margin-right: 1rem;
        }

        .form-check-label-modern {
            margin: 0;
            cursor: pointer;
        }

        .btn-cancel {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-cancel:hover {
            background: linear-gradient(135deg, #7f8c8d, #95a5a6);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: white;
        }

        .btn-save {
            background: linear-gradient(135deg, var(--success-color), #2ecc71);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-save:hover {
            background: linear-gradient(135deg, #2ecc71, var(--success-color));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: white;
        }
    </style>

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Gestión de Administrativos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('personas.listado') }}">Personas</a></li>
                        <li class="breadcrumb-item active">Administrativos</li>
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
                            <i class="fas fa-user-tie me-2"></i>
                            Administrativos
                            <span class="badge" style="background: rgba(255,255,255,0.2); margin-left: 1rem; font-size: 0.8rem;">
                                {{ $administrativos->total() ?? 0 }} registros
                            </span>
                        </h5>
                        <button class="btn btn-primary-modern" wire:click="crearAdministrativo">
                            <i class="fas fa-plus me-2"></i>Nuevo Administrativo
                        </button>
                    </div>
                </div>
                
                <!-- CONTROLES DE BÚSQUEDA Y FILTROS MODERNOS -->
                <div class="controls-section">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <input wire:model.debounce.300ms="busqueda" type="text" class="form-modern" 
                                       placeholder="🔍 Buscar por nombre, apellido, documento o correo...">
                                <button class="btn btn-search" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select wire:model.live="filtroOficina" class="form-modern">
                                <option value="">🏢 Todas las oficinas</option>
                                @foreach($oficinas as $oficina)
                                    <option value="{{ $oficina->id_oficina }}">{{ $oficina->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select wire:model.live="filtroCargo" class="form-modern">
                                <option value="">💼 Todos los cargos</option>
                                @foreach($cargos as $cargo)
                                    <option value="{{ $cargo->id_cargo }}">{{ $cargo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select wire:model.live="filtroActivo" class="form-modern">
                                <option value="">📊 Todos los estados</option>
                                <option value="1">✅ Activos</option>
                                <option value="0">❌ Inactivos</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-search w-100" wire:click="buscarPorDNI" 
                                    title="Búsqueda rápida por DNI">
                                <i class="fas fa-id-card me-1"></i>Buscar DNI
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- TABLA MODERNA DE ADMINISTRATIVOS -->
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th style="width: 80px;">
                                    <i class="fas fa-hashtag me-1"></i>ID
                                </th>
                                <th>
                                    <i class="fas fa-user me-1"></i>Nombres
                                </th>
                                <th>
                                    <i class="fas fa-user me-1"></i>Apellidos
                                </th>
                                <th>
                                    <i class="fas fa-id-card me-1"></i>Documento
                                </th>
                                <th>
                                    <i class="fas fa-envelope me-1"></i>Correo
                                </th>
                                <th>
                                    <i class="fas fa-building me-1"></i>Oficina
                                </th>
                                <th>
                                    <i class="fas fa-briefcase me-1"></i>Cargo
                                </th>
                                <th>
                                    <i class="fas fa-toggle-on me-1"></i>Estado
                                </th>
                                <th style="width: 120px;">
                                    <i class="fas fa-cogs me-1"></i>Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($administrativos as $administrativo)
                                <tr>
                                    <td>
                                        <span class="badge badge-modern" style="background: var(--info-color); color: white;">
                                            {{ $administrativo->id_administrativo }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-circle me-2" style="color: var(--primary-color); font-size: 1.2rem;"></i>
                                            <strong>{{ $administrativo->persona->nombres }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-circle me-2" style="color: var(--secondary-color); font-size: 1.2rem;"></i>
                                            <strong>{{ $administrativo->persona->nombres }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="badge badge-modern" style="background: var(--secondary-color); color: white; font-size: 0.7rem;">
                                                {{ optional($administrativo->persona->tipoDocumento)->descripcion ?? 'N/A' }}
                                            </span>
                                            <br>
                                            <strong style="color: var(--dark-color);">{{ $administrativo->persona->nro_doc }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope me-2" style="color: var(--info-color);"></i>
                                            <small style="color: var(--dark-color);">{{ $administrativo->persona->correo }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="badge badge-modern" style="background: var(--primary-color); color: white;">
                                                <i class="fas fa-building me-1"></i>
                                                {{ optional($administrativo->oficina)->nombre ?? 'Sin oficina' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="badge badge-modern" style="background: var(--warning-color); color: white;">
                                                <i class="fas fa-briefcase me-1"></i>
                                                {{ optional($administrativo->cargo)->nombre ?? 'Sin cargo' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="badge badge-modern" 
                                                  style="background: {{ $administrativo->activo ? 'var(--success-color)' : 'var(--danger-color)' }}; color: white;">
                                                <i class="fas {{ $administrativo->activo ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                                {{ $administrativo->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <button class="btn-accion-edit" wire:click="editarAdministrativo({{ $administrativo->id_administrativo }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-action btn-toggle {{ $administrativo->activo ? '' : 'btn-activate' }}" 
                                                    wire:click="cambiarEstadoAdministrativo({{ $administrativo->id_administrativo }})" 
                                                    title="{{ $administrativo->activo ? 'Desactivar' : 'Activar' }} administrativo">
                                                <i class="fas {{ $administrativo->activo ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-user-tie" style="font-size: 3rem; color: var(--border-color); margin-bottom: 1rem;"></i>
                                            <h5 style="color: var(--dark-color); margin-bottom: 0.5rem;">No hay administrativos registrados</h5>
                                            <p class="mb-0">No se encontraron administrativos que coincidan con los criterios de búsqueda.</p>
                                            <small class="text-muted">Intenta ajustar los filtros o registra un nuevo administrativo.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- PAGINACIÓN MODERNA -->
                @if($administrativos->hasPages())
                    <div class="pagination-section">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div class="pagination-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Mostrando {{ $administrativos->firstItem() }} - {{ $administrativos->lastItem() }} 
                                de {{ $administrativos->total() }} administrativos
                            </div>
                            <div>
                                {{ $administrativos->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal para el wizard de administrativos -->
    <div class="modal fade" id="administrativoModal" tabindex="-1" aria-labelledby="administrativoModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered modal-xl">
            @livewire('wizard-administrativo')
        </div>
    </div>
    <div class="modal-backdrop fade {{ $showModal ? 'show' : '' }}" style="display: {{ $showModal ? 'block' : 'none' }};"></div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            const modalElement = document.getElementById('administrativoModal');
            const modal = new bootstrap.Modal(modalElement);

            Livewire.on('abrirModal', () => {
                modal.show();
            });

            Livewire.on('cerrarModal', () => {
                modal.hide();
            });

            Livewire.on('mostrarAlerta', (data) => {
                const { mensaje, tipo } = data[0];
                Swal.fire({
                    icon: tipo,
                    title: mensaje,
                    showConfirmButton: false,
                    timer: 2000,
                    toast: true,
                    position: 'top-end',
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
            });
        });
    </script>
    @endpush
</div>
