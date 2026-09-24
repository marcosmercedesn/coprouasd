# Análisis del sistema

## 1. Resumen

ORCODOM es una propuesta académica de plataforma web multiempresa para cooperativas dominicanas. Cada cooperativa administra sus usuarios, productos y operaciones en un espacio lógico aislado. Una identidad global vincula, bajo controles especiales, las membresías que una misma persona mantiene en varias cooperativas y permite calcular un score consolidado.

El análisis se fundamenta en documentos oficiales del IDECOOP, la Ley núm. 31-63, la Ley núm. 127-64, su reglamento de aplicación y la Norma 01-17. Debido a que no se entrevistaron usuarios reales, las técnicas y validaciones descritas son simulaciones académicas.

## 2. Problema

Los registros dispersos y controles manuales provocan duplicidad de socios, saldos tardíos, errores de cálculo, seguimiento deficiente de créditos, conciliaciones laboriosas y poca trazabilidad. Además, la evaluación local de una persona afiliada a varias cooperativas puede omitir obligaciones o historial positivo existente en otras organizaciones.

## 3. Objetivos

### Objetivo general

Analizar y diseñar una solución que centralice las operaciones esenciales de socios, ahorros y préstamos de cooperativas dominicanas, con aislamiento multiempresa, controles auditables y un score financiero explicable.

### Objetivos específicos

- Mantener un expediente consistente por persona y membresía.
- Registrar aportes, ahorros, préstamos y pagos sin borrar el historial.
- Aplicar reglas financieras configurables y vigentes por producto.
- Separar solicitud, evaluación, aprobación y desembolso.
- Ofrecer autoservicio y explicaciones comprensibles al socio.
- Proteger datos personales y operaciones entre cooperativas.
- Relacionar requisitos, modelos, interfaces y pruebas.

## 4. Límite del sistema

ORCODOM recibe datos de socios y empleados, administra operaciones simuladas y produce comprobantes, estados, alertas y reportes. Bancos, correo, IDECOOP y UAF se representan como actores o servicios externos. En la primera versión no existen transferencias ni remisiones regulatorias automáticas.

![Diagrama de contexto](../diagrams/general/contexto-sistema.png)

El flujo de datos de nivel 1 separa identidad, operaciones, crédito, score y auditoría, y muestra los almacenes lógicos que conservan su información.

![Diagrama de flujo de datos nivel 1](../diagrams/general/dfd-nivel-1.png)

## 5. Actores

| Actor | Responsabilidad dentro del análisis |
|---|---|
| Socio | Mantiene su expediente, consulta productos y solicita servicios. |
| Cajero | Registra depósitos, retiros y pagos autorizados. |
| Analista de crédito | Evalúa solicitudes y documenta recomendaciones. |
| Gerente | Aprueba según nivel y revisa excepciones. |
| Administrador de cooperativa | Configura productos, usuarios y permisos locales. |
| Auditor | Consulta evidencia sin modificar operaciones. |
| Oficial de cumplimiento | Revisa expedientes, perfiles y alertas restringidas. |
| Administrador de plataforma | Opera tenants, versiones y servicios técnicos. |
| IDECOOP | Recibe información o inspecciona cuando corresponda. |
| Banco | Provee estados o confirma movimientos por mecanismos externos. |

## 6. Procesos del núcleo

### 6.1 Afiliación del socio

1. La persona completa la solicitud y aporta documentos.
2. El sistema valida campos, duplicados y coincidencias de identidad.
3. Un empleado revisa el expediente y solicita correcciones si procede.
4. El responsable autorizado aprueba o rechaza con motivo.
5. Al aprobar, se crea la membresía y se habilitan los productos permitidos.
6. El sistema registra la decisión y notifica al solicitante.

![Actividad de afiliación](../diagrams/general/actividad-afiliacion.png)

### 6.2 Aportes y ahorros

1. El usuario identifica al socio y la cuenta.
2. Selecciona depósito, retiro o aporte y registra monto y medio.
3. El sistema valida estado, límites, saldo y permisos.
4. La operación se confirma y genera movimientos contables simulados.
5. Se emite un comprobante inmutable; una corrección exige reverso.

![Actividad de aportes y ahorros](../diagrams/general/actividad-ahorro.png)

### 6.3 Préstamos

