# Requirements Document

## Introduction

El dashboard gerencial tiene un gráfico principal "TRANSFERENCIAS TECNOLÓGICAS REALIZADAS" que muestra valores ficticios (350, 7523, 35) en lugar de los datos reales de la base de datos (4, 0, 2). El problema específico está en el archivo JavaScript `dashboard-professional.js` que usa valores de fallback ficticios cuando los datos reales no están disponibles. El servicio DashboardDataService funciona correctamente y devuelve datos reales, pero estos no llegan al JavaScript del gráfico.

## Requirements

### Requirement 1

**User Story:** Como administrador del sistema, quiero que el gráfico principal de transferencias tecnológicas muestre los datos reales de la base de datos (4 comercial, 0 no comercial, 2 empresas base tecnológica), para que vea información verdadera en lugar de valores ficticios.

#### Acceptance Criteria

1. WHEN el gráfico "TRANSFERENCIAS TECNOLÓGICAS REALIZADAS" se carga THEN el sistema SHALL mostrar "4" para COMERCIAL (no 350)
2. WHEN se muestra la categoría NO COMERCIAL THEN el sistema SHALL mostrar "0" (no 7523)
3. WHEN se muestra EMPRESAS DE BASE TECNOLÓGICA THEN el sistema SHALL mostrar "2" (no 35)
4. WHEN no hay datos disponibles THEN el sistema SHALL mostrar 0 en lugar de valores ficticios de fallback

### Requirement 2

**User Story:** Como desarrollador del sistema, quiero que los datos del servicio DashboardDataService lleguen correctamente al JavaScript del gráfico, para que elimine la desconexión entre backend y frontend.

#### Acceptance Criteria

1. WHEN el componente Livewire carga los datos THEN el sistema SHALL pasar los datos reales al JavaScript sin usar valores de fallback ficticios
2. WHEN se ejecuta el método cargarKPIsTransferencia() THEN el sistema SHALL hacer disponibles los datos reales en window.transferKpis
3. WHEN el JavaScript accede a transferKpis.comercial THEN el sistema SHALL devolver el valor real (4) no el fallback (350)
4. WHEN ocurre un error en la carga de datos THEN el sistema SHALL usar 0 como fallback, no valores ficticios

### Requirement 3

**User Story:** Como usuario del dashboard, quiero que el gráfico se actualice automáticamente cuando cambien los datos en la base de datos, para que siempre vea información actualizada y real.

#### Acceptance Criteria

1. WHEN se agregan nuevas transferencias tecnológicas THEN el gráfico SHALL reflejar automáticamente los nuevos totales
2. WHEN se cambia la modalidad de una transferencia THEN el gráfico SHALL actualizar las categorías correspondientes
3. WHEN se aplican filtros temporales o por área THEN el gráfico SHALL mostrar datos filtrados reales
4. WHEN se remueven filtros THEN el gráfico SHALL volver a mostrar todos los datos reales

### Requirement 4

**User Story:** Como administrador del sistema, quiero que el gráfico mantenga su diseño profesional y animaciones mientras muestra datos reales, para que tenga una experiencia visual excelente con información verdadera.

#### Acceptance Criteria

1. WHEN se cargan datos reales THEN el gráfico SHALL mantener el estilo visual profesional con fondo rojo y números grandes
2. WHEN los datos son pequeños (como 4, 0, 2) THEN el gráfico SHALL seguir siendo visualmente atractivo y legible
3. WHEN se muestran valores 0 THEN el gráfico SHALL manejar estos casos sin romper el diseño
4. WHEN se actualizan los datos THEN el gráfico SHALL mantener las animaciones y transiciones suaves

### Requirement 5

**User Story:** Como desarrollador del sistema, quiero que el código JavaScript sea robusto y maneje correctamente los casos edge, para que no se muestren valores ficticios bajo ninguna circunstancia.

#### Acceptance Criteria

1. WHEN window.transferKpis es undefined THEN el sistema SHALL usar valores 0, no valores ficticios como fallback
2. WHEN una propiedad específica (comercial, no_comercial) es undefined THEN el sistema SHALL usar 0 para esa propiedad
3. WHEN hay errores de conexión con el backend THEN el sistema SHALL mostrar 0 o un mensaje de error, no datos inventados
4. WHEN se recarga la página THEN el sistema SHALL cargar datos reales frescos sin mostrar valores ficticios temporalmente
