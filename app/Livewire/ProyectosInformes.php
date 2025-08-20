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

    // Propiedad para paginación manual
    public $page = 1;

    // Propiedades para modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showPdfDocumentoModal = false;
    public $showPdfAnexoModal = false;
    public $showDeleteModal = false;
    public $selectedInforme = null;
    
    // Nueva propiedad para el ID del informe en edición
    public $editandoInformeId = null;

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

    // Estado de carga
    public $loading = false;

    // Datos para los selects
    public $cumplimientosDisponibles = [];
    public $proyectosDisponibles = [];

    protected $rules = [
        'id_cumplimiento' => 'required|exists:cumplimiento,id',
        'id_proyecto' => 'required|exists:proyecto,id_proyecto',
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
                ->orderBy('titulo')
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
            $this->proyectosDisponibles = Proyecto::select('id_proyecto', 'titulo')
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
        if ($propertyName === 'id_cumplimiento' && $this->id_cumplimiento) {
            try {
                $cumplimiento = ProyectoCumplimiento::find($this->id_cumplimiento);
                if ($cumplimiento) {
                    $this->id_proyecto = $cumplimiento->id_proyecto_subvencionado;
                    $this->cargarCumplimientosPorProyecto($this->id_proyecto);
                } else {
                    $this->id_proyecto = '';
                }
            } catch (\Exception $e) {
                Log::error('Error al sincronizar proyecto con cumplimiento: ' . $e->getMessage());
                session()->flash('error', 'Error al cargar proyecto relacionado.');
            }
        }

        if ($propertyName === 'id_proyecto' && $this->id_proyecto) {
            try {
                $this->cargarCumplimientosPorProyecto($this->id_proyecto);
                if ($this->id_cumplimiento) {
                    $cumplimientoActual = $this->cumplimientosDisponibles->firstWhere('id', $this->id_cumplimiento);
                    if (!$cumplimientoActual) {
                        $this->id_cumplimiento = '';
                    }
                }
            } catch (\Exception $e) {
                Log::error('Error al sincronizar cumplimientos con proyecto: ' . $e->getMessage());
                session()->flash('error', 'Error al cargar cumplimientos relacionados.');
            }
        }

        if (in_array($propertyName, ['search', 'filtroEstado', 'filtroProyecto', 'filtroCumplimiento'])) {
            $this->page = 1; // Reiniciar a página 1 en filtros
        }

        if (in_array($propertyName, [
            'id_cumplimiento', 'id_proyecto', 'mes', 'estado', 'fecha_informe',
            'gasto', 'responsable', 'enlace_drive_principal'
        ])) {
            $this->validateOnly($propertyName);
        }
    }

    private function cargarCumplimientosPorProyecto($idProyecto)
    {
        try {
            $this->cumplimientosDisponibles = ProyectoCumplimiento::where('id_proyecto_subvencionado', $idProyecto)
                ->with('proyecto')
                ->orderBy('titulo')
                ->get()
                ->map(function ($cumplimiento) {
                    return (object) [
                        'id' => $cumplimiento->id,
                        'nombre_completo' => ($cumplimiento->proyecto->titulo ?? 'Sin proyecto') . ' - ' . ($cumplimiento->titulo ?? 'Sin título'),
                        'id_proyecto' => $cumplimiento->id_proyecto_subvencionado,
                    ];
                });
        } catch (\Exception $e) {
            Log::error('Error al cargar cumplimientos por proyecto: ' . $e->getMessage());
            $this->cumplimientosDisponibles = collect();
        }
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->page = 1; // Reiniciar a página 1 al ordenar
    }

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
        $this->loading = true;
        $this->validate();

        try {
            $existeInforme = Informes::where('id_cumplimiento', $this->id_cumplimiento)
                ->where('mes', $this->mes)
                ->exists();

            if ($existeInforme) {
                session()->flash('error', 'Ya existe un informe para este mes en este cumplimiento.');
                $this->loading = false;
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

            $carpetaBase = $this->crearCarpetaInforme();
            if (!$carpetaBase) {
                session()->flash('error', 'Error al crear la carpeta para el informe.');
                $this->loading = false;
                return;
            }
            $data['carpeta_drive'] = $carpetaBase;

            if ($this->informes_tecnicos) {
                $rutaTecnico = $this->guardarArchivo($this->informes_tecnicos, $carpetaBase, 'tecnico');
                if ($rutaTecnico) {
                    $data['informes_tecnicos'] = $rutaTecnico;
                } else {
                    if (Storage::disk('public')->exists($carpetaBase)) {
                        Storage::disk('public')->deleteDirectory($carpetaBase);
                    }
                    session()->flash('error', 'Error al guardar el documento técnico.');
                    $this->loading = false;
                    return;
                }
            }

            if ($this->informes_financieros) {
                $rutaFinanciero = $this->guardarArchivo($this->informes_financieros, $carpetaBase, 'financiero');
                if ($rutaFinanciero) {
                    $data['informes_financieros'] = $rutaFinanciero;
                } else {
                    if (Storage::disk('public')->exists($carpetaBase)) {
                        Storage::disk('public')->deleteDirectory($carpetaBase);
                    }
                    session()->flash('error', 'Error al guardar el anexo financiero.');
                    $this->loading = false;
                    return;
                }
            }

            $nuevoInforme = Informes::create($data);

            if ($nuevoInforme) {
                $this->cerrarModalCrear();
                session()->flash('message', 'Informe creado exitosamente.');
                $this->page = 1; // Reiniciar paginación
                $this->dispatchBrowserEvent('refresh-component');
            } else {
                if (Storage::disk('public')->exists($carpetaBase)) {
                    Storage::disk('public')->deleteDirectory($carpetaBase);
                }
                session()->flash('error', 'Error al crear el informe en la base de datos.');
            }
            $this->loading = false;
        } catch (\Exception $e) {
            Log::error('Error al crear informe: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            session()->flash('error', 'Error al crear informe: ' . $e->getMessage());
            $this->loading = false;
        }
    }

    public function editarInforme($id)
    {
        try {
            $informe = Informes::with(['proyecto', 'cumplimiento'])->find($id);
            if (!$informe) {
                session()->flash('error', 'El informe no existe.');
                return;
            }
            
            $this->editandoInformeId = $id;
            $this->selectedInforme = $informe;
            
            $this->id_cumplimiento = $informe->id_cumplimiento;
            $this->id_proyecto = $informe->id_proyecto;
            $this->mes = $informe->mes;
            $this->responsable = $informe->responsable ?? '';
            $this->gasto = $informe->gasto ?? 0;
            $this->estado = $informe->estado;
            $this->comentarios = $informe->comentarios ?? '';
            $this->observaciones = $informe->observaciones ?? '';
            $this->enlace_drive_principal = $informe->enlace_drive_principal ?? '';
            $this->documentos_anexos = $informe->documentos_anexos ?? '';
            $this->id_documento_drive = $informe->id_documento_drive ?? '';
            $this->fecha_informe = $informe->fecha_informe ? Carbon::parse($informe->fecha_informe)->format('Y-m-d') : now()->format('Y-m-d');

            $this->archivo_tecnico_actual = $informe->informes_tecnicos ?? '';
            $this->archivo_financiero_actual = $informe->informes_financieros ?? '';
            $this->mantener_archivo_tecnico = !empty($this->archivo_tecnico_actual);
            $this->mantener_archivo_financiero = !empty($this->archivo_financiero_actual);

            $this->informes_tecnicos = null;
            $this->informes_financieros = null;

            if ($this->id_proyecto) {
                $this->cargarCumplimientosPorProyecto($this->id_proyecto);
            }

            $this->showEditModal = true;
            $this->cerrarModalVer();
        } catch (\Exception $e) {
            Log::error('Error al cargar informe para editar: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            session()->flash('error', 'Error al cargar el informe para editar: ' . $e->getMessage());
        }
    }

    public function actualizarInforme()
    {
        $this->loading = true;
        $this->validate();

        try {
            if (!$this->editandoInformeId) {
                session()->flash('error', 'No se ha seleccionado ningún informe para actualizar.');
                $this->loading = false;
                return;
            }

            $informe = Informes::find($this->editandoInformeId);
            
            if (!$informe) {
                session()->flash('error', 'El informe no existe.');
                $this->loading = false;
                return;
            }

            $existeInforme = Informes::where('id_cumplimiento', $this->id_cumplimiento)
                ->where('mes', $this->mes)
                ->where('id', '!=', $informe->id)
                ->exists();

            if ($existeInforme) {
                session()->flash('error', 'Ya existe otro informe para este mes en este cumplimiento.');
                $this->loading = false;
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
                'fecha_informe' => $this->fecha_informe,
            ];

            if (!$informe->carpeta_drive || !Storage::disk('public')->exists($informe->carpeta_drive)) {
                Log::info('Creando nueva carpeta para informe existente: ' . $informe->id);
                $nuevaCarpeta = $this->crearCarpetaInforme();
                if (!$nuevaCarpeta) {
                    session()->flash('error', 'Error al crear carpeta para archivos.');
                    $this->loading = false;
                    return;
                }
                $informe->carpeta_drive = $nuevaCarpeta;
                $informe->save();
            }

            if ($this->informes_tecnicos) {
                if ($informe->informes_tecnicos && Storage::disk('public')->exists($informe->informes_tecnicos)) {
                    Storage::disk('public')->delete($informe->informes_tecnicos);
                    Log::info('Archivo técnico anterior eliminado: ' . $informe->informes_tecnicos);
                }
                
                $rutaTecnico = $this->guardarArchivo($this->informes_tecnicos, $informe->carpeta_drive, 'tecnico');
                if ($rutaTecnico) {
                    $data['informes_tecnicos'] = $rutaTecnico;
                    Log::info('Nuevo archivo técnico guardado: ' . $rutaTecnico);
                } else {
                    session()->flash('error', 'Error al guardar el documento técnico.');
                    $this->loading = false;
                    return;
                }
            } elseif (!$this->mantener_archivo_tecnico) {
                if ($informe->informes_tecnicos && Storage::disk('public')->exists($informe->informes_tecnicos)) {
                    Storage::disk('public')->delete($informe->informes_tecnicos);
                    Log::info('Archivo técnico eliminado por usuario: ' . $informe->informes_tecnicos);
                }
                $data['informes_tecnicos'] = null;
            } else {
                $data['informes_tecnicos'] = $informe->informes_tecnicos;
            }

            if ($this->informes_financieros) {
                if ($informe->informes_financieros && Storage::disk('public')->exists($informe->informes_financieros)) {
                    Storage::disk('public')->delete($informe->informes_financieros);
                    Log::info('Archivo financiero anterior eliminado: ' . $informe->informes_financieros);
                }
                
                $rutaFinanciero = $this->guardarArchivo($this->informes_financieros, $informe->carpeta_drive, 'financiero');
                if ($rutaFinanciero) {
                    $data['informes_financieros'] = $rutaFinanciero;
                    Log::info('Nuevo archivo financiero guardado: ' . $rutaFinanciero);
                } else {
                    session()->flash('error', 'Error al guardar el anexo financiero.');
                    $this->loading = false;
                    return;
                }
            } elseif (!$this->mantener_archivo_financiero) {
                if ($informe->informes_financieros && Storage::disk('public')->exists($informe->informes_financieros)) {
                    Storage::disk('public')->delete($informe->informes_financieros);
                    Log::info('Archivo financiero eliminado por usuario: ' . $informe->informes_financieros);
                }
                $data['informes_financieros'] = null;
            } else {
                $data['informes_financieros'] = $informe->informes_financieros;
            }

            $informe->update($data);

            $this->cerrarModalEditar();
            session()->flash('message', 'Informe actualizado exitosamente.');
            $this->page = 1; // Reiniciar paginación
            $this->dispatchBrowserEvent('refresh-component');
            $this->loading = false;
        } catch (\Exception $e) {
            Log::error('Error al actualizar informe: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            session()->flash('error', 'Error al actualizar informe: ' . $e->getMessage());
            $this->loading = false;
        }
    }

    // Métodos para paginación manual
    public function setPage($page)
    {
        $this->page = $page;
    }

    public function previousPage()
    {
        if ($this->page > 1) {
            $this->page--;
        }
    }

    public function nextPage()
    {
        $this->page++;
    }

    public function eliminarArchivoTecnico()
    {
        $this->mantener_archivo_tecnico = false;
        $this->archivo_tecnico_actual = '';
        $this->informes_tecnicos = null;
        $this->resetValidation(['informes_tecnicos']);
    }

    public function eliminarArchivoFinanciero()
    {
        $this->mantener_archivo_financiero = false;
        $this->archivo_financiero_actual = '';
        $this->informes_financieros = null;
        $this->resetValidation(['informes_financieros']);
    }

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
            $informe = Informes::with('proyecto')->findOrFail($id);
            $this->selectedInforme = $informe;
            
            if (!$informe->informes_tecnicos) {
                session()->flash('error', 'Este informe no tiene documento técnico.');
                return;
            }
            
            Log::info('Intentando abrir PDF técnico: ' . $informe->informes_tecnicos);
            Log::info('Archivo existe: ' . (Storage::disk('public')->exists($informe->informes_tecnicos) ? 'SÍ' : 'NO'));
            
            $this->showPdfDocumentoModal = true;
        } catch (\Exception $e) {
            Log::error('Error al cargar documento PDF: ' . $e->getMessage());
            session()->flash('error', 'Error al cargar el documento PDF: ' . $e->getMessage());
        }
    }

    public function verAnexoPDF($id)
    {
        try {
            $informe = Informes::with('proyecto')->findOrFail($id);
            $this->selectedInforme = $informe;
            
            if (!$informe->informes_financieros) {
                session()->flash('error', 'Este informe no tiene anexo financiero.');
                return;
            }
            
            Log::info('Intentando abrir PDF financiero: ' . $informe->informes_financieros);
            Log::info('Archivo existe: ' . (Storage::disk('public')->exists($informe->informes_financieros) ? 'SÍ' : 'NO'));
            
            $this->showPdfAnexoModal = true;
        } catch (\Exception $e) {
            Log::error('Error al cargar anexo PDF: ' . $e->getMessage());
            session()->flash('error', 'Error al cargar el anexo PDF: ' . $e->getMessage());
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->showPdfDocumentoModal = false;
        $this->showPdfAnexoModal = false;
        
        if (!$this->showViewModal && !$this->showPdfDocumentoModal && !$this->showPdfAnexoModal) {
            $this->selectedInforme = null;
        }
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->editandoInformeId = null;
        $this->resetearFormulario();
    }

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

            if ($informe->informes_tecnicos) {
                Storage::disk('public')->delete($informe->informes_tecnicos);
            }
            if ($informe->informes_financieros) {
                Storage::disk('public')->delete($informe->informes_financieros);
            }

            if ($informe->carpeta_drive) {
                Storage::disk('public')->deleteDirectory($informe->carpeta_drive);
            }

            $informe->delete();

            $this->cerrarModalEliminar();
            session()->flash('message', 'Informe eliminado exitosamente.');
            $this->page = 1; // Reiniciar paginación
        } catch (\Exception $e) {
            Log::error('Error al eliminar informe: ' . $e->getMessage());
            session()->flash('error', 'Error al eliminar informe: ' . $e->getMessage());
        }
    }

    private function crearCarpetaInforme()
    {
        try {
            $fecha = now()->format('Y-m-d_H-i-s');
            $uniqueId = Str::uuid();
            $carpetaBase = "documentos/informes/informe_{$fecha}_{$uniqueId}";

            Log::info('Creando estructura de carpetas: ' . $carpetaBase);

            if (!Storage::disk('public')->makeDirectory($carpetaBase)) {
                throw new \Exception('No se pudo crear la carpeta base: ' . $carpetaBase);
            }
            
            if (!Storage::disk('public')->makeDirectory($carpetaBase . '/tecnico')) {
                throw new \Exception('No se pudo crear la carpeta técnica');
            }
            
            if (!Storage::disk('public')->makeDirectory($carpetaBase . '/financiero')) {
                throw new \Exception('No se pudo crear la carpeta financiera');
            }

            Log::info('Estructura de carpetas creada exitosamente: ' . $carpetaBase);
            return $carpetaBase;
        } catch (\Exception $e) {
            Log::error('Error al crear carpeta de informe: ' . $e->getMessage());
            return null;
        }
    }

    private function guardarArchivo($archivo, $carpetaBase, $tipo)
    {
        try {
            if (!$carpetaBase) {
                throw new \Exception('Carpeta base no válida.');
            }

            if (!$archivo || !is_object($archivo)) {
                throw new \Exception('Archivo no válido.');
            }

            if (!Storage::disk('public')->exists($carpetaBase)) {
                Log::info('Carpeta base no existe, creándola: ' . $carpetaBase);
                Storage::disk('public')->makeDirectory($carpetaBase);
            }

            $rutaTipo = $carpetaBase . '/' . $tipo;
            if (!Storage::disk('public')->exists($rutaTipo)) {
                Log::info('Carpeta de tipo no existe, creándola: ' . $rutaTipo);
                Storage::disk('public')->makeDirectory($rutaTipo);
            }

            $extension = $archivo->getClientOriginalExtension();
            $nombreOriginal = pathinfo($archivo->getClientOriginalName(), PATHINFO_FILENAME);
            $nombreSeguro = Str::slug($nombreOriginal);
            $nombreArchivo = $tipo . '_' . time() . '_' . $nombreSeguro . '.' . $extension;
            
            Log::info('Intentando guardar archivo: ' . $nombreArchivo . ' en: ' . $rutaTipo);

            $stored = Storage::disk('public')->putFileAs($rutaTipo, $archivo, $nombreArchivo);
            
            if (!$stored) {
                throw new \Exception('No se pudo guardar el archivo en el disco');
            }

            $rutaCompleta = $carpetaBase . '/' . $tipo . '/' . $nombreArchivo;
            Log::info('Archivo guardado exitosamente: ' . $rutaCompleta);

            return $rutaCompleta;
        } catch (\Exception $e) {
            Log::error('Error al guardar archivo ' . $tipo . ': ' . $e->getMessage());
            Log::error('Carpeta base: ' . ($carpetaBase ?? 'null'));
            Log::error('Tipo: ' . ($tipo ?? 'null'));
            Log::error('Archivo: ' . ($archivo ? get_class($archivo) : 'null'));
            return null;
        }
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
        $this->editandoInformeId = null;
        $this->fecha_informe = now()->format('Y-m-d');
        $this->mantener_archivo_tecnico = true;
        $this->mantener_archivo_financiero = true;
        
        $this->resetValidation();
        $this->cargarDatosIniciales();
    }

    public function limpiarBusqueda()
    {
        $this->reset(['search', 'filtroEstado', 'filtroProyecto', 'filtroCumplimiento']);
        $this->page = 1; // Reiniciar paginación
    }

    public function limpiarFiltros()
    {
        $this->reset(['filtroEstado', 'filtroProyecto', 'filtroCumplimiento']);
        $this->cargarDatosIniciales();
        $this->page = 1; // Reiniciar paginación
    }

    public function render()
    {
        try {
            $query = Informes::query()->with(['proyecto', 'cumplimiento']);

            if ($this->search) {
                $query->where(function ($q) {
                    $q->where('mes', 'like', "%{$this->search}%")
                      ->orWhere('responsable', 'like', "%{$this->search}%")
                      ->orWhere('estado', 'like', "%{$this->search}%")
                      ->orWhereHas('proyecto', function ($subQuery) {
                          $subQuery->where('titulo', 'like', "%{$this->search}%");
                      })
                      ->orWhereHas('cumplimiento', function ($subQuery) {
                          $subQuery->where('titulo', 'like', "%{$this->search}%");
                      });
                });
            }

            if ($this->filtroEstado) {
                $query->where('estado', $this->filtroEstado);
            }

            if ($this->filtroProyecto) {
                $query->where('id_proyecto', $this->filtroProyecto);
            }

            if ($this->filtroCumplimiento) {
                $query->where('id_cumplimiento', $this->filtroCumplimiento);
            }

            $informes = $query->orderBy($this->sortField, $this->sortDirection)
                             ->paginate(10, ['*'], 'page', $this->page);

            return view('livewire.proyectos-informes', [
                'informes' => $informes,
                'cumplimientosDisponibles' => $this->cumplimientosDisponibles,
                'proyectosDisponibles' => $this->proyectosDisponibles,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al renderizar componente: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            session()->flash('error', 'Error al cargar los informes.');
            return view('livewire.proyectos-informes', [
                'informes' => collect(),
                'cumplimientosDisponibles' => $this->cumplimientosDisponibles,
                'proyectosDisponibles' => $this->proyectosDisponibles,
            ]);
        }
    }
}