# Especificación de requisitos de software

## 1. Convenciones

- `RF`: requisito funcional.
- `RNF`: requisito no funcional.
- `RI`: requisito de interfaz.
- Prioridad: esencial, importante o futura.
- Cada requisito usa la forma verificable «El sistema deberá...».

## 2. Requisitos funcionales

### Identidad, acceso y multiempresa

| ID | Requisito | Prioridad |
|---|---|---|
| RF-001 | El sistema deberá autenticar usuarios mediante correo y contraseña. | Esencial |
| RF-002 | El sistema deberá exigir un segundo factor a roles sensibles cuando la política lo indique. | Esencial |
| RF-003 | El sistema deberá autorizar cada acción según cooperativa, rol y permiso vigente. | Esencial |
| RF-004 | El sistema deberá impedir que un usuario consulte o modifique información de otra cooperativa sin autorización de plataforma. | Esencial |
| RF-005 | El sistema deberá permitir a un administrador local gestionar usuarios y roles de su cooperativa sin asignar privilegios de plataforma. | Importante |

### Socios y membresías

| ID | Requisito | Prioridad |
|---|---|---|
| RF-010 | El sistema deberá registrar solicitudes de afiliación con datos y documentos configurados por la cooperativa. | Esencial |
| RF-011 | El sistema deberá detectar coincidencias por documento e información biográfica antes de crear una persona global. | Esencial |
| RF-012 | El sistema deberá someter coincidencias ambiguas a revisión manual. | Esencial |
| RF-013 | El sistema deberá crear una membresía independiente por relación entre persona y cooperativa. | Esencial |
| RF-014 | El sistema deberá permitir aprobar, rechazar, suspender o retirar una membresía con motivo, actor y fecha. | Esencial |
| RF-015 | El socio deberá poder consultar y solicitar corrección de su información. | Importante |
| RF-016 | El sistema deberá conservar versiones y evidencias del expediente. | Importante |

### Aportes y ahorros

| ID | Requisito | Prioridad |
|---|---|---|
| RF-020 | El sistema deberá abrir cuentas permitidas para una membresía aprobada. | Esencial |
| RF-021 | El sistema deberá registrar depósitos, retiros y aportes simulados con comprobante único. | Esencial |
| RF-022 | El sistema deberá validar estado, saldo disponible, fondos retenidos, límites y permisos antes de confirmar un movimiento. | Esencial |
| RF-023 | El sistema deberá actualizar el saldo como resultado de movimientos confirmados, sin permitir edición directa. | Esencial |
| RF-024 | El sistema deberá corregir operaciones confirmadas mediante reversos vinculados. | Esencial |
| RF-025 | El socio deberá poder consultar saldos, movimientos y estados de cuenta de sus membresías. | Esencial |
| RF-026 | El sistema deberá identificar operaciones pendientes, confirmadas, conciliadas, rechazadas y reversadas. | Importante |

### Préstamos

| ID | Requisito | Prioridad |
|---|---|---|
| RF-030 | El sistema deberá permitir configurar productos con monto, plazo, tasa, método, frecuencia, mora, garantías y vigencia. | Esencial |
| RF-031 | El socio deberá poder simular y presentar una solicitud de préstamo. | Esencial |
| RF-032 | El sistema deberá validar documentos, membresía, límites y reglas vigentes al presentar la solicitud. | Esencial |
| RF-033 | El analista deberá poder registrar ingresos, obligaciones, capacidad de pago, garantías, score y recomendación. | Esencial |
| RF-034 | El sistema deberá enrutar la decisión al nivel de aprobación configurado. | Esencial |
| RF-035 | El aprobador deberá poder aprobar, rechazar o devolver una solicitud con motivo. | Esencial |
| RF-036 | El sistema deberá impedir que la misma persona complete funciones incompatibles configuradas. | Esencial |
| RF-037 | El sistema deberá congelar las condiciones aprobadas y generar el plan de pagos. | Esencial |
| RF-038 | El sistema deberá registrar el desembolso simulado y su comprobante. | Esencial |
| RF-039 | El sistema deberá aplicar pagos a cargos, intereses y capital según la regla vigente del contrato. | Esencial |
| RF-040 | El sistema deberá identificar atraso y calcular mora sin alterar cuotas ya vencidas de forma no auditable. | Esencial |
| RF-041 | El sistema deberá permitir pagos anticipados, acuerdos y reestructuraciones mediante operaciones autorizadas. | Importante |

