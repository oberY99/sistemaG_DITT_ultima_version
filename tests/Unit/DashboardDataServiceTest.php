<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\DashboardDataService;
use App\Models\TransferenciaTecnologica;
use App\Models\SpinOff;
use App\Models\NivelTrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class DashboardDataServiceTest extends TestCase
{
    use RefreshDatabase;

    protected DashboardDataService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DashboardDataService();
    }

    /** @test */
    public function it_returns_transferencias_kpis_structure()
    {
        $kpis = $this->service->getTransferenciasKpis();

        $this->assertIsArray($kpis);
        $this->assertArrayHasKey('total_transferencias', $kpis);
        $this->assertArrayHasKey('activas', $kpis);
        $this->assertArrayHasKey('inactivas', $kpis);
        $this->assertArrayHasKey('con_proyecto', $kpis);
        $this->assertArrayHasKey('valor_economico', $kpis);
        $this->assertArrayHasKey('empleos_generados', $kpis);
    }

    /** @test */
    public function it_returns_spin_offs_data_structure()
    {
        $data = $this->service->getSpinOffsData();

        $this->assertIsArray($data);
        $this->assertArrayHasKey('spin_offs_total', $data);
        $this->assertArrayHasKey('spin_offs_constituidas', $data);
        $this->assertArrayHasKey('spin_offs_en_operacion', $data);
        $this->assertArrayHasKey('spin_offs_activas', $data);
    }

    /** @test */
    public function it_returns_niveles_trl_data_structure()
    {
        $data = $this->service->getNivelesTrlData();

        $this->assertIsArray($data);
        $this->assertArrayHasKey('total_niveles', $data);
        $this->assertArrayHasKey('transferencias_asociadas', $data);
        $this->assertArrayHasKey('datos_trl', $data);
        $this->assertIsArray($data['datos_trl']);
    }

    /** @test */
    public function it_returns_distribucion_tipos_structure()
    {
        $data = $this->service->getDistribucionTipos();

        $this->assertIsArray($data);
        $this->assertArrayHasKey('comercial', $data);
        $this->assertArrayHasKey('no_comercial', $data);
        $this->assertArrayHasKey('empresas_base_tecnologica', $data);
        $this->assertArrayHasKey('total', $data);
    }

    /** @test */
    public function it_returns_graficos_data_structure()
    {
        $data = $this->service->getGraficosData();

        $this->assertIsArray($data);
        $this->assertArrayHasKey('transferencias_realizadas', $data);
        $this->assertArrayHasKey('niveles_trl', $data);
        $this->assertArrayHasKey('total_niveles', $data);
        $this->assertArrayHasKey('transferencias_asociadas', $data);
    }

    /** @test */
    public function it_handles_database_errors_gracefully()
    {
        // Simular error de base de datos desconectando
        DB::disconnect();

        $kpis = $this->service->getTransferenciasKpis();

        // Debe retornar estructura válida con valores por defecto
        $this->assertIsArray($kpis);
        $this->assertEquals(0, $kpis['total_transferencias']);
        $this->assertEquals(0, $kpis['activas']);
        $this->assertEquals(0, $kpis['valor_economico']);
    }

    /** @test */
    public function it_returns_all_transferencia_data_structure()
    {
        $data = $this->service->getAllTransferenciaData();

        $this->assertIsArray($data);

        // Verificar que incluye datos de transferencias
        $this->assertArrayHasKey('total_transferencias', $data);
        $this->assertArrayHasKey('activas', $data);

        // Verificar que incluye datos de spin-offs
        $this->assertArrayHasKey('spin_offs_total', $data);
        $this->assertArrayHasKey('spin_offs_constituidas', $data);

        // Verificar que incluye datos TRL
        $this->assertArrayHasKey('total_niveles', $data);
        $this->assertArrayHasKey('transferencias_asociadas', $data);

        // Verificar que incluye distribución de tipos
        $this->assertArrayHasKey('comercial', $data);
        $this->assertArrayHasKey('no_comercial', $data);
        $this->assertArrayHasKey('empresas_base_tecnologica', $data);
    }

    /** @test */
    public function all_numeric_values_are_non_negative()
    {
        $data = $this->service->getAllTransferenciaData();

        $numericFields = [
            'total_transferencias', 'activas', 'inactivas', 'con_proyecto',
            'spin_offs_total', 'spin_offs_constituidas', 'spin_offs_en_operacion',
            'valor_economico', 'empleos_generados', 'total_niveles',
            'transferencias_asociadas', 'comercial', 'no_comercial', 'empresas_base_tecnologica'
        ];

        foreach ($numericFields as $field) {
            if (isset($data[$field])) {
                $this->assertGreaterThanOrEqual(0, $data[$field], "El campo {$field} debe ser no negativo");
                $this->assertIsNumeric($data[$field], "El campo {$field} debe ser numérico");
            }
        }
    }
}
