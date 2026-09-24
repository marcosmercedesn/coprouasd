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