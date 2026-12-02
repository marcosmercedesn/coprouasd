# Matriz de trazabilidad

## 1. Propósito

Relacionar las necesidades con requisitos, casos de uso, modelos y pruebas. La matriz cubre el núcleo académico; los requisitos secundarios permanecen en su catálogo y se ampliarán al implementarse.

| Objetivo/capacidad | Requisitos | Caso de uso | Diagrama o diseño | Pruebas |
|---|---|---|---|---|
| CAP-01 Identidad y membresía | RF-010 a RF-016 | CU-02, CU-03, CU-16, CU-17 | UC-D02, UC-D04, UC-D05; S01, S06–S09 | CP-001 a CP-004; pruebas de baja con y sin obligaciones |
| CAP-02 Aportes y ahorros | RF-020 a RF-026 | CU-04 a CU-07, CU-18 | UC-D07; S12–S15 | CP-005 a CP-008; retiro idempotente y reverso |
| CAP-03 Préstamos | RF-030 a RF-041 | CU-08 a CU-12, CU-19, CU-20 | UC-D08, UC-D09; S16–S24 | CP-009 a CP-015; segregación, abono y reverso de pago |
| CAP-04 Score | RF-050 a RF-057 | CU-13, CU-14 | UC-D10; S25–S27 | CP-015 a CP-018; explicabilidad, consentimiento y corrección |
| CAP-05 Acceso multiempresa | RF-001 a RF-005; RNF-001 a RNF-004 | CU-01, CU-15 | UC-D01, UC-D03, UC-D06; S02–S05, S10–S11 | Pruebas de enlaces de un uso, roles y acceso cruzado |
| CAP-06 Trazabilidad | RF-060 a RF-065; RNF-005, RNF-006 | CU-15 | UC-D11, UC-D12; S28–S30 | CP-008, CP-019; pruebas de PDF, cartera y cuadre |
| CAP-07 Experiencia de usuario | RF-070 a RF-073; RNF-011 a RNF-013; RNF-019 a RNF-022 | CU-01 a CU-20 | UC-D01; S03 para el panel por rol | CP-020; Playwright escritorio/móvil |

El [inventario UML](../diagrams/README.md) enlaza las fuentes de cada figura y señala si aparece en el cuerpo o en el anexo. Las figuras documentan la parte implementada; un requisito de diseño más amplio no se considera completo solo por aparecer en la matriz.

## 2. Reglas críticas

| Regla | Requisitos que la implementan | Verificación |
|---|---|---|
| RN-001 Aislamiento por cooperativa | RF-003, RF-004, RF-054, RF-055 | CP-004, CP-017 |
| RN-002 Persona global y membresías | RF-011 a RF-013, RF-050 | CP-002, CP-003 |
| RN-003 Corrección por reverso | RF-024, RNF-005 | CP-008, CP-019 |
| RN-004 Reglas versionadas | RF-030, RF-037, RNF-014, RNF-015 | CP-012, CP-013 |
| RN-005 Segregación de funciones | RF-034 a RF-036 | CP-011 |
| RN-009 Score no decide solo | RF-033, RF-035, RF-051 | CP-016, CP-017 |
| RN-011 Datos insuficientes | RF-052 | CP-016 |

## 3. Cobertura

- Todos los requisitos esenciales del núcleo aparecen en al menos una fila de capacidad.
- Los requisitos no funcionales de accesibilidad se verifican en CP-020.
- Los dashboards por rol, temas y navegación responsiva fueron verificados en navegador real en escritorio y móvil.
- El aislamiento, los servicios financieros, el score, el portal del socio y los PDF tienen cobertura automatizada.
- Rendimiento a carga, restauración destructiva y compatibilidad exhaustiva entre navegadores permanecen como pruebas de aceptación del entorno final.
- El detalle de SCO-F, SCO-NF y SCO-RN se traza dentro de la [especificación técnica del score](especificacion-score-socio.md) y sus diagramas especializados.

## 4. Control de cambios

Al agregar o modificar un requisito esencial se deberá actualizar en la misma revisión su caso de uso, diagrama afectado, prueba y fila de esta matriz.