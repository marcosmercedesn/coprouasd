# Especificación técnica del score financiero del socio

## Control del documento

- **Producto:** ORCODOM - Organizador de Cooperativas Dominicanas
- **Nombre interno:** coproUASD
- **Asignatura:** Ingeniería de Software I (INF5220)
- **Institución académica:** Universidad Autónoma de Santo Domingo (UASD)
- **Versión:** 0.1
- **Fecha:** 23 de septiembre de 2026
- **Estado:** Borrador para análisis y refinamiento
- **Clasificación:** Uso interno del proyecto

> Este documento describe una propuesta funcional y técnica en evolución. No representa una calificación bancaria oficial, un informe de un buró de crédito ni una certificación gubernamental. Las reglas deberán validarse jurídica, regulatoria y estadísticamente antes de utilizarse con datos o decisiones reales.

La versión resumida para presentación académica se encuentra en [Score financiero del socio](score-socio.md). Este documento actúa como anexo técnico y fuente principal para requisitos, reglas, diseño y futuras sesiones de trabajo.

## 1. Resumen ejecutivo

El score financiero del socio será un indicador propietario de ORCODOM que representará, en una escala de 0 a 1,000 puntos, la salud financiera demostrada por una persona dentro del ecosistema cooperativo administrado por la plataforma.

Una persona podrá pertenecer a varias cooperativas. ORCODOM consolidará señales autorizadas de todas sus membresías para producir un único score, sin revelar a una cooperativa las transacciones, balances, expedientes ni la identidad de las demás organizaciones vinculadas.

El score tendrá tres propósitos principales:

1. Ayudar a las cooperativas a evaluar solicitudes de crédito junto con otros criterios.
2. Orientar al socio con recomendaciones explicables para mejorar su salud financiera.
3. Convertirse, en una fase futura, en un servicio verificable que pueda compartirse con entidades externas autorizadas.

## 2. Problema y oportunidad

Las cooperativas pueden evaluar a un socio utilizando únicamente la información disponible dentro de su propia organización. Cuando el socio mantiene relaciones con varias cooperativas, esa visión parcial puede ocultar tanto un buen historial consolidado como un nivel de endeudamiento superior al observado localmente.

ORCODOM propone resolver este problema mediante una identidad global y un score consolidado que:

- Reconozca el comportamiento positivo acumulado en distintas cooperativas.
- Considere la exposición crediticia total del socio dentro de la plataforma.
- Reduzca la duplicación de personas y obligaciones.
- Facilite decisiones explicables y revisión humana.
- Proporcione al socio acciones concretas para mejorar.
- Mantenga el aislamiento de la información confidencial de cada cooperativa.

## 3. Objetivos

### 3.1 Objetivo general

Diseñar un mecanismo consistente, explicable, auditable y configurable para medir la salud financiera cooperativa de un socio a partir de información autorizada registrada en ORCODOM.

### 3.2 Objetivos específicos

- Consolidar señales financieras de múltiples membresías bajo una identidad global.
- Ofrecer una puntuación comparable y fácil de interpretar.
- Apoyar, sin sustituir, el análisis humano de crédito.
- Mostrar al socio los factores que influyen en su resultado.
- Recomendar acciones alcanzables para mejorar el score.
- Conservar el historial de cálculos y versiones del modelo.
- Evitar discriminación por atributos ajenos al comportamiento financiero.
- Preparar el producto para certificados verificables y consultas externas futuras.

## 4. Alcance

### 4.1 Incluido en el alcance inicial

- Identidad global del socio y vinculación con sus membresías.
- Consolidación de datos financieros generados dentro de ORCODOM.
- Cálculo de score entre 0 y 1,000 puntos.
- Clasificación del resultado por categorías.
- Consulta del score por el socio.
- Consulta por empleados autorizados de una cooperativa donde la persona sea socia.
- Factores explicativos favorables y desfavorables.
- Recomendaciones para mejorar el score.
- Historial de resultados, recálculos y versiones del modelo.
- Reclamación y corrección de datos.
- Auditoría de consultas y cambios.

### 4.2 Fuera del alcance inicial

