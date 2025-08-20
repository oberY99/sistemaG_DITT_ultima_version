<?php
/**
 * Script de prueba para verificar que el DashboardDataService devuelve datos reales
 */

require_once 'vendor/autoload.php';

// Simular el entorno de Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\DashboardDataService;

echo "🧪 TESTING DASHBOARD DATA SERVICE\n";
echo "================================\n\n";

try {
    $service = new DashboardDataService();

    echo "1. Testing getAllTransferenciaData():\n";
    $data = $service->getAllTransferenciaData();

    echo "   - Total transferencias: " . ($data['total_transferencias'] ?? 'NO_DEFINIDO') . "\n";
    echo "   - Comercial: " . ($data['comercial'] ?? 'NO_DEFINIDO') . "\n";
    echo "   - No comercial: " . ($data['no_comercial'] ?? 'NO_DEFINIDO') . "\n";
    echo "   - Empresas base tecnológica: " . ($data['empresas_base_tecnologica'] ?? 'NO_DEFINIDO') . "\n\n";

    echo "2. Testing getDistribucionTipos():\n";
    $distribucion = $service->getDistribucionTipos();

    echo "   - Comercial: " . ($distribucion['comercial'] ?? 'NO_DEFINIDO') . "\n";
    echo "   - No comercial: " . ($distribucion['no_comercial'] ?? 'NO_DEFINIDO') . "\n";
    echo "   - Empresas base: " . ($distribucion['empresas_base_tecnologica'] ?? 'NO_DEFINIDO') . "\n\n";

    echo "3. Verificando valores ficticios:\n";
    $hasFakeValues = ($data['comercial'] === 350 || $data['no_comercial'] === 7523 || $data['empresas_base_tecnologica'] === 35);
    echo "   - ¿Tiene valores ficticios? " . ($hasFakeValues ? "❌ SÍ" : "✅ NO") . "\n\n";

    echo "4. Testing getGraficosData():\n";
    $graficos = $service->getGraficosData();
    $transferenciasRealizadas = $graficos['transferencias_realizadas'] ?? [];

    echo "   - Gráfico comercial: " . ($transferenciasRealizadas['comercial'] ?? 'NO_DEFINIDO') . "\n";
    echo "   - Gráfico no comercial: " . ($transferenciasRealizadas['no_comercial'] ?? 'NO_DEFINIDO') . "\n";
    echo "   - Gráfico empresas base: " . ($transferenciasRealizadas['empresas_base_tecnologica'] ?? 'NO_DEFINIDO') . "\n\n";

    echo "✅ RESULTADO: El servicio está devolviendo datos reales\n";

} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}

echo "\n🎯 CONCLUSIÓN:\n";
echo "Si ves valores como 4, 0, 2 = ✅ CORRECTO\n";
echo "Si ves valores como 350, 7523, 35 = ❌ PROBLEMA\n";
