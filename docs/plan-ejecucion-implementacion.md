# Plan de ejecución para la implementación

## 1. Propósito

Este plan organiza la transición desde el análisis y el prototipo navegable de ORCODOM hacia un sistema codificado, funcional y demostrable. Su resultado esperado es un producto mínimo viable (MVP) acompañado por evidencia técnica de su implementación, pruebas y despliegue.

El prototipo actual valida la navegación y los requisitos, pero no sustituye al sistema final porque todavía no dispone de persistencia, reglas ejecutables, autenticación ni integración entre interfaz, API y base de datos.

## 2. Objetivo del MVP

Al finalizar la implementación, un usuario autorizado deberá poder completar el siguiente flujo principal:

1. Iniciar sesión en una cooperativa.
2. Registrar una persona y su membresía como socio.
3. Crear una cuenta de ahorro y registrar movimientos.
4. Crear una solicitud de préstamo.
5. Calcular y consultar el score del socio.
6. Aprobar o rechazar la solicitud según permisos y reglas.
7. Registrar el desembolso, consultar cuotas y aplicar pagos.
8. Consultar balances, historial y evidencia de auditoría.

Este recorrido vertical será el primer hito funcional porque permite comprobar conjuntamente arquitectura, seguridad, persistencia, reglas de negocio, API e interfaz.

## 3. Decisiones técnicas aprobadas

La implementación utilizará Laravel, Blade, Livewire y PostgreSQL bajo un monolito modular. El sistema será multiempresa desde el MVP, utilizará una base compartida con `cooperativa_id`, autenticación por correo y contraseña, migraciones versionadas y contenedores Docker.

El detalle, las dudas aclaradas, los riesgos aceptados y los asuntos externos pendientes se conservan en el [registro de decisiones para la implementación](registro-decisiones-implementacion.md), que constituye la línea base técnica aprobada el 23 de septiembre de 2026.

## 4. Alcance funcional prioritario

| Prioridad | Módulo | Capacidades mínimas |
|---|---|---|
| P1 | Acceso y cooperativas | Inicio de sesión, usuarios, roles, permisos y contexto de cooperativa |
| P1 | Personas y socios | Registro de persona, membresía, consulta y actualización controlada |
| P1 | Ahorros | Cuenta, depósitos, retiros, balance, historial y reversos |
| P1 | Préstamos | Solicitud, evaluación, decisión, desembolso, cuotas y pagos |
| P1 | Score | Cálculo reproducible, factores, resultado, versión de reglas y explicación |
| P2 | Auditoría | Registro de operaciones críticas, actor, fecha y valores relevantes |
| P2 | Reportes | Resumen de socios, ahorros, cartera y morosidad con datos simulados |
| P3 | Funciones futuras | Integraciones bancarias, notificaciones externas y reportes regulatorios avanzados |

Las capacidades P3 no deben desplazar los recorridos P1 requeridos para demostrar un sistema completo.

## 5. Fases de ejecución

### Fase 1. Preparación técnica

- Crear la estructura del frontend y el backend.
- Configurar PostgreSQL, migraciones y datos iniciales.
- Definir variables de entorno sin incluir secretos en el repositorio.
- Incorporar validación, manejo uniforme de errores y registro de eventos.
- Configurar comandos reproducibles para desarrollo, pruebas y construcción.

**Resultado:** aplicación base ejecutable localmente y conectada a una base de datos.

### Fase 2. Identidad y aislamiento

- Implementar usuarios, inicio y cierre de sesión.
- Aplicar permisos por rol en backend e interfaz.
- Implementar la identidad global de persona y la membresía por cooperativa.
- Verificar que un usuario no pueda consultar datos de otra cooperativa.

**Resultado:** acceso controlado y registro seguro de socios.

### Fase 3. Ahorros y movimientos

- Crear cuentas de ahorro.
- Registrar depósitos, retiros y reversos como movimientos inmutables.
- Calcular balance e historial desde los movimientos persistidos.
- Impedir montos inválidos, saldos negativos no autorizados y modificaciones destructivas.

**Resultado:** ciclo funcional de ahorro con trazabilidad.

### Fase 4. Préstamos y score

- Registrar solicitudes y sus datos de evaluación.
- Implementar el motor de score conforme a la especificación aprobada.
- Conservar versión de reglas, factores y resultado de cada evaluación.
- Implementar decisión, desembolso, calendario de cuotas y pagos.

**Resultado:** recorrido completo desde la solicitud hasta la administración del préstamo.

### Fase 5. Reportes, auditoría y experiencia de usuario

- Conectar las pantallas del prototipo con la API real.
- Completar estados de carga, validaciones, errores y permisos visibles.
- Añadir paneles y reportes básicos.
- Comprobar adaptación a escritorio y móvil.