- Consulta de burós de crédito o bancos comerciales.
- Uso de movimientos bancarios externos no registrados en ORCODOM.
- Aprobación o rechazo completamente automático de créditos.
- Comercialización del score a terceros.
- Certificados con efectos regulatorios o reconocimiento oficial.
- API pública para bancos, inmobiliarias u otras entidades.
- Predicciones basadas en inteligencia artificial o aprendizaje automático.

### 4.3 Evolución futura

- Certificado portable y verificable solicitado por el socio.
- API privada para entidades externas acreditadas.
- Integración con nuevas fuentes de información autorizadas.
- Modelos estadísticos validados con datos suficientes y anonimizados.
- Monitoreo de desempeño, sesgo y estabilidad del modelo.

## 5. Principios de diseño

1. **Finalidad específica:** cada uso del score deberá responder a una finalidad conocida y autorizada.
2. **Privacidad entre cooperativas:** el resultado consolidado no expondrá información operativa de otras organizaciones.
3. **Explicabilidad:** cada resultado tendrá factores comprensibles, fecha y versión del modelo.
4. **Intervención humana:** el score apoyará decisiones, pero no será una sentencia automática.
5. **Proporcionalidad:** solo se usarán datos necesarios para evaluar salud financiera.
6. **Equidad:** el modelo medirá conducta y capacidad financiera, no características personales protegidas.
7. **Auditabilidad:** toda consulta, cálculo, corrección y cambio del modelo dejará evidencia.
8. **Configuración controlada:** los cambios tendrán versión, vigencia, aprobación y pruebas.
9. **Portabilidad responsable:** el socio podrá compartir su resultado sin ceder su historial completo.
10. **Datos insuficientes no equivalen a alto riesgo:** la ausencia de historial se representará por separado.

## 6. Actores y permisos

| Actor | Acciones permitidas |
|---|---|
| Socio | Consultar su propio score, factores, recomendaciones e historial; autorizar consultas externas futuras; reclamar datos incorrectos. |
| Analista de crédito | Consultar el score de socios de su cooperativa y usarlo como insumo documentado en una evaluación. |
| Gerente autorizado | Consultar el score, revisar decisiones y aprobar excepciones conforme a las políticas internas. |
| Asesor autorizado | Consultar el resultado y ofrecer recomendaciones de mejora al socio. |
| Auditor | Consultar evidencias de cálculos, accesos, decisiones y versiones sin modificar resultados. |
| Oficial de cumplimiento | Revisar accesos y usos del score cuando corresponda a sus funciones. |
| Administrador de la cooperativa | Asignar permisos locales, sin alterar la fórmula global ni acceder a datos de otras entidades. |
| Administrador de la plataforma | Gestionar versiones y operación técnica bajo controles reforzados y segregación de funciones. |
| Entidad externa acreditada | En una fase futura, consultar el resultado mínimo autorizado para una finalidad y período específicos. |

### Reglas de visibilidad

- Un socio solo podrá ver su propio score.
- Un empleado solo podrá consultar el score de socios vinculados con su cooperativa y cuando su rol lo permita.
- La consulta mostrará el score consolidado, pero no identificará las demás cooperativas ni sus operaciones.
- Todo acceso será autenticado, autorizado y registrado.
- El personal técnico no deberá consultar información financiera por defecto.
- Las consultas masivas estarán deshabilitadas salvo un caso autorizado, justificado y auditado.

## 7. Identidad global y tenencia múltiple

El modelo distinguirá dos conceptos:

- **Socio global:** identidad única de una persona dentro de ORCODOM.
- **Membresía:** relación independiente entre el socio global y una cooperativa.

Cada membresía conservará sus propios productos, balances, transacciones, documentos y estado. El motor de score recibirá indicadores derivados y autorizados de cada membresía, no acceso indiscriminado a todas las pantallas o expedientes.

La vinculación de identidades deberá considerar:

- Documento de identidad normalizado y verificado.
- Datos biográficos mínimos de contraste.
- Detección de coincidencias y posibles duplicados.
- Revisión manual ante coincidencias ambiguas.
- Separación y recálculo cuando se confirme una asociación incorrecta.
- Evidencia de quién vinculó o separó las identidades y por qué.

