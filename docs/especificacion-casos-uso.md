# Especificación de casos de uso

## 1. Catálogo

| ID | Caso de uso | Actor principal | Prioridad |
|---|---|---|---|
| CU-01 | Autenticarse | Usuario | Esencial |
| CU-02 | Solicitar afiliación | Solicitante | Esencial |
| CU-03 | Revisar y decidir afiliación | Administrador de cooperativa | Esencial |
| CU-04 | Gestionar cuenta de ahorro | Cajero | Esencial |
| CU-05 | Registrar depósito o aporte | Cajero | Esencial |
| CU-06 | Registrar retiro | Cajero | Esencial |
| CU-07 | Consultar productos propios | Socio | Esencial |
| CU-08 | Solicitar préstamo | Socio | Esencial |
| CU-09 | Evaluar solicitud de préstamo | Analista de crédito | Esencial |
| CU-10 | Decidir solicitud de préstamo | Gerente o aprobador | Esencial |
| CU-11 | Desembolsar préstamo | Cajero autorizado | Esencial |
| CU-12 | Registrar pago de préstamo | Cajero | Esencial |
| CU-13 | Consultar score | Socio o empleado autorizado | Esencial |
| CU-14 | Reclamar información del score | Socio | Importante |
| CU-15 | Auditar operación | Auditor | Esencial |

![Casos de uso generales](../diagrams/general/casos-uso-general.png)

## 2. CU-02 Solicitar afiliación

| Campo | Descripción |
|---|---|
| Objetivo | Presentar un expediente para adquirir una membresía. |
| Actor principal | Solicitante |
| Precondiciones | La cooperativa admite solicitudes; el solicitante acepta el aviso de privacidad. |
| Disparador | El solicitante selecciona «Afiliarme». |
| Poscondición exitosa | Solicitud presentada, documentos asociados y evento auditado. |
| Poscondición mínima | Borrador conservado sin crear membresía activa. |

### Flujo principal

1. El sistema muestra requisitos y datos solicitados por la cooperativa.
2. El solicitante registra identidad, contacto, ocupación e ingreso.
3. Adjunta los documentos obligatorios y declara que la información es correcta.
4. El sistema valida formato, integridad y posibles coincidencias.
5. El solicitante revisa el resumen y confirma.
6. El sistema asigna un número, cambia el estado a presentada y notifica recepción.

### Alternativas y excepciones

- **A1 - Borrador:** el solicitante guarda y continúa posteriormente.
- **A2 - Coincidencia confirmada:** el sistema vincula la solicitud con la persona global existente, sin duplicarla.
- **E1 - Coincidencia ambigua:** el sistema bloquea la decisión automática y crea una tarea de revisión manual.
- **E2 - Documento inválido:** se indica el archivo y la causa; no se presenta la solicitud.
- **E3 - Consentimiento ausente:** no se recopilan ni envían los datos.

### Requisitos relacionados

RF-010, RF-011, RF-012, RF-013, RF-016, RNF-004, RNF-012 y RNF-017.

## 3. CU-05 Registrar depósito o aporte

| Campo | Descripción |
|---|---|
| Objetivo | Confirmar un ingreso simulado a una cuenta del socio. |
| Actor principal | Cajero |
| Precondiciones | Sesión activa, caja habilitada, membresía y cuenta aptas. |
| Poscondición exitosa | Movimiento confirmado, saldo actualizado, comprobante y auditoría creados. |
| Poscondición mínima | Ningún saldo cambia si la operación falla. |

### Flujo principal

1. El cajero localiza al socio dentro de su cooperativa.
2. Selecciona cuenta, tipo de operación y medio de pago.
3. Registra monto y referencia.
4. El sistema valida permisos, estado y límites.
5. El sistema presenta un resumen que el cajero confirma.
6. En una transacción atómica, registra movimiento y saldo.
7. El sistema genera un comprobante único y actualiza los indicadores del score de forma asíncrona.

### Alternativas y excepciones

- **A1 - Referencia pendiente:** la operación queda pendiente de conciliación.
- **E1 - Cuenta bloqueada:** se rechaza sin modificar saldo.
- **E2 - Operación duplicada:** se presenta la coincidencia y se exige revisión.
- **E3 - Fallo del score:** la operación financiera permanece confirmada y el recálculo queda pendiente.

## 4. CU-08 Solicitar préstamo

| Campo | Descripción |
|---|---|
| Objetivo | Presentar una solicitud bajo un producto vigente. |
| Actor principal | Socio |
| Precondiciones | Membresía aprobada, sesión activa y producto disponible. |
| Poscondición exitosa | Solicitud presentada con condiciones simuladas y expediente de evaluación. |

### Flujo principal

1. El socio consulta productos disponibles.
2. Selecciona producto, monto y plazo.
3. El sistema calcula una simulación no contractual.
4. El socio registra propósito, ingresos, obligaciones y garantías requeridas.
5. Adjunta documentos y autoriza la consulta interna del score.
6. El sistema valida datos y reglas de admisión.
7. El socio confirma y el sistema presenta la solicitud al área de crédito.

