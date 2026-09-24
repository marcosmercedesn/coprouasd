# Arquitectura y diseño de datos

## 1. Propósito

Proponer una arquitectura suficiente para el prototipo y una evolución posterior, sin presentar decisiones aún no implementadas como infraestructura operativa.

## 2. Estilo arquitectónico

Se propone un monolito modular web con procesamiento asíncrono para tareas desacopladas. Esta opción reduce complejidad para un equipo de tres estudiantes y conserva límites que podrían separarse en el futuro.

### Módulos

- Identidad y acceso.
- Organizaciones y membresías.
- Productos, ahorros y caja.
- Créditos y cobranza.
- Score financiero.
- Documentos y notificaciones.
- Reportes, auditoría y cumplimiento.

![Diagrama de componentes](../diagrams/general/componentes.png)

## 3. Capas

| Capa | Responsabilidad |
|---|---|
| Presentación | Vistas Livewire, validación inmediata y accesibilidad. |
| Aplicación | Casos de uso, autorización y coordinación transaccional. |
| Dominio | Entidades, estados, políticas y cálculos financieros. |
| Infraestructura | PostgreSQL, archivos, correo, colas y adaptadores externos. |

Las reglas de negocio no dependerán directamente de componentes visuales ni de servicios externos.

## 4. Tenencia múltiple

Cada registro operativo incluye `cooperativa_id`. Las políticas de acceso aplican el contexto del tenant en consultas y comandos. La identidad global se mantiene fuera del detalle operativo local y se accede por servicios limitados.

Controles requeridos:

- Contexto de cooperativa derivado de la sesión, no de un campo libre del navegador.
- Restricciones y claves compuestas que incluyan la cooperativa cuando corresponda.
- Pruebas negativas de acceso cruzado.
- Roles asignados por cooperativa.
- Auditoría con organización y finalidad.

## 5. Integridad financiera

- Movimientos confirmados inmutables.
- Correcciones mediante reversos relacionados.
- Operaciones atómicas e idempotentes.
- Importes con tipos decimales, nunca punto flotante binario.
- Fecha efectiva separada de fecha de registro.
- Condiciones contractuales congeladas al aprobar.
- Cierres y conciliaciones que no reescriben evidencia histórica.

## 6. Modelo conceptual

![Clases de dominio](../diagrams/general/clases-dominio.png)

| Entidad | Responsabilidad y relaciones clave |
|---|---|
| Cooperativa | Tenant propietario de configuraciones y operaciones. |
| PersonaGlobal | Identidad única; se relaciona con muchas membresías. |
| Membresia | Relación entre persona y cooperativa, con expediente y estado. |
| Usuario | Credencial vinculada a persona y asignaciones de rol. |
| ProductoFinanciero | Plantilla versionada para cuentas o préstamos. |
| CuentaAhorro | Cuenta de una membresía; contiene movimientos. |
| Movimiento | Evento inmutable que afecta una cuenta y puede revertir otro. |
| SolicitudPrestamo | Petición, datos declarados, evaluación y decisión. |
| Prestamo | Contrato originado por una solicitud aprobada. |
| Cuota | Obligación planificada del préstamo. |
| Pago | Operación aplicada a una o varias cuotas. |
| CalculoScore | Instantánea global ligada a una versión del modelo. |
| Documento | Evidencia versionada asociada a un expediente u operación. |
| EventoAuditoria | Registro del actor, acción, objeto, fecha y resultado. |

## 7. Modelo entidad-relación

![Modelo entidad-relación](../diagrams/general/modelo-er.png)

### Restricciones relevantes

- Una persona no tendrá dos membresías simultáneas equivalentes en la misma cooperativa.
- Los números de membresía, cuenta, préstamo y comprobante serán únicos dentro de la cooperativa.
- Cada solicitud aprobada originará como máximo un préstamo.
- Cada reverso señalará la operación original y no podrá aplicarse dos veces.
- Un cálculo de score guardará versión, corte y resumen de entradas suficientes para reproducibilidad.

## 8. Servicios externos

| Servicio | Tratamiento inicial | Evolución |
|---|---|---|
| Correo | Adaptador local o simulado | Proveedor transaccional |
| Banco | Archivo o registro manual | API si existe convenio autorizado |
| IDECOOP/UAF | Reporte exportable | Integración solo con interfaz oficial |
| Almacenamiento | Sistema local en desarrollo | Objeto cifrado con copias y retención |
| Score externo | No disponible | API con consentimiento y acreditación |

## 9. Seguridad

- Autenticación multifactor para roles sensibles.
- Políticas de autorización en servidor para cada recurso.
- Cifrado TLS y protección de secretos fuera del repositorio.
- Validación de tipo, tamaño y contenido de archivos.
- Protección CSRF, XSS, inyección y limitación de intentos.
- Acceso restringido a reportes de cumplimiento.
- Registro de accesos denegados y exportaciones.
- Respaldos cifrados y pruebas periódicas de restauración.

## 10. Despliegue propuesto

![Diagrama de despliegue](../diagrams/general/despliegue.png)

La demostración futura podrá desplegarse en un VPS de DigitalOcean con proxy HTTPS, aplicación Laravel, trabajador de colas, PostgreSQL y almacenamiento de respaldos separado. Desarrollo y producción usarán secretos y bases independientes.

## 11. Decisiones pendientes

| ID | Decisión | Momento |
|---|---|---|
| ADR-P01 | Versiones exactas de PHP, Laravel, Livewire y Bootstrap | Inicio de implementación |
| ADR-P02 | Estrategia concreta de aislamiento de tenant | Prueba técnica inicial |
| ADR-P03 | Proveedor de archivos y respaldos | Antes del despliegue |
| ADR-P04 | Catálogo contable y reglas de conciliación | Validación con experto del dominio |