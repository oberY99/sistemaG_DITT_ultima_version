# Design Document

## Overview

El diseño mantiene toda la apariencia profesional, animaciones y funcionalidad visual del dashboard actual, pero reemplaza completamente los datos ficticios con consultas reales a la base de datos. El dashboard seguirá siendo moderno, inteligente y completo, pero mostrará información verdadera del módulo de transferencia tecnológica.

## Architecture

### Current State
- Dashboard profesional con excelente diseño visual y animaciones
- Datos ficticios: "4 transferencias", "1 activa", "3 inactivas", "S/ 0.00"
- Gráficos hermosos pero con datos inventados
- Arrays hardcodeados en lugar de consultas reales

### Target State  
- Mantener TODO el diseño profesional, animaciones y funcionalidad visual
- Reemplazar SOLO los datos ficticios con consultas reales a la base de datos
- Gráficos igual de hermosos pero con información verdadera
- Dashboard completo e inteligente con datos reales del sistema

## Components and Interfaces

### 1. DashboardGerencial Component (Livewire)

**Ubicación:** `app/Livewire/DashboardGerencial.php`

**Métodos a modificar:**
- `mount()` - Inicializar con datos reales
- `calcularKpisTransferencia()` - Nuevo método para KPIs reales
- `obtenerDatosGraficos()` - Nuevo método para datos de gráficos
- `aplicarFiltros()` - Filtros con consultas reales

**Propiedades a actualizar:**
```php
public $kpisTransferencia = []; // Calculado dinámicamente
public $datosGraficos = [];     // Desde consultas reales
public $kpisGenerales = [];     // Métricas reales del sistema
```

### 2. Database Queries Structure

**Consultas principales necesarias:**

```sql
-- Total transferencias por estado
SELECT estado, COUNT(*) as total 
FROM transferencia_tecnologica 
GROUP BY estado;

-- Spin-offs por estado de constitución
SELECT constituida, COUNT(*) as total 
FROM spin_offs 
GROUP BY constituida;

-- Transferencias por tipo
SELECT tipo, COUNT(*) as total 
FROM transferencia_tecnologica 
GROUP BY tipo;

-- Valor económico total
SELECT SUM(valor_economico) as total_valor,
       SUM(empleos_generados) as total_empleos
FROM transferencia_tecnologica 
WHERE valor_economico IS NOT NULL;

-- Contratos por año
SELECT COUNT(*) as contratos_anio
FROM transferencia_tecnologica 
WHERE YEAR(created_at) = YEAR(CURDATE());
```

### 3. Professional Data Service Layer

**Clase:** `App\Services\DashboardDataService`

```php
class DashboardDataService
{
    public function getTransferenciasKpis(): array
    {
        return [
            'total_transferencias' => TransferenciaTecnologica::count(),
            'activas' => TransferenciaTecnologica::where('estado', 'Activa')->count(),
            'inactivas' => TransferenciaTecnologica::where('estado', 'Inactiva')->count(),
            'con_proyecto' => TransferenciaTecnologica::whereNotNull('proyecto_id')->count(),
        ];
    }
    
    public function getSpinOffsData(): array
    public function getValorEconomico(): array
    public function getDistribucionTipos(): array
    public function getNivelesTrlData(): array
    public function getGraficosData(): array // Para alimentar las animaciones
}
```

## Data Models

### 1. TransferenciaTecnologica Model
```php
// Métodos a agregar/usar
public static function getKpisResumen(): array
public static function getDistribucionPorTipo(): Collection
public static function getValorEconomicoTotal(): float
public static function getEmpleosGenerados(): int
```

### 2. SpinOff Model
```php
// Métodos a agregar/usar
public static function getTotalConstituidas(): int
public static function getTotalRegistradas(): int
public static function getDistribucionEstado(): Collection
```

### 3. NivelTrl Model
```php
// Métodos a agregar/usar
public static function getDistribucionNiveles(): Collection
public static function getTransferenciasAsociadas(): int
```

## Error Handling

### 1. Database Connection Issues
- Implementar try-catch en todas las consultas
- Mostrar valores por defecto (0, "No disponible") cuando hay errores
- Log de errores para debugging

### 2. Empty Data Scenarios
- Manejar casos donde no existen registros
- Mostrar mensajes informativos en lugar de datos ficticios
- Gráficos vacíos con mensajes apropiados

### 3. Performance Considerations
- Usar consultas optimizadas con índices apropiados
- Implementar caché para consultas pesadas
- Lazy loading para datos no críticos

## Testing Strategy

### 1. Unit Tests
- Testear cada método de cálculo de KPIs
- Verificar que las consultas retornen datos correctos
- Validar manejo de casos edge (datos vacíos, errores)

### 2. Integration Tests
- Testear el componente Livewire completo
- Verificar que los filtros funcionen con datos reales
- Validar que los gráficos reciban datos correctos

### 3. Database Tests
- Usar factories para crear datos de prueba
- Testear consultas con diferentes escenarios de datos
- Verificar performance de consultas complejas

## Implementation Plan

### Professional Implementation Process:

1. **Crear DashboardDataService** - Servicio profesional para manejar todas las consultas de datos
2. **Implementar consultas inteligentes** - Métodos optimizados para cada sección del dashboard
3. **Integrar con Livewire** - Conectar el servicio con el componente manteniendo toda la funcionalidad
4. **Preservar animaciones** - Asegurar que todos los gráficos y animaciones sigan funcionando
5. **Optimizar performance** - Caché y consultas eficientes para mantener velocidad
6. **Testing completo** - Verificar que todo funcione perfectamente

### Mantener:
- Diseño visual profesional completo
- Todas las animaciones y transiciones
- Gráficos interactivos y modernos
- Funcionalidad de filtros y navegación
- Responsive design y UX excelente

## Security Considerations

- Validar todos los parámetros de filtros
- Usar consultas preparadas para evitar SQL injection
- Implementar rate limiting para consultas pesadas
- Validar permisos de acceso a datos sensibles

## Performance Metrics

- Tiempo de carga del dashboard < 2 segundos
- Consultas de KPIs < 500ms cada una
- Uso de memoria < 50MB para carga completa
- Consultas optimizadas con máximo 5 queries por vista
