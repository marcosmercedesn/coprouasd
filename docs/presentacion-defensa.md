# Presentación de defensa del análisis

Duración sugerida: 12 a 15 minutos, más preguntas.

## Diapositiva 1. Portada

**ORCODOM - Organizador de Cooperativas Dominicanas**
Análisis y diseño del sistema · Ingeniería de Software I

Presentar al equipo y completar sección, profesor y fecha antes de exponer.

## Diapositiva 2. Problema

- Información dispersa y duplicada.
- Saldos y seguimiento crediticio tardíos.
- Correcciones y decisiones con poca trazabilidad.
- Visión incompleta cuando una persona pertenece a varias cooperativas.

**Mensaje oral:** el problema no es solo digitalizar formularios; es conservar integridad, control y evidencia en procesos financieros.

## Diapositiva 3. Solución y alcance

- Plataforma web multiempresa.
- Núcleo académico: socios, ahorros, préstamos y score.
- Caja, contabilidad, cumplimiento e integraciones como contexto.
- Sin transferencias reales ni decisión crediticia automática.

Mostrar el diagrama de contexto.

## Diapositiva 4. Investigación

- Revisión de IDECOOP y normativa oficial.
- Entrevistas, encuesta y recorrido cognitivo simulados.
- Limitación: no hubo acceso a una cooperativa real.

**Mensaje oral:** los resultados simulados permitieron probar el método, pero no sustituyen validación de campo.

## Diapositiva 5. Actores y casos de uso

Presentar socio, cajero, analista, gerente, administrador, auditor y oficial de cumplimiento. Mostrar el diagrama general y destacar CU-08 a CU-13.

## Diapositiva 6. Proceso de préstamo

Explicar solicitud, validación, análisis, decisión, condiciones congeladas y desembolso separado. Mostrar actividad o secuencia.

## Diapositiva 7. Score financiero

- Escala de 0 a 1,000 y confianza separada.
- Consolidación sin revelar otras cooperativas.
- Factores explicables y reclamación.
- Apoyo a la decisión, nunca decisión única.

## Diapositiva 8. Arquitectura y datos

- Monolito modular apropiado para el equipo.
- PostgreSQL y operaciones atómicas.
- Persona global, membresía local y tenant.
- Eventos asíncronos para score y notificaciones.

Mostrar componentes y clases o ER.

## Diapositiva 9. Seguridad y calidad

- Aislamiento por cooperativa.
- Mínimo privilegio y segregación de funciones.
- Reversos en lugar de borrado.
- Auditoría, cifrado y datos ficticios.

## Diapositiva 10. Prototipo

Demostrar inicio, préstamos y score. Resaltar estados visibles, explicación del score y adaptación móvil.

## Diapositiva 11. Pruebas y trazabilidad

- 20 casos prioritarios.
- Dos cooperativas ficticias para probar aislamiento.
- Matriz entre capacidades, requisitos, casos de uso, diagramas y pruebas.
- Criterio: cero defectos críticos al entregar.

## Diapositiva 12. Conclusión

El análisis convirtió un dominio amplio en un incremento realizable y verificable. La propuesta queda preparada para implementación, pero requiere validación con usuarios, reglas particulares de una cooperativa y revisión jurídica antes de cualquier uso real.

## Preguntas previsibles

| Pregunta | Respuesta breve |
|---|---|
| ¿Por qué no cubrir todos los módulos? | Para lograr profundidad verificable dentro del semestre. |
| ¿Por qué un monolito modular? | Reduce complejidad operativa y conserva límites claros. |
| ¿El score aprueba préstamos? | No; entrega evidencia explicable para revisión humana. |
| ¿Cómo se evita mezclar cooperativas? | Contexto de tenant en servidor, permisos, restricciones y pruebas negativas. |
| ¿Las entrevistas fueron reales? | No; se identifican expresamente como simuladas. |
| ¿Está listo para producción? | No; es análisis y prototipo académico sujeto a validación técnica, operativa y jurídica. |