1. El socio selecciona un producto y simula monto, plazo y cuota.
2. Presenta solicitud, ingresos, propósito y documentos.
3. El analista verifica capacidad, historial, score y políticas vigentes.
4. La autoridad correspondiente aprueba, rechaza o devuelve la solicitud.
5. Una persona distinta registra el desembolso simulado.
6. El sistema crea el plan de pagos y procesa cuotas, mora o acuerdos.

![Actividad de préstamo](../diagrams/general/actividad-prestamo.png)

### 6.4 Score financiero

Los eventos financieros producen indicadores autorizados. El motor consolida señales de las membresías vinculadas, aplica una versión aprobada y publica puntaje, categoría, confianza y factores. La cooperativa consumidora no ve nombres ni transacciones de otras entidades. El detalle se mantiene en la [especificación técnica del score](especificacion-score-socio.md).

## 7. Reglas de negocio generales

| ID | Regla |
|---|---|
| RN-001 | Toda operación pertenece a una cooperativa y solo es visible en su contexto autorizado. |
| RN-002 | Una persona global puede tener varias membresías; cada membresía conserva estado e historial propios. |
| RN-003 | No se elimina una operación financiera confirmada; se corrige mediante reverso relacionado. |
| RN-004 | Tasas, límites, documentos y niveles de aprobación tienen vigencia y versión. |
| RN-005 | Quien solicita o registra un desembolso no puede aprobarlo cuando aplique segregación. |
| RN-006 | Una cuenta inactiva, bloqueada o cerrada no acepta movimientos ordinarios. |
| RN-007 | Un retiro no puede exceder el saldo disponible ni comprometer fondos restringidos. |
| RN-008 | La aprobación congela las condiciones financieras aceptadas del préstamo. |
| RN-009 | El score complementa la decisión y nunca constituye el único motivo adverso. |
| RN-010 | Toda consulta sensible, cambio, aprobación, exportación y reverso deja auditoría. |
| RN-011 | Los datos insuficientes producen un estado explícito, no una puntuación artificialmente baja. |
| RN-012 | Solo se usan datos ficticios o anonimizados en desarrollo y demostraciones. |

## 8. Estados principales

- **Membresía:** solicitada, en revisión, requiere corrección, aprobada, rechazada, suspendida, retirada.
- **Cuenta:** pendiente, activa, bloqueada, cerrada.
- **Solicitud de préstamo:** borrador, presentada, en análisis, requiere información, recomendada, aprobada, rechazada, cancelada, desembolsada.
- **Préstamo:** vigente, en mora, reestructurado, pagado, castigado.
- **Transacción:** pendiente, confirmada, conciliada, reversada, rechazada.

![Estados de solicitud de préstamo](../diagrams/general/estados-solicitud-prestamo.png)

## 9. Información administrada

| Grupo | Información principal |
|---|---|
| Identidad | Persona, documento, contacto, coincidencias y consentimientos |
| Membresía | Cooperativa, número, estado, ingreso, fechas y expediente |
| Productos | Tipo, reglas, tasas, límites, vigencia y documentos |
| Ahorro | Cuenta, saldo, fondos retenidos y movimientos |
| Crédito | Solicitud, evaluación, decisión, préstamo, cuotas y pagos |
| Score | Indicadores, versión, cálculo, factores y reclamaciones |
| Control | Usuarios, roles, permisos, auditoría y notificaciones |

## 10. Restricciones y calidad

- Aplicación web responsiva y contenido exclusivamente en español.
- Cuentas independientes con correo y contraseña; MFA para roles sensibles.
- PostgreSQL como base de datos prevista y Laravel/Livewire como plataforma candidata.
- Exportación PDF, CSV y XLSX con autorización y auditoría.
- Cifrado en tránsito, protección de datos sensibles y respaldos verificables.
- Cumplimiento normativo sujeto a validación profesional antes de uso real.

## 11. Priorización MoSCoW

| Prioridad | Contenido |
|---|---|
| Debe | Socios, membresías, cuentas, préstamos, pagos, score, permisos y auditoría |
| Debería | Documentos, notificaciones, conciliación y reportes operativos |
| Podría | Excedentes, importaciones avanzadas y alertas regulatorias |
| No ahora | Dinero real, API externa, asambleas, app móvil e IA predictiva |

## 12. Conclusión del análisis

El incremento es viable como análisis y prototipo si el equipo mantiene la profundidad en el núcleo seleccionado y representa los demás módulos como contexto. Los mayores riesgos no son de interfaz, sino de integridad financiera, aislamiento entre cooperativas, identidad global y uso responsable del score; por eso esos controles gobiernan los requisitos y el diseño.