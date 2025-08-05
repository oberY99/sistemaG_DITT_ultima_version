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

    public $search = '';
    public $filtroEstado = '';
    public $sortField = 'id';
    public $sortDirection = 'asc';
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showPdfDocumentoModal = false; // Nuevo modal para documento técnico
    public $showPdfAnexoModal = false;     // Nuevo modal para anexo financiero
    public $showDeleteModal = false;
    public $selectedInforme = null;

    public $id_cumplimiento = '';
    public $id_proyecto = '';
    public $mes = '';
    public $informes_tecnicos = ''; // Ahora almacena la ruta del PDF técnico
    public $informes_financieros = ''; // Ahora almacena la ruta del PDF financiero
    public $responsable = '';
    public $gasto = '';
    public $estado = '';
    public $comentarios = '';
    public $fecha_informe;
    public $carpeta_drive = '';

    public $proyectosDisponibles;
    public $cumplimientosDisponibles;

    protected $rules = [
        'id_cumplimiento' => 'required|exists:cumplimiento,id',
        'id_proyecto' => 'required|exists:proyecto,id_proyecto',
        'mes' => 'required|string|max:20',
        'informes_tecnicos' => 'nullable|file|max:4096|mimes:pdf', // Validación para PDF
        'informes_financieros' => 'nullable|file|max:4096|mimes:pdf', // Validación para PDF
        'responsable' => 'nullable|string|max:255',
        'gasto' => 'nullable|numeric|min:0',
        'estado' => 'required|in:Borrador,En Progreso,Listo,Enviado',
        'comentarios' => 'nullable|string',
        'fecha_informe' => 'nullable|date',
        'carpeta_drive' => 'nullable|string|max:500',
    ];

    public function mount()
    {
        $this->proyectosDisponibles = Proyecto::all();
        $this->cumplimientosDisponibles = ProyectoCumplimiento::with('proyecto')->activos()->get();
    }

    public function updated($propertyName)
    {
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

    public function abrirModalCrear()
    {
        $this->reset([
            'id_cumplimiento', 'id_proyecto', 'mes', 'informes_tecnicos',
            'informes_financieros', 'responsable', 'gasto', 'estado',
            'comentarios', 'fecha_informe', 'carpeta_drive'
        ]);
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetValidation();
        $this->informes_tecnicos = '';
        $this->informes_financieros = '';
    }

    public function guardarInforme()
    {
        $this->validate();

        try {
            $fecha = now()->format('Y-m-d');
            $uniqueId = Str::uuid();
            $rutaBase = "documentos/informes/informe_{$fecha}_{$uniqueId}";
            $tecnicoPath = storage_path("app/public/{$rutaBase}/tecnico");
            $financieroPath = storage_path("app/public/{$rutaBase}/financiero");

            File::makeDirectory($tecnicoPath, 0755, true, true);
            File::makeDirectory($financieroPath, 0755, true, true);

            $rutaTecnico = null;
            if ($this->informes_tecnicos && $this->informes_tecnicos->isValid()) {
                $extension = $this->informes_tecnicos->getClientOriginalExtension();
                $nombreArchivo = 'tecnico_' . time() . '_' . $uniqueId . '.' . $extension;
                $rutaTecnico = $this->informes_tecnicos->storeAs(
                    "{$rutaBase}/tecnico",
                    $nombreArchivo,
                    'public'
                );
                if (!$rutaTecnico || !File::exists(storage_path('app/public/' . $rutaTecnico))) {
                    throw new \Exception('No se pudo guardar el documento técnico.');
                }
                $rutaTecnico = str_replace('public/', '', $rutaTecnico);
            }

            $rutaFinanciero = null;
            if ($this->informes_financieros && $this->informes_financieros->isValid()) {
                $extension = $this->informes_financieros->getClientOriginalExtension();
                $nombreArchivo = 'financiero_' . time() . '_' . $uniqueId . '.' . $extension;
                $rutaFinanciero = $this->informes_financieros->storeAs(
                    "{$rutaBase}/financiero",
                    $nombreArchivo,
                    'public'
                );
                if (!$rutaFinanciero || !File::exists(storage_path('app/public/' . $rutaFinanciero))) {
                    throw new \Exception('No se pudo guardar el anexo financiero.');
                }
                $rutaFinanciero = str_replace('public/', '', $rutaFinanciero);
            }

            $informe = Informes::create([
                'id_cumplimiento' => $this->id_cumplimiento,
                'id_proyecto' => $this->id_proyecto,
                'mes' => $this->mes,
                'informes_tecnicos' => $rutaTecnico,
                'informes_financieros' => $rutaFinanciero,
                'responsable' => $this->responsable,
                'gasto' => $this->gasto,
                'estado' => $this->estado,
                'comentarios' => $this->comentarios,
                'fecha_informe' => $this->fecha_informe,
                'carpeta_drive' => $rutaBase,
            ]);

            $this->cerrarModalCrear();
            session()->flash('message', 'Informe creado exitosamente.');
            $this->resetPage();
        } catch (\Exception $e) {
            Log::error('Error al crear informe: ' . $e->getMessage());
            session()->flash('error', 'Error al crear informe: ' . $e->getMessage());
        }
    }

    public function verInforme($id)
    {
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->showViewModal = true;
        $this->showPdfDocumentoModal = false;
        $this->showPdfAnexoModal = false;
    }

    public function verDocumentoPDF($id)
    {
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->showPdfDocumentoModal = true;
        $this->showViewModal = false;
        $this->showPdfAnexoModal = false;
    }

    public function verAnexoPDF($id)
    {
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->showPdfAnexoModal = true;
        $this->showViewModal = false;
        $this->showPdfDocumentoModal = false;
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->showPdfDocumentoModal = false;
        $this->showPdfAnexoModal = false;
        $this->selectedInforme = null;
    }

    public function editarInforme($id)
    {
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->id_cumplimiento = $this->selectedInforme->id_cumplimiento;
        $this->id_proyecto = $this->selectedInforme->id_proyecto;
        $this->mes = $this->selectedInforme->mes;
        $this->informes_tecnicos = ''; // Reiniciar para subir nuevo archivo
        $this->informes_financieros = ''; // Reiniciar para subir nuevo archivo
        $this->responsable = $this->selectedInforme->responsable;
        $this->gasto = $this->selectedInforme->gasto;
        $this->estado = $this->selectedInforme->estado;
        $this->comentarios = $this->selectedInforme->comentarios;
        $this->fecha_informe = $this->selectedInforme->fecha_informe;
        $this->carpeta_drive = $this->selectedInforme->carpeta_drive;
        $this->showEditModal = true;
        $this->showViewModal = false;
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedInforme = null;
        $this->resetValidation();
        $this->informes_tecnicos = '';
        $this->informes_financieros = '';
    }

    public function actualizarInforme()
    {
        $this->validate();

        try {
            $informe = $this->selectedInforme;
            $fullPath = storage_path("app/public/{$informe->carpeta_drive}");
            $tecnicoPath = "{$fullPath}/tecnico";
            $financieroPath = "{$fullPath}/financiero";

            File::makeDirectory($tecnicoPath, 0755, true, true);
            File::makeDirectory($financieroPath, 0755, true, true);

            $rutaTecnico = $informe->informes_tecnicos;
            if ($this->informes_tecnicos && $this->informes_tecnicos->isValid()) {
                if ($rutaTecnico) {
                    Storage::delete('public/' . $rutaTecnico);
                }
                $extension = $this->informes_tecnicos->getClientOriginalExtension();
                $nombreArchivo = 'tecnico_' . time() . '_' . Str::random(10) . '.' . $extension;
                $rutaTecnico = $this->informes_tecnicos->storeAs(
                    "{$informe->carpeta_drive}/tecnico",
                    $nombreArchivo,
                    'public'
                );
                if ($rutaTecnico) {
                    $rutaTecnico = str_replace('public/', '', $rutaTecnico);
                } else {
                    throw new \Exception('No se pudo guardar el documento técnico.');
                }
            }

            $rutaFinanciero = $informe->informes_financieros;
            if ($this->informes_financieros && $this->informes_financieros->isValid()) {
                if ($rutaFinanciero) {
                    Storage::delete('public/' . $rutaFinanciero);
                }
                $extension = $this->informes_financieros->getClientOriginalExtension();
                $nombreArchivo = 'financiero_' . time() . '_' . Str::random(10) . '.' . $extension;
                $rutaFinanciero = $this->informes_financieros->storeAs(
                    "{$informe->carpeta_drive}/financiero",
                    $nombreArchivo,
                    'public'
                );
                if ($rutaFinanciero) {
                    $rutaFinanciero = str_replace('public/', '', $rutaFinanciero);
                } else {
                    throw new \Exception('No se pudo guardar el anexo financiero.');
                }
            }

            $informe->update([
                'id_cumplimiento' => $this->id_cumplimiento,
                'id_proyecto' => $this->id_proyecto,
                'mes' => $this->mes,
                'informes_tecnicos' => $rutaTecnico,
                'informes_financieros' => $rutaFinanciero,
                'responsable' => $this->responsable,
                'gasto' => $this->gasto,
                'estado' => $this->estado,
                'comentarios' => $this->comentarios,
                'fecha_informe' => $this->fecha_informe,
                'carpeta_drive' => $informe->carpeta_drive,
            ]);

            $this->cerrarModalEditar();
            session()->flash('message', 'Informe actualizado exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al actualizar informe: ' . $e->getMessage());
        }
    }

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
            if ($informe->informes_tecnicos) {
                Storage::delete('public/' . $informe->informes_tecnicos);
            }
            if ($informe->informes_financieros) {
                Storage::delete('public/' . $informe->informes_financieros);
            }
            Storage::deleteDirectory('public/' . $informe->carpeta_drive);
            $informe->delete();
            $this->cerrarModalEliminar();
            session()->flash('message', 'Informe eliminado exitosamente.');
            $this->resetPage();
        } catch (\Exception $e) {
            Log::error('Error al eliminar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al eliminar informe: ' . $e->getMessage());
        }
    }

    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->filtroEstado = '';
        $this->resetPage();
    }

    public function limpiarFiltros()
    {
        $this->filtroEstado = '';
        $this->resetPage();
    }

    public function render()
    {
        $query = Informes::query()->with('proyecto');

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