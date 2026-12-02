# ORCODOM · Diagramas de casos de uso

Duración sugerida: 8 a 10 minutos. Presentación independiente de la defensa general.

- [PowerPoint](../dist/orcodom-casos-de-uso.pptx).
- [PDF](../dist/orcodom-casos-de-uso.pdf).
- [HTML](../dist/orcodom-casos-de-uso.html).

Incluye los ocho diagramas de casos de uso del cuerpo del trabajo final. Usa las mismas imágenes de las fuentes PlantUML oficiales. El [inventario UML](../diagrams/README.md) enlaza las secuencias y los diagramas del anexo.

## Regenerar

Con las dependencias del generador preparadas:

```bash
bash scripts/build-docs.sh
npm install --prefix .build/presentation-tools --no-audit --no-fund pptxgenjs@4.0.1
node scripts/build-presentation.mjs --use-cases
```

No requiere tener la aplicación iniciada. El PDF de la presentación se genera con Chromium de Playwright, usando las dependencias de desarrollo de application.

## Guion

### 1. ORCODOM

- Universidad Autónoma de Santo Domingo
- Actores, objetivos y límites del sistema
- Adalberto Valdez Peña · 100613265
- Yerik J. Jiménez · 100509159
- Marcos Mercedes Núñez · DE7923

**Exposición:** Presentar quién utiliza el sistema y qué puede hacer cada rol. El PDF final contiene también las secuencias y el anexo técnico.

**Fuente:** diagrams/general/casos-uso-general.puml; docs/especificacion-casos-uso.md

### 2. Cómo interpretar los diagramas

- Actor: rol externo que interactúa con ORCODOM.
- Óvalo: objetivo del actor; rectángulo: límite del sistema.
- «include» incorpora comportamiento; «extend» agrega un paso condicional.
- Los mensajes, las decisiones y el orden pertenecen a los diagramas de secuencia.

**Exposición:** La aprobación previa es precondición del desembolso, no una nueva aprobación ejecutada por Caja.

**Fuente:** docs/especificacion-casos-uso.md; diagrams/README.md

### 3. ORCODOM: visión completa

- Socios, ahorros, préstamos, cobros y score.
- Administración local, plataforma y auditoría.

**Exposición:** El mapa general resume capacidades; las vistas temáticas precisan los controles y permisos.

**Fuente:** diagrams/general/casos-uso-general.puml

### 4. Afiliación y ficha del socio

- El administrador registra y decide la afiliación.
- El socio consulta su ficha y pide correcciones.
- Las notas internas no se muestran al socio.

**Exposición:** La aprobación activa la membresía. La invitación al portal se emite por separado.

**Fuente:** diagrams/use-cases/uc-d04-socios.puml

### 5. Desvinculación del socio

- El socio solicita y el administrador decide.
- Saldos o créditos pendientes bloquean la baja.
- Solo se revoca el acceso a esa cooperativa.

**Exposición:** El historial se conserva; el auditor lo consulta sin resolver solicitudes.

**Fuente:** diagrams/use-cases/uc-d05-desvinculacion.puml

### 6. Ahorros y Caja

- Caja abre cuentas, deposita y registra retiros.
- El administrador registra reversos con motivo.
- El historial enlaza comprobantes PDF.

**Exposición:** El retiro no procede con saldo insuficiente, y el reverso no borra el movimiento original.

**Fuente:** diagrams/use-cases/uc-d07-ahorros.puml

### 7. Productos y originación de crédito

- El oficial evalúa y el administrador decide.
- Las condiciones se congelan al enviar.
- Caja confirma el desembolso por separado.

**Exposición:** La decisión es humana y las funciones de evaluación, aprobación y desembolso se mantienen separadas.

**Fuente:** diagrams/use-cases/uc-d08-originacion.puml

### 8. Cobros y administración de préstamos

- Pago ordinario y abono a capital son distintos.
- El abono puede reducir cuota o acortar plazo.
- Solo se reversa el último pago elegible.

**Exposición:** El reverso restaura el calendario y saldo anteriores a partir de la instantánea.

**Fuente:** diagrams/use-cases/uc-d09-cobros.puml

### 9. Score financiero y consentimiento

- El socio controla la consolidación.
- El cálculo conserva la versión y los factores.
- API y certificado externos son futuros.

**Exposición:** El puntaje orienta la evaluación; no decide el crédito ni revela operaciones de otras cooperativas.

**Fuente:** diagrams/score/casos-uso-score.puml

### 10. Reportes de cartera y cuadre de Caja

- Cartera: filtros, totales y CSV.
- Caja: entradas, salidas y reversos registrados.
- Las exportaciones quedan auditadas.

**Exposición:** El cuadre no equivale a un cierre físico de efectivo.

**Fuente:** diagrams/use-cases/uc-d11-reportes.puml

### 11. Roles, operaciones y trazabilidad

- El trabajo final incluye 12 diagramas de casos de uso y 30 secuencias.
- El anexo amplía acceso, documentos y recorridos complementarios.
- La API externa de score y la integración bancaria no se presentan como disponibles.

**Exposición:** Cerrar con la distinción entre responsabilidades (casos de uso) y validaciones y orden de ejecución (secuencias).

**Fuente:** docs/especificacion-casos-uso.md; docs/anexo-diagramas-uml.md; diagrams/README.md
