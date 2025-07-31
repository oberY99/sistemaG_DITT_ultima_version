# Documentación del Módulo Constructor de Reportes

Este documento describe la arquitectura, el flujo de trabajo y las decisiones de diseño del módulo constructor de reportes. El objetivo es proporcionar una guía clara para el mantenimiento y futuras mejoras del sistema.

---

## 1. Flujo de Trabajo del Usuario

El flujo de selección y visualización de datos ha sido rediseñado para ser más explícito y controlado por el usuario, eliminando comportamientos automáticos que generaban confusión.

1.  **Selección del Módulo Principal**: El usuario comienza seleccionando un "Módulo" (un modelo de Eloquent, como `Proyecto` o `Persona`) desde una lista desplegable.
2.  **Carga de Opciones**: Una vez seleccionado el módulo, el sistema carga dinámicamente todas las columnas y relaciones disponibles para ese modelo.
3.  **Selección Manual de Columnas**: **No se preselecciona ninguna columna por defecto**. El usuario debe añadir manualmente cada columna que desea ver en el reporte final. Esto otorga control total sobre la consulta.
4.  **Selección de Relaciones**: De forma similar, el usuario puede explorar las relaciones del modelo (ej. `integrantes` para un `Proyecto`). Al seleccionar una relación, se cargan las columnas del modelo relacionado para que el usuario elija cuáles mostrar.
5.  **Generación del Reporte**: Con las columnas y relaciones deseadas, el usuario genera el reporte. El sistema muestra una tabla con los resultados, que pueden ser exportados.

---

## 2. Arquitectura y Componentes Clave

El módulo se sustenta en tres componentes principales que trabajan en conjunto:

-   `app/Livewire/ReporteBuilder.php`
    -   **Responsabilidad**: Es el componente Livewire que orquesta toda la interacción del usuario. Gestiona el estado (módulo seleccionado, columnas, relaciones), maneja los eventos (clicks, selecciones) y se comunica con el backend para obtener los datos.

-   `app/Services/ReporteTablaMapper.php`
    -   **Responsabilidad**: Es el cerebro lógico del sistema. Se encarga de la "introspección" de los modelos de Eloquent para descubrir dinámicamente sus columnas y relaciones (`BelongsTo`, `HasMany`, `BelongsToMany`). También es responsable de construir y ejecutar la consulta a la base de datos con `eager loading` para un rendimiento óptimo.

-   `resources/views/livewire/reporte-builder.blade.php`
    -   **Responsabilidad**: Es la vista de Blade que renderiza la interfaz de usuario. Contiene el HTML para los selectores, las listas de columnas y la tabla de resultados. Ha sido simplificada para renderizar únicamente los datos que el usuario ha solicitado explícitamente.

---

## 3. Decisiones de Diseño Importantes

Durante la refactorización, se tomaron las siguientes decisiones clave:

-   **Eliminación de la Preselección Automática**: Se eliminó la lógica que seleccionaba `columnas_predeterminadas` al elegir un módulo. Este cambio fue crucial para evitar la confusión del usuario y hacer el proceso de construcción de reportes más transparente y predecible.

-   **Detección Dinámica y Robusta de Relaciones**: La lógica en `ReporteTablaMapper` fue mejorada para identificar correctamente todos los tipos de relaciones de Eloquent. Esto permite que el sistema sea fácilmente extensible: con solo definir una relación en un modelo, esta aparecerá automáticamente como una opción en el constructor de reportes.

-   **Renderizado Simplificado y Consistente**: La vista de Blade ahora itera sobre un array de resultados simple y homogéneo, sin lógicas condicionales complejas para manejar diferentes tipos de datos. Esto reduce la probabilidad de errores de visualización y facilita el mantenimiento.

---

## 4. Funcionalidades Avanzadas y Posibles Mejoras (UX)

El sistema ya cuenta con funcionalidades avanzadas como guardado de reportes personalizados, exportación a múltiples formatos y seguridad por roles.

Para mejorar aún más la experiencia de usuario (UX), se sugieren las siguientes mejoras:

-   **Sugerencia de Columnas Comunes**: En lugar de preseleccionar, se podría mostrar una sección de "Columnas Sugeridas" que el usuario pueda añadir al reporte con un solo clic. Esto combina la flexibilidad manual con la conveniencia.

-   **Mejor Feedback Visual en la Selección**: Mejorar la interfaz para que sea más evidente qué columnas pertenecen a qué relación, especialmente cuando se trabaja con múltiples relaciones anidadas. Se podrían usar colores, indentación o agrupaciones visuales.

-   **Vista Previa en Tiempo Real**: Implementar una pequeña tabla que muestre las primeras 5 filas del resultado y se actualice en tiempo real a medida que el usuario añade o quita columnas. Esto proporcionaría feedback instantáneo sobre cómo se verá el reporte final.

-   **Buscador de Columnas y Relaciones**: Si un modelo tiene una gran cantidad de columnas o relaciones, añadir un campo de búsqueda para filtrarlas rápidamente mejoraría la usabilidad.
