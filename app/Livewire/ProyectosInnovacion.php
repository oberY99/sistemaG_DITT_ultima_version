<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Proyecto;
use App\Models\Escuela;
use App\Models\TipoProyecto;
use App\Models\EstadoProyecto;
use App\Models\LineaInvestigacion;
use App\Models\Trl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ProyectosInnovacion extends Component
{
    use WithPagination;

    // Propiedades para la tabla
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Propiedades para modales
    public $showViewModal = false;
    public $showCreateModal = false;
    public $showEditModal = false;
    
    // Proyecto seleccionado para ver/editar
    public $selectedProyecto = null;
    
    // Propiedades del formulario
    public $form = [
        'titulo' => '',
        'nombre_comercial' => '',
        'descripcion' => '',
        'problema' => '',
        'beneficiario' => '',
        'solucion' => '',
        'fecha_inicio' => '',
        'fecha_fin' => '',
        'presupuesto' => '',
        'id_escuela' => '',
        'id_tipo_proyecto' => '',
        'id_linea_investigacion' => '',
        'id_trl' => '',
    ];
    
    // Datos para selects
    public $escuelas = [];
    public $tiposProyecto = [];
    public $lineasInvestigacion = [];
    public $trls = [];

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->cargarDatosSelects();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function render()
    {
        try {
            $proyectos = Proyecto::query()
                ->with(['escuela', 'estadoProyecto', 'tipoProyecto'])
                ->where('activo', true)
                ->where(function($query) {
                    // Verificar si existe la columna id_fase antes de usarla
                    if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_fase')) {
                        $query->where('id_fase', 1);
                    }
                })
                ->when($this->search, function (Builder $query) {
                    $query->where(function ($q) {
                        $q->where('titulo', 'like', '%' . $this->search . '%')
                          ->orWhere('codigo', 'like', '%' . $this->search . '%')
                          ->orWhere('nombre_comercial', 'like', '%' . $this->search . '%')
                          ->orWhere('descripcion', 'like', '%' . $this->search . '%');
                    });
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage);

            return view('livewire.proyectos-innovacion', compact('proyectos'));
            
        } catch (\Exception $e) {
            // En caso de error, mostrar mensaje y colección vacía
            session()->flash('error', 'Error al cargar proyectos: ' . $e->getMessage());
            
            $proyectos = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]), 0, $this->perPage, 1
            );
            
            return view('livewire.proyectos-innovacion', compact('proyectos'));
        }
    }

    // MÉTODOS PARA VER PROYECTO
    public function verProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::with([
                'escuela', 
                'estadoProyecto', 
                'tipoProyecto', 
                'integrantesActivos'
            ])->find($proyectoId);
            
            if ($this->selectedProyecto) {
                $this->showViewModal = true;
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedProyecto = null;
    }

    // MÉTODOS PARA CREAR PROYECTO
    public function abrirModalCrear()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function crearProyecto()
    {
        $this->validate([
            'form.titulo' => 'required|string|max:255',
            'form.descripcion' => 'required|string',
            'form.problema' => 'required|string',
            'form.beneficiario' => 'required|string',
            'form.solucion' => 'required|string',
            'form.fecha_inicio' => 'required|date',
            'form.fecha_fin' => 'nullable|date|after:form.fecha_inicio',
            'form.presupuesto' => 'nullable|numeric|min:0',
            'form.id_escuela' => 'required|exists:escuela,id_escuela',
        ], [
            'form.titulo.required' => 'El título es obligatorio',
            'form.descripcion.required' => 'La descripción es obligatoria',
            'form.problema.required' => 'El problema es obligatorio',
            'form.beneficiario.required' => 'El beneficiario es obligatorio',
            'form.solucion.required' => 'La solución es obligatoria',
            'form.fecha_inicio.required' => 'La fecha de inicio es obligatoria',
            'form.fecha_fin.after' => 'La fecha fin debe ser posterior a la fecha de inicio',
            'form.id_escuela.required' => 'Debe seleccionar una escuela',
        ]);

        try {
            DB::beginTransaction();

            $proyecto = new Proyecto();
            $proyecto->codigo = Proyecto::generarCodigo();
            $proyecto->titulo = $this->form['titulo'];
            $proyecto->nombre_comercial = $this->form['nombre_comercial'];
            $proyecto->descripcion = $this->form['descripcion'];
            
            // Combinar problema, beneficiario y solución
            $resumen_ejecutivo = "PROBLEMA:\n" . $this->form['problema'] . "\n\n";
            $resumen_ejecutivo .= "BENEFICIARIO DIRECTO:\n" . $this->form['beneficiario'] . "\n\n";
            $resumen_ejecutivo .= "SOLUCIÓN PROPUESTA:\n" . $this->form['solucion'];
            $proyecto->resumen_ejecutivo = $resumen_ejecutivo;
            
            $proyecto->fecha_inicio = $this->form['fecha_inicio'];
            $proyecto->fecha_fin = $this->form['fecha_fin'];
            $proyecto->presupuesto = $this->form['presupuesto'] ?? 0;
            $proyecto->id_escuela = $this->form['id_escuela'];
            $proyecto->id_tipo_proyecto = $this->form['id_tipo_proyecto'];
            
            // Solo agregar estos campos si existen en la tabla
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_linea_investigacion')) {
                $proyecto->id_linea_investigacion = $this->form['id_linea_investigacion'];
            }
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_trl')) {
                $proyecto->id_trl = $this->form['id_trl'];
            }
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_fase')) {
                $proyecto->id_fase = 1; // Fase de innovación
            }
            
            // Estado por defecto
            try {
                $estadoInicial = EstadoProyecto::where('activo', true)->first();
                $proyecto->id_estado_proyecto = $estadoInicial ? $estadoInicial->id_estado_proyecto : 1;
            } catch (\Exception $e) {
                $proyecto->id_estado_proyecto = 1;
            }
            
            $proyecto->activo = true;
            $proyecto->save();

            DB::commit();

            $this->cerrarModalCrear();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto creado exitosamente. Código: ' . $proyecto->codigo
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al crear el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    // MÉTODOS PARA EDITAR PROYECTO
    public function editarProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::find($proyectoId);
            
            if ($this->selectedProyecto) {
                $this->form = [
                    'titulo' => $this->selectedProyecto->titulo,
                    'nombre_comercial' => $this->selectedProyecto->nombre_comercial,
                    'descripcion' => $this->selectedProyecto->descripcion,
                    'problema' => $this->extraerProblema($this->selectedProyecto->resumen_ejecutivo),
                    'beneficiario' => $this->extraerBeneficiario($this->selectedProyecto->resumen_ejecutivo),
                    'solucion' => $this->extraerSolucion($this->selectedProyecto->resumen_ejecutivo),
                    'fecha_inicio' => $this->selectedProyecto->fecha_inicio,
                    'fecha_fin' => $this->selectedProyecto->fecha_fin,
                    'presupuesto' => $this->selectedProyecto->presupuesto,
                    'id_escuela' => $this->selectedProyecto->id_escuela,
                    'id_tipo_proyecto' => $this->selectedProyecto->id_tipo_proyecto,
                    'id_linea_investigacion' => $this->selectedProyecto->id_linea_investigacion ?? '',
                    'id_trl' => $this->selectedProyecto->id_trl ?? '',
                ];
                
                $this->showEditModal = true;
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedProyecto = null;
        $this->resetForm();
        $this->resetValidation();
    }

    public function actualizarProyecto()
    {
        $this->validate([
            'form.titulo' => 'required|string|max:255',
            'form.descripcion' => 'required|string',
            'form.problema' => 'required|string',
            'form.beneficiario' => 'required|string',
            'form.solucion' => 'required|string',
            'form.fecha_inicio' => 'required|date',
            'form.fecha_fin' => 'nullable|date|after:form.fecha_inicio',
            'form.presupuesto' => 'nullable|numeric|min:0',
            'form.id_escuela' => 'required|exists:escuela,id_escuela',
        ]);

        try {
            DB::beginTransaction();

            $this->selectedProyecto->titulo = $this->form['titulo'];
            $this->selectedProyecto->nombre_comercial = $this->form['nombre_comercial'];
            $this->selectedProyecto->descripcion = $this->form['descripcion'];
            
            // Combinar problema, beneficiario y solución
            $resumen_ejecutivo = "PROBLEMA:\n" . $this->form['problema'] . "\n\n";
            $resumen_ejecutivo .= "BENEFICIARIO DIRECTO:\n" . $this->form['beneficiario'] . "\n\n";
            $resumen_ejecutivo .= "SOLUCIÓN PROPUESTA:\n" . $this->form['solucion'];
            $this->selectedProyecto->resumen_ejecutivo = $resumen_ejecutivo;
            
            $this->selectedProyecto->fecha_inicio = $this->form['fecha_inicio'];
            $this->selectedProyecto->fecha_fin = $this->form['fecha_fin'];
            $this->selectedProyecto->presupuesto = $this->form['presupuesto'] ?? 0;
            $this->selectedProyecto->id_escuela = $this->form['id_escuela'];
            $this->selectedProyecto->id_tipo_proyecto = $this->form['id_tipo_proyecto'];
            
            // Solo actualizar estos campos si existen en la tabla
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_linea_investigacion')) {
                $this->selectedProyecto->id_linea_investigacion = $this->form['id_linea_investigacion'];
            }
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_trl')) {
                $this->selectedProyecto->id_trl = $this->form['id_trl'];
            }
            
            $this->selectedProyecto->save();

            DB::commit();

            $this->cerrarModalEditar();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto actualizado exitosamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al actualizar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    // MÉTODOS AUXILIARES
    private function resetForm()
    {
        $this->form = [
            'titulo' => '',
            'nombre_comercial' => '',
            'descripcion' => '',
            'problema' => '',
            'beneficiario' => '',
            'solucion' => '',
            'fecha_inicio' => '',
            'fecha_fin' => '',
            'presupuesto' => '',
            'id_escuela' => '',
            'id_tipo_proyecto' => '',
            'id_linea_investigacion' => '',
            'id_trl' => '',
        ];
    }

    private function cargarDatosSelects()
    {
        try {
            // Cargar escuelas
            $this->escuelas = Escuela::where('activo', true)->orderBy('nombre')->get();
            
            // Cargar tipos de proyecto solo si la tabla existe
            try {
                if (DB::getSchemaBuilder()->hasTable('tipo_proyecto')) {
                    $this->tiposProyecto = TipoProyecto::where('activo', true)->get();
                }
            } catch (\Exception $e) {
                $this->tiposProyecto = collect([]);
            }

            // Cargar líneas de investigación solo si la tabla existe
            try {
                if (DB::getSchemaBuilder()->hasTable('linea_investigacion')) {
                    $this->lineasInvestigacion = LineaInvestigacion::orderBy('nombre')->get();
                }
            } catch (\Exception $e) {
                $this->lineasInvestigacion = collect([]);
            }

            // Cargar TRL solo si la tabla existe
            try {
                if (DB::getSchemaBuilder()->hasTable('trl')) {
                    $this->trls = Trl::orderBy('nivel')->get();
                }
            } catch (\Exception $e) {
                $this->trls = collect([]);
            }
            
        } catch (\Exception $e) {
            // Si hay error cargando datos, inicializar como colecciones vacías
            $this->escuelas = collect([]);
            $this->tiposProyecto = collect([]);
            $this->lineasInvestigacion = collect([]);
            $this->trls = collect([]);
        }
    }

    private function extraerProblema($resumen)
    {
        if (!$resumen) return '';
        $patron = '/PROBLEMA:\s*(.*?)\s*(?=BENEFICIARIO DIRECTO:|$)/s';
        preg_match($patron, $resumen, $matches);
        return isset($matches[1]) ? trim($matches[1]) : '';
    }

    private function extraerBeneficiario($resumen)
    {
        if (!$resumen) return '';
        $patron = '/BENEFICIARIO DIRECTO:\s*(.*?)\s*(?=SOLUCIÓN PROPUESTA:|$)/s';
        preg_match($patron, $resumen, $matches);
        return isset($matches[1]) ? trim($matches[1]) : '';
    }

    private function extraerSolucion($resumen)
    {
        if (!$resumen) return '';
        $patron = '/SOLUCIÓN PROPUESTA:\s*(.*?)$/s';
        preg_match($patron, $resumen, $matches);
        return isset($matches[1]) ? trim($matches[1]) : '';
    }
}