### Score financiero

| ID | Requisito | Prioridad |
|---|---|---|
| RF-050 | El sistema deberá consolidar indicadores autorizados de las membresías vinculadas a una persona global. | Esencial |
| RF-051 | El sistema deberá calcular puntaje, categoría y confianza con una versión aprobada del modelo. | Esencial |
| RF-052 | El sistema deberá representar la insuficiencia de información sin asignar riesgo artificial. | Esencial |
| RF-053 | El socio deberá poder consultar su score, factores, recomendaciones, fecha y versión. | Esencial |
| RF-054 | Un empleado autorizado solo deberá consultar el score de socios de su cooperativa. | Esencial |
| RF-055 | La consulta no deberá revelar la identidad ni operaciones de otras cooperativas. | Esencial |
| RF-056 | El sistema deberá permitir reclamar datos y recalcular después de una corrección aprobada. | Importante |
| RF-057 | El sistema deberá conservar resultados históricos inmutables y el usado en cada evaluación. | Esencial |

### Documentos, reportes y auditoría

| ID | Requisito | Prioridad |
|---|---|---|
| RF-060 | El sistema deberá generar recibos, estados, tablas y contratos con identificador, fecha y emisor. | Importante |
| RF-061 | El sistema deberá registrar actor, organización, acción, objeto, fecha, resultado y finalidad de cada evento auditable. | Esencial |
| RF-062 | El auditor deberá consultar bitácoras sin modificarlas. | Esencial |
| RF-063 | El sistema deberá generar reportes por período reproducibles a partir de datos de corte. | Importante |
| RF-064 | El sistema deberá validar importaciones y mostrar una vista previa y errores antes de aplicarlas. | Futuro |
| RF-065 | El sistema deberá auditar exportaciones sensibles. | Importante |

### Experiencia de usuario

| ID | Requisito | Prioridad |
|---|---|---|
| RF-070 | El sistema deberá mostrar después del inicio de sesión un dashboard correspondiente al rol y a la cooperativa activa. | Esencial |
| RF-071 | Cada dashboard deberá presentar únicamente indicadores, alertas, tareas y accesos autorizados para el usuario. | Esencial |
| RF-072 | El usuario deberá poder alternar entre tema claro y tema oscuro desde cualquier pantalla autenticada. | Esencial |
| RF-073 | El sistema deberá utilizar inicialmente la preferencia de color del dispositivo y conservar después la selección explícita del usuario. | Importante |

## 3. Requisitos no funcionales

