# Requirements Document

## Introduction

El dashboard gerencial tiene implementado un servicio de datos (DashboardDataService) que obtiene correctamente datos reales de la base de datos (6 transferencias tecnológicas, 4 spin-offs, etc.), pero la vista del dashboard no está mostrando estos datos reales. En su lugar, sigue mostrando valores por defecto o datos ficticios. El problema específico es la desconexión entre el servicio de datos funcional y la visualización en el componente Livewire.

## Requirements

### Requirement 1

**User Story:** Como administrador del sistema, quiero que el dashboard gerencial muestre los datos reales que ya están siendo obtenidos correctamente por el DashboardDataService, para que vea la información verdadera del módulo de transferencia tecnológica.

#### Acceptance Criteria

1. WHEN el dashboard se carga THEN el sistema SHALL mostrar "6" como total de transferencias tecnológicas (no valores por defecto)
2. WHEN se visualizan transferencias activas THEN el sistema SHALL mostrar "1" activa y "5" inactivas (datos reales del servicio)
3. WHEN se muestran spin-offs THEN el sistema SHALL mostrar "4" spin-offs totales (datos reales del servicio)
4. WHEN se cargan los KPIs THEN el sistema SHALL usar los datos del DashboardDataService sin valores de fallback ficticios

### Requirement 2

**User Story:** Como usuario del dashboard, quiero que los gráficos de transferencias tecnológicas muestren las distribuciones reales basadas en los datos del servicio, para que no vea gráficos con información inventada.

#### Acceptance Criteria

1. WHEN se genera el gráfico "TRANSFERENCIAS TECNOLÓGICAS REALIZADAS" THEN el sistema SHALL usar los datos reales de modalidades de la base de datos
2. WHEN se muestra la distribución por tipo THEN el sistema SHALL reflejar las modalidades reales (Licencias, Consultoría, Spin-off)
3. WHEN se cargan datos para Chart.js THEN el sistema SHALL pasar arrays con datos reales del servicio, no valores hardcodeados
4. WHEN no hay datos para una categoría THEN el sistema SHALL mostrar 0 basado en consulta real, no valores inventados

### Requirement 3

**User Story:** Como desarrollador del sistema, quiero que el componente DashboardGerencial.php use correctamente el DashboardDataService sin valores de fallback ficticios, para que elimine completamente la desconexión entre servicio y vista.

#### Acceptance Criteria

1. WHEN el método cargarKPIsTransferencia() se ejecuta THEN el sistema SHALL usar únicamente los datos del DashboardDataService
2. WHEN ocurre un error en el servicio THEN el sistema SHALL mostrar valores reales de error (0, "No disponible") no datos ficticios por defecto
3. WHEN se inicializa el componente THEN el sistema SHALL cargar datos reales sin usar valores de fallback como "?? 4", "?? 1"
4. WHEN se actualizan los filtros THEN el sistema SHALL refrescar con datos reales filtrados del servicio

### Requirement 4

**User Story:** Como usuario del sistema, quiero que el dashboard responda correctamente a los filtros aplicados mostrando datos reales filtrados, para que pueda analizar información específica por período.

#### Acceptance Criteria

1. WHEN se aplica un filtro temporal THEN el sistema SHALL mostrar datos reales filtrados por el período seleccionado
2. WHEN se selecciona un filtro por área THEN el sistema SHALL mostrar solo datos reales correspondientes a esa área
3. WHEN se combinan filtros THEN el sistema SHALL aplicar todos los filtros a los datos reales simultáneamente
4. WHEN se remueven filtros THEN el sistema SHALL volver a mostrar todos los datos reales disponibles

### Requirement 5

**User Story:** Como administrador del sistema, quiero que el dashboard mantenga su diseño profesional y animaciones mientras muestra datos reales, para que tenga una experiencia visual excelente con información verdadera.

#### Acceptance Criteria

1. WHEN se cargan datos reales THEN el sistema SHALL mantener todas las animaciones counter-value funcionando
2. WHEN se muestran gráficos con datos reales THEN el sistema SHALL preservar colores profesionales y transiciones
3. WHEN se actualiza la información THEN el sistema SHALL mantener el responsive design y funcionalidades UX
4. WHEN se cambia entre vistas THEN el sistema SHALL mostrar datos reales en cada sección sin perder funcionalidad visual
