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

![Diagrama de componentes UML — Módulos y dependencias de ORCODOM](../diagrams/general/componentes.svg)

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
- Condiciones del producto congeladas al enviar la solicitud y revalidadas al aprobar y desembolsar.
- Cierres y conciliaciones que no reescriben evidencia histórica.

## 6. Modelo conceptual

![Diagrama de clases UML — Modelo conceptual del dominio](../diagrams/general/clases-dominio.svg)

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

## 7. Modelo entidad–relación físico

El modelo muestra las 19 tablas de negocio del esquema `public` de PostgreSQL 17. Las claves y cardinalidades salen de las restricciones de la base, no de las reglas de las pantallas. Para facilitar la lectura, se dibujan las relaciones principales y se identifican con `FK` o `FK?` las referencias restantes. El [diccionario de datos](diccionario-de-datos.md) recoge todas las columnas, restricciones e índices, incluidas las ocho tablas técnicas de Laravel que se omiten del diagrama.

<figure class="physical-er">
  <img src="../diagrams/general/modelo-er.svg" alt="Diagrama entidad–relación físico de ORCODOM: identidad y membresía, ahorros, crédito y cobros, score y evidencia." />
  <figcaption>Diagrama entidad–relación (ER) físico de ORCODOM. Las cardinalidades indican lo que permite PostgreSQL.</figcaption>
</figure>

### Restricciones relevantes

- Una persona puede tener membresías en distintas cooperativas, pero la pareja `(cooperative_id, person_id)` es única. Los números de socio, cuenta y préstamo también son únicos dentro de cada cooperativa.
- Una solicitud puede no tener préstamo; `loans.loan_application_id` es obligatorio y único. La evaluación se guarda en `loan_applications`, no en una tabla aparte.
- `loan_payment_reversals.payment_id` es obligatorio y único. En ahorros, `reversal_of_id` es una FK nullable a la misma tabla: el servicio, no una UQ en PostgreSQL, impide el segundo reverso.
- Las referencias UUID de comprobantes son únicas dentro de su tabla. La auditoría usa un par tipo–identificador sin una FK hacia el objeto auditado.
- La desvinculación registra la solicitud y su resolución en `membership_departures`; no elimina la membresía.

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

![Diagrama de despliegue UML — Infraestructura propuesta para la demostración](../diagrams/general/despliegue.svg)

La demostración futura podrá desplegarse en un VPS de DigitalOcean con proxy HTTPS, aplicación Laravel, trabajador de colas, PostgreSQL y almacenamiento de respaldos separado. Desarrollo y producción usarán secretos y bases independientes.

## 11. Decisiones pendientes

| ID | Decisión | Momento |
|---|---|---|
| ADR-P01 | Versiones exactas de PHP, Laravel, Livewire y Bootstrap | Inicio de implementación |
| ADR-P02 | Estrategia concreta de aislamiento de tenant | Prueba técnica inicial |
| ADR-P03 | Proveedor de archivos y respaldos | Antes del despliegue |
| ADR-P04 | Catálogo contable y reglas de conciliación | Validación con experto del dominio |