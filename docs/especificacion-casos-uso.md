# Especificación de casos de uso

Los identificadores **CU-xx** nombran casos del catálogo; **UC-Dxx** identifica figuras de casos de uso y **Sxx** identifica secuencias. Las figuras de este capítulo y del capítulo de score representan la aplicación implementada, salvo los elementos identificados como futuros. El [anexo UML](anexo-diagramas-uml.md) cubre los recorridos complementarios.

## 1. Catálogo

| ID | Caso de uso | Actor principal |
|---|---|---|
| CU-01 | Autenticarse | Usuario |
| CU-02 | Registrar solicitud de afiliación | Administrador de cooperativa |
| CU-03 | Revisar y decidir afiliación | Administrador de cooperativa |
| CU-04 | Abrir cuenta de ahorro | Cajero o administrador |
| CU-05 | Registrar depósito | Cajero o administrador |
| CU-06 | Registrar retiro | Cajero o administrador |
| CU-07 | Consultar productos propios | Socio |
| CU-08 | Solicitar préstamo | Socio, oficial o administrador |
| CU-09 | Evaluar solicitud de préstamo | Oficial de crédito |
| CU-10 | Decidir solicitud de préstamo | Administrador distinto de quien evaluó |
| CU-11 | Desembolsar préstamo | Cajero distinto de evaluador y aprobador |
| CU-12 | Registrar pago de cuotas | Cajero o administrador |
| CU-13 | Consultar score | Socio o personal autorizado |
| CU-14 | Solicitar corrección del score | Socio |
| CU-15 | Consultar auditoría | Auditor o administrador |
| CU-16 | Solicitar desvinculación | Socio |
| CU-17 | Aprobar o rechazar desvinculación | Administrador de cooperativa |
| CU-18 | Reversar movimiento de ahorro | Administrador de cooperativa |
| CU-19 | Aplicar abono a capital | Cajero o administrador |
| CU-20 | Reversar pago de préstamo | Administrador de cooperativa |

![UC-D01 · Mapa general de ORCODOM](../diagrams/general/casos-uso-general.png)

## 2. Afiliación y ficha del socio

**CU-02/03.** El administrador registra los datos de identificación y contacto. La aplicación busca la identidad por documento y evita crear dos membresías de la misma persona en una cooperativa. Si el registro es válido, se crea una membresía pendiente con número propio. El administrador decide con motivo en la ficha; solo al aprobar queda activa. La invitación al portal es una acción posterior e independiente.

La ficha permite consultar cuentas y créditos según el rol. El socio puede solicitar correcciones; la decisión no modifica automáticamente sus datos. Si la identidad es compartida, solo la administración de plataforma puede editar los datos personales. Las notas internas no se muestran al socio.

![UC-D04 · Afiliación y ficha del socio](../diagrams/use-cases/uc-d04-socios.png)

![S06 · Registrar y decidir una afiliación](../diagrams/sequences/s06-afiliacion.png)

## 3. Desvinculación del socio

**CU-16.** Un socio con membresía activa o suspendida envía el motivo desde su propia ficha. Solo puede haber una solicitud pendiente a la vez.

**CU-17.** El administrador revisa la bandeja y registra una decisión motivada. El rechazo conserva la membresía. Para aprobar, debe confirmar la revocación y comprobar que no haya saldos de ahorro, préstamos por liquidar ni solicitudes de crédito abiertas. El sistema repite las verificaciones al confirmar y no paga, cancela ni liquida obligaciones automáticamente. La aprobación revoca el acceso solo a la cooperativa de la membresía y deja el historial disponible para los roles autorizados.

![UC-D05 · Desvinculación del socio](../diagrams/use-cases/uc-d05-desvinculacion.png)

![S09 · Solicitar y resolver la desvinculación](../diagrams/sequences/s09-desvinculacion.png)

## 4. Ahorros y operaciones de Caja

**CU-04/05/06/07.** Caja puede abrir ahorro ordinario para una membresía activa y operar sobre cuentas activas. Al registrar depósito o retiro, la aplicación bloquea la cuenta, comprueba los datos y registra el movimiento y el nuevo saldo juntos. No vuelve a aplicar el débito o crédito por un reenvío del mismo formulario. El retiro no puede exceder el saldo. El socio autorizado puede consultar su historial y descargar el estado de cuenta o el comprobante.

