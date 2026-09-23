# Score financiero del socio

## Información del documento

- **Producto:** ORCODOM - Organizador de Cooperativas Dominicanas
- **Nombre interno:** coproUASD
- **Asignatura:** Ingeniería de Software I (INF5220)
- **Institución:** Universidad Autónoma de Santo Domingo (UASD)
- **Versión:** 0.1
- **Fecha:** 23 de septiembre de 2026
- **Estado:** Propuesta para análisis

> Este documento presenta la iniciativa de forma resumida. Los requisitos, reglas y decisiones técnicas se desarrollan en la [especificación técnica del score](especificacion-score-socio.md).

## 1. Elevator pitch

El score financiero de ORCODOM es un indicador de salud financiera diseñado para socios de cooperativas dominicanas. Consolida el comportamiento autorizado de una persona en las distintas cooperativas a las que pertenece y lo transforma en una puntuación comprensible, explicable y útil para orientar al socio y apoyar decisiones de crédito.

A diferencia de una evaluación limitada a una sola cooperativa, el score ofrece una visión consolidada sin revelar los balances, las transacciones ni la identidad de las demás entidades vinculadas. El socio conserva acceso a su resultado y recibe recomendaciones para mejorarlo.

## 2. Necesidad identificada

Una persona puede pertenecer a varias cooperativas y mantener productos financieros en cada una. Si cada entidad analiza únicamente su información local, puede obtener una visión incompleta sobre:

- La puntualidad general de los pagos.
- El total de obligaciones activas.
- La capacidad real para asumir nuevas cuotas.
- La constancia de aportes y ahorros.
- El comportamiento positivo acumulado en otras cooperativas.

Esta fragmentación puede producir evaluaciones inconsistentes y dificulta que el propio socio comprenda su situación financiera global.

## 3. Solución propuesta

ORCODOM mantendrá una identidad global por socio y una membresía independiente por cada cooperativa. A partir de indicadores financieros autorizados, calculará un único score entre 0 y 1,000 puntos.

El sistema protegerá la separación entre organizaciones: una cooperativa podrá consultar el score de sus socios y sus factores explicativos, pero no accederá a los expedientes ni a las operaciones de otras cooperativas.

El score no sustituirá la evaluación profesional ni decidirá automáticamente la aprobación de un crédito. Será un insumo adicional junto con los ingresos, la capacidad de pago, las garantías, los documentos y las políticas internas.

## 4. Usuarios y visibilidad

### Socio

Podrá consultar en todo momento:

- Su puntuación y categoría vigente.
- La fecha del último cálculo.
- El nivel de confianza del resultado.
- Los factores que favorecen o afectan su score.
- Recomendaciones para mejorar.
- El historial de consultas externas futuras.
- El mecanismo para reclamar información incorrecta.

Un socio nunca podrá consultar el score de otra persona.

### Personal de la cooperativa

Los empleados autorizados podrán consultar el score de los socios vinculados con su cooperativa para:

- Analizar solicitudes de crédito.
- Identificar posibles riesgos financieros.
- Justificar decisiones sujetas a revisión humana.
- Asesorar al socio sobre acciones de mejora.

Cada consulta quedará registrada. El empleado no verá las cooperativas de origen ni sus datos financieros detallados.

## 5. Escala propuesta

| Puntuación | Categoría | Interpretación orientativa |
|---:|---|---|
| No disponible | Sin historial suficiente | No existen datos suficientes o confiables. |
| 0-399 | Crítico | Salud financiera muy comprometida. |
| 400-549 | Bajo | Riesgo elevado y necesidad de acompañamiento. |
| 550-699 | Moderado | Comportamiento aceptable con aspectos por mejorar. |
| 700-849 | Bueno | Salud financiera consistente. |
| 850-1,000 | Excelente | Comportamiento financiero sobresaliente. |

Los rangos son preliminares y deberán calibrarse antes de cualquier uso real.

## 6. Factores principales

| Factor | Peso inicial | Elementos considerados |
|---|---:|---|
| Cumplimiento crediticio | 30 % | Puntualidad, atrasos, moras y créditos pagados. |
| Capacidad de pago y estrés | 25 % | Ingresos, cuotas, obligaciones y margen ante situaciones adversas. |
| Aportes y ahorros | 20 % | Montos, ritmo y consistencia durante los últimos seis meses. |
| Exposición crediticia | 10 % | Créditos activos, saldos, límites utilizados y vencimientos. |
| Antigüedad y estabilidad | 10 % | Tiempo como socio y continuidad del comportamiento financiero. |
| Resiliencia y calidad de datos | 5 % | Reservas disponibles y vigencia de la información. |

Los montos aportados influirán positivamente, pero tendrán límites para evitar que el score mida solamente el nivel de riqueza. La constancia, el esfuerzo relativo y el cumplimiento también serán determinantes.

La cantidad de créditos activos no será una penalización automática. Se analizará en relación con los ingresos, las cuotas, los saldos y el historial de pago. El cálculo de estrés estimará si el socio podría continuar cumpliendo sus compromisos ante una reducción razonable de ingresos o un aumento de obligaciones.

