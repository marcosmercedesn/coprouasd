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

![Diagrama de contexto — Límite del sistema, actores y servicios externos](../diagrams/general/contexto-sistema.svg)

El flujo de datos de nivel 1 separa identidad, operaciones, crédito, score y auditoría, y muestra los almacenes lógicos que conservan su información.

![Diagrama de flujo de datos (DFD), nivel 1 — Procesos y almacenes del sistema](../diagrams/general/dfd-nivel-1.svg)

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

1. El administrador registra los datos y la solicitud de afiliación.
2. El sistema busca la identidad por documento y evita duplicar la membresía local.
3. La membresía nace pendiente; el administrador aprueba o rechaza con motivo.
4. El acceso al portal se habilita aparte, mediante una invitación a un socio activo.

El capítulo de casos de uso detalla la afiliación (S06) y la desvinculación (S09).

### 6.2 Aportes y ahorros

1. El usuario identifica al socio y la cuenta.
2. Caja registra el depósito o abre la pantalla de retiros de la cuenta.
3. El sistema valida permisos, estado, importe y saldo, y actualiza el libro de movimientos.
4. El historial conserva la referencia y permite descargar el comprobante. Una corrección autorizada crea un reverso vinculado.

Véanse retiro (S14) y reverso de ahorros (S15) en el capítulo de casos de uso.

### 6.3 Préstamos

1. El socio selecciona un producto y simula monto, plazo y cuota.
2. Envía membresía, producto, monto, plazo y finalidad. El sistema verifica los documentos exigidos y congela las condiciones.
3. El oficial registra una evaluación humana; el administrador distinto aprueba, rechaza o devuelve la solicitud.
4. Un cajero distinto confirma el desembolso. El sistema crea el préstamo y las cuotas.
5. Caja registra pagos ordinarios o abonos a capital. No hay cargos de mora automáticos.

Véanse solicitud y decisión (S18), desembolso (S20) y cobros (S21 a S24).

### 6.4 Score financiero

El motor utiliza indicadores financieros locales o los consolida desde las membresías activas si hay consentimiento. Aplica la versión vigente y conserva puntaje, categoría, confianza y factores. La cooperativa consumidora no ve nombres ni transacciones de otras entidades. Véanse S25 y S26 en el [capítulo del score](score-socio.md).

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
| RN-008 | Las condiciones financieras quedan congeladas al enviar la solicitud y se revalidan al aprobar y desembolsar. |
| RN-009 | El score complementa la decisión y nunca constituye el único motivo adverso. |
| RN-010 | Toda consulta sensible, cambio, aprobación, exportación y reverso deja auditoría. |
| RN-011 | Los datos insuficientes producen un estado explícito, no una puntuación artificialmente baja. |
| RN-012 | Solo se usan datos ficticios o anonimizados en desarrollo y demostraciones. |

## 8. Estados principales

- **Membresía:** pendiente, activa, rechazada, suspendida o desvinculada.
- **Cuenta de ahorro:** activa o cerrada; la membresía debe estar activa para nuevos movimientos.
- **Solicitud de préstamo:** en evaluación, pendiente de decisión, requiere información, pendiente de desembolso, rechazada, cancelada o desembolsada.
- **Préstamo:** activo o pagado. El atraso se identifica por las cuotas impagas vencidas.
- **Movimiento de ahorro:** depósito, retiro o reverso. El reverso se vincula al original, que permanece en el historial.

![Diagrama de estados UML — Estados y transiciones de una solicitud de préstamo](../diagrams/general/estados-solicitud-prestamo.svg)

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