**CU-18.** El administrador selecciona una operación original e indica el motivo. El sistema escribe un movimiento compensatorio sin editar el original. Bloquea el reverso repetido, de un reverso, de un socio desvinculado o que deje el saldo negativo.

![UC-D07 · Ahorros y Caja](../diagrams/use-cases/uc-d07-ahorros.png)

![S14 · Registrar un retiro de ahorros](../diagrams/sequences/s14-retiro.png)

![S15 · Reversar un movimiento de ahorro](../diagrams/sequences/s15-reverso-ahorro.png)

## 5. Productos, solicitud y desembolso de crédito

**CU-08.** El socio puede estimar una cuota sin crear una solicitud. Para enviar, suministra membresía, producto, monto, plazo y finalidad. El sistema valida permisos, requisitos del producto y documentos del expediente, y congela las condiciones en la solicitud. Si hay un modelo de score vigente, registra el resultado disponible y una recomendación; la decisión sigue siendo humana.

**CU-09/10.** El oficial registra la evaluación. A continuación, un administrador distinto aprueba, rechaza o devuelve con motivo. Aprobar revalida las condiciones congeladas, la membresía y los documentos. Una devolución permite reenviar para una nueva evaluación. Si hay una desvinculación pendiente, el administrador puede cancelar la solicitud elegible sin desembolsarla.

**CU-11.** Caja confirma el desembolso por separado. El cajero no puede ser el evaluador ni el aprobador. En una transacción se crea el préstamo activo, se genera la cuota de cada mes y se registra el evento. Un segundo desembolso de esa solicitud se bloquea.

![UC-D08 · Productos y originación de crédito](../diagrams/use-cases/uc-d08-originacion.png)

![S18 · Solicitud, evaluación y decisión](../diagrams/general/secuencia-solicitud-prestamo.png)

![S20 · Desembolsar un préstamo aprobado](../diagrams/sequences/s20-desembolso.png)

## 6. Cobros, abonos y reversos

**CU-12.** El operador busca un préstamo en Cobros o abre su detalle. El pago de cuotas aplica el importe adeudado por orden de cuota e imputa primero el interés de cada cuota y luego el capital. Se admite un pago parcial. El pago ordinario no reconstruye el calendario.

**CU-19.** El abono cubre primero las cuotas vencidas o que vencen hoy. El excedente reduce capital futuro: se puede conservar la cuota y acortar el plazo, o conservar el vencimiento final y reducir la cuota. La liquidación anticipada por esta vía no cobra los intereses futuros.

**CU-20.** Solo el administrador reversa el último pago no reversado con instantánea disponible. Se restauran saldo, estado y cuotas anteriores y se conserva la operación original. No se permite el reverso para una membresía desvinculada.

![UC-D09 · Cobros y administración de préstamos](../diagrams/use-cases/uc-d09-cobros.png)

![S21 · Registrar pago ordinario de cuotas](../diagrams/sequences/s21-pagar-cuotas.png)

![S22 · Abonar a capital y recalcular cuotas](../diagrams/sequences/s22-abono-capital.png)

![S24 · Reversar último pago elegible](../diagrams/sequences/s24-reverso-pago.png)

## 7. Score financiero

**CU-13/14.** Un usuario autorizado consulta los resultados y su explicación. Sin consentimiento se muestran resultados locales; con consentimiento se muestran los consolidados calculados desde la autorización. Si el socio revoca, se ocultan los consolidados sin borrar el historial. El socio puede solicitar corrección; si se aprueba y procede el recálculo, se añade un resultado en vez de sobrescribir el anterior.

El [capítulo del score](score-socio.md#12-diagramas) incluye UC-D10, S25 y S26. La resolución de correcciones corresponde a S27 en el [anexo UML](anexo-diagramas-uml.md).

## 8. Reportes y auditoría

Los reportes de cartera y Caja son consultas de la cooperativa y permiten exportar la selección completa a CSV. La cartera filtra por fecha de desembolso y presenta el saldo actual. Caja reúne entradas, salidas y reversos registrados; no equivale a un cierre de efectivo físico.

**CU-15.** El auditor o el administrador consulta la bitácora local por acción, usuario o fechas. La vista es de solo lectura y puede enlazar el objeto registrado cuando está disponible.

![UC-D11 · Reportes de cartera y cuadre de Caja](../diagrams/use-cases/uc-d11-reportes.png)

![S29 · Consultar y exportar el cuadre de Caja](../diagrams/sequences/s29-cuadre-caja.png)