### Alternativas y excepciones

- **A1 - Ajustar simulación:** el socio cambia monto o plazo antes de presentar.
- **E1 - Fuera de límites:** se explican los parámetros incumplidos sin crear una decisión crediticia.
- **E2 - Expediente vencido:** se solicita actualización de información.
- **E3 - Score no disponible:** la solicitud puede continuar para evaluación humana con advertencia.

## 5. CU-09 Evaluar solicitud de préstamo

| Campo | Descripción |
|---|---|
| Objetivo | Documentar una recomendación fundamentada. |
| Actor principal | Analista de crédito |
| Precondiciones | Solicitud presentada y asignada; actor autorizado. |
| Poscondición exitosa | Evaluación cerrada y remitida al nivel correspondiente. |

### Flujo principal

1. El analista abre la solicitud asignada.
2. Revisa identidad, documentos, ingresos, obligaciones y garantías.
3. El sistema presenta capacidad de pago, historial local y score autorizado.
4. El analista ejecuta escenarios y registra observaciones.
5. El sistema verifica que la evaluación tenga todos los criterios requeridos.
6. El analista recomienda aprobar, rechazar o solicitar información.
7. El sistema enruta el expediente y conserva la instantánea utilizada.

### Reglas especiales

- El score no decide ni puede ser el único motivo adverso.
- La información consolidada no identifica otras cooperativas.
- Las excepciones deben indicar fundamento y aprobador.

## 6. CU-10 Decidir solicitud de préstamo

| Campo | Descripción |
|---|---|
| Objetivo | Emitir una decisión autorizada y trazable. |
| Actor principal | Gerente o aprobador |
| Precondiciones | Evaluación completa y nivel de aprobación correspondiente. |
| Poscondición exitosa | Solicitud aprobada, rechazada o devuelta con motivo. |

### Flujo principal

1. El aprobador revisa solicitud, recomendación y evidencias.
2. El sistema verifica nivel, monto y conflicto de funciones.
3. El aprobador selecciona una decisión y registra el motivo.
4. Si aprueba, el sistema congela condiciones y prepara contrato y plan.
5. El sistema registra la decisión y notifica al socio.

### Excepciones

- **E1 - Conflicto de funciones:** el sistema bloquea la decisión y reasigna.
- **E2 - Información material vencida:** se devuelve a análisis.
- **E3 - Excepción fuera de facultad:** se escala a un nivel superior.

El diagrama siguiente refleja la implementación actual de los CU-08 a CU-10, no todos los pasos de la especificación. La aplicación congela las condiciones al enviar la solicitud. El socio consulta la decisión en el detalle y, si se aprueba, el desembolso queda pendiente.

![Secuencia de solicitud y aprobación](../diagrams/general/secuencia-solicitud-prestamo.png)

## 7. CU-12 Registrar pago de préstamo

| Campo | Descripción |
|---|---|
| Objetivo | Aplicar un pago de manera reproducible. |
| Actor principal | Cajero |
| Precondiciones | Préstamo desembolsado y medio de pago admitido. |
| Poscondición exitosa | Pago aplicado, saldos actualizados y comprobante emitido. |

### Flujo principal

1. El cajero identifica el préstamo y registra monto, fecha y medio.
2. El sistema calcula la distribución según el contrato.
3. El cajero confirma el resumen.
4. El sistema aplica el pago en una transacción atómica.
5. Actualiza cuotas, saldo, estado e indicadores.
6. Emite comprobante y auditoría.

### Alternativas

- Pago insuficiente: se aplica según prioridad contractual y se muestra remanente.
- Pago anticipado: se calcula el efecto y requiere confirmación explícita.
- Reverso: una autorización separada crea movimientos compensatorios.

## 8. CU-13 Consultar score

| Campo | Descripción |
|---|---|
| Objetivo | Consultar un resultado explicable y vigente. |
| Actor principal | Socio o empleado autorizado |
| Precondiciones | Identidad autenticada; relación y permiso válidos. |
| Poscondición | Consulta registrada con finalidad y resultado. |

### Flujo principal

1. El actor abre la vista de score.
2. El sistema valida identidad, membresía, rol y finalidad.
3. Obtiene el último cálculo vigente.
4. Presenta puntaje o insuficiencia, categoría, confianza, fecha y factores.
5. Presenta recomendaciones permitidas y mecanismo de reclamación.
6. Registra la consulta sin exponer datos innecesarios.

### Excepciones

- Sin historial suficiente: se explica qué información falta.
- Resultado vencido o en reclamación: se muestra advertencia.
- Empleado sin relación vigente: acceso denegado y auditado.

## 9. Especificaciones suplementarias

Las opciones de baja complejidad se rigen por la [especificación de requisitos](especificacion-requisitos.md): recuperación de contraseña, cierre de sesión, filtros, descarga de comprobantes, notificaciones y consulta de catálogos. Deben mantener autorización por cooperativa, mensajes en español, accesibilidad y auditoría cuando manejen información sensible.