**Resultado:** MVP navegable y presentable con evidencia de operaciones.

### Fase 6. Pruebas y estabilización

- Ejecutar pruebas unitarias del score y los cálculos financieros.
- Ejecutar pruebas de integración de API y base de datos.
- Probar roles, aislamiento entre cooperativas y operaciones no autorizadas.
- Automatizar los casos de uso prioritarios y realizar pruebas de aceptación.
- Corregir defectos críticos y preparar datos ficticios para la demostración.

**Resultado:** versión candidata sin defectos críticos conocidos.

### Fase 7. Despliegue y cierre

- Preparar servidor o plataforma de despliegue, HTTPS y secretos.
- Ejecutar migraciones y cargar datos de demostración.
- Configurar respaldo, recuperación y monitoreo básico.
- Ensayar la demostración final y documentar el procedimiento de instalación.

**Resultado:** sistema accesible en el entorno acordado y reproducible desde la documentación.

## 6. Estrategia de construcción

GitHub Copilot realizará la implementación integral mediante incrementos verticales y mantendrá el sistema ejecutable durante la construcción. Cada incremento deberá incluir, cuando corresponda:

- Modelo y migración de base de datos.
- Regla de negocio y controles de seguridad en backend.
- Endpoint o servicio de aplicación.
- Pantalla conectada a datos reales.
- Pruebas automatizadas y criterios de aceptación.
- Actualización de la documentación de implementación.

No se considerará terminado un módulo que solo tenga interfaz, base de datos o API sin integración demostrable.

El equipo del proyecto revisará los recorridos, resolverá dudas de negocio y aprobará los resultados. La planificación no limitará artificialmente la codificación según horas humanas disponibles; el avance se medirá mediante requisitos implementados y validaciones superadas.

## 7. Definición de terminado

Una historia o módulo estará terminado cuando:

- Cumpla sus criterios de aceptación y requisitos trazados.
- Respete permisos y aislamiento entre cooperativas.
- Valide entradas y responda con errores comprensibles.
- Incluya migraciones y datos de prueba cuando sean necesarios.
- Tenga pruebas automatizadas proporcionales a su riesgo.
- Haya sido revisado por otro integrante.
- Funcione en el entorno de demostración.
- Esté reflejado en la documentación técnica.

## 8. Plan de pruebas mínimo

| Nivel | Objetivo principal |
|---|---|
| Unitario | Score, intereses, cuotas, balances, validaciones y transiciones de estado |
| Integración | Persistencia, transacciones, API, permisos y aislamiento multiempresa |
| Sistema | Recorridos completos de socio, ahorro, préstamo y pago |
| Seguridad | Autenticación, autorización, entradas inválidas y acceso cruzado |
| Aceptación | Demostración de casos de uso prioritarios con datos ficticios |
| Recuperación | Respaldo y restauración básica de la base de datos |

## 9. Documentación de implementación

El documento final deberá ampliar el análisis con:

- Tecnologías utilizadas y justificación.
- Arquitectura realmente implementada.
- Modelo físico y migraciones de base de datos.
- Módulos, endpoints y reglas desarrolladas.
- Capturas del sistema funcional.
- Fragmentos de código relevantes y explicados.
- Estrategia de seguridad y manejo de datos.
- Pruebas ejecutadas, resultados y defectos corregidos.
- Instrucciones de instalación, configuración y despliegue.
- Comparación entre requisitos planificados y funcionalidades entregadas.
- Limitaciones conocidas y trabajo futuro.

La documentación deberá actualizarse durante cada incremento y no solamente al terminar la programación.

## 10. Hitos de control

| Hito | Evidencia requerida |
|---|---|
| H1 - Base ejecutable | Frontend, backend y base de datos levantados mediante instrucciones reproducibles |
| H2 - Acceso y socio | Inicio de sesión, permisos y registro de membresía funcionando |
| H3 - Ahorros | Cuenta, movimientos, balance, reverso y pruebas |
| H4 - Préstamo y score | Solicitud, evaluación explicable, decisión y pruebas |
| H5 - MVP integrado | Flujo vertical completo desde socio hasta pago y auditoría |
| H6 - Entrega | Despliegue, documentación de implementación y demostración ensayada |

## 11. Próxima acción

La siguiente sesión de trabajo deberá convertir el hito H1 en tareas técnicas y construir una base ejecutable. Después se implementará primero el flujo de acceso y registro de socio, manteniendo el sistema desplegable y demostrable al concluir cada incremento.

Este plan complementa el [plan del proyecto y ciclo de vida](plan-proyecto-sdlc.md), la [arquitectura y datos](arquitectura-y-datos.md), la [especificación de requisitos](especificacion-requisitos.md) y el [plan de pruebas](plan-pruebas.md).