# Design Document

## Overview

El diseño se enfoca en corregir la desconexión específica entre los datos reales del servicio DashboardDataService y el gráfico JavaScript "TRANSFERENCIAS TECNOLÓGICAS REALIZADAS". El problema principal está en el archivo `dashboard-professional.js` que usa valores de fallback ficticios (350, 7523, 35) cuando debería mostrar datos reales (4, 0, 2). La solución implica asegurar que los datos del backend lleguen correctamente al frontend y eliminar todos los valores ficticios de fallback.

## Architecture

### Current State Analysis

-   **DashboardDataService**: ✅ Funciona correctamente, devuelve datos reales (comercial: 4, no_comercial: 0, empresas_base_tecnologica: 2)
-   **DashboardGerencial.php**: ✅ Carga datos del servicio correctamente
-   **JavaScript (dashboard-professional.js)**: ❌ Usa valores ficticios como fallback (líneas 85-89)
-   **Data Transfer**: ❌ Los datos no llegan correctamente del PHP al JavaScript

### Root Cause Analysis

```javascript
// PROBLEMA IDENTIFICADO en dashboard-professional.js líneas 85-89:
data: [
    transferKpis.comercial || 350,                    // ❌ Fallback ficticio
    transferKpis.no_comercial || 7523,               // ❌ Fallback ficticio
    transferKpis.empresas_base_tecnologica || 35     // ❌ Fallback ficticio
],
```

### Target State

-   Datos reales del servicio llegan al JavaScript sin pérdida
-   Valores de fallback son 0, nunca valores ficticios
-   Gráfico se actualiza automáticamente con datos reales
-   Diseño profesional se mantiene con cualquier volumen de datos

## Components and Interfaces

### 1. Data Transfer Layer - PHP to JavaScript

**Problema actual:**
Los datos del componente Livewire no están llegando correctamente a `window.transferKpis` en JavaScript.

**Solución:**

```php
// En DashboardGerencial.php - método render()
public function render()
{
    // ... código existente ...

    return view('livewire.dashboard-gerencial', [
        'areas' => $areas,
        'kpisTransferenciaJson' => json_encode($this->kpisTransferencia), // ✅ Pasar datos como JSON
    ]);
}
```

**En la vista Blade:**

```blade
<script>
    // ✅ Hacer datos disponibles globalmente
    window.transferKpis = @json($kpisTransferencia);

    // ✅ Log para debugging
    console.log('Datos de transferencia cargados:', window.transferKpis);
</script>
```

### 2. JavaScript Chart Configuration - Fixed Fallbacks

**Archivo:** `public/js/dashboard-professional.js`

**Cambio crítico en líneas 85-89:**

```javascript
// ❌ ANTES (valores ficticios):
data: [
    transferKpis.comercial || 350,
    transferKpis.no_comercial || 7523,
    transferKpis.empresas_base_tecnologica || 35
],

// ✅ DESPUÉS (valores reales o 0):
data: [
    transferKpis.comercial || 0,
    transferKpis.no_comercial || 0,
    transferKpis.empresas_base_tecnologica || 0
],
```

### 3. Robust Data Validation

**Implementar validación robusta:**

```javascript
function getTransferKpis() {
    // ✅ Validación robusta de datos
    const kpis = window.transferKpis || {};

    return {
        comercial: parseInt(kpis.comercial) || 0,
        no_comercial: parseInt(kpis.no_comercial) || 0,
        empresas_base_tecnologica:
            parseInt(kpis.empresas_base_tecnologica) || 0,
    };
}

function createTransferenciasRealizadasChart() {
    // ... código existente ...

    const validKpis = getTransferKpis(); // ✅ Usar datos validados

    data: {
        datasets: [
            {
                data: [
                    validKpis.comercial, // ✅ Siempre real o 0
                    validKpis.no_comercial, // ✅ Siempre real o 0
                    validKpis.empresas_base_tecnologica, // ✅ Siempre real o 0
                ],
                // ... resto de configuración
            },
        ];
    }
}
```

### 4. Dynamic Data Updates

**Implementar actualización automática:**

```javascript
// ✅ Escuchar eventos de Livewire para actualizar datos
if (typeof window.Livewire !== "undefined") {
    window.Livewire.on("kpis-transferencia-updated", function (newKpis) {
        console.log("KPIs actualizados:", newKpis);
        window.transferKpis = newKpis;

        // Recrear gráfico con nuevos datos
        createTransferenciasRealizadasChart();
    });
}
```

**En el componente PHP:**

```php
public function cargarKPIsTransferencia()
{
    // ... código existente para cargar datos ...

    // ✅ Emitir evento con datos actualizados
    $this->dispatch('kpis-transferencia-updated', $this->kpisTransferencia);
}
```