## 8. Escala y categorías preliminares

| Puntuación | Categoría | Interpretación orientativa |
|---:|---|---|
| No disponible | Sin historial suficiente | No existen datos suficientes o confiables para calcular el score. |
| 0-399 | Crítico | Salud financiera muy comprometida. |
| 400-549 | Bajo | Riesgo elevado y necesidad de acompañamiento. |
| 550-699 | Moderado | Comportamiento aceptable con factores por mejorar. |
| 700-849 | Bueno | Salud financiera consistente. |
| 850-1,000 | Excelente | Comportamiento financiero sobresaliente. |

Los límites son una propuesta de trabajo. Deberán calibrarse con datos representativos antes de utilizarse en operaciones reales.

## 9. Modelo de cálculo preliminar

### 9.1 Estructura general

Cada factor producirá un subpuntaje normalizado entre 0 y 1. El score preliminar se expresará como:

$$
S = \operatorname{redondear}\left(1000 \sum_{i=1}^{n} w_i f_i\right)
$$

donde $f_i$ representa el subpuntaje de un factor y $w_i$ su peso. Los pesos deberán cumplir:

$$
\sum_{i=1}^{n} w_i = 1
$$

Esta fórmula describe la estructura del modelo, no sus reglas propietarias internas. Las transformaciones, topes, umbrales y penalizaciones se mantendrán en una especificación técnica controlada.

### 9.2 Factores y pesos iniciales

| Factor | Peso | Señales principales |
|---|---:|---|
| Cumplimiento crediticio | 30 % | Puntualidad, días de atraso, moras, créditos pagados y cumplimiento de acuerdos. |
| Capacidad de pago y estrés financiero | 25 % | Ingreso declarado vigente, relación cuota-ingreso, obligaciones totales y margen bajo estrés. |
| Aportes y ahorros | 20 % | Monto, ritmo, consistencia de seis meses, crecimiento y estabilidad de reservas. |
| Exposición crediticia consolidada | 10 % | Cantidad y saldo de créditos, utilización de límites, solicitudes recientes y concentración de vencimientos. |
| Antigüedad y estabilidad | 10 % | Tiempo como socio, continuidad de membresías y estabilidad de comportamiento e ingresos. |
| Resiliencia y calidad de información | 5 % | Cobertura de cuotas próximas, vigencia y consistencia de los datos requeridos. |

Los pesos suman 100 % y son provisionales.

### 9.3 Cumplimiento crediticio

Se considerarán:

- Porcentaje de cuotas pagadas a tiempo.
- Promedio y máximo de días de atraso.
- Frecuencia, duración y antigüedad de moras.
- Créditos concluidos satisfactoriamente.
- Incumplimientos, castigos o pérdidas confirmadas.
- Cumplimiento posterior a acuerdos de pago o reestructuraciones.

Los eventos recientes tendrán mayor relevancia que los antiguos. Un atraso aislado y corregido no deberá tener el mismo efecto que una mora recurrente.

### 9.4 Capacidad de pago y estrés financiero

La relación de servicio de deuda podrá expresarse como:

$$
R_{deuda} = \frac{\text{cuotas mensuales consolidadas}}{\text{ingreso mensual válido}}
$$

El cálculo de estrés evaluará escenarios configurables, por ejemplo, una reducción temporal del ingreso o un aumento de obligaciones variables. El resultado medirá si el socio conserva margen para cubrir compromisos y necesidades básicas estimadas.

El ingreso absoluto no aumentará el score por sí mismo. Se utilizará para evaluar proporcionalidad entre capacidad y obligaciones.

### 9.5 Aportes y ahorros

Se considerarán:

- Monto total de aportes y ahorros elegibles.
- Número de períodos con aportes durante los últimos seis meses.
- Cumplimiento del aporte esperado según la cooperativa.
- Regularidad de fechas y montos.
- Tendencia de crecimiento o reducción.
- Permanencia de las reservas y retiros significativos.

Un mayor monto aportado contribuirá positivamente, pero estará sujeto a topes para que el score no se convierta en una medición exclusiva de riqueza. La consistencia y el esfuerzo relativo tendrán valor propio.

