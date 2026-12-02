# ORCODOM - Sistema funcional

Aplicación web multiempresa para la administración académica de cooperativas dominicanas. Utiliza Laravel 12, Livewire 4 y PostgreSQL 17.

## Inicio rápido

```bash
cp .env.docker.example .env.docker
SEED_DATABASE=true docker compose --env-file .env.docker up -d --build --wait
```

Abrir `http://localhost:8000`.

## Credenciales ficticias

| Rol | Correo | Contraseña |
|---|---|---|
| Plataforma | `plataforma@orcodom.test` | `Orcodom2026!` |
| Administrador | `admin@horizonte.test` | `Orcodom2026!` |
| Oficial de crédito | `credito@horizonte.test` | `Orcodom2026!` |
| Cajero | `caja@horizonte.test` | `Orcodom2026!` |
| Auditor | `auditor@horizonte.test` | `Orcodom2026!` |
| Socio | `socio1@horizonte.test` | `Orcodom2026!` |

La cooperativa ficticia `progreso` usa los mismos prefijos de correo con el dominio `@progreso.test`.

## Socios, ahorros, préstamos, cobros y cartera

- **Cooperativas** crea el administrador inicial mediante un enlace privado de un solo uso, sin contraseña compartida. En **Usuarios**, un administrador de cooperativa puede invitar personal, vincular un socio activo, cambiar roles del personal y emitir enlaces de recuperación. Los enlaces vencen en 60 minutos con la configuración predeterminada; deben compartirse solo con el titular. Desactivar una cuenta o cambiar su rol cierra sus sesiones. Esto no cambia las credenciales de las cuentas existentes; rota las contraseñas compartidas que se hayan usado antes.
- Registra una afiliación en **Socios → Nueva afiliación**. La ficha permite aprobar, rechazar, suspender o reactivar una membresía con motivo; las cuentas y solicitudes nuevas requieren una membresía activa. Los socios pueden solicitar correcciones desde su ficha y consultar la resolución.
- Para la baja, el socio entra en **Socios → Ver ficha → Desvinculación del socio** y envía el motivo. El administrador revisa la solicitud en **Socios → Desvinculaciones** y puede rechazarla o aprobarla con motivo. Antes de aprobar, liquida cada cuenta de ahorro y préstamo. Si hay una solicitud de préstamo pendiente, el administrador puede elegir **Cancelar por desvinculación** desde el detalle de ese crédito. La aprobación revoca el acceso a esa cooperativa, conserva el historial y bloquea reversos que reabrirían obligaciones o saldos.
- En **Socios → Ver ficha**, consulta los datos personales, las cuentas de ahorro y el historial de préstamos y solicitudes según tu rol. Los administradores pueden editar los datos personales; si la ficha es compartida por varias cooperativas, solo la administración de la plataforma puede editarla. La edición no cambia las credenciales de acceso.
- Los administradores de cooperativa y oficiales de crédito pueden agregar notas internas en la ficha. Los auditores pueden leerlas; no son visibles para el socio.
- En **Ahorros** puedes buscar cuentas por nombre o número de socio, o por número de cuenta. Selecciona **Ver detalle** en el directorio o en la ficha del socio para ver el saldo, todo el historial de movimientos y el estado de cuenta PDF.
- Los cajeros y administradores pueden abrir **Gestionar retiros** en el directorio de Ahorros o en el detalle de una cuenta. Ingresa el monto y, si aplica, el concepto. Al confirmar, el sistema descuenta el saldo y registra el retiro en el historial con un comprobante PDF. No se admiten retiros por encima del saldo ni en cuentas o membresías inactivas.
- Los comprobantes PDF de ahorro se abren desde el historial de movimientos. Un administrador puede reversar un movimiento original desde ese historial, con motivo y sin borrar el original. Las cuentas cerradas no aceptan nuevos depósitos ni retiros.
- En **Productos de préstamo**, los administradores configuran tasa anual, monto, plazo, documentos requeridos y disponibilidad. Cambiar o retirar un producto no cambia los términos congelados de solicitudes previas ni los préstamos desembolsados. En las solicitudes previas a la migración se registran los términos que estaban disponibles al migrar; no es una reconstrucción de términos históricos.
- En **Préstamos** puedes simular la cuota, enviar y seguir una solicitud. El oficial registra la evaluación; un administrador distinto aprueba, rechaza o devuelve la solicitud; un cajero distinto confirma el desembolso. **Documentos** permite asociar archivos a una solicitud. Las cuotas son mensuales; no se cobran cargos de mora automáticos.
- Selecciona **Ver detalle** junto a un préstamo desembolsado, ya sea en la ficha del socio o en **Préstamos**, para consultar sus condiciones, cuotas e historial de pagos. El calendario PDF sigue disponible.
- En **Cobros**, los cajeros y administradores pueden buscar por nombre del socio o número de préstamo y filtrar los préstamos activos con cuotas vencidas. Una cuota impaga o parcial se considera vencida a partir del día siguiente a su fecha de pago. El pago se puede registrar desde **Cobros** o desde el detalle del préstamo.
- Un **abono a capital** cubre primero las cuotas vencidas y con vencimiento hoy. El excedente reduce directamente el capital: **Acortar plazo** conserva la cuota regular hasta la última cuota ajustada; **Reducir cuota** conserva la fecha de vencimiento final. Se usa la tasa mensual del préstamo para recalcular intereses futuros, sin prorrateo diario ni reversión de intereses ya pagados. **Pago de cuotas** no modifica el calendario.
- El historial del préstamo incluye comprobantes de pago y desembolso. Solo un administrador puede reversar el último pago no reversado con una instantánea del calendario. El reverso restaura las cuotas y el saldo anteriores sin borrar el pago. Los pagos anteriores a la captura de instantáneas requieren revisión manual.
- En **Score**, el socio puede autorizar o revocar la consolidación de indicadores de sus membresías activas. Sin consentimiento, los cálculos son locales. El personal puede consultar los resultados autorizados y sus factores, no los saldos ni los movimientos de otras cooperativas.
- En **Reportes**, filtra la cartera por socio o número de préstamo, estado y fechas de desembolso. Los totales y el CSV incluyen toda la selección, no solo la página visible. Las fechas filtran el desembolso; el saldo y el estado son los actuales.
- **Reportes → Cuadre de caja** muestra entradas, salidas y reversos por fechas y usuario. Es un reporte de operaciones registradas, no un cierre de efectivo físico ni una reconstrucción de cartera histórica.

## Comandos

```bash
# Estado
docker compose ps

# Pruebas
docker run --rm -v "$PWD":/app -w /app composer:2 php artisan test

# Formato
docker run --rm -v "$PWD":/app -w /app composer:2 vendor/bin/pint --test

# Respaldo y restauración
./scripts/backup.sh
./scripts/restore.sh backups/orcodom-AAAAMMDD-HHMMSS.dump

# Detener
docker compose down
```

Los volúmenes de PostgreSQL y documentos privados permanecen al detener los contenedores. `docker compose down -v` los elimina y no debe usarse si se desea conservar información.

## Seguridad académica

- Todos los datos precargados son ficticios.
- Los registros operativos incluyen `cooperative_id` y aplican aislamiento automático.
- Los movimientos confirmados no se editan; se corrigen mediante reversos.
- El score orienta, pero la decisión crediticia requiere revisión humana.
- El despliegue público requiere secretos nuevos, HTTPS, dominio y configuración de producción.