## Data Models Integration

### 1. Service Data Structure Verification

```php
// Verificar que DashboardDataService devuelve la estructura correcta
public function getAllTransferenciaData(): array
{
    return [
        'comercial' => 4,                    // ✅ Licencias (3) + Consultoría (1)
        'no_comercial' => 0,                 // ✅ No hay registros de este tipo
        'empresas_base_tecnologica' => 2,    // ✅ Spin-offs reales
        // ... otros datos
    ];
}
```

### 2. Chart Data Mapping

```javascript
// ✅ Mapeo claro de datos del servicio al gráfico
const chartDataMapping = {
    COMERCIAL: "comercial",
    "NO COMERCIAL": "no_comercial",
    "EMPRESAS DE BASE\nTECNOLÓGICA": "empresas_base_tecnologica",
};
```

## Error Handling

### 1. Graceful Degradation

```javascript
function createTransferenciasRealizadasChart() {
    try {
        const kpis = getTransferKpis();

        // ✅ Verificar que tenemos datos válidos
        if (!kpis || typeof kpis !== "object") {
            console.warn(
                "Datos de transferencia no disponibles, usando valores por defecto"
            );
            kpis = {
                comercial: 0,
                no_comercial: 0,
                empresas_base_tecnologica: 0,
            };
        }

        // ... crear gráfico con datos validados
    } catch (error) {
        console.error("Error creando gráfico de transferencias:", error);

        // ✅ Mostrar mensaje de error en lugar de datos ficticios
        showChartError(
            "transferenciasRealizadasChart",
            "Error cargando datos de transferencias"
        );
    }
}
```

### 2. Data Loading States

```javascript
// ✅ Mostrar estado de carga mientras se obtienen datos reales
function showLoadingState(chartId) {
    const canvas = document.getElementById(chartId);
    if (canvas) {
        const ctx = canvas.getContext("2d");
        ctx.fillStyle = "#6b7280";
        ctx.font = "16px Inter";
        ctx.textAlign = "center";
        ctx.fillText(
            "Cargando datos reales...",
            canvas.width / 2,
            canvas.height / 2
        );
    }
}
```

## Testing Strategy

### 1. Data Verification Tests

-   Verificar que `window.transferKpis` contiene datos reales del servicio
-   Testear que el gráfico muestra exactamente los valores del servicio
-   Validar que no se muestran valores ficticios bajo ninguna circunstancia

### 2. Edge Cases Testing

-   Datos undefined o null
-   Valores 0 en todas las categorías
-   Errores de conexión con el backend
-   Recarga de página durante carga de datos

### 3. Visual Regression Testing

-   Verificar que el gráfico se ve profesional con datos reales pequeños (4, 0, 2)
-   Testear que las animaciones funcionan con cualquier volumen de datos
-   Validar que el diseño se mantiene con valores 0

## Implementation Plan

### Phase 1: Fix JavaScript Fallbacks (Critical)

1. Cambiar valores de fallback ficticios por 0 en `dashboard-professional.js`
2. Implementar función `getTransferKpis()` con validación robusta
3. Testear que el gráfico muestra 0 cuando no hay datos

### Phase 2: Fix Data Transfer (Critical)

1. Asegurar que datos del PHP lleguen a `window.transferKpis`
2. Agregar logging para debugging de transferencia de datos
3. Implementar validación de datos en JavaScript

### Phase 3: Dynamic Updates (Important)

1. Implementar eventos Livewire para actualización automática
2. Recrear gráfico cuando cambien los datos
3. Testear con filtros y cambios en tiempo real

### Phase 4: Error Handling & Polish (Nice to have)

1. Implementar manejo robusto de errores
2. Agregar estados de carga
3. Optimizar performance y UX

## Security Considerations

-   Validar y sanitizar datos antes de pasarlos al JavaScript
-   Evitar inyección de código a través de datos del gráfico
-   Mantener logs de acceso a datos sensibles

## Performance Metrics

-   Tiempo de carga del gráfico con datos reales < 1 segundo
-   Actualización de datos en tiempo real < 500ms
-   Memoria utilizada similar a la implementación actual
-   Sin degradación visual con datos reales pequeños

## Success Criteria

✅ **Criterio principal:** El gráfico muestra 4, 0, 2 en lugar de 350, 7523, 35
✅ **Datos dinámicos:** Los números cambian cuando se modifica la base de datos
✅ **Sin ficticios:** Nunca se muestran valores inventados bajo ninguna circunstancia
✅ **Diseño profesional:** Se mantiene la apariencia visual excelente
✅ **Robustez:** Maneja errores sin mostrar datos falsos
