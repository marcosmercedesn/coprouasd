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

- En **Socios → Ver ficha**, consulta los datos personales, las cuentas de ahorro y el historial de préstamos y solicitudes según tu rol. Los administradores pueden editar los datos personales; si la ficha es compartida por varias cooperativas, solo la administración de la plataforma puede editarla. La edición no cambia las credenciales de acceso.
- Los administradores de cooperativa y oficiales de crédito pueden agregar notas internas en la ficha. Los auditores pueden leerlas; no son visibles para el socio.
- En **Ahorros** puedes buscar cuentas por nombre o número de socio, o por número de cuenta. Selecciona **Ver detalle** en el directorio o en la ficha del socio para ver el saldo, todo el historial de movimientos y el estado de cuenta PDF.
- Selecciona **Ver detalle** junto a un préstamo desembolsado, ya sea en la ficha del socio o en **Préstamos**, para consultar sus condiciones, cuotas e historial de pagos. El calendario PDF sigue disponible.
- En **Cobros**, los cajeros y administradores pueden buscar por nombre del socio o número de préstamo y filtrar los préstamos activos con cuotas vencidas. Una cuota impaga o parcial se considera vencida a partir del día siguiente a su fecha de pago. El pago se puede registrar desde **Cobros** o desde el detalle del préstamo.
- Un **abono a capital** cubre primero las cuotas vencidas y con vencimiento hoy. El excedente reduce directamente el capital: **Acortar plazo** conserva la cuota regular hasta la última cuota ajustada; **Reducir cuota** conserva la fecha de vencimiento final. Se usa la tasa mensual del préstamo para recalcular intereses futuros, sin prorrateo diario ni reversión de intereses ya pagados. **Pago de cuotas** no modifica el calendario.
- En **Reportes**, filtra la cartera por socio o número de préstamo, estado y fechas de desembolso. Los totales y el CSV incluyen toda la selección, no solo la página visible. Las fechas filtran el desembolso; el saldo y el estado son los actuales.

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