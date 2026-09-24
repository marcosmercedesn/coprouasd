# Implementación del sistema

## 1. Resultado

ORCODOM fue implementado como una aplicación web funcional dentro de `application/`. El sistema utiliza datos ficticios, se ejecuta localmente con Docker y mantiene separados los datos operativos de dos cooperativas de demostración.

| Componente | Implementación |
|---|---|
| Backend | Laravel 12 y PHP 8.4 |
| Interfaz | Blade, Livewire 4, CSS propio y Lucide |
| Persistencia | PostgreSQL 17; SQLite en memoria para pruebas automatizadas |
| PDF | Dompdf para estados de cuenta y calendarios de cuotas |
| Ejecución | Docker Compose con aplicación y base de datos |
| Calidad | PHPUnit, Laravel Pint, pruebas HTTP y validación Playwright |

## 2. Arquitectura implementada

Se implementó un monolito modular con capas de presentación, aplicación, dominio e infraestructura. Los servicios `SavingsService`, `LoanService`, `ScoreService` y `AuditService` coordinan las operaciones transaccionales y evitan que las reglas financieras dependan de las pantallas.

Los módulos disponibles son:

- Autenticación, usuarios, roles y cooperativas.
- Personas globales, socios y membresías.
- Cuentas de ahorro, depósitos, retiros y reversos.
- Productos, solicitudes, decisiones, desembolsos, cuotas y pagos.
- Score versionado, factores explicativos y consulta autorizada.
- Expedientes documentales privados.
- Estados de cuenta y calendarios de cuotas en PDF.
- Reportes operativos y exportación CSV.
- Auditoría de accesos y operaciones sensibles.

## 3. Tenencia múltiple y autorización

Las entidades operativas utilizan `cooperative_id`. El trait `BelongsToCooperative` aplica un alcance global según el usuario autenticado y asigna el tenant durante la creación. El administrador de plataforma es la única excepción para vistas globales.

Se implementaron los roles administrador de plataforma, administrador de cooperativa, oficial de crédito, cajero, socio y auditor. Las rutas aplican middleware de rol y las acciones sensibles vuelven a comprobar permisos. El socio solo consulta sus propias membresías, cuentas, préstamos, score y documentos.

## 4. Integridad financiera

Los depósitos, retiros, reversos, aprobaciones y pagos se ejecutan dentro de transacciones de base de datos y bloquean los registros afectados durante el cálculo. El balance no se modifica desde formularios generales. Un movimiento confirmado se corrige creando otro movimiento vinculado mediante `reversal_of_id`.

La aprobación crea el préstamo y su calendario mediante cuota nivelada. Los pagos se aplican primero a intereses pendientes y después a capital. Cada operación relevante crea un evento de auditoría.

## 5. Score implementado

El modelo activo conserva versión, pesos y umbrales. Los factores iniciales son cumplimiento, capacidad, ahorros, exposición, estabilidad y resiliencia; sus pesos suman 100 %. Cada cálculo conserva entradas, factores, categoría, confianza y fecha de corte.

El score produce una recomendación, no una decisión automática. La aprobación o rechazo requiere un oficial autorizado y una justificación. Los usuarios sin información suficiente reciben la categoría correspondiente en lugar de un riesgo artificial.

## 6. Experiencia de usuario

Cada rol inicia en un dashboard con indicadores y tareas autorizadas. La interfaz dispone de temas claro, oscuro y del sistema; la selección se conserva en el usuario. El diseño es responsivo, mantiene foco visible, navegación por teclado, contraste y reducción de movimiento.

La validación en navegador cubrió acceso, dashboard, socios, ahorros, préstamos, score y auditoría en escritorio y móvil. No se observaron errores de consola en los recorridos verificados.

## 7. Instalación

Requisitos: Docker Desktop con Compose.

```bash
cd application
cp .env.docker.example .env.docker
SEED_DATABASE=true docker compose --env-file .env.docker up -d --build --wait
```

La aplicación estará disponible en `http://localhost:8000`. El endpoint `http://localhost:8000/up` permite comprobar la salud del servicio.

La carga es idempotente: `orcodom:seed-if-empty` no duplica usuarios ni operaciones al reiniciar. Después de la primera ejecución se puede omitir `SEED_DATABASE=true`.

## 8. Credenciales de demostración

La contraseña común es `Orcodom2026!`.

| Rol | Cooperativa Horizonte |
|---|---|
| Administrador | `admin@horizonte.test` |
| Oficial de crédito | `credito@horizonte.test` |
| Cajero | `caja@horizonte.test` |
| Auditor | `auditor@horizonte.test` |
| Socio | `socio1@horizonte.test` |

El administrador global utiliza `plataforma@orcodom.test`. La segunda organización utiliza los mismos prefijos con `@progreso.test`, lo que permite demostrar aislamiento entre tenants.

## 9. Pruebas ejecutadas

La suite automatizada contiene 12 pruebas y 51 aserciones. Cubre autenticación, autorización, aislamiento, ahorro y reverso, score, crédito completo, privacidad del socio, documentos, exportación CSV y generación de PDF.

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 php artisan test
docker run --rm -v "$PWD":/app -w /app composer:2 vendor/bin/pint --test
```

El stack Docker fue probado con ambos servicios saludables y respuestas HTTP 200 para acceso y salud.

## 10. Respaldo y restauración

```bash
./scripts/backup.sh
./scripts/restore.sh backups/orcodom-AAAAMMDD-HHMMSS.dump
```

El respaldo utiliza formato personalizado de PostgreSQL, conserva siete días de archivos locales y admite restauración documentada. Para producción deberá copiarse también el volumen de documentos privados hacia un destino cifrado.

## 11. Despliegue público

No se realizó despliegue público porque todavía no existen VPS, dominio ni credenciales. Antes de publicarlo se deberán reemplazar todos los secretos de demostración, desactivar `APP_DEBUG`, configurar HTTPS, restringir PostgreSQL, automatizar respaldos externos y ejecutar pruebas de aceptación en el entorno final.

## 12. Limitaciones

- Las fórmulas y tasas son académicas y no representan políticas de una cooperativa real.
- Correo, bancos, transferencias y notificaciones externas permanecen simulados.
- La validación funcional fue automatizada y no sustituye pruebas con usuarios reales.
- El score requiere validación estadística, jurídica y de sesgos antes de cualquier uso real.