### 9.6 Exposición crediticia consolidada

La cantidad de créditos activos no implicará automáticamente una penalización. Se analizará junto con:

- Saldo total pendiente.
- Cuotas consolidadas.
- Ingreso y margen disponible.
- Porcentaje utilizado de límites aprobados.
- Concentración de vencimientos.
- Número de solicitudes recientes.
- Comportamiento de pago de cada obligación.

Una misma obligación no podrá contabilizarse dos veces aunque aparezca en registros relacionados.

### 9.7 Antigüedad, estabilidad y resiliencia

La antigüedad aportará evidencia, pero tendrá un beneficio máximo para evitar una ventaja indefinida. La estabilidad se medirá mediante continuidad de membresías, ingresos y comportamiento. La resiliencia considerará reservas disponibles frente a cuotas próximas y resultados de escenarios de estrés.

### 9.8 Datos excluidos

No se utilizarán para calcular el score:

- Sexo o identidad de género.
- Religión.
- Discapacidad.
- Origen étnico o racial.
- Preferencias políticas.
- Relaciones familiares sin relevancia financiera demostrable.
- Ubicación o dispositivo como sustitutos indirectos de atributos protegidos.
- Datos obtenidos sin autorización o cuya procedencia no pueda verificarse.

La edad solo podrá emplearse cuando una regla legal o contractual válida lo requiera y nunca como sustituto arbitrario del riesgo.

## 10. Confianza y suficiencia de datos

El score tendrá un indicador de confianza separado de la puntuación. La confianza considerará:

- Cantidad de meses con actividad disponible.
- Número de señales financieras observables.
- Vigencia y verificación del ingreso.
- Integridad y consistencia de las membresías.
- Existencia de datos pendientes de conciliación o reclamación.

Cuando no se alcance el mínimo definido, el sistema mostrará **Sin historial suficiente**. No asignará cero ni inferirá que el socio representa alto riesgo.

## 11. Recálculo y ciclo de vida

El score podrá recalcularse por:

- Registro o conciliación de una cuota.
- Inicio, desembolso, reestructuración o cierre de un crédito.
- Aparición o regularización de mora.
- Registro de aportes o retiros significativos.
- Actualización del ingreso declarado.
- Vinculación o separación de una membresía.
- Corrección aprobada de datos.
- Publicación de una nueva versión del modelo.
- Proceso periódico de control.

Cada resultado será una instantánea inmutable con:

- Socio global.
- Puntaje o estado sin historial.
- Categoría.
- Nivel de confianza.
- Fecha y hora de cálculo.
- Período de datos utilizado.
- Versión del modelo.
- Subpuntajes y factores explicativos.
- Motivo del recálculo.

## 12. Explicabilidad y asesoría

El sistema mostrará factores comprensibles, por ejemplo:

- **Positivo:** "Realizaste tus aportes puntualmente durante los últimos seis meses".
- **Positivo:** "Tus cuotas activas representan una proporción manejable de tus ingresos declarados".
- **Por mejorar:** "Presentas cuotas vencidas que afectan tu historial reciente".
- **Por mejorar:** "Tus obligaciones mensuales dejan poco margen ante una reducción de ingresos".
- **Dato pendiente:** "Actualiza tu ingreso para mejorar la confianza del cálculo".

Las recomendaciones deberán:

- Relacionarse con factores que el socio pueda modificar.
- Evitar prometer una cantidad exacta de puntos futuros.
- No incentivar endeudamiento innecesario.
- Indicar que el resultado puede cambiar por otras obligaciones o datos nuevos.
- Permitir que un empleado autorizado acompañe al socio.

## 13. Uso en decisiones de crédito

- El score será un insumo, no la decisión completa.
- La cooperativa combinará el resultado con capacidad de pago, garantías, documentos y políticas vigentes.
- Una decisión adversa requerirá motivos registrados y revisión humana.
- Las excepciones deberán indicar responsable, fundamento y aprobación.
- No se utilizará un score desactualizado, revocado o con confianza insuficiente como único fundamento.
- El resultado aplicado a una decisión se conservará como evidencia, aunque posteriormente cambie el score vigente.

