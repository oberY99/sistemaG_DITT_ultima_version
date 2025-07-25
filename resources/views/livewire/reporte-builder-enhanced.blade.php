{{-- REPORTE BUILDER MEJORADO CON UX AVANZADA --}}
<div class="report-builder-enhanced" x-data="reportBuilderEnhanced()" x-init="init()">
    {{-- Header con controles principales --}}
    <div class="builder-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="builder-title">
                <h4><i class="fas fa-chart-line"></i> Constructor de Reportes Avanzado</h4>
                <small class="text-muted">Crea reportes personalizados con vista previa en tiempo real</small>
            </div>
            <div class="builder-actions">
                <button class="btn btn-outline-secondary" @click="toggleTheme()">
                    <i class="fas" :class="darkMode ? 'fa-sun' : 'fa-moon'"></i>
                </button>
                <button class="btn btn-info" @click="showHelp = !showHelp">
                    <i class="fas fa-question-circle"></i> Ayuda
                </button>
                <button class="btn btn-success" wire:click="guardarReporte" :disabled="!canSave">
                    <i class="fas fa-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>

    {{-- Vista de ayuda --}}
    <div x-show="showHelp" x-transition class="alert alert-info">
        <h6><i class="fas fa-lightbulb"></i> Consejos de uso:</h6>
        <ul class="mb-0">
            <li>Selecciona un modelo para comenzar</li>
            <li>Arrastra columnas para reordenar</li>
            <li>Los cambios se guardan automáticamente</li>
            <li>Usa filtros inteligentes para datos específicos</li>
        </ul>
    </div>

    {{-- Tabs de navegación --}}
    <ul class="nav nav-tabs builder-tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link" :class="activeTab === 'constructor' ? 'active' : ''" 
               @click="activeTab = 'constructor'">
                <i class="fas fa-cogs"></i> Constructor
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" :class="activeTab === 'preview' ? 'active' : ''" 
               @click="activeTab = 'preview'">
                <i class="fas fa-eye"></i> Vista Previa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" :class="activeTab === 'scheduled' ? 'active' : ''" 
               @click="activeTab = 'scheduled'">
                <i class="fas fa-clock"></i> Programar
            </a>
        </li>
    </ul>

    {{-- Constructor Tab --}}
    <div x-show="activeTab === 'constructor'" class="tab-content">
        <div class="row">
            <div class="col-md-4">
                {{-- Panel de configuración --}}
                <div class="config-panel">
                    <h6><i class="fas fa-database"></i> Modelo de Datos</h6>
                    <select class="form-select" wire:model.live="modeloSeleccionado">
                        <option value="">Seleccionar modelo...</option>
                        @foreach($modelosDisponibles as $key => $nombre)
                            <option value="{{ $key }}">{{ $nombre }}</option>
                        @endforeach
                    </select>

                    @if($modeloSeleccionado)
                        <h6 class="mt-3"><i class="fas fa-columns"></i> Columnas Disponibles</h6>
                        <div class="columns-list" x-data="{ draggedColumn: null }">
                            @foreach($columnasDisponibles as $columna => $info)
                                <div class="column-item" 
                                     draggable="true"
                                     @dragstart="draggedColumn = '{{ $columna }}'"
                                     @click="toggleColumn('{{ $columna }}')">
                                    <i class="fas fa-grip-vertical"></i>
                                    {{ $info['label'] ?? $columna }}
                                    <span class="column-type">{{ $info['type'] ?? '' }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-8">
                {{-- Panel de construcción --}}
                <div class="build-panel">
                    <h6><i class="fas fa-list"></i> Columnas Seleccionadas</h6>
                    <div class="selected-columns" 
                         @drop.prevent="handleColumnDrop($event)"
                         @dragover.prevent>
                        @forelse($columnasSeleccionadas as $index => $columna)
                            <div class="selected-column-item" draggable="true">
                                <i class="fas fa-grip-vertical"></i>
                                {{ $columna }}
                                <button class="btn btn-sm btn-outline-danger" 
                                        wire:click="removeColumn({{ $index }})">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-arrow-left"></i>
                                Arrastra columnas aquí o haz clic en ellas
                            </div>
                        @endforelse
                    </div>

                    {{-- Filtros inteligentes --}}
                    <h6 class="mt-3"><i class="fas fa-filter"></i> Filtros</h6>
                    <div class="filters-section">
                        @foreach($filtros as $index => $filtro)
                            <div class="filter-row">
                                <select class="form-select" wire:model="filtros.{{ $index }}.campo">
                                    <option value="">Campo...</option>
                                    @foreach($columnasDisponibles as $col => $info)
                                        <option value="{{ $col }}">{{ $info['label'] ?? $col }}</option>
                                    @endforeach
                                </select>
                                <select class="form-select" wire:model="filtros.{{ $index }}.operador">
                                    @foreach($operadoresDisponibles as $op => $label)
                                        <option value="{{ $op }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <input type="text" class="form-control" 
                                       wire:model.live.debounce.500ms="filtros.{{ $index }}.valor"
                                       placeholder="Valor...">
                                <button class="btn btn-outline-danger" 
                                        wire:click="eliminarFiltro({{ $index }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        @endforeach
                        <button class="btn btn-outline-primary" wire:click="agregarFiltro">
                            <i class="fas fa-plus"></i> Agregar Filtro
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vista Previa Tab --}}
    <div x-show="activeTab === 'preview'" class="tab-content">
        <div class="preview-controls">
            <button class="btn btn-primary" wire:click="generarReporte">
                <i class="fas fa-play"></i> Generar Vista Previa
            </button>
            <div class="view-modes">
                <button class="btn btn-outline-secondary" 
                        :class="viewMode === 'table' ? 'active' : ''"
                        @click="viewMode = 'table'">
                    <i class="fas fa-table"></i> Tabla
                </button>
                <button class="btn btn-outline-secondary"
                        :class="viewMode === 'cards' ? 'active' : ''"
                        @click="viewMode = 'cards'">
                    <i class="fas fa-th-large"></i> Tarjetas
                </button>
            </div>
        </div>

        {{-- Resultados --}}
        <div class="results-container" wire:loading.remove>
            @if(count($resultados) > 0)
                <div x-show="viewMode === 'table'">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    @foreach($columnasSeleccionadas as $columna)
                                        <th>{{ $columna }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($resultados as $fila)
                                    <tr>
                                        @foreach($columnasSeleccionadas as $columna)
                                            <td>{{ data_get($fila, $columna) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="viewMode === 'cards'">
                    <div class="row">
                        @foreach($resultados as $fila)
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        @foreach($columnasSeleccionadas as $columna)
                                            <p><strong>{{ $columna }}:</strong> {{ data_get($fila, $columna) }}</p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="empty-results">
                    <i class="fas fa-chart-line fa-3x text-muted"></i>
                    <p>No hay datos para mostrar. Configura tu reporte y genera la vista previa.</p>
                </div>
            @endif
        </div>

        <div wire:loading class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p>Generando vista previa...</p>
        </div>
    </div>

    {{-- Programar Tab --}}
    <div x-show="activeTab === 'scheduled'" class="tab-content">
        <div class="scheduled-reports-panel">
            <h6><i class="fas fa-clock"></i> Programar Reporte</h6>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Frecuencia</label>
                    <select class="form-select" wire:model="frecuenciaProgramada">
                        <option value="diario">Diariamente</option>
                        <option value="semanal">Semanalmente</option>
                        <option value="mensual">Mensualmente</option>
                        <option value="trimestral">Trimestralmente</option>
                        <option value="anual">Anualmente</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Formato</label>
                    <select class="form-select" wire:model="formatoProgramado">
                        <option value="excel">Excel (.xlsx)</option>
                        <option value="pdf">PDF</option>
                        <option value="csv">CSV</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" wire:model="enviarEmail">
                    <label class="form-check-label">Enviar por email</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" wire:model="guardarArchivo">
                    <label class="form-check-label">Guardar archivo</label>
                </div>
            </div>
            <button class="btn btn-success mt-3" wire:click="programarReporte">
                <i class="fas fa-calendar-plus"></i> Programar Reporte
            </button>
        </div>
    </div>

    {{-- Status bar --}}
    <div class="status-bar">
        <div class="status-info">
            <span class="badge bg-info">{{ count($columnasSeleccionadas) }} columnas</span>
            <span class="badge bg-warning">{{ count($filtros) }} filtros</span>
            <span class="badge bg-success">{{ $totalRegistros }} registros</span>
        </div>
        <div class="auto-save-status" x-show="autoSaving">
            <i class="fas fa-spinner fa-spin"></i> Guardando...
        </div>
    </div>
</div>

@script
<script>
Alpine.data('reportBuilderEnhanced', () => ({
    activeTab: 'constructor',
    viewMode: 'table',
    darkMode: false,
    showHelp: false,
    autoSaving: false,
    canSave: false,

    init() {
        // Detectar cambios para guardado automático
        this.$watch('$wire.columnasSeleccionadas', () => {
            this.canSave = true;
            this.autoSave();
        });

        this.$watch('$wire.filtros', () => {
            this.canSave = true;
            this.autoSave();
        });
    },

    toggleTheme() {
        this.darkMode = !this.darkMode;
        document.body.classList.toggle('dark-theme', this.darkMode);
    },

    toggleColumn(columna) {
        $wire.call('toggleColumn', columna);
    },

    handleColumnDrop(event) {
        const columna = event.dataTransfer.getData('text/plain');
        $wire.call('addColumn', columna);
    },

    autoSave() {
        if (this.autoSaving) return;
        
        this.autoSaving = true;
        setTimeout(() => {
            $wire.call('autoSave').then(() => {
                this.autoSaving = false;
            });
        }, 2000);
    }
}));
</script>
@endscript

<style>
.report-builder-enhanced {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
}

.builder-header {
    background: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.builder-tabs {
    background: white;
    border-radius: 8px 8px 0 0;
}

.tab-content {
    background: white;
    padding: 20px;
    border-radius: 0 0 8px 8px;
    min-height: 400px;
}

.config-panel, .build-panel {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    height: 100%;
}

.column-item {
    padding: 8px 12px;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    margin-bottom: 5px;
    cursor: pointer;
    transition: all 0.2s;
}

.column-item:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.selected-columns {
    min-height: 200px;
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 15px;
}

.selected-column-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 12px;
    background: #e3f2fd;
    border-radius: 4px;
    margin-bottom: 5px;
}

.empty-state {
    text-align: center;
    color: #6c757d;
    padding: 40px;
}

.status-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 10px 15px;
    border-radius: 8px;
    margin-top: 20px;
}

.dark-theme {
    background: #2d3748;
    color: white;
}

.dark-theme .config-panel,
.dark-theme .build-panel,
.dark-theme .builder-header,
.dark-theme .tab-content,
.dark-theme .status-bar {
    background: #4a5568;
    color: white;
}
</style>
