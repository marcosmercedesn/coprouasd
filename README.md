# ORCODOM - Organizador de Cooperativas Dominicanas

ORCODOM es una aplicación web académica multiempresa para administrar cooperativas dominicanas. Incluye autenticación por roles, socios, ahorros, préstamos, score financiero explicable, documentos privados, reportes, auditoría y generación de PDF.

La forma recomendada de ejecutarla localmente es mediante Docker Compose. Este método levanta la aplicación, PostgreSQL, las migraciones y los datos ficticios sin instalar PHP o PostgreSQL en la computadora anfitriona.

> Todos los datos, documentos, identidades y operaciones incluidos son ficticios. El sistema no debe utilizarse con información financiera real sin una revisión de seguridad, cumplimiento y despliegue.

## Contenido

- [Tecnologías y módulos](#tecnologías-y-módulos)
- [Requisitos](#requisitos)
- [Inicio rápido con Docker](#inicio-rápido-con-docker)
- [Despliegue privado de producción](#despliegue-privado-de-producción)
- [Acceso público por HTTPS](#acceso-público-por-https)
- [Configuración local](#configuración-local)
- [Carga de datos ficticios](#carga-de-datos-ficticios)
- [Credenciales de demostración](#credenciales-de-demostración)
- [Operación diaria](#operación-diaria)
- [Base de datos local](#base-de-datos-local)
- [Ejecución nativa con SQLite](#ejecución-nativa-con-sqlite)
- [Pruebas y calidad](#pruebas-y-calidad)
- [Respaldos y restauración](#respaldos-y-restauración)
- [Capturas y documentación final](#capturas-y-documentación-final)
- [Solución de problemas](#solución-de-problemas)
- [Seguridad](#seguridad)

## Tecnologías y módulos

| Área | Tecnología o capacidad |
|---|---|
| Backend | PHP 8.4 en Docker y Laravel 12 |
| Interfaz | Blade, Livewire 4, CSS propio y Lucide |
| Base de datos | PostgreSQL 17 en Docker; SQLite para pruebas y ejecución nativa |
| PDF | Dompdf |
| Pruebas | PHPUnit y pruebas Feature de Laravel |
| Evidencia visual | Playwright con Chromium |
| Infraestructura local | Docker Compose |
| Documentación | Markdown, PlantUML, Pandoc y WeasyPrint |

Módulos funcionales:

- Administración de cooperativas y aislamiento multiempresa.
- Usuarios y roles: plataforma, administrador, oficial de crédito, cajero, auditor y socio.
- Afiliación y decisiones de membresía, fichas de socios, notas internas e invitaciones de un solo uso.
- Directorio y detalle de cuentas de ahorro, con depósitos, retiros y reversos.
- Configuración de productos de préstamo con condiciones congeladas, simulación y evaluación, aprobación y desembolso por roles separados.
- Módulo de cobros con filtro de cuotas vencidas y registro de pagos desde el préstamo.
- Score financiero versionado y explicable.
- Expedientes documentales privados.
- Reportes de cartera y cuadre de caja con filtros, totales y exportación CSV.
- Estados de cuenta y calendarios de cuotas en PDF.
- Registro de auditoría de acciones sensibles.
- Temas claro, oscuro y del sistema.

## Estructura del repositorio

```text
coprouasd/
├── application/        Aplicación Laravel ejecutable
├── diagrams/           Fuentes PlantUML y diagramas generados
├── docs/               Documentación y capturas del sistema
├── prototype/          Prototipo navegable inicial
├── scripts/            Compilación del trabajo final
└── dist/               PDF final generado
```

Los comandos de aplicación mostrados en esta guía parten del directorio `application/`, salvo que se indique lo contrario.

## Requisitos

### Opción recomendada: Docker

- Docker Desktop o Docker Engine reciente.
- Docker Compose v2, disponible como `docker compose`.
- Al menos 2 GB libres para imágenes, contenedores y volúmenes.
- Puerto TCP `8000` disponible, o seleccionar otro mediante `APP_PORT`.

Verificar la instalación:

```bash
docker --version
docker compose version
docker info
```

Si `docker info` falla, se debe iniciar Docker Desktop antes de continuar.

### Opción nativa

- PHP 8.2 o posterior.
- Composer 2.
- Extensiones PHP habituales de Laravel, incluyendo PDO SQLite, mbstring, OpenSSL, XML y GD.
- Node.js 20.19 o posterior, o 22.12 o posterior, solo para reconstruir recursos o generar capturas.

## Inicio rápido con Docker

Desde la raíz del repositorio:

```bash
cd application
cp .env.docker.example .env.docker
docker compose --env-file .env.docker up -d --build --wait
```

La plantilla ya contiene `SEED_DATABASE=true`, por lo que el primer inicio realiza automáticamente estas tareas:

1. Construye la imagen de PHP y descarga las dependencias de producción.
2. Levanta PostgreSQL 17.
3. Espera hasta que PostgreSQL esté saludable.
4. Ejecuta `php artisan migrate --force`.
5. Ejecuta `php artisan orcodom:seed-if-empty`.
6. Inicia el servidor Laravel en el puerto configurado.

Abrir:

- Aplicación: <http://localhost:8000>
- Acceso: <http://localhost:8000/acceso>
- Estado de salud: <http://localhost:8000/up>

Comprobar que ambos servicios estén saludables:

```bash
docker compose --env-file .env.docker ps
curl -I http://localhost:8000/up
```

La salida de `docker compose ps` debe mostrar `database` y `app` en estado `healthy`.

## Despliegue privado de producción

En un servidor con Docker Engine y Compose v2, copia el directorio
`application/` de una revisión aprobada a un directorio de lanzamiento, por
ejemplo `/opt/orcodom/releases/<revisión>/application/`. No copies archivos
`.env`, dependencias ni datos locales. Nginx solo escucha en `127.0.0.1:8000`;
PHP-FPM y PostgreSQL no publican puertos. Esta configuración no habilita
acceso público.

Una sola vez, crea los volúmenes externos y un archivo de producción fuera
del directorio de lanzamiento. Conserva el archivo entre actualizaciones:
cambiar `APP_KEY` invalida los datos cifrados con la clave anterior y cambiar
el archivo no cambia por sí solo la contraseña de un PostgreSQL ya inicializado.

```bash
install -d -m 0700 /opt/orcodom
docker volume create orcodom-production-db
docker volume create orcodom-production-documents
(
  umask 077
  set -eC
  key=$(openssl rand -base64 32)
  password=$(openssl rand -hex 32)
  printf 'APP_KEY=base64:%s\nDB_PASSWORD=%s\n' "$key" "$password" > /opt/orcodom/.env.production
)
```

Desde el `application/` del lanzamiento, selecciona un identificador de imagen
único (por ejemplo, el SHA de Git) y ejecuta:

```bash
export ORCODOM_RELEASE='<revisión>'
compose() { docker compose --env-file /opt/orcodom/.env.production -f compose.production.yaml "$@"; }
compose config --quiet
compose build app web
compose up -d --wait database
compose run --rm --no-deps app php artisan migrate --force
compose up -d --no-build --wait
curl --fail http://127.0.0.1:8000/up
```

No se cargan usuarios ni datos de demostración. Si aún no tienes un administrador,
crea uno y guarda su contraseña aleatoria en un archivo accesible solo por el
usuario que despliega:

```bash
(
  umask 077
  set -C
  compose exec -T app php artisan orcodom:create-platform-admin admin@orcodom.test \
    > /opt/orcodom/admin.initial-password
)
```

Recupera la contraseña en una terminal SSH privada, guárdala en un gestor de
contraseñas y elimina el archivo inicial. No la copies a registros ni a Git.
Desde tu equipo, abre el túnel y visita <http://127.0.0.1:8000/acceso>:

```bash
ssh -N -o ExitOnForwardFailure=yes -L 127.0.0.1:8000:127.0.0.1:8000 'root@<servidor>'
```

Antes de actualizar, respalda la base con
`compose exec -T database pg_dump -U orcodom -d orcodom -Fc` y los documentos con
`compose exec -T app tar -C storage/app/private -czf - .`, cada salida a un
archivo distinto. Protege ambos respaldos y la configuración, guarda copias
cifradas fuera del servidor y prueba la restauración en volúmenes separados.
Para volver a un lanzamiento compatible con el esquema actual, selecciona su
directorio e identificador y ejecuta `compose up -d --no-build --wait` sin
revertir migraciones automáticamente. Si el esquema no es compatible, planifica
una restauración: puede perder los datos posteriores al respaldo.

## Acceso público por HTTPS

Para `coop.marcosmercedes.com`, Nginx en el servidor termina TLS y reenvía las
solicitudes al puerto local de Compose. No publiques los puertos de PHP ni
PostgreSQL. Agrega estos valores al archivo de producción del servidor y
recrea los servicios con Compose:

```dotenv
APP_URL=https://coop.marcosmercedes.com
SESSION_SECURE_COOKIE=true
```

En un servidor Ubuntu con Nginx y Certbot, habilita primero el puerto 80 y
sirve `/var/www/html` para obtener el certificado con
`certbot certonly --webroot -w /var/www/html -d coop.marcosmercedes.com`.
Instala [coop-origin.conf](application/docker/production/coop-origin.conf) en
`/etc/nginx/sites-available/orcodom` y actívalo en `sites-enabled` en lugar del
sitio por defecto. Instala [reload-origin](application/docker/production/reload-origin)
con permisos de ejecución en `/etc/letsencrypt/renewal-hooks/deploy/` y
habilita `certbot.timer`. Valida con `nginx -t`, recarga Nginx y verifica
`/up`, la redirección HTTP y el inicio de sesión desde Internet. Si el DNS
está proxificado por Cloudflare, selecciona **Full (strict)**, no **Flexible**.

Si el sitio es una demostración y solo contiene datos ficticios, carga los
ejemplos una vez con `compose exec -T app php artisan db:seed --force`. El seeder
crea dos cooperativas, 50 socios y 20 solicitudes de préstamo. Nunca lo ejecutes
en un sitio que maneje datos reales o que ya tenga los ejemplos cargados.

Para actualizar la demostración existente, usa la habilidad
[/deploy](.github/skills/deploy/SKILL.md) o ejecuta
`bash scripts/deploy-orcodom.sh` desde `main` limpio y publicado en `origin`.
El script respalda la base y los documentos en el servidor, aplica las
migraciones sin volver a cargar datos ficticios y comprueba el origen y la
URL pública. Las migraciones deben ser compatibles con la versión anterior:
si falla el cambio de contenedores, el script recupera las imágenes anteriores,
no revierte la base de datos.

## Configuración local

El archivo `application/.env.docker` no se versiona. Se crea a partir de `.env.docker.example` y controla los valores utilizados por Compose.

```dotenv
APP_PORT=8000
APP_KEY=base64:b3Jjb2RvbS1hY2FkZW1pYy1rZXktMjAyNi0wMDAwMDE=
DB_DATABASE=orcodom
DB_USERNAME=orcodom
DB_PASSWORD=orcodom_local
SEED_DATABASE=true
```

| Variable | Uso |
|---|---|
| `APP_PORT` | Puerto publicado en la computadora anfitriona. |
| `APP_KEY` | Clave criptográfica de Laravel. Solo es válida para desarrollo local. |
| `DB_DATABASE` | Nombre de la base PostgreSQL. |
| `DB_USERNAME` | Usuario PostgreSQL. |
| `DB_PASSWORD` | Contraseña PostgreSQL. |
| `SEED_DATABASE` | Si es `true`, intenta cargar datos ficticios cuando inicia la aplicación. |

Para usar otro puerto:

```dotenv
APP_PORT=8080
```

Después se accede mediante <http://localhost:8080>. Cualquier cambio del archivo requiere recrear los contenedores:

```bash
docker compose --env-file .env.docker up -d --build --force-recreate --wait
```

## Carga de datos ficticios

### Carga automática en el primer inicio

Con `SEED_DATABASE=true`, el entrypoint llama a `orcodom:seed-if-empty`. Este comando verifica si existe algún usuario:

- Si la base está vacía, ejecuta el seeder completo.
- Si ya existen usuarios, no vuelve a cargar registros ni genera duplicados.

El conjunto inicial contiene:

- 1 administrador global de plataforma.
- 2 cooperativas: Horizonte y Progreso.
- 4 usuarios operativos por cooperativa.
- 6 socios y 6 cuentas de ahorro por cooperativa.
- 1 usuario socio por cooperativa.
- 12 scores financieros ficticios.
- 2 solicitudes de préstamo por cooperativa.
- 1 préstamo activo con 12 cuotas por cooperativa.
- Productos de préstamo, movimientos iniciales y eventos asociados.

### Cargar una base vacía que ya está en ejecución

```bash
docker compose --env-file .env.docker exec app php artisan orcodom:seed-if-empty
```

### Ejecutar el seeder directamente

Solo debe hacerse sobre una base vacía porque el seeder crea registros con correos y claves únicas:

```bash
docker compose --env-file .env.docker exec app php artisan db:seed --force
```

### Reiniciar solo las tablas y volver a cargar datos

Esta operación elimina todos los registros de PostgreSQL. Crear un respaldo antes si existe información que deba conservarse.

```bash
docker compose --env-file .env.docker exec app \
	php artisan migrate:fresh --seed --force
```

Los documentos físicos almacenados en el volumen privado no se eliminan con `migrate:fresh`. Para una limpieza completa se debe eliminar también el volumen de almacenamiento.

### Reinicio local completo

El siguiente procedimiento elimina la base de datos y los documentos privados locales:

```bash
docker compose --env-file .env.docker down -v
docker compose --env-file .env.docker up -d --build --wait
```

`down -v` es destructivo. No debe ejecutarse en un ambiente que contenga información que se quiera conservar.

### Iniciar sin datos de demostración

Cambiar en `.env.docker`:

```dotenv
SEED_DATABASE=false
```

Después crear o recrear los contenedores:

```bash
docker compose --env-file .env.docker up -d --build --force-recreate --wait
```

Las migraciones se ejecutarán, pero las tablas permanecerán sin datos funcionales. Para usar la interfaz será necesario crear al menos una cooperativa y un usuario mediante consola, seeder propio o importación controlada.

### Cargar datos propios en local

ORCODOM no incluye una importación genérica desde la interfaz porque las entidades financieras tienen relaciones, claves foráneas y reglas de tenant. Para desarrollo local se pueden usar tres métodos controlados.

#### Restaurar un dump de PostgreSQL

Es el método recomendado para copiar un ambiente local completo:

```bash
./scripts/restore.sh backups/orcodom-AAAAMMDD-HHMMSS.dump
```

El dump debe corresponder a una versión compatible de las migraciones.

#### Ejecutar un archivo SQL

Para datos preparados manualmente:

```bash
docker compose --env-file .env.docker exec -T database \
	psql -U orcodom -d orcodom < datos-locales.sql
```

Con credenciales personalizadas, sustituir el usuario y la base. Los registros operativos deben incluir un `cooperative_id` válido y respetar el orden de las relaciones.

#### Crear un seeder local

```bash
docker compose --env-file .env.docker exec app \
	php artisan make:seeder LocalDataSeeder
```

Después de implementar el seeder en `application/database/seeders/LocalDataSeeder.php` y reconstruir la imagen:

```bash
docker compose --env-file .env.docker up -d --build --wait app
docker compose --env-file .env.docker exec app \
	php artisan db:seed --class=LocalDataSeeder --force
```

No se deben insertar contraseñas en texto plano. Los usuarios creados mediante PHP deben usar `Hash::make(...)`. Tampoco se deben copiar identificaciones o expedientes reales al repositorio.

## Credenciales de demostración

La contraseña común de todos los usuarios ficticios es `Orcodom2026!`.

| Rol | Cooperativa Horizonte | Cooperativa Progreso |
|---|---|---|
| Administrador | `admin@horizonte.test` | `admin@progreso.test` |
| Oficial de crédito | `credito@horizonte.test` | `credito@progreso.test` |
| Cajero | `caja@horizonte.test` | `caja@progreso.test` |
| Auditor | `auditor@horizonte.test` | `auditor@progreso.test` |
| Socio | `socio1@horizonte.test` | `socio1@progreso.test` |

Administrador global:

```text
Correo: plataforma@orcodom.test
Contraseña: Orcodom2026!
```

El uso de las dos cooperativas permite verificar visualmente el aislamiento de datos entre tenants.

## Operación diaria

### Iniciar servicios existentes

```bash
docker compose --env-file .env.docker up -d --wait
```

### Consultar estado

```bash
docker compose --env-file .env.docker ps
```

### Consultar logs

```bash
# Todos los servicios
docker compose --env-file .env.docker logs --tail=200

# Aplicación en tiempo real
docker compose --env-file .env.docker logs -f app

# PostgreSQL en tiempo real
docker compose --env-file .env.docker logs -f database
```

### Ejecutar comandos Artisan

```bash
docker compose --env-file .env.docker exec app php artisan about
docker compose --env-file .env.docker exec app php artisan route:list
docker compose --env-file .env.docker exec app php artisan migrate:status
docker compose --env-file .env.docker exec app php artisan tinker
```

### Limpiar cachés de Laravel

```bash
docker compose --env-file .env.docker exec app php artisan optimize:clear
```

### Reiniciar servicios

```bash
docker compose --env-file .env.docker restart
```

### Detener sin eliminar datos

```bash
docker compose --env-file .env.docker down
```

Los volúmenes `postgres_data` y `app_storage` permanecen y se reutilizan en el siguiente inicio.

### Reconstruir después de cambiar código

El código se copia dentro de la imagen y no está montado como volumen. Después de modificar PHP, Blade, CSS, JavaScript o dependencias se debe reconstruir:

```bash
docker compose --env-file .env.docker up -d --build --wait app
```

## Base de datos local

### Abrir `psql` dentro del contenedor

Con los valores predeterminados:

```bash
docker compose --env-file .env.docker exec database \
	psql -U orcodom -d orcodom
```

Comandos útiles dentro de `psql`:

```text
\dt
SELECT COUNT(*) FROM users;
SELECT id, name, slug FROM cooperatives;
SELECT role, COUNT(*) FROM users GROUP BY role ORDER BY role;
\q
```

Si se modificaron `DB_USERNAME` o `DB_DATABASE`, se deben usar esos valores en el comando.

### Consultas rápidas mediante Tinker

```bash
docker compose --env-file .env.docker exec app php artisan tinker
```

Ejemplos dentro de Tinker:

```php
App\Models\Cooperative::withCount('memberships')->get();
App\Models\User::select('email', 'role', 'active')->get();
App\Models\SavingsAccount::sum('balance');
App\Models\Loan::sum('outstanding_balance');
```

PostgreSQL no publica el puerto `5432` hacia el host por defecto. Esto reduce exposición accidental. Para inspección se recomienda `docker compose exec database psql`.

## Ejecución nativa con SQLite

Esta variante es útil para desarrollo rápido sin PostgreSQL. No representa exactamente el ambiente Docker recomendado.

```bash
cd application
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Abrir <http://127.0.0.1:8000>.

La plantilla `.env.example` ya usa SQLite. Si se cambia la ruta, puede definirse una ruta absoluta:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/absoluta/coprouasd/application/database/database.sqlite
```

Para ejecutar servidor, cola, Vite y logs en conjunto:

```bash
npm install
composer run dev
```

Si únicamente se utiliza el CSS y JavaScript públicos incluidos, `php artisan serve` es suficiente para recorrer el sistema.

## Pruebas y calidad

Las pruebas usan SQLite en memoria y no alteran PostgreSQL ni sus volúmenes.

Desde `application/`, sin instalar PHP localmente:

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 php artisan test
```

Ejecutar una prueba concreta:

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 \
	php artisan test --filter=test_tenant_scope_prevents_cross_cooperative_queries
```

Verificar formato:

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 vendor/bin/pint --test
```

Aplicar formato automáticamente:

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 vendor/bin/pint
```

Se recomienda el contenedor efímero `composer:2` para estas comprobaciones porque la imagen de ejecución de ORCODOM está optimizada para producción y una clonación limpia puede no incluir dependencias de desarrollo como PHPUnit o Pint.

## Respaldos y restauración

Los scripts se ejecutan desde `application/` y guardan respaldos en `application/backups/`.

### Crear respaldo

Con la configuración predeterminada:

```bash
./scripts/backup.sh
```

El resultado tiene formato personalizado de PostgreSQL:

```text
backups/orcodom-AAAAMMDD-HHMMSS.dump
```

El script elimina respaldos locales de más de siete días.

Si `.env.docker` contiene credenciales personalizadas, exportarlas antes de llamar al script:

```bash
set -a
. ./.env.docker
set +a
./scripts/backup.sh
```

### Restaurar respaldo

La restauración reemplaza objetos existentes en la base seleccionada:

```bash
./scripts/restore.sh backups/orcodom-AAAAMMDD-HHMMSS.dump
```

Con credenciales personalizadas:

```bash
set -a
. ./.env.docker
set +a
./scripts/restore.sh backups/orcodom-AAAAMMDD-HHMMSS.dump
```

El volumen `app_storage` que contiene documentos privados debe respaldarse por separado si se agregaron archivos desde la interfaz. El dump de PostgreSQL solo conserva metadatos y rutas, no el contenido binario del volumen.

Crear un archivo comprimido del almacenamiento privado:

```bash
docker compose --env-file .env.docker exec -T app \
	tar -C storage/app -czf - private > backups/orcodom-private.tar.gz
```

Restaurarlo en el mismo ambiente:

```bash
cat backups/orcodom-private.tar.gz | \
	docker compose --env-file .env.docker exec -T app \
	tar -C storage/app -xzf -
```

La base de datos y el almacenamiento privado deben respaldarse en el mismo corte para evitar metadatos sin archivo o archivos sin registro.

## Capturas y documentación final

### Regenerar capturas reales

La aplicación debe estar activa y cargada con datos ficticios. Después:

```bash
cd application
npm install
npx playwright install chromium
npm run capture:evidence
```

El script inicia sesión con el administrador ficticio y genera:

- Capturas de escritorio con viewport CSS real de `1440 × 900`.
- Una captura móvil con viewport CSS real de `390 × 844`.
- Archivos en `docs/images/sistema/`.

Puede utilizarse otra URL:

```bash
APP_URL=http://localhost:8080 npm run capture:evidence
```

### Generar diagramas y PDF final

En macOS, instala las herramientas y, desde la raíz del repositorio, prepara
el entorno Python que normaliza los enlaces internos del PDF:

```bash
brew install plantuml pandoc weasyprint python
python3 -m venv .build/docs-venv
source .build/docs-venv/bin/activate
python3 -m pip install -r scripts/requirements-docs.txt
```

Desde la raíz del repositorio:

```bash
./scripts/build-docs.sh
```

El resultado se guarda en:

```text
dist/orcodom-trabajo-final.pdf
```

PlantUML genera las figuras desde `diagrams/general/`, `diagrams/score/`, `diagrams/use-cases/` y `diagrams/sequences/`. Pandoc y WeasyPrint compilan el documento maestro y su anexo UML como PDF con texto seleccionable; los diagramas se incrustan como SVG con rótulos buscables. Las capturas de la aplicación permanecen como imágenes. El índice incluye capítulos, secciones y subsecciones; las tablas individuales del diccionario quedan fuera del índice general. Consulta el [inventario de diagramas](diagrams/README.md).

## Solución de problemas

### El puerto 8000 ya está ocupado

Cambiar `APP_PORT` en `.env.docker`, por ejemplo:

```dotenv
APP_PORT=8080
```

Recrear los servicios y abrir <http://localhost:8080>.

### Docker no está disponible

```bash
docker info
```

Si devuelve un error de conexión con el daemon, iniciar Docker Desktop y volver a ejecutar el comando.

### La aplicación responde 500

```bash
docker compose --env-file .env.docker logs --tail=200 app
docker compose --env-file .env.docker exec app php artisan optimize:clear
docker compose --env-file .env.docker exec app php artisan migrate --force
```

### PostgreSQL no está saludable

```bash
docker compose --env-file .env.docker ps
docker compose --env-file .env.docker logs --tail=200 database
```

Comprobar que `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` sean consistentes. Si el volumen fue creado con credenciales diferentes, un cambio posterior de variables no modifica el usuario ya almacenado. En un entorno descartable puede corregirse con un reinicio completo usando `down -v`.

### Los cambios de código no aparecen

La aplicación se copia en la imagen durante el build:

```bash
docker compose --env-file .env.docker up -d --build --force-recreate --wait app
```

Después recargar el navegador sin caché.

### El seeder no vuelve a cargar datos

`orcodom:seed-if-empty` se detiene cuando encuentra usuarios. Para empezar de cero:

```bash
docker compose --env-file .env.docker exec app \
	php artisan migrate:fresh --seed --force
```

### Error de permisos en scripts

```bash
chmod +x application/docker/entrypoint.sh
chmod +x application/scripts/backup.sh application/scripts/restore.sh
chmod +x scripts/build-docs.sh
```

### Verificación mínima del ambiente

```bash
docker compose --env-file .env.docker ps
curl -fsS http://localhost:8000/up
docker compose --env-file .env.docker exec app php artisan about
docker compose --env-file .env.docker exec app php artisan migrate:status
```

## Seguridad

- Las credenciales incluidas son exclusivamente de demostración.
- `APP_DEBUG=true` y la clave incluida no son aceptables para producción.
- Antes de publicar se deben generar secretos nuevos, usar HTTPS y restringir la base de datos.
- Los documentos privados residen en un volumen separado y requieren respaldo propio.
- Los movimientos financieros confirmados se corrigen mediante reversos; no deben editarse directamente en la base.
- El score es una recomendación explicable y no sustituye la decisión humana.
- No se debe exponer PostgreSQL públicamente ni copiar datos reales al seeder.

## Documentación principal

| Documento | Propósito |
|---|---|
| [Trabajo final](dist/orcodom-trabajo-final.pdf) | Entregable compilado con diagramas y capturas reales. |
| [Implementación](docs/implementacion-del-sistema.md) | Arquitectura construida, instalación, pruebas y evidencia visual. |
| [Análisis](docs/analisis-del-sistema.md) | Contexto, procesos, reglas y alcance. |
| [Requisitos](docs/especificacion-requisitos.md) | Requisitos funcionales y no funcionales. |
| [Casos de uso](docs/especificacion-casos-uso.md) | Flujos y actores prioritarios. |
| [Arquitectura y datos](docs/arquitectura-y-datos.md) | Componentes, seguridad y modelo de información. |
| [Plan de pruebas](docs/plan-pruebas.md) | Estrategia, escenarios y criterios de aceptación. |
| [Trazabilidad](docs/matriz-trazabilidad.md) | Relación entre requisitos, diseño, implementación y pruebas. |
| [Aplicación](application/README.md) | Referencia operativa resumida. |

## Equipo

- Adalberto Valdez Peña - 100613265
- Yerik J. Jiménez - 100509159
- Marcos Mercedes Núñez - DE7923

Proyecto académico de Ingeniería de Software I (INF5220), Universidad Autónoma de Santo Domingo.