## 14. Reclamación y corrección

El socio podrá:

1. Identificar el factor o dato que considera incorrecto.
2. Presentar una reclamación y documentos de respaldo.
3. Consultar el estado de la investigación.
4. Recibir una decisión motivada.
5. Obtener un recálculo cuando se apruebe la corrección.

Mientras una reclamación material permanezca abierta, el score mostrará una advertencia. La corrección no eliminará el historial: generará una nueva versión y conservará evidencia del cambio.

## 15. Requisitos funcionales

| ID | Requisito |
|---|---|
| SCO-F-001 | El sistema deberá mantener una identidad global por socio y una membresía separada por cooperativa. |
| SCO-F-002 | El sistema deberá impedir que un socio consulte el score de otra persona. |
| SCO-F-003 | El sistema deberá permitir al socio consultar su score, categoría, confianza, fecha y factores explicativos. |
| SCO-F-004 | El sistema deberá permitir a empleados autorizados consultar el score de socios de su cooperativa. |
| SCO-F-005 | El sistema deberá consolidar indicadores autorizados de todas las membresías vinculadas. |
| SCO-F-006 | El sistema deberá calcular subpuntajes y un resultado entre 0 y 1,000 utilizando una versión aprobada del modelo. |
| SCO-F-007 | El sistema deberá representar por separado la insuficiencia de historial. |
| SCO-F-008 | El sistema deberá conservar cada resultado como una instantánea inmutable. |
| SCO-F-009 | El sistema deberá recalcular el score ante eventos configurados y mediante un proceso periódico. |
| SCO-F-010 | El sistema deberá mostrar recomendaciones relacionadas con factores accionables. |
| SCO-F-011 | El sistema deberá permitir reclamaciones, revisión y corrección de datos. |
| SCO-F-012 | El sistema deberá registrar toda consulta, recálculo, corrección y cambio de versión. |
| SCO-F-013 | El sistema deberá impedir que una cooperativa vea datos detallados o la identidad de otras cooperativas vinculadas. |
| SCO-F-014 | El sistema deberá permitir usar una instantánea del score como evidencia en una evaluación crediticia. |
| SCO-F-015 | El sistema deberá advertir cuando el score esté vencido, revocado, bajo reclamación o tenga confianza insuficiente. |

## 16. Requisitos no funcionales

| ID | Requisito |
|---|---|
| SCO-NF-001 | El cálculo deberá ser determinista para la misma versión y los mismos datos de entrada. |
| SCO-NF-002 | Cada resultado deberá poder reproducirse con los datos de corte y la versión almacenada. |
| SCO-NF-003 | Los accesos deberán respetar aislamiento multiempresa, mínimo privilegio y autenticación reforzada para roles sensibles. |
| SCO-NF-004 | Los datos sensibles deberán protegerse durante transmisión y almacenamiento. |
| SCO-NF-005 | Las bitácoras deberán detectar alteraciones y conservar actor, acción, fecha, finalidad y resultado. |
| SCO-NF-006 | Un fallo de cálculo no deberá bloquear el registro de la operación financiera que lo originó. |
| SCO-NF-007 | El recálculo deberá ejecutarse de forma idempotente para evitar resultados duplicados. |
| SCO-NF-008 | La interfaz deberá explicar el resultado en español y de manera accesible. |
| SCO-NF-009 | El modelo deberá permitir análisis periódico de distribución, estabilidad, errores y sesgos. |
| SCO-NF-010 | Los parámetros propietarios deberán estar separados de la interfaz pública y restringidos a personal autorizado. |

## 17. Reglas de negocio

