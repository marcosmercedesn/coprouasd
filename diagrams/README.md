# Diagramas de ORCODOM

PlantUML es la fuente editable oficial. Los PNG se generan con `scripts/build-docs.sh` y se incorporan al documento maestro.

## Diagramas generales

| Archivo | Tipo | Propósito |
|---|---|---|
| `general/contexto-sistema.puml` | Contexto | Delimitar ORCODOM y sistemas externos. |
| `general/dfd-nivel-1.puml` | Flujo de datos | Mostrar procesos y almacenes principales. |
| `general/casos-uso-general.puml` | UML casos de uso | Relacionar actores con capacidades. |
| `general/actividad-afiliacion.puml` | UML actividad | Describir afiliación y coincidencias. |
| `general/actividad-ahorro.puml` | UML actividad | Describir un movimiento de ahorro. |
| `general/actividad-prestamo.puml` | UML actividad/BPMN simplificado | Describir el proceso crediticio entre roles. |
| `general/secuencia-solicitud-prestamo.puml` | UML secuencia | Documentar la solicitud, evaluación y decisión implementadas; el desembolso es posterior. |
| `general/estados-solicitud-prestamo.puml` | UML estados | Definir transiciones de la solicitud. |
| `general/clases-dominio.puml` | UML clases | Representar conceptos y relaciones. |
| `general/modelo-er.puml` | Entidad-relación | Proponer persistencia del núcleo. |
| `general/componentes.puml` | UML componentes | Mostrar módulos y dependencias. |
| `general/despliegue.puml` | UML despliegue | Proponer nodos de una demostración futura. |

## Score financiero

Los diagramas especializados están en `score/`: casos de uso, actividad del ciclo y clases conceptuales. El score se integra al modelo general sin duplicar sus detalles.