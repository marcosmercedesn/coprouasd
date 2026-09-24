# Plan del proyecto y ciclo de vida

## 1. Identificación

| Campo | Valor |
|---|---|
| Proyecto | ORCODOM |
| Asignatura | Ingeniería de Software I (INF5220) |
| Institución | Universidad Autónoma de Santo Domingo |
| Inicio documental | 23 de septiembre de 2026 |
| Entrega objetivo | Mediados de noviembre de 2026 |
| Modalidad | Proyecto académico con datos ficticios |

## 2. Equipo

| Integrante | Matrícula | Responsabilidad compartida |
|---|---|---|
| Adalberto Valdez Peña | 100613265 | Análisis, documentación, modelado, revisión y presentación |
| Yerik J. Jiménez | 100509159 | Análisis, documentación, modelado, revisión y presentación |
| Marcos Mercedes Núñez | DE7923 | Análisis, documentación, modelado, revisión y presentación |

Las asignaciones operativas se registrarán en Trello. La responsabilidad académica sobre la coherencia del producto es colectiva.

## 3. Enfoque metodológico

Se utilizará un ciclo híbrido. Las fases del SDLC ordenan los resultados y prácticas iterativas inspiradas en Scrum permiten revisar pequeños incrementos.

1. **Inicio:** problema, visión, interesados, alcance y riesgos.
2. **Análisis:** investigación, procesos, requisitos, reglas y casos de uso.
3. **Diseño:** arquitectura, datos, interfaces y realizaciones UML.
4. **Construcción académica:** maquetas navegables y demostraciones de cálculo.
5. **Pruebas:** revisión documental, trazabilidad, pruebas de escenarios y usabilidad simulada.
6. **Cierre:** correcciones, PDF maestro, presentación y retrospectiva.

No se afirmará que una fase fue validada por usuarios reales cuando la evidencia provenga de simulaciones.

## 4. Organización del trabajo

El tablero de Trello utiliza: Recursos del proyecto, Interrogantes, Tareas por hacer, En ejecución, Tareas bloqueadas, En revisión, Rechazado y Completado. GitHub conserva el historial; la rama principal debe permanecer estable y los cambios relevantes requieren revisión de otro integrante.

### Definición de terminado documental

Un artefacto está terminado cuando:

- Tiene propósito, versión, alcance y responsable identificables.
- Emplea conceptos definidos en el glosario.
- Sus identificadores participan en la matriz de trazabilidad.
- Sus enlaces y referencias locales son válidos.
- Fue revisado por al menos otro integrante.
- No presenta evidencia simulada como observación real.

## 5. Cronograma base

| Fase | Fechas propuestas | Resultado verificable |
|---|---|---|
| Inicio y decisiones | 23-27 sep. 2026 | Cuestionario, visión e inventario de fuentes |
| Investigación y análisis | 28 sep.-9 oct. | Procesos, actores, reglas y requisitos |
| Modelado UML y datos | 10-23 oct. | Diagramas y especificaciones de casos de uso |
| Arquitectura y prototipo | 24 oct.-4 nov. | Maquetas navegables y decisiones técnicas |
| Pruebas y trazabilidad | 5-10 nov. | Matriz, pruebas y revisión de calidad |
| Integración y presentación | 11-15 nov. | PDF maestro, presentación y entrega |

Las fechas posteriores a la fecha actual son una línea base académica y deberán actualizarse cuando se confirme el calendario docente.

## 6. Entregables

| ID | Entregable | Evidencia |
|---|---|---|
| ENT-01 | Visión y alcance | `docs/vision-del-producto.md` |
| ENT-02 | Plan del proyecto | `docs/plan-proyecto-sdlc.md` |
| ENT-03 | Investigación simulada | `docs/investigacion-simulada.md` |
| ENT-04 | Análisis y procesos | `docs/analisis-del-sistema.md` |
| ENT-05 | Requisitos y reglas | `docs/especificacion-requisitos.md` |
| ENT-06 | Casos de uso | `docs/especificacion-casos-uso.md` |
| ENT-07 | UML y modelos complementarios | `diagrams/` |
| ENT-08 | Arquitectura y datos | `docs/arquitectura-y-datos.md` |
| ENT-09 | Prototipo navegable | `prototype/` |
| ENT-10 | Pruebas, riesgos y trazabilidad | Documentos especializados en `docs/` |
| ENT-11 | Documento maestro | `dist/orcodom-trabajo-final.pdf` |

## 7. Gestión de cambios

1. Registrar la solicitud y su justificación.
2. Identificar requisitos, diagramas, pruebas y pantallas afectados.
3. Evaluar impacto en alcance, tiempo, riesgo y normativa.
4. Aprobar, rechazar o posponer la solicitud.
5. Actualizar artefactos y matriz de trazabilidad en la misma revisión.

## 8. Comunicación y revisión

- Revisión semanal del tablero y de decisiones pendientes.
- Revisión cruzada antes de integrar documentos o diagramas.
- Demostración de los recorridos del prototipo al cerrar cada incremento.
- Registro breve de fecha, participantes, decisiones y acciones en cada acta.

## 9. Restricciones

- Tiempo limitado al semestre y equipo de tres integrantes.
- Ausencia de cooperativa participante y de datos operativos reales.
- Simulación de dinero, bancos, notificaciones e integraciones regulatorias.
- Uso exclusivo de español en interfaz y documentación.
- Despliegue futuro en VPS, no requerido para las maquetas sin backend.

## 10. Seguimiento

| Indicador | Meta |
|---|---:|
| Requisitos esenciales trazados | 100 % |
| Casos de uso prioritarios con aceptación | 100 % |
| Diagramas compilables | 100 % |
| Enlaces internos válidos | 100 % |
| Defectos críticos abiertos al entregar | 0 |