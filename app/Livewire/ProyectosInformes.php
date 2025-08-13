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
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProyectosInformes extends Component
{
    use WithPagination, WithFileUploads;

    // Propiedades de filtro y búsqueda
    public $search = '';
    public $filtroEstado = '';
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
    public $fecha_informe = '';

    // Datos para los selects
    public $cumplimientosDisponibles = [];

    protected $rules = [
        'id_cumplimiento' => 'required|exists:cumplimiento,id',
        'mes' => 'required|string|max:20',
        'responsable' => 'nullable|string|max:255',
        'gasto' => 'nullable|numeric|min:0',
        'estado' => 'required|in:Borrador,En Progreso,Listo,Enviado',
        'comentarios' => 'nullable|string',
        'fecha_informe' => 'nullable|date',
        'informes_tecnicos' => 'nullable|file|max:10240|mimes:pdf',
        'informes_financieros' => 'nullable|file|max:10240|mimes:pdf',
    ];

    protected $messages = [
        'id_cumplimiento.required' => 'Debe seleccionar un cumplimiento.',
        'mes.required' => 'El mes es obligatorio.',
        'estado.required' => 'El estado es obligatorio.',
        'gasto.numeric' => 'El gasto debe ser un número.',
        'gasto.min' => 'El gasto no puede ser negativo.',
        'informes_tecnicos.mimes' => 'El documento técnico debe ser un archivo PDF.',
        'informes_tecnicos.max' => 'El documento técnico no puede exceder 10MB.',
        'informes_financieros.mimes' => 'El anexo financiero debe ser un archivo PDF.',
        'informes_financieros.max' => 'El anexo financiero no puede exceder 10MB.',
    ];

    public function mount()
    {
        $this->cargarCumplimientos();
        $this->fecha_informe = now()->format('Y-m-d');
    }

    public function cargarCumplimientos()
    {
        $this->cumplimientosDisponibles = ProyectoCumplimiento::with('proyecto')
            ->get()
            ->map(function ($cumplimiento) {
                return (object) [
                    'id' => $cumplimiento->id,
                    'nombre_completo' => ($cumplimiento->proyecto->titulo ?? 'Sin proyecto') . ' - ' . ($cumplimiento->titulo ?? 'Sin título')
                ];
            });
    }

    public function updated($propertyName)
    {
        // Auto-completar proyecto cuando se selecciona cumplimiento
        if ($propertyName === 'id_cumplimiento' && $this->id_cumplimiento) {
            $cumplimiento = ProyectoCumplimiento::find($this->id_cumplimiento);
            if ($cumplimiento) {
                $this->id_proyecto = $cumplimiento->id_proyecto_subvencionado;
            }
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
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        
        $this->id_cumplimiento = $this->selectedInforme->id_cumplimiento;
        $this->id_proyecto = $this->selectedInforme->id_proyecto;
        $this->mes = $this->selectedInforme->mes;
        $this->responsable = $this->selectedInforme->responsable;
        $this->gasto = $this->selectedInforme->gasto;
        $this->estado = $this->selectedInforme->estado;
        $this->comentarios = $this->selectedInforme->comentarios;
        $this->fecha_informe = $this->selectedInforme->fecha_informe;
        
        // Resetear archivos para nuevas subidas
        $this->informes_tecnicos = null;
        $this->informes_financieros = null;
        
        $this->showEditModal = true;
        $this->cerrarModalVer();
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->resetearFormulario();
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
                'fecha_informe' => $this->fecha_informe,
            ];

            // Actualizar archivos si se subieron nuevos
            if ($this->informes_tecnicos) {
                // Eliminar archivo anterior
                if ($informe->informes_tecnicos) {
                    Storage::disk('public')->delete($informe->informes_tecnicos);
                }
                $data['informes_tecnicos'] = $this->guardarArchivo($this->informes_tecnicos, $informe->carpeta_drive, 'tecnico');
            }

            if ($this->informes_financieros) {
                // Eliminar archivo anterior
                if ($informe->informes_financieros) {
                    Storage::disk('public')->delete($informe->informes_financieros);
                }
                $data['informes_financieros'] = $this->guardarArchivo($this->informes_financieros, $informe->carpeta_drive, 'financiero');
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
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->showViewModal = true;
    }

    public function verDocumentoPDF($id)
    {
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->showPdfDocumentoModal = true;
    }

    public function verAnexoPDF($id)
    {
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->showPdfAnexoModal = true;
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->showPdfDocumentoModal = false;
        $this->showPdfAnexoModal = false;
        $this->selectedInforme = null;
    }

    // === MODAL ELIMINAR ===
    public function confirmarEliminar($id, $titulo = '')
    {
        $this->selectedInforme = Informes::findOrFail($id);
        $this->showDeleteModal = true;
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
            'gasto', 'estado', 'comentarios', 'fecha_informe'
        ]);
        $this->informes_tecnicos = null;
        $this->informes_financieros = null;
        $this->selectedInforme = null;
        $this->fecha_informe = now()->format('Y-m-d');
        $this->resetValidation();
    }

    // === FILTROS Y BÚSQUEDA ===
    public function limpiarBusqueda()
    {
        $this->reset(['search', 'filtroEstado']);
        $this->resetPage();
    }

    public function limpiarFiltros()
    {
        $this->filtroEstado = '';
        $this->resetPage();
    }

    public function render()
    {
        $query = Informes::query()->with(['proyecto']);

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

        $informes = $query->orderBy($this->sortField, $this->sortDirection)
                         ->paginate(10);

        return view('livewire.proyectos-informes', [
            'informes' => $informes,
            'cumplimientosDisponibles' => $this->cumplimientosDisponibles,
        ]);
    }
}