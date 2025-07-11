<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Informes;
use App\Models\Proyecto;
use App\Models\ProyectoCumplimiento;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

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
    public $documentos_anexos = '';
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
        'enlace_drive_principal' => 'nullable|file|max:4096|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png', // 4MB max
        'documentos_anexos.*' => 'nullable|file|max:4096|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png', // 4MB max por archivo
        'carpeta_drive' => 'nullable|string|max:500',
    ];

    public function mount()
    {
        $this->proyectosDisponibles = Proyecto::all();
        // Cargar cumplimientos con sus proyectos relacionados
        $this->cumplimientosDisponibles = ProyectoCumplimiento::with('proyecto')->activos()->get();
    }

    public function updated($propertyName)
    {
        // Si se cambia el cumplimiento, actualizar automáticamente el proyecto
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
            'comentarios', 'fecha_informe', 
            'enlace_drive_principal', 'documentos_anexos', 'carpeta_drive'
        ]);
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetValidation();
        // Limpiar archivos
        $this->enlace_drive_principal = null;
        $this->documentos_anexos = [];
    }

    public function guardarInforme()
    {
        $this->validate();

        // Crear rutas de carpetas
        $fecha = now()->format('Y-m-d');
        $informeId = (Informes::max('id') ?? 0) + 1;
        
        $rutaInformes = "documentos/informes/informe_{$fecha}_{$informeId}";
        $rutaAnexos = "documentos/anexos/anexos_{$fecha}_{$informeId}";
        
        // Crear directorios en public si no existen
        $publicInformes = public_path($rutaInformes);
        $publicAnexos = public_path($rutaAnexos);
        
        if (!file_exists($publicInformes)) {
            mkdir($publicInformes, 0755, true);
        }
        if (!file_exists($publicAnexos)) {
            mkdir($publicAnexos, 0755, true);
        }

        // Procesar archivo principal
        $rutaArchivoPrincipal = null;
        if ($this->enlace_drive_principal) {
            try {
                $nombreArchivo = time() . '_' . $this->enlace_drive_principal->getClientOriginalName();
                $rutaCompleta = $publicInformes . '/' . $nombreArchivo;
                
                // Mover archivo a public
                move_uploaded_file($this->enlace_drive_principal->getRealPath(), $rutaCompleta);
                $rutaArchivoPrincipal = $rutaInformes . '/' . $nombreArchivo;
                
                session()->flash('message', 'Archivo principal guardado: ' . $nombreArchivo);
            } catch (\Exception $e) {
                session()->flash('error', 'Error al guardar archivo principal: ' . $e->getMessage());
            }
        }

        // Procesar documentos anexos
        $rutasAnexos = [];
        if ($this->documentos_anexos && is_array($this->documentos_anexos)) {
            foreach ($this->documentos_anexos as $anexo) {
                try {
                    $nombreAnexo = time() . '_' . $anexo->getClientOriginalName();
                    $rutaCompleta = $publicAnexos . '/' . $nombreAnexo;
                    
                    // Mover archivo a public
                    move_uploaded_file($anexo->getRealPath(), $rutaCompleta);
                    $rutasAnexos[] = $rutaAnexos . '/' . $nombreAnexo;
                    
                } catch (\Exception $e) {
                    session()->flash('error', 'Error al guardar anexo: ' . $e->getMessage());
                }
            }
        }

        // Guardar en base de datos
        try {
            Informes::create([
                'id_cumplimiento' => $this->id_cumplimiento ?: null,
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
                'documentos_anexos' => implode(',', $rutasAnexos),
                'carpeta_drive' => $rutaInformes,
            ]);

            $this->cerrarModalCrear();
            session()->flash('message', 'Informe creado exitosamente. Archivos guardados en: ' . $rutaInformes);
            $this->resetPage();
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error al crear informe: ' . $e->getMessage());
        }
    }

    public function verInforme($id)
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
        // No cargar archivos como propiedades del componente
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
        // Limpiar archivos
        $this->enlace_drive_principal = null;
        $this->documentos_anexos = [];
    }

    public function actualizarInforme()
    {
        $this->validate();

        // Procesar archivos si se subieron nuevos
        $rutaArchivoPrincipal = $this->selectedInforme->enlace_drive_principal;
        $rutasAnexos = explode(',', $this->selectedInforme->documentos_anexos ?? '');

        if ($this->enlace_drive_principal) {
            $fecha = now()->format('Y-m-d');
            $informeId = $this->selectedInforme->id;
            $rutaInformes = "documentos/informes/informe_{$fecha}_{$informeId}";
            
            if (!file_exists(public_path($rutaInformes))) {
                mkdir(public_path($rutaInformes), 0755, true);
            }
            
            $nombreArchivo = time() . '_' . $this->enlace_drive_principal->getClientOriginalName();
            $this->enlace_drive_principal->storeAs($rutaInformes, $nombreArchivo, 'public');
            $rutaArchivoPrincipal = $rutaInformes . '/' . $nombreArchivo;
        }

        if ($this->documentos_anexos) {
            $fecha = now()->format('Y-m-d');
            $informeId = $this->selectedInforme->id;
            $rutaAnexos = "documentos/anexos/anexos_{$fecha}_{$informeId}";
            
            if (!file_exists(public_path($rutaAnexos))) {
                mkdir(public_path($rutaAnexos), 0755, true);
            }
            
            $nuevasRutasAnexos = [];
            foreach ($this->documentos_anexos as $anexo) {
                $nombreAnexo = time() . '_' . $anexo->getClientOriginalName();
                $anexo->storeAs($rutaAnexos, $nombreAnexo, 'public');
                $nuevasRutasAnexos[] = $rutaAnexos . '/' . $nombreAnexo;
            }
            $rutasAnexos = $nuevasRutasAnexos;
        }

        $this->selectedInforme->update([
            'id_cumplimiento' => $this->id_cumplimiento ?: null,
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
            'documentos_anexos' => is_array($rutasAnexos) ? implode(',', $rutasAnexos) : $rutasAnexos,
            'carpeta_drive' => $this->carpeta_drive,
        ]);

        $this->cerrarModalEditar();
        session()->flash('message', 'Informe actualizado exitosamente.');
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
        $this->selectedInforme->delete();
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

        // Aplicar filtros de búsqueda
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

        // Aplicar filtro de estado
        if ($this->filtroEstado) {
            $query->where('estado', $this->filtroEstado);
        }

        // Aplicar ordenamiento
        $informes = $query->orderBy($this->sortField, $this->sortDirection)
                         ->paginate(10);

        return view('livewire.proyectos-informes', [
            'informes' => $informes,
            'cumplimientosDisponibles' => $this->cumplimientosDisponibles,
        ]);
    }
}