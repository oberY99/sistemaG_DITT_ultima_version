# Requirements Document

## Introduction

El dashboard gerencial (resources/views/livewire/dashboard-gerencial.blade.php) actualmente muestra datos ficticios, hardcodeados o valores de ejemplo en lugar de consultar y mostrar datos reales de la base de datos del módulo de transferencia tecnológica. El problema específico es que los KPIs, gráficos y métricas no reflejan la información real almacenada en las tablas del sistema.

## Requirements

### Requirement 1

**User Story:** Como administrador del sistema, quiero que el dashboard gerencial reemplace todos los datos ficticios con consultas reales a la base de datos, para que refleje el estado actual del módulo de transferencia tecnológica.

#### Acceptance Criteria

1. WHEN el componente DashboardGerencial se carga THEN el sistema SHALL eliminar todos los valores hardcodeados y consultar datos reales de las tablas
2. WHEN se muestran los KPIs de transferencia THEN el sistema SHALL calcular valores reales desde transferencia_tecnologica en lugar de usar valores como "4", "1", "3"
3. WHEN se visualiza el total de transferencias THEN el sistema SHALL contar registros reales de la tabla transferencia_tecnologica
4. WHEN se muestran transferencias activas/inactivas THEN el sistema SHALL filtrar por el campo estado real de la base de datos

### Requirement 2

**User Story:** Como usuario del dashboard, quiero que los datos de spin-offs y startups provengan de consultas reales a la base de datos, para que no vea números inventados.

#### Acceptance Criteria

1. WHEN se muestra "Spin-Offs / Startups" THEN el sistema SHALL contar registros reales de la tabla spin_offs en lugar de mostrar "4"
2. WHEN se visualiza "constituidas" THEN el sistema SHALL filtrar spin_offs por estado constituida desde la base de datos
3. WHEN se calculan empresas de base tecnológica THEN el sistema SHALL usar COUNT() real de registros existentes
4. WHEN no existen registros THEN el sistema SHALL mostrar 0 basado en consulta real, no valores predeterminados

### Requirement 3

**User Story:** Como analista de datos, quiero que los gráficos muestren distribuciones reales basadas en consultas SQL, para que no vea gráficos con datos inventados.

#### Acceptance Criteria

1. WHEN se genera el gráfico "TRANSFERENCIAS TECNOLÓGICAS REALIZADAS" THEN el sistema SHALL consultar tipos reales (Comercial, No Comercial, Generación de Empresas de Base Tecnológica) de la base de datos
2. WHEN se muestra la distribución por modalidad THEN el sistema SHALL usar GROUP BY en consultas reales para calcular porcentajes
3. WHEN se visualizan niveles TRL THEN el sistema SHALL consultar la tabla niveles_trl real en lugar de mostrar datos ficticios
4. WHEN se cargan datos para gráficos THEN el sistema SHALL pasar arrays reales al JavaScript, no datos hardcodeados

### Requirement 4

**User Story:** Como gerente de transferencia tecnológica, quiero que los valores económicos y empleos mostrados sean calculados desde la base de datos real, para que no vea "S/ 0.00" o números inventados.

#### Acceptance Criteria

1. WHEN se muestra "Valor Económico" THEN el sistema SHALL usar SUM() de campos valor_economico reales de transferencias
2. WHEN se visualizan "Empleos generados" THEN el sistema SHALL sumar empleos_generados reales de la base de datos
3. WHEN se muestran "Contratos 2025" THEN el sistema SHALL filtrar por año actual usando WHERE YEAR() en consulta real
4. WHEN no hay registros con valor económico THEN el sistema SHALL mostrar resultado real de SUM() (que puede ser NULL o 0)

### Requirement 5

**User Story:** Como usuario del sistema, quiero que los filtros del dashboard funcionen con datos reales, para que pueda analizar información específica por período y área.

#### Acceptance Criteria

1. WHEN se aplica un filtro de rango temporal THEN el sistema SHALL filtrar los datos reales según el período seleccionado
2. WHEN se selecciona un filtro por área THEN el sistema SHALL mostrar solo los datos correspondientes a esa área específica
3. WHEN se combinan múltiples filtros THEN el sistema SHALL aplicar todos los filtros a los datos reales simultáneamente
4. WHEN se remueven los filtros THEN el sistema SHALL volver a mostrar todos los datos reales disponibles

### Requirement 6

**User Story:** Como desarrollador del sistema, quiero que el componente DashboardGerencial.php use modelos Eloquent reales, para que elimine completamente los datos hardcodeados.

#### Acceptance Criteria

1. WHEN el método mount() se ejecuta THEN el sistema SHALL reemplazar arrays ficticios con consultas a modelos TransferenciaTecnologica, SpinOff, NivelTrl
2. WHEN se calculan KPIs THEN el sistema SHALL usar métodos como TransferenciaTecnologica::count(), ::where()->count() en lugar de valores fijos
3. WHEN se preparan datos para gráficos THEN el sistema SHALL usar consultas con groupBy(), selectRaw() para obtener distribuciones reales
4. WHEN ocurren errores de consulta THEN el sistema SHALL manejar excepciones apropiadamente sin mostrar datos ficticios por defecto