| ID | Categoría | Requisito verificable |
|---|---|---|
| RNF-001 | Seguridad | Todas las comunicaciones de despliegue deberán utilizar HTTPS. |
| RNF-002 | Seguridad | Las contraseñas deberán almacenarse con el mecanismo de hash seguro provisto por Laravel. |
| RNF-003 | Seguridad | Una prueba automatizada de aislamiento deberá cubrir cada consulta multiempresa crítica. |
| RNF-004 | Privacidad | Los logs no deberán contener contraseñas, documentos completos ni datos financieros innecesarios. |
| RNF-005 | Integridad | Las operaciones financieras deberán ejecutarse en transacciones atómicas. |
| RNF-006 | Auditabilidad | Los eventos sensibles deberán conservar una bitácora protegida contra edición ordinaria. |
| RNF-007 | Rendimiento | El 95 % de consultas interactivas del núcleo deberá responder en menos de 2 segundos bajo la carga académica definida. |
| RNF-008 | Rendimiento | La generación de un estado de hasta 12 meses deberá completarse en menos de 10 segundos. |
| RNF-009 | Disponibilidad | La meta para una futura operación será 99.5 % mensual, excluyendo mantenimiento programado. |
| RNF-010 | Recuperación | El despliegue futuro deberá definir RPO máximo de 24 horas y RTO máximo de 8 horas, sujetos a validación. |
| RNF-011 | Usabilidad | Una persona deberá completar una solicitud de préstamo simulada sin asistencia en una prueba guiada. |
| RNF-012 | Accesibilidad | Las pantallas deberán permitir teclado, foco visible, etiquetas y contraste compatible con WCAG 2.1 AA en componentes esenciales. |
| RNF-013 | Compatibilidad | La interfaz deberá funcionar en las dos versiones más recientes de Chrome, Edge, Firefox y Safari. |
| RNF-014 | Mantenibilidad | Las reglas variables deberán estar configuradas y versionadas, no codificadas como constantes de negocio. |
| RNF-015 | Reproducibilidad | Un cálculo financiero deberá repetirse con iguales entradas, reglas y versión. |
| RNF-016 | Localización | Toda interfaz, mensaje y documento generado deberá estar en español. |
| RNF-017 | Datos | Desarrollo, pruebas y demostraciones deberán utilizar solo datos ficticios o anonimizados. |
| RNF-018 | Resiliencia | Un fallo de recálculo del score no deberá revertir la operación financiera confirmada que originó el evento. |
| RNF-019 | Consistencia visual | La interfaz deberá utilizar un sistema de diseño propio con tokens compartidos de color, tipografía, espaciado, elevación, bordes, iconografía y estados interactivos. |
| RNF-020 | Calidad de experiencia | Los flujos esenciales deberán mantener jerarquía clara, densidad adecuada, retroalimentación inmediata y acciones predecibles, sin elementos decorativos que compitan con la tarea. |
| RNF-021 | Temas | Los temas claro y oscuro deberán mantener contraste WCAG 2.1 AA, legibilidad y equivalencia funcional en los componentes esenciales. |
| RNF-022 | Movimiento | Las transiciones deberán ser breves, funcionales y respetar `prefers-reduced-motion`. |

## 4. Interfaces externas

| ID | Interfaz | Especificación inicial |
|---|---|---|
| RI-001 | Navegador web | Interfaz responsiva para escritorio y móvil, con dashboard inicial y temas claro y oscuro. |
| RI-002 | Correo | Adaptador simulado para verificación, avisos y recuperación. |
| RI-003 | Archivos | Entrada CSV/XLSX y salida PDF/CSV/XLSX con autorización. |
| RI-004 | Banco | Registro y conciliación manual; sin transferencia real. |
| RI-005 | IDECOOP/UAF | Exportación manual futura; no se asume API disponible. |

## 5. Restricciones

- Arquitectura candidata: Laravel, Livewire, Bootstrap y PostgreSQL.
- Despliegue de demostración previsto en DigitalOcean.
- Sin credenciales bancarias, números completos de tarjeta ni códigos de seguridad.
- Sin decisiones adversas basadas exclusivamente en el score.
- Sin valores legales rígidos hasta confirmar norma, vigencia y aplicabilidad.
- Identidad visual propia de ORCODOM; la aspiración de calidad asociada con productos de Apple no autoriza copiar sus pantallas, activos, marcas o recursos propietarios.

## 6. Criterios globales de aceptación

1. Dos cooperativas de prueba no pueden consultar sus datos mutuamente.
2. Cada movimiento confirmado produce saldo y auditoría coherentes.
3. Una solicitud conserva las reglas vigentes con las que fue aprobada.
4. Un usuario con funciones incompatibles no puede completar el desembolso.
5. Un socio con varias membresías ve un score único, mientras la cooperativa no ve el detalle ajeno.
6. Toda corrección financiera se realiza mediante un evento nuevo y trazable.
7. Cada rol inicia en un dashboard que solo muestra información y acciones autorizadas.
8. Los flujos esenciales funcionan en temas claro y oscuro sin pérdida de contraste, contenido ni funcionalidad.

## 7. Trazabilidad

La relación entre estos requisitos, casos de uso, diagramas y pruebas se mantiene en la [matriz de trazabilidad](matriz-trazabilidad.md).