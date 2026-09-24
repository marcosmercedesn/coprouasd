# Visión del producto

## Control del documento

| Campo | Valor |
|---|---|
| Producto | ORCODOM - Organizador de Cooperativas Dominicanas |
| Proyecto interno | coproUASD |
| Versión | 1.0 |
| Fecha | 23 de septiembre de 2026 |
| Estado | Línea base académica |
| Audiencia | Profesor, equipo y usuarios representativos |

## 1. Propósito

Definir una visión compartida de ORCODOM y delimitar el incremento académico que será analizado, diseñado y validado durante Ingeniería de Software I.

## 2. Oportunidad

Muchas cooperativas administran socios, aportes, ahorros, créditos y cobros mediante documentos dispersos, hojas de cálculo o aplicaciones que no ofrecen trazabilidad integral. Esto dificulta conocer saldos vigentes, aplicar reglas de manera uniforme, separar funciones y producir evidencia para auditoría.

Una persona también puede pertenecer a varias cooperativas. La evaluación aislada de cada organización no representa necesariamente su exposición financiera total. ORCODOM aborda ambos problemas mediante operaciones por cooperativa y una identidad global protegida que permite obtener un score consolidado sin revelar expedientes ajenos.

## 3. Visión

Para cooperativas dominicanas que necesitan administrar sus operaciones financieras con mayor control, ORCODOM es una plataforma web multiempresa que centraliza socios, ahorros, préstamos y pagos con reglas configurables, trazabilidad y autoservicio. A diferencia de registros aislados, conserva el historial de cada decisión y ofrece un score financiero explicable basado en datos autorizados de la plataforma.

## 4. Interesados

| Interesado | Necesidad principal | Participación esperada |
|---|---|---|
| Socio | Consultar productos, solicitar créditos y comprender su score. | Usuario del portal y fuente de requisitos simulados. |
| Cajero | Registrar operaciones correctas y emitir comprobantes. | Usuario operativo. |
| Analista de crédito | Evaluar capacidad, documentos, historial y score. | Usuario decisor. |
| Gerente | Aprobar excepciones y supervisar resultados. | Responsable funcional. |
| Administrador de cooperativa | Configurar productos, usuarios y permisos locales. | Administrador del tenant. |
| Auditor | Examinar accesos, cambios y operaciones sin alterarlos. | Usuario de control. |
| Oficial de cumplimiento | Revisar expedientes y alertas conforme a políticas. | Usuario especializado. |
| Administrador de plataforma | Operar la infraestructura sin privilegio financiero ordinario. | Responsable técnico. |
| IDECOOP | Fiscalizar y orientar el sector cooperativo. | Autoridad externa sin integración directa inicial. |
| Banco | Confirmar movimientos para conciliación simulada. | Sistema externo representado manualmente. |

## 5. Alcance del incremento académico

### Incluido con profundidad

- Registro, revisión, aprobación y mantenimiento del expediente del socio.
- Identidad global y membresías separadas por cooperativa.
- Apertura, consulta y movimiento simulado de aportes y ahorros.
- Solicitud, evaluación, aprobación, desembolso simulado y pago de préstamos.
- Cálculo de interés, cuotas y mora mediante parámetros versionados.
- Consulta y uso responsable del score financiero consolidado.
- Roles, permisos, auditoría, documentos y notificaciones asociados al núcleo.
- Maquetas navegables de los recorridos prioritarios.

### Incluido a nivel de contexto

- Caja, contabilidad, conciliación, cobranza, reportes y cumplimiento.
- Distribución de excedentes, importación y exportación.
- Administración multiempresa y operación técnica.

### Fuera del incremento

- Transferencias bancarias reales.
- Integración técnica con IDECOOP, UAF o burós de crédito.
- Asambleas, elecciones y votaciones.
- Decisiones crediticias totalmente automáticas.
- API comercial y certificados externos del score.
- Aplicación móvil nativa.

## 6. Capacidades principales

| Código | Capacidad | Prioridad |
|---|---|---|
| CAP-01 | Administrar identidad y membresía de socios | Esencial |
| CAP-02 | Gestionar aportes y ahorros | Esencial |
| CAP-03 | Gestionar el ciclo de vida de préstamos | Esencial |
| CAP-04 | Calcular y explicar el score financiero | Esencial |
| CAP-05 | Aplicar acceso multiempresa y segregación de funciones | Esencial |
| CAP-06 | Conservar documentos y trazabilidad | Esencial |
| CAP-07 | Conciliar operaciones y producir reportes | Importante |
| CAP-08 | Gestionar contabilidad y excedentes | Futuro |

## 7. Criterios de éxito académico

- Cada requisito prioritario se vincula con un caso de uso y una prueba.
- Los diagramas utilizan los mismos actores, estados y nombres del catálogo.
- El prototipo permite recorrer afiliación, solicitud de préstamo y consulta de score.
- Ningún flujo permite acceso entre cooperativas sin autorización explícita.
- Las reglas financieras variables se representan como configuración versionada.
- Los datos y resultados de investigación se declaran como ficticios o simulados.

## 8. Supuestos y dependencias

- Se modela una cooperativa de ahorro y crédito como caso inicial.
- No hay acceso directo a usuarios reales; la validación académica se simula.
- La normativa consultada orienta el análisis, pero no sustituye asesoría jurídica.
- Las versiones exactas de Laravel, Livewire, Bootstrap y PostgreSQL se fijarán al iniciar implementación.
- El profesor, la sección y la fecha exacta de entrega se incorporarán cuando el equipo los confirme.

## 9. Referencias relacionadas

- [Análisis del sistema](analisis-del-sistema.md)
- [Especificación de requisitos](especificacion-requisitos.md)
- [Score financiero del socio](score-socio.md)
- [Marco regulatorio](referencia-idecoop-y-marco-regulatorio.md)