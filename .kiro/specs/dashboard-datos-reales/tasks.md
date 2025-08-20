# Implementation Plan

- [x] 1. Crear servicio de datos profesional para el dashboard
  - Crear clase DashboardDataService en app/Services/
  - Implementar métodos para obtener KPIs reales de transferencias tecnológicas
  - Agregar manejo de errores y valores por defecto apropiados
  - _Requirements: 1.1, 1.2, 6.1, 6.2_

- [x] 2. Implementar consultas reales para KPIs de transferencias
  - Crear método getTransferenciasKpis() que consulte datos reales de transferencia_tecnologica
  - Reemplazar valores hardcodeados como "4", "1", "3" con COUNT() reales por estado
  - Calcular transferencias activas, inactivas y con proyecto vinculado desde la base de datos
  - _Requirements: 1.1, 1.2, 1.3, 1.4_

- [x] 3. Implementar consultas reales para datos de Spin-Offs y Startups
  - Crear método getSpinOffsData() que consulte la tabla spin_offs real
  - Calcular total de spin-offs y distinguir entre constituidas y no constituidas
  - Reemplazar datos ficticios de empresas de base tecnológica con consultas reales
  - _Requirements: 2.1, 2.2, 2.3, 2.4_

- [x] 4. Implementar cálculos reales de valor económico y empleos
  - Crear método getValorEconomico() que sume valores reales de la base de datos
  - Calcular empleos generados reales usando SUM() de campos correspondientes
  - Filtrar contratos por año actual usando consultas con WHERE YEAR()
  - Manejar casos donde no hay datos (mostrar S/ 0.00 real, no ficticio)
  - _Requirements: 4.1, 4.2, 4.3, 4.4_

- [x] 5. Implementar consultas para datos de gráficos profesionales
  - Crear método getGraficosData() para alimentar gráficos con datos reales
  - Consultar distribución por tipos (Comercial, No Comercial, Empresas Base Tecnológica) usando GROUP BY
  - Obtener datos reales de niveles TRL desde la tabla niveles_trl
  - Preparar arrays de datos reales para Chart.js manteniendo formato profesional
  - _Requirements: 3.1, 3.2, 3.3, 3.4_

- [x] 6. Integrar servicio de datos con componente Livewire
  - Modificar DashboardGerencial.php para usar DashboardDataService
  - Reemplazar todos los arrays hardcodeados en mount() con llamadas al servicio
  - Mantener toda la estructura de datos existente para preservar funcionalidad visual
  - Asegurar que filtros funcionen con datos reales aplicando WHERE clauses apropiadas
  - _Requirements: 6.1, 6.2, 6.3, 6.4_

- [x] 7. Implementar filtros dinámicos con datos reales
  - Modificar filtros de rango temporal para que consulten datos reales por fechas
  - Implementar filtros por área que funcionen con relaciones reales de la base de datos
  - Combinar múltiples filtros aplicando WHERE clauses simultáneamente a consultas reales
  - Mantener funcionalidad de actualización automática con datos frescos de la base de datos
  - _Requirements: 5.1, 5.2, 5.3, 5.4_

- [x] 8. Preservar diseño profesional y animaciones existentes
  - Verificar que todos los gráficos Chart.js reciban datos reales en formato correcto
  - Mantener animaciones counter-value y transiciones visuales funcionando con números reales
  - Asegurar que colores profesionales (azul, verde, naranja, NO rojo excesivo) se mantengan
  - Preservar responsive design y todas las funcionalidades UX existentes
  - _Requirements: 3.4, 1.1_

- [x] 9. Implementar manejo de errores y casos edge
  - Agregar try-catch en todas las consultas para manejar errores de base de datos
  - Mostrar valores apropiados (0, "No disponible") cuando no hay datos, no valores ficticios
  - Implementar logging de errores para debugging sin afectar UX
  - Manejar casos donde tablas están vacías mostrando mensajes informativos
  - _Requirements: 6.4, 2.4, 4.4_

- [x] 10. Testing y optimización de performance
  - Crear tests unitarios para cada método del DashboardDataService
  - Verificar que consultas sean eficientes y no generen N+1 queries
  - Testear dashboard completo con datos reales en diferentes escenarios
  - Optimizar consultas pesadas y considerar caché si es necesario
  - _Requirements: 6.2, 6.3_

- [x] 11. Verificación final de integración completa
  - Testear que todos los KPIs muestren números reales de la base de datos
  - Verificar que gráficos se generen correctamente con datos variables reales
  - Confirmar que filtros funcionen apropiadamente con consultas dinámicas
  - Asegurar que el dashboard mantenga su apariencia profesional con datos reales
  - _Requirements: 1.1, 2.1, 3.1, 4.1, 5.1_
