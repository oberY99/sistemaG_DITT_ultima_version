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
    public $showDeleteModal = false;
    public $selectedInforme = null;

    // Propiedades según tu estructura real de BD
    public $id_cumplimiento = '';
    public $id_proyecto = '';
    public $mes = '';
    public $informes_tecnicos = '';
    public $informes_financieros = '';
    public $responsable = '';
    public $gasto = '';
    public $estado = '';
    public $comentarios = '';
    public $observaciones = '';
    public $fecha_informe;
    public $enlace_drive_principal = '';
    public $documentos_anexos = [];
    public $carpeta_drive = '';

    public $proyectosDisponibles;
    public $cumplimientosDisponibles;

    protected $rules = [
        'id_cumplimiento' => 'required|exists:cumplimiento,id',
        'id_proyecto' => 'required|exists:proyecto,id_proyecto',
        'mes' => 'required|string|max:20',
        'informes_tecnicos' => 'nullable|string',
        'informes_financieros' => 'nullable|string',
        'responsable' => 'nullable|string|max:255',
        'gasto' => 'nullable|numeric|min:0',
        'estado' => 'required|in:Borrador,En Progreso,Listo,Enviado',
        'comentarios' => 'nullable|string',
        'fecha_informe' => 'nullable|date',
        'enlace_drive_principal' => 'nullable|file|max:4096|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png',
        'documentos_anexos.*' => 'nullable|file|max:4096|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png',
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
            'comentarios', 'fecha_informe', 'enlace_drive_principal', 
            'documentos_anexos', 'carpeta_drive'
        ]);
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetValidation();
        $this->enlace_drive_principal = null;
        $this->documentos_anexos = [];
    }

    public function guardarInforme()
    {
        $this->validate();

        $fecha = now()->format('Y-m-d');
        $informeId = (Informes::max('id') ?? 0) + 1;
        $rutaBase = "documentos/informes/informe_{$fecha}_{$informeId}";
        $fullPath = storage_path("app/public/{$rutaBase}");

        // Crear la carpeta si no existe con permisos adecuados
        if (!File::exists($fullPath)) {
            File::makeDirectory($fullPath, 0777, true);
            File::makeDirectory("{$fullPath}/principal", 0777, true);
            File::makeDirectory("{$fullPath}/anexos", 0777, true);
            Log::info('Carpeta creada: ' . $fullPath);
        }

        // Procesar archivo principal con depuración mejorada
        $rutaArchivoPrincipal = null;
        if ($this->enlace_drive_principal) {
            try {
                $rutaArchivoPrincipal = $this->enlace_drive_principal->store("public/{$rutaBase}/principal");
                if ($rutaArchivoPrincipal) {
                    $rutaArchivoPrincipal = str_replace('public/', '', $rutaArchivoPrincipal);
                    Log::info('Archivo principal guardado en: ' . $rutaArchivoPrincipal);
                } else {
                    Log::error('Fallo al guardar el archivo principal. Ruta base: ' . $rutaBase . '. Error: ' . json_encode(error_get_last()));
                }
            } catch (\Exception $e) {
                Log::error('Excepción al guardar archivo principal: ' . $e->getMessage());
                session()->flash('error', 'Error al subir el archivo principal: ' . $e->getMessage());
                return;
            }
        }

        // Procesar documentos anexos con depuración mejorada
        $rutasAnexos = [];
        if ($this->documentos_anexos && is_array($this->documentos_anexos)) {
            foreach ($this->documentos_anexos as $anexo) {
                try {
                    $rutaAnexo = $anexo->store("public/{$rutaBase}/anexos");
                    if ($rutaAnexo) {
                        $rutaAnexo = str_replace('public/', '', $rutaAnexo);
                        $rutasAnexos[] = $rutaAnexo;
                        Log::info('Anexo guardado en: ' . $rutaAnexo);
                    } else {
                        Log::error('Fallo al guardar un anexo. Ruta base: ' . $rutaBase . '. Error: ' . json_encode(error_get_last()));
                    }
                } catch (\Exception $e) {
                    Log::error('Excepción al guardar anexo: ' . $e->getMessage());
                    session()->flash('error', 'Error al subir un anexo: ' . $e->getMessage());
                    return;
                }
            }
        }

        try {
            Informes::create([
                'id_cumplimiento' => $this->id_cumplimiento,
                'id_proyecto' => $this->id_proyecto,
                'mes' => $this->mes,
                'informes_tecnicos' => $this->informes_tecnicos,
                'informes_financieros' => $this->informes_financieros,
                'responsable' => $this->responsable,
                'gasto' => $this->gasto,
                'estado' => $this->estado,
                'comentarios' => $this->comentarios,
                'fecha_informe' => $this->fecha_informe,
                'enlace_drive_principal' => $rutaArchivoPrincipal,
                'documentos_anexos' => $rutasAnexos ? implode(',', $rutasAnexos) : null,
                'carpeta_drive' => $rutaBase,
            ]);

            $this->cerrarModalCrear();
            session()->flash('message', 'Informe creado exitosamente. Archivos guardados en: ' . $rutaBase);
            $this->resetPage();
        } catch (\Exception $e) {
            session()->flash('error', 'Error al crear informe: ' . $e->getMessage());
            Log::error('Error al crear informe: ' . $e->getMessage());
        }
    }

    public function verInforme($id)
    {
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->showViewModal = true;
    }

    public function verPDF($id)
    {
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->showViewModal = true;
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedInforme = null;
    }

    public function editarInforme($id)
    {
        if ($this->showViewModal) {
            $this->showViewModal = false;
        }
        $this->selectedInforme = Informes::with('proyecto')->findOrFail($id);
        $this->id_cumplimiento = $this->selectedInforme->id_cumplimiento;
        $this->id_proyecto = $this->selectedInforme->id_proyecto;
        $this->mes = $this->selectedInforme->mes;
        $this->informes_tecnicos = $this->selectedInforme->informes_tecnicos;
        $this->informes_financieros = $this->selectedInforme->informes_financieros;
        $this->responsable = $this->selectedInforme->responsable;
        $this->gasto = $this->selectedInforme->gasto;
        $this->estado = $this->selectedInforme->estado;
        $this->comentarios = $this->selectedInforme->comentarios;
        $this->fecha_informe = $this->selectedInforme->fecha_informe;
        $this->enlace_drive_principal = null;
        $this->documentos_anexos = [];
        $this->carpeta_drive = $this->selectedInforme->carpeta_drive;
        $this->showEditModal = true;
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedInforme = null;
        $this->resetValidation();
        $this->enlace_drive_principal = null;
        $this->documentos_anexos = [];
    }

    public function actualizarInforme()
    {
        $this->validate();

        $informe = $this->selectedInforme;
        $rutaArchivoPrincipal = $informe->enlace_drive_principal;
        $rutasAnexos = $informe->documentos_anexos ? explode(',', $informe->documentos_anexos) : [];
        $fullPath = storage_path("app/public/{$informe->carpeta_drive}");

        // Crear la carpeta si no existe con permisos adecuados
        if (!File::exists($fullPath)) {
            File::makeDirectory($fullPath, 0777, true);
            File::makeDirectory("{$fullPath}/principal", 0777, true);
            File::makeDirectory("{$fullPath}/anexos", 0777, true);
            Log::info('Carpeta recreada: ' . $fullPath);
        }

        // Procesar archivo principal con depuración mejorada
        if ($this->enlace_drive_principal) {
            if ($rutaArchivoPrincipal) {
                Storage::delete('public/' . $rutaArchivoPrincipal);
            }
            try {
                $rutaArchivoPrincipal = $this->enlace_drive_principal->store("public/{$informe->carpeta_drive}/principal");
                if ($rutaArchivoPrincipal) {
                    $rutaArchivoPrincipal = str_replace('public/', '', $rutaArchivoPrincipal);
                    Log::info('Archivo principal actualizado en: ' . $rutaArchivoPrincipal);
                } else {
                    Log::error('Fallo al actualizar el archivo principal. Ruta base: ' . $informe->carpeta_drive . '. Error: ' . json_encode(error_get_last()));
                }
            } catch (\Exception $e) {
                Log::error('Excepción al actualizar archivo principal: ' . $e->getMessage());
                session()->flash('error', 'Error al subir el archivo principal: ' . $e->getMessage());
                return;
            }
        }

        // Procesar documentos anexos con depuración mejorada
        if ($this->documentos_anexos) {
            foreach ($rutasAnexos as $anexo) {
                Storage::delete('public/' . $anexo);
            }
            $nuevasRutasAnexos = [];
            foreach ($this->documentos_anexos as $anexo) {
                try {
                    $rutaAnexo = $anexo->store("public/{$informe->carpeta_drive}/anexos");
                    if ($rutaAnexo) {
                        $rutaAnexo = str_replace('public/', '', $rutaAnexo);
                        $nuevasRutasAnexos[] = $rutaAnexo;
                        Log::info('Anexo actualizado en: ' . $rutaAnexo);
                    } else {
                        Log::error('Fallo al actualizar un anexo. Ruta base: ' . $informe->carpeta_drive . '. Error: ' . json_encode(error_get_last()));
                    }
                } catch (\Exception $e) {
                    Log::error('Excepción al actualizar anexo: ' . $e->getMessage());
                    session()->flash('error', 'Error al subir un anexo: ' . $e->getMessage());
                    return;
                }
            }
            $rutasAnexos = $nuevasRutasAnexos;
        }

        try {
            $informe->update([
                'id_cumplimiento' => $this->id_cumplimiento,
                'id_proyecto' => $this->id_proyecto,
                'mes' => $this->mes,
                'informes_tecnicos' => $this->informes_tecnicos,
                'informes_financieros' => $this->informes_financieros,
                'responsable' => $this->responsable,
                'gasto' => $this->gasto,
                'estado' => $this->estado,
                'comentarios' => $this->comentarios,
                'fecha_informe' => $this->fecha_informe,
                'enlace_drive_principal' => $rutaArchivoPrincipal,
                'documentos_anexos' => $rutasAnexos ? implode(',', $rutasAnexos) : null,
                'carpeta_drive' => $informe->carpeta_drive,
            ]);

            $this->cerrarModalEditar();
            session()->flash('message', 'Informe actualizado exitosamente.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al actualizar informe: ' . $e->getMessage());
            Log::error('Error al actualizar informe: ' . $e->getMessage());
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
        $informe = $this->selectedInforme;
        if ($informe->enlace_drive_principal) {
            Storage::delete('public/' . $informe->enlace_drive_principal);
        }
        if ($informe->documentos_anexos) {
            foreach (explode(',', $informe->documentos_anexos) as $anexo) {
                Storage::delete('public/' . $anexo);
            }
        }
        $informe->delete();
        $this->cerrarModalEliminar();
        session()->flash('message', 'Informe eliminado exitosamente.');
        $this->resetPage();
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
            $query->where(function($q) {
                $q->where('mes', 'like', "%{$this->search}%")
                  ->orWhere('responsable', 'like', "%{$this->search}%")
                  ->orWhere('estado', 'like', "%{$this->search}%")
                  ->orWhere('informes_tecnicos', 'like', "%{$this->search}%")
                  ->orWhere('informes_financieros', 'like', "%{$this->search}%")
                  ->orWhereHas('proyecto', function($subQuery) {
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