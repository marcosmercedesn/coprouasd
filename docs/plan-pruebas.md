# Plan de pruebas

## 1. Objetivo

Definir cómo se verificará que el análisis, los modelos y el prototipo de ORCODOM satisfacen los requisitos prioritarios. Las pruebas financieras usarán datos ficticios y resultados calculados de forma reproducible.

## 2. Alcance

Se probarán afiliación, aislamiento multiempresa, aportes y ahorros, ciclo de préstamos, pagos, score, permisos, auditoría y recorridos de las maquetas. Integraciones bancarias y regulatorias se prueban como simulaciones.

## 3. Niveles y responsables

| Nivel | Propósito | Responsable |
|---|---|---|
| Revisión documental | Consistencia, enlaces, términos e identificadores. | Equipo completo |
| Prueba unitaria futura | Cálculos, políticas y transiciones de estado. | Desarrollador del módulo |
| Integración futura | Persistencia, colas, documentos y adaptadores. | Equipo técnico |
| Sistema | Recorridos completos y autorización. | Integrante distinto al autor |
| Aceptación simulada | Validar escenarios con perfiles ficticios. | Equipo en rol de usuario |
| Seguridad | Acceso cruzado, privilegios y entradas maliciosas. | Revisor asignado |

## 4. Ambiente y datos

- Dos cooperativas ficticias: Horizonte y Progreso.
- Socios ficticios, incluyendo una persona con membresía en ambas.
- Productos con tasas y vigencias conocidas.
- Usuarios separados por rol y organización.
- Reloj controlable para probar vencimientos y mora.
- Correo, banco y score ejecutados mediante adaptadores simulados.

## 5. Casos prioritarios

| ID | Escenario y pasos resumidos | Resultado esperado | Requisitos |
|---|---|---|---|
| CP-001 | Presentar afiliación completa. | Solicitud numerada, estado presentada y auditoría. | RF-010, RF-016 |
| CP-002 | Registrar documento ya asociado a otra membresía. | Se reutiliza persona global sin exponer la otra cooperativa. | RF-011, RF-013 |
| CP-003 | Coincidencia biográfica ambigua. | Revisión manual; no se fusionan identidades. | RF-012 |
| CP-004 | Usuario de Horizonte consulta socio exclusivo de Progreso. | Acceso denegado y auditado. | RF-003, RF-004, RNF-003 |
| CP-005 | Depositar RD$ 1,500 en cuenta activa. | Movimiento, saldo y comprobante consistentes. | RF-021, RF-023 |
| CP-006 | Repetir la misma referencia de depósito. | Advertencia o rechazo; no se duplica saldo. | RF-022, RNF-005 |
| CP-007 | Retirar por encima del saldo disponible. | Operación rechazada sin cambios. | RF-022 |
| CP-008 | Reversar depósito confirmado. | Movimiento compensatorio enlazado; original intacto. | RF-024 |
| CP-009 | Simular préstamo dentro de límites. | Cuota y costo visibles; no crea aprobación. | RF-031 |
| CP-010 | Presentar préstamo con documento vencido. | Solicitud no avanza o requiere información según política. | RF-032 |
| CP-011 | Analista intenta aprobar su propia evaluación. | Bloqueo por segregación de funciones. | RF-036 |
| CP-012 | Aprobar préstamo con tasa vigente. | Condiciones congeladas y plan reproducible. | RF-037 |
| CP-013 | Cambiar tasa del producto después de aprobación. | El préstamo aprobado conserva su tasa. | RF-030, RF-037 |
| CP-014 | Registrar pago ordinario. | Aplicación según contrato, saldo y recibo correctos. | RF-039 |
| CP-015 | Ejecutar operación mientras falla score. | Operación se confirma; score queda pendiente. | RNF-018 |
| CP-016 | Socio sin historial consulta score. | Estado «Sin historial suficiente», no cero. | RF-052 |
| CP-017 | Empleado consulta score de socio local con dos membresías. | Ve resultado y factores, no origen externo. | RF-054, RF-055 |
| CP-018 | Corregir dato reclamado. | Nueva instantánea; historial anterior permanece. | RF-056, RF-057 |
| CP-019 | Auditor consulta reverso. | Visualiza actor, motivo, original y compensación. | RF-061, RF-062 |
| CP-020 | Navegar prototipo con teclado en móvil y escritorio. | Foco visible, orden lógico y contenido sin solaparse. | RNF-012, RNF-013 |

## 6. Pruebas de cálculo

Para cada producto se prepararán tablas con capital, tasa, periodicidad, fechas, redondeo, cuota esperada, interés, capital y saldo. Se cubrirán tasa cero, pago parcial, pago anticipado, atraso, año bisiesto y cambio de versión. Los valores esperados se calcularán por una implementación o herramienta independiente.

Para el score se cubrirán datos insuficientes, límites de 0 y 1,000, pesos que no suman 100 %, una obligación duplicada, varias membresías, reclamación y cambio de versión.

## 7. Pruebas de seguridad

- Manipulación del identificador de cooperativa.
- Acceso directo a recursos sin permiso.
- Asignación de roles de plataforma por administrador local.
- Carga de archivo no permitido o sobredimensionado.
- Inyección en búsquedas y campos de texto.
- Exportación sin autorización.
- Intentos repetidos de autenticación.
- Consulta de score sin relación vigente.

## 8. Criterios de entrada y salida

### Entrada

- Requisitos y reglas aprobados para el incremento.
- Datos ficticios preparados y resultados esperados revisados.
- Ambiente estable y versión identificable.

### Salida

- 100 % de casos esenciales ejecutados.
- Sin defectos críticos o altos abiertos.
- Aislamiento multiempresa y segregación aprobados.
- Evidencia conservada por caso.
- Riesgos residuales documentados.

## 9. Registro de ejecución

| Campo | Contenido |
|---|---|
| Caso, versión y fecha |  |
| Persona ejecutora |  |
| Datos utilizados |  |
| Resultado esperado/obtenido |  |
| Evidencia |  |
| Estado y defecto relacionado |  |