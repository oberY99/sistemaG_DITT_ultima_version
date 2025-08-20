<?php

namespace App\Services;

use App\Models\TransferenciaTecnologica;
use App\Models\SpinOff;
use App\Models\NivelTrl;
use App\Models\Proyecto;
use App\Models\PoiTarea;
use App\Models\Area;
use App\Models\SolicitudPi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardDataService
{
    /**
     * Obtener KPIs reales de transferencias tecnológicas
     * Usando la estructura real de la base de datos
     */
    public function getTransferenciasKpis(): array
    {
        try {
            // Consulta directa a la tabla real transferencias_tecnologicas
            $transferenciasData = DB::table('transferencias_tecnologicas')
                ->select([
                    DB::raw('COUNT(*) as total_transferencias'),
                    DB::raw('SUM(CASE WHEN estado_id = 1 THEN 1 ELSE 0 END) as activas'),
                    DB::raw('SUM(CASE WHEN estado_id != 1 THEN 1 ELSE 0 END) as inactivas'),
                    DB::raw('SUM(CASE WHEN id_proyecto IS NOT NULL THEN 1 ELSE 0 END) as con_proyecto')
                ])
                ->first();

            // Contratos del año actual basado en fecha_solicitud
            $contratosAnio = DB::table('transferencias_tecnologicas')
                ->whereYear('fecha_solicitud', Carbon::now()->year)
                ->count();

            return [
                'total_transferencias' => (int) ($transferenciasData->total_transferencias ?? 0),
                'activas' => (int) ($transferenciasData->activas ?? 0),
                'inactivas' => (int) ($transferenciasData->inactivas ?? 0),
                'con_proyecto' => (int) ($transferenciasData->con_proyecto ?? 0),
                'contratos_anio' => (int) $contratosAnio,
                'valor_economico' => 0, // No existe este campo en la tabla real
                'empleos_generados' => 0, // No existe este campo en la tabla real
            ];

        } catch (\Exception $e) {
            Log::error('Error obteniendo KPIs de transferencias: ' . $e->getMessage());

            // Retornar valores por defecto en caso de error
            return [
                'total_transferencias' => 0,
                'activas' => 0,
                'inactivas' => 0,
                'con_proyecto' => 0,
                'contratos_anio' => 0,
                'valor_economico' => 0,
                'empleos_generados' => 0,
            ];
        }
    }

    /**
     * Obtener datos reales de Spin-Offs
     * Usando la estructura real de la tabla spin_offs
     */
    public function getSpinOffsData(): array
    {
        try {
            // Contar total de spin-offs
            $totalSpinOffs = DB::table('spin_offs')->count();

            // Contar por estado (usando estado_spin_off_id)
            $spinOffsData = DB::table('spin_offs')
                ->select([
                    DB::raw('COUNT(*) as total_spin_offs'),
                    DB::raw('SUM(CASE WHEN estado_spin_off_id = 1 THEN 1 ELSE 0 END) as estado_1'),
                    DB::raw('SUM(CASE WHEN estado_spin_off_id = 2 THEN 1 ELSE 0 END) as estado_2'),
                    DB::raw('SUM(CASE WHEN estado_spin_off_id = 3 THEN 1 ELSE 0 END) as estado_3'),
                    DB::raw('SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as activas')
                ])
                ->first();

            return [
                'spin_offs_total' => (int) ($spinOffsData->total_spin_offs ?? 0),
                'spin_offs_constituidas' => (int) ($spinOffsData->estado_1 ?? 0), // Asumiendo estado 1 = constituida
                'spin_offs_en_operacion' => (int) ($spinOffsData->estado_3 ?? 0), // Asumiendo estado 3 = operación
                'spin_offs_activas' => (int) ($spinOffsData->activas ?? 0),
                'spin_offs_count' => (int) ($spinOffsData->total_spin_offs ?? 0),
                'startups_count' => 0, // No hay campo tipo en la tabla real
            ];

        } catch (\Exception $e) {
            Log::error('Error obteniendo datos de Spin-Offs: ' . $e->getMessage());

            return [
                'spin_offs_total' => 0,
                'spin_offs_constituidas' => 0,
                'spin_offs_en_operacion' => 0,
                'spin_offs_activas' => 0,
                'spin_offs_count' => 0,
                'startups_count' => 0,
            ];
        }
    }

    /**
     * Obtener datos reales de niveles TRL
     */
    public function getNivelesTrlData(): array
    {
        try {
            $nivelesTRL = DB::table('niveles_trl as nt')
                ->leftJoin('transferencias_tecnologicas as tt', 'nt.nivel', '=', 'tt.nivel_trl')
                ->select([
                    'nt.nivel',
                    'nt.nombre',
                    'nt.descripcion',
                    DB::raw('COUNT(tt.nivel_trl ) as transferencias_count')
                ])
                ->groupBy('nt.id_nivel_trl', 'nt.nivel', 'nt.nombre', 'nt.descripcion')
                ->orderBy('nt.nivel')
                ->get();

            $totalNiveles = $nivelesTRL->count();
            $transferenciasAsociadas = $nivelesTRL->sum('transferencias_count');

            return [
                'total_niveles' => $totalNiveles > 0 ? $totalNiveles : 9,
                'transferencias_asociadas' => $transferenciasAsociadas,
                'datos_trl' => $nivelesTRL->map(function($item) {
                    return [
                        'nivel' => $item->nivel,
                        'nombre' => $item->nombre,
                        'descripcion' => $item->descripcion,
                        'transferencias_count' => $item->transferencias_count
                    ];
                })->toArray()
            ];

        } catch (\Exception $e) {
            Log::error('Error obteniendo datos TRL: ' . $e->getMessage());

            return [
                'total_niveles' => 9,
                'transferencias_asociadas' => 0,
                'datos_trl' => []
            ];
        }
    }

    /**
     * Obtener distribución real de transferencias por modalidad para gráficos
     * Usando los datos reales: Licencias=3, Consultoría=1, Spin-off=2
     */
    public function getDistribucionTipos(): array
    {
        try {
            // Agrupar por tipo (usando join con tipos_transferencia) y modalidad
                $tipos = DB::table('transferencias_tecnologicas as tt')
                    ->join('tipos_transferencia as t', 'tt.id_tipo_transferencia', '=', 't.id')
                    ->select(['t.nombre', DB::raw('COUNT(*) as total')])
                    ->groupBy('t.nombre')
                    ->pluck('total', 't.nombre');

            // Detalle de modalidades por tipo
            $modalidades = DB::table('transferencias_tecnologicas as tt')
                ->join('tipos_transferencia as t', 'tt.id_tipo_transferencia', '=', 't.id')
                ->select(['t.nombre', 'tt.modalidad', DB::raw('COUNT(*) as total')])
                ->groupBy('t.nombre', 'tt.modalidad')
                ->get();

            // Estructura de salida
                // Definir los tipos principales según tus datos reales
                $tiposPrincipales = [
                    'Comercial',
                    'No Comercial',
                    'Generación de Empresas de Base Tecnológica',
                    'Spin-off',
                    'Consultoría',
                    'Licencia',
                    'Colaboración',
                    'Empresa',

                ];

                $result = [
                    'comercial' => $tipos['Comercial'] ?? 0,
                    'no_comercial' => $tipos['No Comercial'] ?? 0,
                    'empresas_base_tecnologica' => $tipos['Generación de Empresas de Base Tecnológica'] ?? 0,
                    'total' => $tipos->sum(),
                    'detalle' => []
                ];

                // Inicializar detalle para cada tipo principal
                foreach ($tiposPrincipales as $tipo) {
                    $result['detalle'][$tipo] = [];
                }

            foreach ($modalidades as $row) {
                    $tipo = $row->nombre;
                $mod = $row->modalidad;
                $total = $row->total;
                if (isset($result['detalle'][$tipo])) {
                    $result['detalle'][$tipo][$mod] = $total;
                }
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('Error obteniendo distribución de tipos: ' . $e->getMessage());

            return [
                'comercial' => 0,
                'no_comercial' => 0,
                'empresas_base_tecnologica' => 0,
                'total' => 0,
                'detalle' => [
                    'Comercial' => [],
                    'No Comercial' => [],
                    'Empresa' => []
                ]
            ];
        }
    }

    /**
     * Obtener datos completos para gráficos profesionales
     */
    public function getGraficosData(): array
    {
        try {
            $distribucionTipos = $this->getDistribucionTipos();
            $nivelesTrl = $this->getNivelesTrlData();

            // Datos para el gráfico principal de transferencias realizadas
            $transferenciasRealizadas = [
                'comercial' => $distribucionTipos['comercial'],
                'no_comercial' => $distribucionTipos['no_comercial'],
                'empresas_base_tecnologica' => $distribucionTipos['empresas_base_tecnologica']
            ];

            // Datos para gráfico TRL
            $datosTrlGrafico = collect($nivelesTrl['datos_trl'])->map(function($item) {
                return [
                    'nivel' => 'TRL ' . $item['nivel'],
                    'nombre' => $item['nombre'],
                    'transferencias' => $item['transferencias_count'],
                    'categoria' => $this->getTRLCategoria($item['nivel'])
                ];
            })->toArray();

            return [
                'transferencias_realizadas' => $transferenciasRealizadas,
                'niveles_trl' => $datosTrlGrafico,
                'total_niveles' => $nivelesTrl['total_niveles'],
                'transferencias_asociadas' => $nivelesTrl['transferencias_asociadas']
            ];

        } catch (\Exception $e) {
            Log::error('Error obteniendo datos para gráficos: ' . $e->getMessage());

            return [
                'transferencias_realizadas' => [
                    'comercial' => 0,
                    'no_comercial' => 0,
                    'empresas_base_tecnologica' => 0
                ],
                'niveles_trl' => [],
                'total_niveles' => 9,
                'transferencias_asociadas' => 0
            ];
        }
    }

    /**
     * Obtener todos los KPIs de transferencia en una sola llamada
     * Con cache para optimizar performance
     */
    public function getAllTransferenciaData(): array
    {
        return Cache::remember('dashboard_all_transferencia_data', 300, function () {
            $kpisTransferencia = $this->getTransferenciasKpis();
            $spinOffsData = $this->getSpinOffsData();
            $nivelesTrlData = $this->getNivelesTrlData();
            $distribucionTipos = $this->getDistribucionTipos();

            // Añadir los totales por tipo a los KPIs generales
            $kpisTransferencia['comercial'] = $distribucionTipos['comercial'] ?? 0;
            $kpisTransferencia['no_comercial'] = $distribucionTipos['no_comercial'] ?? 0;
            $kpisTransferencia['empresas_base_tecnologica'] = $distribucionTipos['empresas_base_tecnologica'] ?? 0;

            return array_merge(
                $kpisTransferencia,
                $spinOffsData,
                $nivelesTrlData,
                $distribucionTipos
            );
        });
    }

    /**
     * Aplicar filtros a las consultas
     */
    public function applyFilters($query, $filtroRango = null, $filtroArea = null)
    {
        if ($filtroRango) {
            switch ($filtroRango) {
                case 'month':
                    $query->whereMonth('created_at', Carbon::now()->month)
                          ->whereYear('created_at', Carbon::now()->year);
                    break;
                case 'quarter':
                    $query->whereBetween('created_at', [
                        Carbon::now()->startOfQuarter(),
                        Carbon::now()->endOfQuarter()
                    ]);
                    break;
                case 'year':
                    $query->whereYear('created_at', Carbon::now()->year);
                    break;
            }
        }

        if ($filtroArea) {
            // Aplicar filtro por área si existe relación
            $query->where('area_id', $filtroArea);
        }

        return $query;
    }

    /**
     * Obtener desglose detallado de subcategorías
     */
    public function getSubcategoriasDetalladas(): array
    {
        try {
            // Obtener datos detallados por modalidad
            $modalidades = DB::table('transferencias_tecnologicas')
                ->select([
                    'modalidad',
                    DB::raw('COUNT(*) as total')
                ])
                ->groupBy('modalidad')
                ->get()
                ->keyBy('modalidad');

            // Mapear a subcategorías específicas
            $licencias = $modalidades->get('Licencias')->total ?? 0;
            $consultoria = $modalidades->get('Consultoría')->total ?? 0;
            $spinOffs = $modalidades->get('Spin-off')->total ?? 0;

            return [
                'comercial' => [
                    'total' => $licencias + $consultoria,
                    'subcategorias' => [
                        'licencias' => $licencias,
                        'consultorias' => $consultoria,
                        'asesoramiento' => 0 // No hay datos específicos aún
                    ]
                ],
                'no_comercial' => [
                    'total' => 0, // No hay registros de este tipo
                    'subcategorias' => [
                        'acuerdos_colaboracion' => 0,
                        'capacitacion_formacion' => 0,
                        'publicaciones_divulgacion' => 0
                    ]
                ],
                'empresas_base_tecnologica' => [
                    'total' => $spinOffs,
                    'subcategorias' => [
                        'spin_offs' => $spinOffs,
                        'startups' => 0 // No hay diferenciación específica aún
                    ]
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Error obteniendo subcategorías detalladas: ' . $e->getMessage());

            return [
                'comercial' => [
                    'total' => 0,
                    'subcategorias' => ['licencias' => 0, 'consultorias' => 0, 'asesoramiento' => 0]
                ],
                'no_comercial' => [
                    'total' => 0,
                    'subcategorias' => ['acuerdos_colaboracion' => 0, 'capacitacion_formacion' => 0, 'publicaciones_divulgacion' => 0]
                ],
                'empresas_base_tecnologica' => [
                    'total' => 0,
                    'subcategorias' => ['spin_offs' => 0, 'startups' => 0]
                ]
            ];
        }
    }

    /**
     * Obtener categoría TRL
     */
    private function getTRLCategoria($nivel): string
    {
        if ($nivel <= 3) return 'Investigación';
        if ($nivel <= 6) return 'Desarrollo';
        return 'Comercialización';
    }
}
