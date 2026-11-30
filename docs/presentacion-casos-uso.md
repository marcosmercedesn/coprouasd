# ORCODOM · Diagramas de casos de uso

Duración sugerida: 8 a 10 minutos. Presentación independiente de la defensa general.

- [PowerPoint](../dist/orcodom-casos-de-uso.pptx).
- [PDF](../dist/orcodom-casos-de-uso.pdf).
- [HTML](../dist/orcodom-casos-de-uso.html).

Incluye los dos diagramas originales completos y cuatro vistas temáticas derivadas para facilitar su lectura. Las vistas temáticas son imágenes; los títulos y descripciones del PowerPoint son editables. Los originales no se modifican. Las notas de cada diapositiva documentan las fuentes y las diferencias entre diseño, implementación y evolución futura.

## Regenerar

Con PlantUML instalado y las dependencias del generador preparadas:

```bash
npm install --prefix .build/presentation-tools --no-audit --no-fund pptxgenjs@4.0.1
node scripts/build-presentation.mjs --use-cases
```

No requiere tener la aplicación iniciada. Las fuentes y PNG de las vistas temáticas se generan en .build/casos-uso a partir del módulo scripts/use-case-presentation.mjs. El PDF se genera con Chromium de Playwright, usando las dependencias de desarrollo de application.

## Guion

### 1. ORCODOM

- Universidad Autónoma de Santo Domingo
- Actores, funcionalidades y límites del sistema
- Adalberto Valdez Peña · 100613265
- Yerik J. Jiménez · 100509159
- Marcos Mercedes Núñez · DE7923

**Exposición:** Presentar el objetivo: explicar qué servicios ofrece el sistema y quién interactúa con ellos. Las vistas temáticas se derivan de los dos diagramas oficiales; no son nuevos requisitos.

**Fuente:** diagrams/general/casos-uso-general.puml; diagrams/score/casos-uso-score.puml

### 2. Cómo interpretar los diagramas

- Actor: rol externo que interactúa con ORCODOM.
- Óvalo: funcionalidad u objetivo del actor; rectángulo: límite del sistema.
- Asociación: participación. Generalización: un rol especializado hereda relaciones.
- «include»: comportamiento incorporado al caso base; no representa orden temporal.

**Exposición:** Las líneas de participación pueden aparecer con flechas en los originales; no deben interpretarse como flujo de datos. La notación include representa inclusión de comportamiento, no un paso anterior.

**Fuente:** docs/especificacion-casos-uso.md; diagramas oficiales de casos de uso

### 3. ORCODOM: visión completa

- Socio: afiliación, productos, préstamos, score y reclamación.
- Personal: ahorro, crédito, administración, auditoría y cumplimiento.
- Las vistas siguientes amplían los grupos principales.

**Exposición:** Diagrama oficial completo, conservado sin modificaciones. Los roles gerente y cumplimiento pertenecen al diseño académico; no se debe inferir que existan como roles separados en la versión implementada.

**Fuente:** diagrams/general/casos-uso-general.puml; docs/especificacion-casos-uso.md

### 4. Membresía y operaciones del socio

- El socio solicita afiliación y consulta sus productos.
- El administrador decide la afiliación.
- El cajero registra depósitos y retiros autorizados.

**Exposición:** Vista parcial derivada del diagrama general: CU-02, CU-03, CU-05/CU-06 y CU-07. La afiliación inicia el vínculo con la cooperativa. Los movimientos de ahorro requieren validación, actualización de saldo y auditoría según la especificación.

**Fuente:** diagrams/general/casos-uso-general.puml; docs/especificacion-casos-uso.md §2–3

### 5. Responsabilidades en el ciclo de crédito

- Socio solicita; analista evalúa; gerente decide.
- Cajero desembolsa y registra pagos.
- El score apoya el análisis; la decisión es humana.

**Exposición:** Vista parcial del diagrama general. Desembolsar exige aprobación previa como precondición; se omite aquí la relación include CU-11 → CU-10 del original para no confundir una decisión previa con comportamiento ejecutado dentro del desembolso. La especificación contempla que una solicitud continúe con advertencia si el score no está disponible.

**Fuente:** diagrams/general/casos-uso-general.puml; docs/especificacion-casos-uso.md §4–7

### 6. Consultar, comprender y corregir

- Socio: resultado propio, factores y corrección de datos.
- Empleado: consulta de socios vinculados; analista y asesor especializan ese rol.
- La consulta incluye factores y recomendaciones.

**Exposición:** Vista parcial del diagrama especializado del score. La consulta de un empleado está limitada por autorización y relación con la cooperativa. No revela nombres ni datos operativos de otras entidades. La corrección de datos representa un caso del diseño, no una afirmación de implementación completa.

**Fuente:** diagrams/score/casos-uso-score.puml; docs/especificacion-casos-uso.md §8

### 7. Cálculo, versiones y auditoría

- Administrador: calcula y gestiona versiones del modelo.
- El cálculo incluye consolidar indicadores autorizados.
- Auditor: revisa consultas, cálculos y decisiones.

**Exposición:** Vista parcial del diagrama del score. Separar la responsabilidad de calcular de la de consultar y auditar. Un modelo versionado permite identificar las reglas aplicadas a un resultado histórico.

**Fuente:** diagrams/score/casos-uso-score.puml

### 8. Score: visión completa y evolución

- Integra consulta, explicación, cálculo y supervisión.
- Bloque futuro: autorización externa, certificado y API.
- Una entidad acreditada consultaría con autorización del socio.

**Exposición:** Diagrama oficial completo, sin cambios. El bloque Evolución futura no es un servicio disponible. La API incluye autorización externa en el modelo; el certificado es verificable, no una certificación gubernamental ni bancaria.

**Fuente:** diagrams/score/casos-uso-score.puml; docs/score-socio.md §9–11

### 9. Diseño académico e implementación no son lo mismo

- El catálogo identifica CU-01 a CU-15; el diagrama general es una vista resumida.
- Los nombres internos del diagrama del score no sustituyen los identificadores del catálogo general.
- Gerente, asesor y cumplimiento son roles del diseño; los permisos implementados se documentan aparte.
- API externa y certificados permanecen como evolución futura.

**Exposición:** El diagrama general no representa todos los casos del catálogo, como autenticarse o gestionar cuenta. También agrupa CU-05 y CU-06. Las vistas temáticas son explicativas y no modifican las fuentes oficiales. La relación desembolso-decisión del original requiere interpretarse con cuidado: una aprobación previa es una precondición, no necesariamente include.

**Fuente:** docs/especificacion-casos-uso.md; docs/implementacion-del-sistema.md §3; diagramas oficiales

### 10. Quién participa y qué necesita lograr

- El diagrama general organiza las operaciones de la cooperativa.
- El diagrama del score detalla consulta, explicación y control.
- Autorización, privacidad y revisión humana delimitan ambos modelos.

**Exposición:** Cerrar con la diferencia entre caso de uso y flujo: el primero identifica objetivos; los diagramas de actividad y secuencia describen cómo se realizan. Las dos fuentes PlantUML originales permanecen sin cambios.

**Fuente:** docs/especificacion-casos-uso.md; diagrams/README.md