## 7. Explicación y mejora

El resultado deberá ser comprensible. En lugar de mostrar únicamente un número, ORCODOM podrá presentar mensajes como:

- "Has realizado tus aportes puntualmente durante los últimos seis meses".
- "Tus cuotas activas representan una proporción manejable de tus ingresos".
- "Presentas cuotas vencidas que afectan tu historial reciente".
- "Actualiza tus ingresos para mejorar la confianza del cálculo".

Las recomendaciones se limitarán a factores que el socio pueda modificar y nunca prometerán una cantidad exacta de puntos. También evitarán incentivar créditos o aportes que comprometan su estabilidad económica.

## 8. Privacidad, equidad y control

El diseño deberá garantizar:

- Consentimiento y finalidad definida para compartir información.
- Aislamiento de datos entre cooperativas.
- Registro de cada consulta y recálculo.
- Corrección de datos inexactos mediante reclamación.
- Revisión humana de decisiones adversas.
- Versionado del algoritmo y reproducción de resultados históricos.
- Protección de la fórmula y los parámetros propietarios.
- Exclusión de atributos como sexo, religión, discapacidad, origen étnico y preferencia política.
- Estado **Sin historial suficiente** para evitar considerar riesgoso a quien aún no posee datos.

## 9. Evolución como servicio externo

En una fase futura, el socio podrá compartir su score con bancos, asociaciones de ahorros y préstamos, entidades hipotecarias o proveedores autorizados de vivienda.

Se contemplan dos mecanismos:

1. **Certificado verificable:** documento PDF con vigencia, identificador único y código QR para comprobar su autenticidad.
2. **API privada:** consulta mínima por entidades acreditadas, con autorización del socio, finalidad específica y auditoría.

El certificado acreditará que el documento fue emitido por ORCODOM y no fue alterado. No se presentará como certificación gubernamental, calificación bancaria oficial ni reporte de un buró de crédito.

La comercialización requerirá estudiar previamente la regulación dominicana aplicable a datos personales, información crediticia, seguridad, consentimiento y derechos del titular.

## 10. Potencial de innovación

El equipo no conoce actualmente una solución equivalente que consolide el comportamiento de un socio entre múltiples cooperativas dominicanas y combine evaluación, explicabilidad, asesoría y portabilidad.

Por esta razón, el score se considera una innovación con potencial comercial y un candidato a evaluación de patentabilidad. Esta apreciación no demuestra novedad jurídica ni garantiza una patente. Antes de divulgar la fórmula se deberán buscar antecedentes y consultar a la Oficina Nacional de la Propiedad Industrial (ONAPI) y a especialistas en propiedad intelectual.

## 11. Alcance académico

Para el proyecto universitario se priorizarán:

- El concepto de identidad global y membresías separadas.
- La simulación del cálculo con datos ficticios.
- La consulta segura por socios y empleados autorizados.
- La explicación de factores y recomendaciones.
- La auditoría y la reclamación de datos.

La API comercial, los certificados externos y cualquier uso financiero real permanecerán como evolución futura.

## 12. Diagramas esenciales

La iniciativa se explicará mediante tres diagramas PlantUML:

### 12.1 Casos de uso

Presenta los actores, los límites del módulo y sus operaciones principales. La consulta por API y el certificado aparecen como evolución futura.

![Casos de uso del score financiero](../diagrams/score/casos-uso-score.png)

[Consultar fuente PlantUML](../diagrams/score/casos-uso-score.puml)

[Importar XMI en Enterprise Architect](../diagrams/score/casos-uso-score-enterprise-architect.xmi) | [Guía de importación](../diagrams/score/README-enterprise-architect.md)

### 12.2 Actividad del ciclo del score

Resume el proceso desde la recepción de un evento financiero hasta la publicación del resultado, incluyendo datos insuficientes, reclamaciones y recálculos.

![Actividad del ciclo del score financiero](../diagrams/score/actividad-ciclo-score.png)

[Consultar fuente PlantUML](../diagrams/score/actividad-ciclo-score.puml)

### 12.3 Clases conceptuales

Representa la identidad global, las membresías, los indicadores, el modelo versionado, los cálculos y los mecanismos de control.

![Clases conceptuales del score financiero](../diagrams/score/clases-score.png)

[Consultar fuente PlantUML](../diagrams/score/clases-score.puml)

Los aspectos de arquitectura, despliegue, seguridad y API se incorporarán en los diagramas generales de ORCODOM para evitar documentación redundante.

## 13. Conclusión

El score financiero permitirá que ORCODOM ofrezca una visión más completa del socio, mejore el análisis de crédito y convierta la información financiera en orientación útil. Su valor dependerá de mantener un equilibrio entre precisión, privacidad, explicabilidad y revisión humana.

La propuesta deberá refinarse con datos simulados, pruebas de escenarios, validación del dominio cooperativo y revisión jurídica antes de evolucionar hacia un servicio utilizado fuera del entorno académico.