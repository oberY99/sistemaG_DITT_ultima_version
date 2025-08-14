<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Informes;
use App\Models\Proyecto;
use App\Models\ProyectoCumplimiento;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProyectosInformes extends Component
{
    use WithPagination, WithFileUploads;

    // Propiedades de filtro y búsqueda
    public $search = '';
    public $filtroEstado = '';
    public $filtroProyecto = '';
    public $filtroCumplimiento = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';

    // Propiedades para modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showPdfDocumentoModal = false;
    public $showPdfAnexoModal = false;
    public $showDeleteModal = false;
    public $selectedInforme = null;

    // Propiedades del formulario
    public $id_cumplimiento = '';
    public $id_proyecto = '';
    public $mes = '';
    public $informes_tecnicos = null;
    public $informes_financieros = null;
    public $responsable = '';
    public $gasto = '';
    public $estado = '';
    public $comentarios = '';
    public $observaciones = '';
    public $enlace_drive_principal = '';
    public $documentos_anexos = '';
    public $id_documento_drive = '';
    public $fecha_informe = '';

    // Archivos existentes para edición
    public $archivo_tecnico_actual = '';
    public $archivo_financiero_actual = '';
    public $mantener_archivo_tecnico = true;
    public $mantener_archivo_financiero = true;

    // Datos para los selects
    public $cumplimientosDisponibles = [];
    public $proyectosDisponibles = [];

    protected $rules = [
        'id_cumplimiento' => 'required|exists:proyecto_cumplimiento,id',
        'id_proyecto' => 'required|exists:proyecto,id_proyecto', // Corregido: tabla 'proyecto' y columna 'id_proyecto'
        'mes' => 'required|string|max:20',
        'responsable' => 'nullable|string|max:255',
        'gasto' => 'nullable|numeric|min:0',
        'estado' => 'required|in:Borrador,En Progreso,Listo,Enviado',
        'comentarios' => 'nullable|string',
        'observaciones' => 'nullable|string',
        'enlace_drive_principal' => 'nullable|url',
        'documentos_anexos' => 'nullable|string',
        'id_documento_drive' => 'nullable|string',
        'fecha_informe' => 'required|date',
        'informes_tecnicos' => 'nullable|file|max:10240|mimes:pdf',
        'informes_financieros' => 'nullable|file|max:10240|mimes:pdf',
    ];

    protected $messages = [
        'id_cumplimiento.required' => 'Debe seleccionar un cumplimiento.',
        'id_proyecto.required' => 'Debe seleccionar un proyecto.',
        'mes.required' => 'El mes es obligatorio.',
        'estado.required' => 'El estado es obligatorio.',
        'fecha_informe.required' => 'La fecha del informe es obligatoria.',
        'gasto.numeric' => 'El gasto debe ser un número.',
        'gasto.min' => 'El gasto no puede ser negativo.',
        'informes_tecnicos.mimes' => 'El documento técnico debe ser un archivo PDF.',
        'informes_tecnicos.max' => 'El documento técnico no puede exceder 10MB.',
        'informes_financieros.mimes' => 'El anexo financiero debe ser un archivo PDF.',
        'informes_financieros.max' => 'El anexo financiero no puede exceder 10MB.',
        'enlace_drive_principal.url' => 'El enlace de Drive debe ser una URL válida.',
    ];

    public function mount()
    {
        $this->cargarDatosIniciales();
        $this->fecha_informe = now()->format('Y-m-d');
    }

    public function cargarDatosIniciales()
    {
        $this->cargarCumplimientos();
        $this->cargarProyectos();
    }

    public function cargarCumplimientos()
    {
        try {
            $this->cumplimientosDisponibles = ProyectoCumplimiento::with('proyecto')
                ->get()
                ->map(function ($cumplimiento) {
                    return (object) [
                        'id' => $cumplimiento->id,
                        'nombre_completo' => ($cumplimiento->proyecto->titulo ?? 'Sin proyecto') . ' - ' . ($cumplimiento->titulo ?? 'Sin título'),
                        'id_proyecto' => $cumplimiento->id_proyecto_subvencionado,
                    ];
                });
        } catch (\Exception $e) {
            Log::error('Error al cargar cumplimientos: ' . $e->getMessage());
            session()->flash('error', 'No se pudieron cargar los cumplimientos.');
            $this->cumplimientosDisponibles = collect();
        }
    }

    public function cargarProyectos()
    {
        try {
            $this->proyectosDisponibles = Proyecto::select('id_proyecto', 'titulo') // Corregido: 'id' por 'id_proyecto'
                ->where('activo', 1)
                ->orderBy('titulo')
                ->get();
        } catch (\Exception $e) {
            Log::error('Error al cargar proyectos: ' . $e->getMessage());
            session()->flash('error', 'No se pudieron cargar los proyectos.');
            $this->proyectosDisponibles = collect();
        }
    }

    public function updated($propertyName)
    {
        // Sincronizar proyecto con cumplimiento
        if ($propertyName === 'id_cumplimiento' && $this->id_cumplimiento) {
            try {
                $cumplimiento = ProyectoCumplimiento::find($this->id_cumplimiento);
                if ($cumplimiento) {
                    $this->id_proyecto = $cumplimiento->id_proyecto_subvencionado;
                } else {
                    $this->id_proyecto = '';
                }
            } catch (\Exception $e) {
                Log::error('Error al sincronizar proyecto con cumplimiento: ' . $e->getMessage());
                session()->flash('error', 'Error al cargar proyecto relacionado.');
            }
        }

        // Sincronizar cumplimiento con proyecto
        if ($propertyName === 'id_proyecto' && $this->id_proyecto) {
            try {
                $this->cumplimientosDisponibles = ProyectoCumplimiento::where('id_proyecto_subvencionado', $this->id_proyecto)
                    ->with('proyecto')
                    ->get()
                    ->map(function ($cumplimiento) {
                        return (object) [
                            'id' => $cumplimiento->id,
                            'nombre_completo' => ($cumplimiento->proyecto->titulo ?? 'Sin proyecto') . ' - ' . ($cumplimiento->titulo ?? 'Sin título'),
                            'id_proyecto' => $cumplimiento->id_proyecto_subvencionado,
                        ];
                    });
            } catch (\Exception $e) {
                Log::error('Error al sincronizar cumplimientos con proyecto: ' . $e->getMessage());
                session()->flash('error', 'Error al cargar cumplimientos relacionados.');
            }
        }

        // Resetear página cuando cambian los filtros
        if (in_array($propertyName, ['search', 'filtroEstado', 'filtroProyecto', 'filtroCumplimiento'])) {
            $this->resetPage();
        }

        $this->validateOnly($propertyName);
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    // === MODAL CREAR ===
    public function abrirModalCrear()
    {
        $this->resetearFormulario();
        $this->showCreateModal = true;
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetearFormulario();
    }

    public function guardarInforme()
    {
        $this->validate();

        try {
            // Verificar duplicados
            $existeInforme = Informes::where('id_cumplimiento', $this->id_cumplimiento)
                ->where('mes', $this->mes)
                ->exists();

            if ($existeInforme) {
                session()->flash('error', 'Ya existe un informe para este mes en este cumplimiento.');
                return;
            }

            $data = [
                'id_cumplimiento' => $this->id_cumplimiento,
                'id_proyecto' => $this->id_proyecto,
                'mes' => $this->mes,
                'responsable' => $this->responsable,
                'gasto' => $this->gasto ?: 0,
                'estado' => $this->estado,
                'comentarios' => $this->comentarios,
                'observaciones' => $this->observaciones,
                'enlace_drive_principal' => $this->enlace_drive_principal,
                'documentos_anexos' => $this->documentos_anexos,
                'id_documento_drive' => $this->id_documento_drive,
                'fecha_informe' => $this->fecha_informe ?: now()->format('Y-m-d'),
            ];

            // Manejar archivos PDF
            $carpetaBase = $this->crearCarpetaInforme();
            $data['carpeta_drive'] = $carpetaBase;

            if ($this->informes_tecnicos) {
                $data['informes_tecnicos'] = $this->guardarArchivo($this->informes_tecnicos, $carpetaBase, 'tecnico');
            }

            if ($this->informes_financieros) {
                $data['informes_financieros'] = $this->guardarArchivo($this->informes_financieros, $carpetaBase, 'financiero');
            }

            Informes::create($data);

            $this->cerrarModalCrear();
            session()->flash('message', 'Informe creado exitosamente.');
            $this->resetPage();
        } catch (\Exception $e) {
            Log::error('Error al crear informe: ' . $e->getMessage());
            session()->flash('error', 'Error al crear informe: ' . $e->getMessage());
        }
    }

    // === MODAL EDITAR ===
    public function editarInforme($id)
    {
        try {
            $this->selectedInforme = Informes::with(['proyecto', 'cumplimiento'])->findOrFail($id);

            // Cargar datos del informe
            $this->id_cumplimiento = $this->selectedInforme->id_cumplimiento;
            $this->id_proyecto = $this->selectedInforme->id_proyecto;
            $this->mes = $this->selectedInforme->mes;
            $this->responsable = $this->selectedInforme->responsable ?? '';
            $this->gasto = $this->selectedInforme->gasto;
            $this->estado = $this->selectedInforme->estado;
            $this->comentarios = $this->selectedInforme->comentarios ?? '';
            $this->observaciones = $this->selectedInforme->observaciones ?? '';
            $this->enlace_drive_principal = $this->selectedInforme->enlace_drive_principal ?? '';
            $this->documentos_anexos = $this->selectedInforme->documentos_anexos ?? '';
            $this->id_documento_drive = $this->selectedInforme->id_documento_drive ?? '';
            $this->fecha_informe = $this->selectedInforme->fecha_informe ? Carbon::parse($this->selectedInforme->fecha_informe)->format('Y-m-d') : now()->format('Y-m-d');

            // Cargar información de archivos existentes
            $this->archivo_tecnico_actual = $this->selectedInforme->informes_tecnicos ?? '';
            $this->archivo_financiero_actual = $this->selectedInforme->informes_financieros ?? '';
            $this->mantener_archivo_tecnico = !empty($this->archivo_tecnico_actual);
            $this->mantener_archivo_financiero = !empty($this->archivo_financiero_actual);

            // Resetear archivos para nuevas subidas
            $this->informes_tecnicos = null;
            $this->informes_financieros = null;

            $this->showEditModal = true;
            $this->cerrarModalVer();
        } catch (\Exception $e) {
            Log::error('Error al cargar informe para editar: ' . $e->getMessage());
            session()->flash('error', 'Error al cargar el informe para editar.');
        }
    }

    public function eliminarArchivoTecnico()
    {
        $this->mantener_archivo_tecnico = false;
        $this->archivo_tecnico_actual = '';
        $this->informes_tecnicos = null;
    }

    public function eliminarArchivoFinanciero()
    {
        $this->mantener_archivo_financiero = false;
        $this->archivo_financiero_actual = '';
        $this->informes_financieros = null;
    }

    public function actualizarInforme()
    {
        $this->validate();

        try {
            $informe = $this->selectedInforme;

            $data = [
                'id_cumplimiento' => $this->id_cumplimiento,
                'id_proyecto' => $this->id_proyecto,
                'mes' => $this->mes,
                'responsable' => $this->responsable,
                'gasto' => $this->gasto ?: 0,
                'estado' => $this->estado,
                'comentarios' => $this->comentarios,
                'observaciones' => $this->observaciones,
                'enlace_drive_principal' => $this->enlace_drive_principal,
                'documentos_anexos' => $this->documentos_anexos,
                'id_documento_drive' => $this->id_documento_drive,
                'fecha_informe' => $this->fecha_informe,
            ];

            // Manejar archivo técnico
            if ($this->informes_tecnicos) {
                if ($informe->informes_tecnicos) {
                    Storage::disk('public')->delete($informe->informes_tecnicos);
                }
                $data['informes_tecnicos'] = $this->guardarArchivo($this->informes_tecnicos, $informe->carpeta_drive, 'tecnico');
            } elseif (!$this->mantener_archivo_tecnico && $informe->informes_tecnicos) {
                Storage::disk('public')->delete($informe->informes_tecnicos);
                $data['informes_tecnicos'] = null;
            } else {
                $data['informes_tecnicos'] = $informe->informes_tecnicos;
            }

            // Manejar archivo financiero
            if ($this->informes_financieros) {
                if ($informe->informes_financieros) {
                    Storage::disk('public')->delete($informe->informes_financieros);
                }
                $data['informes_financieros'] = $this->guardarArchivo($this->informes_financieros, $informe->carpeta_drive, 'financiero');
            } elseif (!$this->mantener_archivo_financiero && $informe->informes_financieros) {
                Storage::disk('public')->delete($informe->informes_financieros);
                $data['informes_financieros'] = null;
            } else {
                $data['informes_financieros'] = $informe->informes_financieros;
            }

            $informe->update($data);

            $this->cerrarModalEditar();
            session()->flash('message', 'Informe actualizado exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al actualizar informe: ' . $e->getMessage());
        }
    }

    // === MODAL VER ===
    public function verInforme($id)
    {
        try {
            $this->selectedInforme = Informes::with(['proyecto', 'cumplimiento'])->findOrFail($id);
            $this->showViewModal = true;
        } catch (\Exception $e) {
            Log::error('Error al cargar informe para ver: ' . $e->getMessage());
            session()->flash('error', 'Error al cargar el informe.');
        }
    }

    public function verDocumentoPDF($id)
    {
        try {
            $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
            $this->showPdfDocumentoModal = true;
        } catch (\Exception $e) {
            Log::error('Error al cargar documento PDF: ' . $e->getMessage());
            session()->flash('error', 'Error al cargar el documento PDF.');
        }
    }

    public function verAnexoPDF($id)
    {
        try {
            $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
            $this->showPdfAnexoModal = true;
        } catch (\Exception $e) {
            Log::error('Error al cargar anexo PDF: ' . $e->getMessage());
            session()->flash('error', 'Error al cargar el anexo PDF.');
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->showPdfDocumentoModal = false;
        $this->showPdfAnexoModal = false;
        $this->selectedInforme = null;
    }

    // === MODAL ELIMINAR ===
    public function confirmarEliminar($id)
    {
        try {
            $this->selectedInforme = Informes::findOrFail($id);
            $this->showDeleteModal = true;
        } catch (\Exception $e) {
            Log::error('Error al cargar informe para eliminar: ' . $e->getMessage());
            session()->flash('error', 'Error al cargar el informe para eliminar.');
        }
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedInforme = null;
    }

    public function eliminarInforme()
    {
        try {
            $informe = $this->selectedInforme;

            // Eliminar archivos
            if ($informe->informes_tecnicos) {
                Storage::disk('public')->delete($informe->informes_tecnicos);
            }
            if ($informe->informes_financieros) {
                Storage::disk('public')->delete($informe->informes_financieros);
            }

            // Eliminar carpeta si está vacía
            if ($informe->carpeta_drive) {
                Storage::disk('public')->deleteDirectory($informe->carpeta_drive);
            }

            $informe->delete();

            $this->cerrarModalEliminar();
            session()->flash('message', 'Informe eliminado exitosamente.');
            $this->resetPage();
        } catch (\Exception $e) {
            Log::error('Error al eliminar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al eliminar informe: ' . $e->getMessage());
        }
    }

    // === MÉTODOS AUXILIARES ===
    private function crearCarpetaInforme()
    {
        $fecha = now()->format('Y-m-d');
        $uniqueId = Str::uuid();
        $carpetaBase = "documentos/informes/informe_{$fecha}_{$uniqueId}";

        Storage::disk('public')->makeDirectory($carpetaBase);
        Storage::disk('public')->makeDirectory($carpetaBase . '/tecnico');
        Storage::disk('public')->makeDirectory($carpetaBase . '/financiero');

        return $carpetaBase;
    }

    private function guardarArchivo($archivo, $carpetaBase, $tipo)
    {
        $extension = $archivo->getClientOriginalExtension();
        $nombreArchivo = $tipo . '_' . time() . '_' . Str::random(8) . '.' . $extension;
        $rutaCompleta = $carpetaBase . '/' . $tipo . '/' . $nombreArchivo;

        Storage::disk('public')->putFileAs($carpetaBase . '/' . $tipo, $archivo, $nombreArchivo);

        return $rutaCompleta;
    }

    private function resetearFormulario()
    {
        $this->reset([
            'id_cumplimiento', 'id_proyecto', 'mes', 'responsable',
            'gasto', 'estado', 'comentarios', 'observaciones',
            'enlace_drive_principal', 'documentos_anexos', 'id_documento_drive',
            'fecha_informe', 'archivo_tecnico_actual', 'archivo_financiero_actual',
            'mantener_archivo_tecnico', 'mantener_archivo_financiero',
            'informes_tecnicos', 'informes_financieros'
        ]);
        $this->selectedInforme = null;
        $this->fecha_informe = now()->format('Y-m-d');
        $this->mantener_archivo_tecnico = true;
        $this->mantener_archivo_financiero = true;
        $this->resetValidation();
        $this->cargarDatosIniciales();
    }

    // === FILTROS Y BÚSQUEDA ===
    public function limpiarBusqueda()
    {
        $this->reset(['search', 'filtroEstado', 'filtroProyecto', 'filtroCumplimiento']);
        $this->resetPage();
    }

    public function limpiarFiltros()
    {
        $this->reset(['filtroEstado', 'filtroProyecto', 'filtroCumplimiento']);
        $this->cargarDatosIniciales();
        $this->resetPage();
    }

    public function render()
    {
        try {
            $query = Informes::query()->with(['proyecto', 'cumplimiento']);

            // Aplicar filtros de búsqueda
            if ($this->search) {
                $query->where(function ($q) {
                    $q->where('mes', 'like', "%{$this->search}%")
                      ->orWhere('responsable', 'like', "%{$this->search}%")
                      ->orWhere('estado', 'like', "%{$this->search}%")
                      ->orWhereHas('proyecto', function ($subQuery) {
                          $subQuery->where('titulo', 'like', "%{$this->search}%");
                      });
                });
            }

            // Aplicar filtro de estado
            if ($this->filtroEstado) {
                $query->where('estado', $this->filtroEstado);
            }

            // Aplicar filtro por proyecto
            if ($this->filtroProyecto) {
                $query->where('id_proyecto', $this->filtroProyecto);
            }

            // Aplicar filtro por cumplimiento
            if ($this->filtroCumplimiento) {
                $query->where('id_cumplimiento', $this->filtroCumplimiento);
            }

            $informes = $query->orderBy($this->sortField, $this->sortDirection)
                             ->paginate(10);

            return view('livewire.proyectos-informes', [
                'informes' => $informes,
                'cumplimientosDisponibles' => $this->cumplimientosDisponibles,
                'proyectosDisponibles' => $this->proyectosDisponibles,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al renderizar componente: ' . $e->getMessage());
            session()->flash('error', 'Error al cargar los informes.');
            return view('livewire.proyectos-informes', [
                'informes' => collect(),
                'cumplimientosDisponibles' => $this->cumplimientosDisponibles,
                'proyectosDisponibles' => $this->proyectosDisponibles,
            ]);
        }
    }
}