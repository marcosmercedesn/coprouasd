# Investigación y validación simulada

## 1. Declaración metodológica

El equipo no dispone de acceso directo a una cooperativa ni a usuarios reales. Los perfiles, respuestas y resultados de este documento son **simulados con fines académicos** a partir del marco normativo y de escenarios plausibles. No constituyen entrevistas realizadas ni evidencia estadística del sector.

## 2. Objetivos

- Comprender tareas y dificultades de socios y empleados.
- Validar vocabulario, orden de los procesos y controles necesarios.
- Identificar información requerida en afiliación, ahorro y crédito.
- Evaluar si las explicaciones del score resultan comprensibles.

## 3. Técnicas seleccionadas

| Técnica | Uso académico | Limitación |
|---|---|---|
| Revisión documental | Derivar obligaciones, actores y restricciones. | Requiere interpretación jurídica posterior. |
| Entrevista semiestructurada simulada | Explorar necesidades de tres perfiles. | No representa experiencia observada. |
| Encuesta simulada | Priorizar tareas y atributos de interfaz. | Sin inferencia estadística. |
| Recorrido cognitivo | Evaluar maquetas con escenarios definidos. | Ejecutado por el propio equipo. |

## 4. Perfiles simulados

| Perfil | Descripción | Necesidades |
|---|---|---|
| P-01 Socia | Empleada de 34 años, usa móvil y mantiene ahorro y préstamo. | Saldos claros, pagos, documentos y score comprensible. |
| P-02 Cajero | Registra alto volumen de operaciones repetitivas. | Búsqueda rápida, confirmación, comprobante y prevención de duplicados. |
| P-03 Analista | Evalúa solicitudes y prepara recomendaciones. | Expediente completo, capacidad, reglas, score y evidencia. |
| P-04 Auditor | Revisa operaciones sin participar en ellas. | Filtros, origen, actor, cambios y exportación controlada. |

## 5. Guion de entrevista simulada

1. ¿Qué información necesita para completar su tarea principal?
2. ¿Qué errores ocurren con mayor frecuencia y cómo se corrigen?
3. ¿Qué decisiones requieren aprobación de otra persona?
4. ¿Qué comprobantes o reportes necesita conservar?
5. ¿Qué información considera especialmente confidencial?
6. ¿Cómo sabe que una operación terminó correctamente?
7. ¿Qué debería ocurrir cuando falta un documento o dato?
8. ¿Qué explicación esperaría al consultar un score financiero?

### Síntesis de respuestas simuladas

- La socia prioriza saldo disponible, próxima cuota y estado de solicitudes.
- El cajero necesita confirmación previa y detección de referencias duplicadas.
- El analista exige ver la versión de las reglas usada en la evaluación.
- El auditor necesita rastrear quién hizo, aprobó o revirtió una operación.
- Todos los perfiles requieren mensajes concretos y estados visibles.

## 6. Encuesta simulada

Escala: 1 = poca importancia; 5 = indispensable. Resultados ficticios de 12 respuestas construidas para ejercitar priorización, no para describir una población.

| Necesidad | Media simulada | Decisión derivada |
|---|---:|---|
| Consultar saldo actualizado | 4.9 | Mostrarlo en inicio y detalle. |
| Recibir comprobante | 4.8 | Generarlo en toda operación confirmada. |
| Conocer estado de solicitud | 4.7 | Línea de tiempo visible. |
| Seguridad y privacidad | 4.7 | Autorización y auditoría como requisitos esenciales. |
| Entender cuota y costo | 4.6 | Simulador con desglose previo. |
| Corregir información | 4.4 | Flujo de reclamación y evidencias. |
| Ver recomendaciones del score | 4.1 | Factores accionables, sin promesas de puntos. |

## 7. Escenarios para recorrido cognitivo

### ESC-01 Afiliación

Una persona solicita membresía, carga un documento inválido, lo reemplaza y presenta el expediente. Se comprobará si distingue borrador, error y presentación exitosa.

### ESC-02 Solicitud de préstamo

Una socia simula RD$ 80,000 a 18 meses, revisa la cuota, adjunta evidencia y presenta. Se comprobará si entiende que la simulación no es aprobación.

### ESC-03 Evaluación

Un analista revisa una solicitud con score moderado y documento vencido. Debe solicitar información, no emitir rechazo automático.

### ESC-04 Consulta de score

La socia revisa puntuación, confianza y factores. Debe poder explicar con sus palabras dos acciones de mejora y localizar el reclamo.

## 8. Hallazgos y decisiones

| ID | Hallazgo simulado | Decisión de diseño |
|---|---|---|
| H-01 | Los usuarios confunden saldo total con disponible. | Mostrar ambos con explicación contextual. |
| H-02 | Una puntuación aislada se interpreta como decisión. | Añadir categoría, confianza, factores y aviso de revisión humana. |
| H-03 | Los estados administrativos no son evidentes. | Usar línea de tiempo y etiquetas consistentes. |
| H-04 | La corrección por edición directa oculta el historial. | Implementar reversos y nuevas versiones. |
| H-05 | Demasiados campos aumentan abandono. | Dividir afiliación y préstamo en pasos con resumen. |

## 9. Criterios para una validación real futura

- Reclutar al menos dos socios y dos empleados con tareas distintas.
- Obtener consentimiento y no recopilar datos financieros reales durante pruebas.
- Aplicar guiones iguales y registrar observaciones, no datos identificables.
- Separar hallazgos observados de opiniones del equipo.
- Actualizar requisitos y trazabilidad cuando la evidencia contradiga supuestos.

## 10. Plantillas

### Acta breve

| Campo | Contenido |
|---|---|
| Fecha y participantes |  |
| Propósito |  |
| Evidencia revisada |  |
| Decisiones |  |
| Acciones, responsable y fecha |  |

### Historia de usuario

**Como** [rol], **quiero** [capacidad], **para** [resultado].

**Criterios de aceptación:** contexto inicial, acción, resultado observable y escenarios alternos.

### Registro de decisión

| Campo | Contenido |
|---|---|
| ID y fecha |  |
| Contexto |  |
| Opciones consideradas |  |
| Decisión y justificación |  |
| Consecuencias |  |
| Participantes |  |