| ID | Regla |
|---|---|
| SCO-RN-001 | Solo existirá un score vigente por socio global y versión activa del modelo. |
| SCO-RN-002 | Los pesos de una versión deberán sumar 100 %. |
| SCO-RN-003 | Ningún atributo excluido podrá influir directa o indirectamente en el cálculo. |
| SCO-RN-004 | Un cambio de parámetros creará una nueva versión; no modificará resultados históricos. |
| SCO-RN-005 | Una obligación consolidada se contará una sola vez. |
| SCO-RN-006 | Los montos de aportes y la antigüedad tendrán beneficios máximos configurables. |
| SCO-RN-007 | La cantidad de créditos activos no será una penalización aislada. |
| SCO-RN-008 | Un socio sin datos suficientes no recibirá una puntuación de riesgo artificial. |
| SCO-RN-009 | Toda consulta de un empleado requerirá relación vigente entre el socio y la cooperativa. |
| SCO-RN-010 | Ninguna decisión adversa se justificará exclusivamente con el score. |

## 18. Modelo conceptual de datos

Entidades candidatas para el diseño posterior:

| Entidad | Responsabilidad |
|---|---|
| `SocioGlobal` | Representar la identidad única dentro de ORCODOM. |
| `MembresiaCooperativa` | Relacionar al socio con una cooperativa y su estado local. |
| `IndicadorFinanciero` | Guardar una señal derivada, período, procedencia y vigencia. |
| `VersionModeloScore` | Definir versión, estado, vigencia y metadatos de aprobación. |
| `ParametroScore` | Mantener pesos, umbrales y reglas internas de una versión. |
| `CalculoScore` | Conservar la instantánea del resultado y su contexto. |
| `SubpuntajeScore` | Registrar el resultado de cada factor. |
| `FactorExplicativo` | Presentar causas favorables, desfavorables o pendientes. |
| `RecomendacionScore` | Asociar una acción comprensible con un factor modificable. |
| `ConsultaScore` | Auditar actor, organización, finalidad y resultado consultado. |
| `ReclamacionScore` | Gestionar impugnaciones, evidencias, decisión y recálculo. |
| `ConsentimientoScore` | Registrar alcance, destinatario, finalidad, vigencia y revocación. |

Los nombres son conceptuales y podrán cambiar durante el diseño de clases y base de datos.

## 19. Servicio externo futuro

### 19.1 Certificado verificable

El socio podrá generar un PDF con:

- Identidad verificada.
- Puntaje y categoría.
- Nivel de confianza.
- Fecha de cálculo y vencimiento.
- Versión del modelo.
- Factores explicativos resumidos.
- Identificador único.
- Código QR o enlace de verificación.
- Estado vigente, vencido o revocado.

La palabra **certificado** acreditará la autenticidad e integridad de un documento emitido por ORCODOM. No implicará aval gubernamental, calificación bancaria oficial ni reporte de un buró de crédito.

### 19.2 API para entidades acreditadas

Casos futuros previstos:

- Evaluación de créditos de banca comercial.
- Préstamos hipotecarios.
- Evaluación para alquiler o compra de vivienda.
- Otros procesos autorizados que requieran evidencia de salud financiera.

La API devolverá únicamente el resultado mínimo autorizado. Requerirá:

- Acreditación y contrato con la entidad consumidora.
- Autenticación robusta y permisos por alcance.
- Consentimiento expreso del socio por finalidad y período.
- Identificador y sello de tiempo de la consulta.
- Límites de consumo y monitoreo de abuso.
- Registro visible para el socio.
- Revocación de futuras consultas.
- Versionado del contrato de datos.
- Procedimiento de reclamación y notificación de correcciones.

Antes de habilitarla se deberá determinar si la actividad requiere autorización, registro o supervisión especial en la República Dominicana.

## 20. Seguridad y privacidad

- Separar el motor de score del contexto operativo de cada cooperativa.
- Proporcionar al motor indicadores autorizados y minimizar datos identificables.
- Aplicar permisos por rol, organización, finalidad y relación con el socio.
- Cifrar comunicaciones y datos sensibles.
- Proteger parámetros, credenciales y secretos fuera del código fuente.
- Registrar consultas sin incluir datos financieros innecesarios en los logs.
- Exigir controles reforzados para exportaciones y consultas externas.
- Definir períodos de retención y eliminación por clase de información.
- Probar recuperación de respaldos y continuidad del servicio.
- Notificar y responder accesos indebidos conforme al procedimiento aplicable.

## 21. Validación del modelo

Antes de utilizar el score con decisiones reales se deberá evaluar:

