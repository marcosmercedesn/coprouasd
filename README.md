# ORCODOM - Organizador de Cooperativas Dominicanas

Proyecto académico de Ingeniería de Software I (INF5220) de la Universidad Autónoma de Santo Domingo. ORCODOM propone una plataforma web multiempresa para administrar cooperativas dominicanas. El alcance detallado del semestre se concentra en socios, ahorros, préstamos y score financiero consolidado.

## Equipo

- Adalberto Valdez Peña - 100613265
- Yerik J. Jiménez - 100509159
- Marcos Mercedes Núñez - DE7923

La sección, el profesor y la fecha exacta de entrega permanecen pendientes de confirmación.

## Documentación principal

| Documento | Propósito |
|---|---|
| [Visión del producto](docs/vision-del-producto.md) | Problema, interesados, alcance y propuesta de valor. |
| [Manifiesto del proyecto](docs/manifiesto-del-proyecto.md) | Principios de colaboración y calidad del equipo. |
| [Plan del proyecto y SDLC](docs/plan-proyecto-sdlc.md) | Metodología, fases, entregables, cronograma y responsabilidades. |
| [Plan de ejecución de la implementación](docs/plan-ejecucion-implementacion.md) | Ruta desde el análisis hasta un MVP codificado, probado y desplegado. |
| [Registro de decisiones de implementación](docs/registro-decisiones-implementacion.md) | Línea base técnica, dudas aclaradas, riesgos aceptados y pendientes externos. |
| [Implementación del sistema](docs/implementacion-del-sistema.md) | Arquitectura construida, módulos, instalación, pruebas, respaldo y despliegue. |
| [Análisis del sistema](docs/analisis-del-sistema.md) | Contexto, procesos, reglas, alcance y modelo conceptual. |
| [Especificación de requisitos](docs/especificacion-requisitos.md) | Requisitos funcionales, no funcionales, interfaces y restricciones. |
| [Casos de uso](docs/especificacion-casos-uso.md) | Catálogo y especificaciones detalladas de los flujos prioritarios. |
| [Arquitectura y datos](docs/arquitectura-y-datos.md) | Arquitectura propuesta, componentes, seguridad y modelo de información. |
| [Prototipo de interfaz](docs/prototipo-interfaz.md) | Pantallas, recorridos y resultados de validación visual. |
| [Plan de pruebas](docs/plan-pruebas.md) | Estrategia, escenarios, criterios de aceptación y datos de prueba. |
| [Investigación simulada](docs/investigacion-simulada.md) | Técnicas, instrumentos, perfiles y resultados académicos simulados. |
| [Riesgos y calidad](docs/riesgos-seguridad-calidad.md) | Riesgos, mitigaciones y atributos de calidad. |
| [Matriz de trazabilidad](docs/matriz-trazabilidad.md) | Relación entre objetivos, requisitos, casos de uso, diagramas y pruebas. |
| [Glosario](docs/glosario.md) | Términos del dominio y abreviaturas. |
| [Documento maestro](docs/documento-maestro.md) | Portada y orden de compilación del entregable final. |
| [Presentación de defensa](docs/presentacion-defensa.md) | Estructura y guion para exponer el análisis. |

## Material complementario

- [Cuestionario de decisiones](docs/cuestionario-inicial-toma-de-decisiones.md)
- [Marco regulatorio e IDECOOP](docs/referencia-idecoop-y-marco-regulatorio.md)
- [Score financiero del socio](docs/score-socio.md)
- [Especificación técnica del score](docs/especificacion-score-socio.md)
- [Fuentes normativas](docs/referencias/README.md)
- [Inventario de diagramas](diagrams/README.md)
- [Prototipo navegable](prototype/index.html)
- [Aplicación funcional](application/README.md)

## Generación

PlantUML es la fuente oficial de los diagramas. El script `scripts/build-docs.sh` genera sus PNG, incorpora las capturas reales y produce `dist/orcodom-trabajo-final.pdf`.

```bash
./scripts/build-docs.sh
```

El contenido académico es original. El proyecto anterior conservado en la raíz se usa únicamente como referencia de estructura y cobertura, no como fuente textual.