- Exactitud y procedencia de los datos.
- Distribución de puntuaciones y categorías.
- Estabilidad ante cambios pequeños de entrada.
- Capacidad predictiva respecto al resultado que se decida medir.
- Tasas de falsos positivos y falsos negativos.
- Diferencias injustificadas entre grupos.
- Resistencia a manipulación de aportes, ingresos o membresías.
- Efecto de datos faltantes y errores de identidad.
- Comprensión de explicaciones y recomendaciones por parte de usuarios.
- Comparación contra una evaluación humana documentada.

El equipo deberá definir primero el evento objetivo que desea predecir, el período de observación y el horizonte de evaluación. Sin esa definición no puede afirmarse que el score predice riesgo crediticio.

## 22. Casos de prueba prioritarios

1. Socio con seis meses de aportes puntuales y sin créditos.
2. Socio nuevo sin historial suficiente.
3. Socio con varias membresías y una obligación compartida que no debe duplicarse.
4. Socio con ingresos altos y endeudamiento desproporcionado.
5. Socio con ingresos modestos, aportes constantes y pagos puntuales.
6. Socio con mora reciente regularizada.
7. Socio con múltiples créditos activos y capacidad suficiente.
8. Vinculación errónea de dos identidades y posterior separación.
9. Reclamación aprobada que provoca un nuevo cálculo.
10. Empleado que intenta consultar a una persona ajena a su cooperativa.
11. Socio que intenta consultar el score de otro socio.
12. Cambio de versión que conserva resultados históricos reproducibles.
13. Datos pendientes de conciliación que reducen la confianza.
14. Consulta externa sin consentimiento o con consentimiento vencido.
15. Certificado vencido, revocado o alterado.

## 23. Indicadores de éxito

- Porcentaje de scores reproducibles con su versión y datos de corte.
- Tiempo promedio de recálculo.
- Porcentaje de socios con nivel suficiente de datos.
- Número de accesos no autorizados bloqueados.
- Tiempo de resolución de reclamaciones.
- Porcentaje de usuarios que comprende los factores explicativos.
- Evolución del cumplimiento después de recomendaciones.
- Estabilidad de la distribución del score entre versiones.
- Diferencia entre resultados del modelo y evaluaciones humanas justificadas.

## 24. Riesgos principales

| Riesgo | Tratamiento inicial |
|---|---|
| Identidades duplicadas o vinculadas incorrectamente | Validación, detección de coincidencias y revisión manual. |
| Datos incompletos o desactualizados | Nivel de confianza, avisos y estado sin historial suficiente. |
| Exposición de datos entre cooperativas | Indicadores derivados, permisos y pruebas de aislamiento. |
| Uso del score como decisión automática | Política explícita de revisión humana y registro de motivos. |
| Sesgo hacia socios con mayores ingresos | Uso de proporciones, topes y pruebas de equidad. |
| Manipulación mediante aportes temporales | Permanencia, regularidad y detección de retiros posteriores. |
| Fórmula inestable o fácil de explotar | Versionado, monitoreo y reserva de parámetros internos. |
| Uso externo sin autorización | Consentimiento por finalidad, acreditación y auditoría. |
| Confusión con una calificación oficial | Avisos claros en interfaces, certificados y contratos. |
| Divulgación prematura de la innovación | Control de acceso y estrategia de propiedad intelectual. |

## 25. Propiedad intelectual

El modelo se considera una innovación con potencial comercial y un candidato a evaluación de patentabilidad por su consolidación entre cooperativas, adaptación al sector dominicano, explicabilidad y portabilidad.

Esta apreciación no demuestra novedad jurídica ni garantiza una patente. Antes de divulgar detalles técnicos se deberá:

- Buscar antecedentes, patentes y productos similares en mercados relevantes.
- Consultar a la Oficina Nacional de la Propiedad Industrial (ONAPI) y a especialistas.
- Documentar autores, fechas, versiones, experimentos y decisiones.
- Mantener confidenciales fórmulas, pesos, transformaciones y técnicas distintivas.
- Evaluar patente, secreto empresarial, derecho de autor y acuerdos de confidencialidad.
- Analizar el efecto de cualquier publicación académica sobre una solicitud futura.

Hasta completar la evaluación, no se utilizarán públicamente expresiones como **algoritmo patentado**, **único en el mercado** o equivalentes.

## 26. Diagramas por elaborar

Para mantener una carga apropiada para un proyecto universitario, el módulo tendrá solamente tres diagramas propios:

| Diagrama | Contenido centralizado | Archivo propuesto |
|---|---|---|
| Casos de uso del score | Actores, límite del módulo, consulta, asesoría, cálculo, reclamación y consulta externa futura. Sustituye un diagrama de contexto independiente. | `diagrams/score/casos-uso-score.puml` |
| Actividad del ciclo del score | Recolección, validación, cálculo, publicación, consulta, reclamación y recálculo. Incorpora los estados principales sin crear diagramas separados de secuencia y estados. | `diagrams/score/actividad-ciclo-score.puml` |
| Clases conceptuales del score | Socio global, membresías, indicadores, versiones, cálculos, factores, consentimientos y reclamaciones. Cumple la función del modelo de datos preliminar. | `diagrams/score/clases-score.puml` |

Cada archivo fuente `.puml` tendrá una imagen PNG correspondiente para su inclusión en documentos Markdown y PDF.

### 26.1 Diagramas generados

- [Casos de uso: fuente PlantUML](../diagrams/score/casos-uso-score.puml)
- [Actividad del ciclo: fuente PlantUML](../diagrams/score/actividad-ciclo-score.puml)
- [Clases conceptuales: fuente PlantUML](../diagrams/score/clases-score.puml)

![Casos de uso del score financiero](../diagrams/score/casos-uso-score.png)

![Actividad del ciclo del score financiero](../diagrams/score/actividad-ciclo-score.png)

![Clases conceptuales del score financiero](../diagrams/score/clases-score.png)

Los componentes, el despliegue, la seguridad y las integraciones por API se representarán posteriormente en los diagramas generales de ORCODOM. No se crearán versiones exclusivas para el score salvo que el profesor las solicite o que una decisión técnica no pueda explicarse en los tres diagramas anteriores.

## 27. Decisiones confirmadas

- Escala de 0 a 1,000 puntos.
- Consolidación de información entre cooperativas vinculadas.
- Visibilidad permanente para el propio socio.
- Prohibición de consultar el score de otros socios.
- Consulta por empleados autorizados de la cooperativa.
- Uso como apoyo para decisiones crediticias y asesoría.
- Consideración de aportes, créditos, ingresos y estrés financiero.
- Explicaciones y recomendaciones para mejorar.
- Certificado y API como visión futura.
- Evaluación del potencial de propiedad intelectual.

## 28. Decisiones pendientes de refinamiento

1. Evento objetivo y horizonte que deberá representar el score.
2. Período mínimo para considerar que existe historial suficiente.
3. Fórmula exacta de cada subpuntaje.
4. Topes y transformaciones aplicables a montos de aportes.
5. Escenarios y parámetros del cálculo de estrés.
6. Vigencia del ingreso declarado y métodos de verificación.
7. Frecuencia del recálculo periódico.
8. Vigencia del score y de los certificados futuros.
9. Roles internos exactos autorizados para consulta.
10. Tiempo de retención de cálculos, consentimientos y auditorías.
11. Flujo y plazo para resolver reclamaciones.
12. Requisitos legales para consolidar y comercializar información financiera.
13. Indicadores y umbrales de sesgo aceptables.
14. Organismo o responsable que aprobará cada versión del modelo.
15. Estrategia definitiva de propiedad intelectual.

## 29. Criterio de preparación para diseño

El módulo estará listo para pasar de análisis a diseño cuando:

- Se aprueben actores, alcance y reglas de visibilidad.
- Se definan el evento objetivo y los datos mínimos.
- Se valide el tratamiento de información entre cooperativas.
- Se acuerden los subpuntajes y parámetros iniciales.
- Se establezca el flujo de reclamación.
- Se aprueben los requisitos funcionales y no funcionales.
- Se completen los tres diagramas esenciales definidos para el módulo.
- Se documenten los supuestos que permanecerán simulados en el proyecto académico.