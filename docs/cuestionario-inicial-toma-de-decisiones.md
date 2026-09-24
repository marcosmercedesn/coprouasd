# Cuestionario inicial para la toma de decisiones

## Información del documento

- **Proyecto:** Sistema para el manejo de cooperativas universitarias
- **Asignatura:** Ingeniería de Software I (INF5220)
- **Institución:** Universidad Autónoma de Santo Domingo (UASD)
- **Propósito:** Recopilar las decisiones necesarias antes de elaborar el manifiesto, el análisis del sistema, la planificación del ciclo de vida y los diagramas.
- **Estado:** Revisado; pendiente de aprobación final
- **Fecha de respuesta:** 23 de septiembre de 2026
- **Responsable(s):** Equipo del proyecto coproUASD

> Cuando una decisión todavía no haya sido tomada, escribir **Por definir** e indicar, si es posible, quién debe decidirla y en qué fecha.

> **Actualización del 23 de septiembre de 2026:** las decisiones específicas para la construcción del MVP se encuentran en el [registro de decisiones para la implementación](registro-decisiones-implementacion.md). Cuando una respuesta de este cuestionario inicial difiera de ese registro posterior, prevalece el registro de implementación.

## 1. Alcance y actores

### 1. ¿La aplicación administrará una sola cooperativa universitaria o múltiples cooperativas?

**Respuesta:**

La primera versión se validará con una sola cooperativa. No obstante, la solución se diseñará como una plataforma multiempresa y multiusuario bajo un modelo de tenencia múltiple (*multi-tenant*), de modo que varias cooperativas puedan utilizar una misma instalación sin acceder directamente a los datos ni a las configuraciones de otras entidades. Cada organización deberá disponer de aislamiento lógico, usuarios, roles, parámetros y operaciones independientes.

Como excepción controlada, ORCODOM mantendrá una identidad global del socio vinculada a sus afiliaciones en distintas cooperativas. Esta identidad permitirá calcular un score financiero consolidado a nivel de plataforma. Las cooperativas solo podrán consultar el puntaje y los factores autorizados; no podrán visualizar transacciones, balances ni expedientes pertenecientes a otras entidades.

### 2. ¿Qué tipo de cooperativa es: ahorro y crédito, servicios múltiples, consumo u otra?

**Respuesta:**

El sistema deberá poder adaptarse a los distintos tipos de cooperativas reconocidos por el marco regulatorio de la República Dominicana. Las reglas, productos y módulos aplicables a cada tipo se habilitarán mediante configuración. Para reducir el riesgo del proyecto académico, la primera versión se concentrará en las operaciones comunes de ahorro, crédito y servicios financieros, sin impedir ampliaciones posteriores.

### 3. ¿Quiénes podrán ser socios: estudiantes, docentes, empleados administrativos, egresados u otros grupos?

**Respuesta:**

Podrán ser socios las personas físicas o jurídicas admitidas por la legislación dominicana, los estatutos y las políticas de afiliación de cada cooperativa. El sistema no impondrá una vinculación exclusiva con la UASD y permitirá configurar los criterios y documentos de admisión de cada organización.

Una misma persona podrá estar afiliada a múltiples cooperativas. El modelo de datos distinguirá la identidad global del socio de cada membresía particular, evitando duplicidades y conservando por separado el estado, los productos y el historial que mantiene en cada organización.

### 4. ¿Cuáles serán los roles iniciales del sistema?

**Respuesta:**

Los roles iniciales serán: socio, cajero, analista de crédito, administrador de la cooperativa, gerente y auditor. También se contemplarán los roles de oficial de cumplimiento, personal de contabilidad y administrador de la plataforma. Los permisos se asignarán por organización y bajo el principio de mínimo privilegio.

### 5. ¿Habrá usuarios externos o integración con dependencias de la UASD?

**Respuesta:**

El sistema no estará limitado a personas vinculadas con la UASD, pues su proyección es servir al mercado cooperativo nacional. Durante el análisis se considerará al IDECOOP como autoridad reguladora externa y a las entidades bancarias como actores externos en los procesos de conciliación.

En una fase futura, bancos, asociaciones de ahorros y préstamos, entidades hipotecarias y proveedores autorizados de vivienda podrán consumir el score como servicio para evaluar solicitudes de crédito, alquiler o compra de inmuebles. Esta capacidad no forma parte de la primera versión y requerirá validación jurídica, contractual y regulatoria antes de habilitarse. Ninguna entidad externa tendrá acceso por defecto.

## 2. Funcionalidades

### 6. ¿Qué módulos se incluirán en el sistema?

Marcar los módulos seleccionados y agregar cualquier otro que sea necesario.

**Respuesta:**

- [x] Registro y aprobación de socios
- [x] Aportes y ahorros
- [x] Solicitudes de préstamos
- [x] Evaluación y aprobación de préstamos
- [x] Desembolsos y pagos
- [x] Cálculo de intereses y mora
- [x] Caja y transacciones
- [x] Contabilidad
- [x] Reportes
- [x] Notificaciones
- [x] Gestión documental
- [x] Auditoría
- [x] Portal de autoservicio para socios
- [x] Gestión configurable de productos financieros
- [x] Conciliación de cuentas bancarias
- [x] Gestión de beneficiarios y cuentas bancarias externas
- [x] Cobranza y acuerdos de pago
- [x] Distribución de excedentes
- [x] Gestión de reclamaciones y solicitudes de servicio
- [x] Cumplimiento, conocimiento del socio y perfiles de riesgo
- [x] Score financiero consolidado del socio
- [x] Indicadores financieros y alertas tempranas
- [x] Administración multiempresa, roles y permisos
- [x] Importación y exportación de datos
- [ ] Servicio externo de score mediante certificados y API (fase futura)

**Observaciones:**

Los módulos representan el alcance funcional objetivo del producto. Su implementación se dividirá en versiones y se priorizará según riesgo, valor académico y tiempo disponible. La primera versión no deberá intentar cubrir con igual profundidad todos los módulos enumerados.

El score del socio será una capacidad propietaria de ORCODOM, comparable en propósito general a un puntaje crediticio, pero calculada exclusivamente con información autorizada y registrada dentro de la plataforma. No se presentará como un score bancario oficial ni como información proveniente de un buró de crédito.

La iniciativa se presenta de forma resumida en [Score financiero del socio](score-socio.md). Sus requisitos y decisiones de diseño se mantienen en la [Especificación técnica del score financiero del socio](especificacion-score-socio.md), que será la fuente principal para su refinamiento y diagramación.

### 7. ¿Los socios podrán realizar solicitudes y consultar balances directamente?

**Respuesta:**

Sí. Existirá un portal de autoservicio con funciones similares a una banca digital simplificada. Los socios podrán consultar balances, movimientos y estados de cuenta; solicitar productos de crédito; dar seguimiento a solicitudes; registrar reclamaciones; solicitar aumentos de límites; y acceder a otros servicios habilitados por su cooperativa.

Los socios podrán registrar cuentas bancarias personales para recibir desembolsos o identificar pagos. Estas cuentas deberán pasar por un proceso de verificación y aprobación antes de ser utilizadas. Toda alta, modificación o aprobación deberá quedar registrada en la bitácora de auditoría. En la simulación académica no se ejecutarán transferencias bancarias reales.

El portal permitirá al socio consultar en todo momento su score vigente, su categoría, la fecha de cálculo y los principales factores que lo favorecen o perjudican. Ningún socio podrá consultar el score de otro. También ofrecerá un mecanismo para solicitar la corrección de datos inexactos y recomendaciones personalizadas para mejorar su salud financiera, como regularizar cuotas vencidas, mantener aportes periódicos o reducir su nivel de endeudamiento. No mostrará secretos del algoritmo ni información confidencial de otras cooperativas.

Los empleados autenticados de las cooperativas podrán consultar el score de sus socios para evaluación crediticia y asesoría financiera, de acuerdo con los permisos de su rol. Cada consulta quedará registrada para fines de auditoría. La pantalla mostrará el puntaje consolidado y sus factores explicativos, pero no revelará transacciones, balances ni la identidad de las demás cooperativas vinculadas al socio.

### 8. ¿Se manejará dinero real o será únicamente una simulación académica?

**Respuesta:**

El manejo de dinero será una simulación académica. El personal podrá registrar cuentas de distintos bancos y representar sus movimientos dentro del sistema. Debido a que no se presupone acceso a interfaces bancarias, las operaciones externas se registrarán manualmente y se conciliarán con los estados de cuenta de cada banco. El sistema deberá diferenciar con claridad las transacciones simuladas, pendientes de conciliación, conciliadas y rechazadas.

### 9. ¿Qué reglas conocidas existen para préstamos, tasas, cuotas, mora, límites y aportes?

**Respuesta:**

Las reglas serán configurables por cooperativa y producto, y tendrán fecha de vigencia para conservar el historial de condiciones. Como base del análisis se contemplan:

- Tasas de interés expresadas de forma anual, con método de cálculo y periodicidad definidos por producto.
- Cuotas niveladas, decrecientes o de pago único, según el producto financiero.
- Frecuencia de pago semanal, quincenal, mensual u otra autorizada.
- Plazos, montos mínimos y máximos, capacidad de pago y límites de exposición configurables.
- Período de gracia y tasa o cargo por mora configurables, sin capitalización automática salvo autorización expresa.
- Aportes ordinarios mínimos y aportes extraordinarios definidos por la cooperativa.
- Garantías, codeudores y documentos requeridos según monto, producto y perfil de riesgo.
- Flujo de evaluación y aprobación por niveles, con separación entre solicitud, análisis, aprobación y desembolso.
- Pagos anticipados totales o parciales, reestructuraciones y acuerdos de pago sujetos a autorización.
- Congelamiento de las condiciones pactadas al aprobar el crédito; los cambios posteriores requerirán una operación formal y auditable.
- Uso del score consolidado como insumo para la evaluación, junto con la capacidad de pago, el perfil de riesgo y las políticas de la cooperativa.

No se fijarán tasas, porcentajes ni límites definitivos durante esta etapa. Estos valores deberán validarse con los estatutos, las políticas de la cooperativa y la normativa vigente antes de implementarse.

### Modelo preliminar del score del socio

El score utilizará una escala normalizada de **0 a 1,000 puntos**, donde una puntuación mayor representa mejor salud financiera dentro de ORCODOM. Como propuesta inicial para análisis, se utilizarán las siguientes categorías:

| Puntuación | Categoría | Interpretación orientativa |
|---:|---|---|
| 0-399 | Crítico | Salud financiera muy comprometida |
| 400-549 | Bajo | Riesgo elevado y necesidad de acompañamiento |
| 550-699 | Moderado | Comportamiento aceptable con factores por mejorar |
| 700-849 | Bueno | Salud financiera consistente |
| 850-1,000 | Excelente | Comportamiento financiero sobresaliente |

Las categorías no constituyen por sí solas una aprobación o denegación de crédito.

#### Factores y ponderación inicial

| Factor | Peso inicial | Elementos considerados |
|---|---:|---|
| Cumplimiento crediticio | 30 % | Puntualidad de cuotas, días de atraso, frecuencia y antigüedad de moras, créditos pagados y cumplimiento de acuerdos o reestructuraciones. |
| Capacidad de pago y estrés financiero | 25 % | Ingreso promedio declarado y vigente, relación cuota-ingreso, obligaciones mensuales totales, escenarios de reducción de ingresos y margen disponible después de compromisos. |
| Aportes y ahorros | 20 % | Monto acumulado, ritmo de aportes, consistencia durante los últimos seis meses, crecimiento del ahorro y retiros que reduzcan significativamente la reserva financiera. |
| Exposición crediticia consolidada | 10 % | Cantidad y saldo de créditos activos, utilización de límites, solicitudes recientes y concentración de vencimientos entre todas las cooperativas vinculadas. |
| Antigüedad y estabilidad | 10 % | Tiempo como socio, continuidad de sus afiliaciones y estabilidad de ingresos y comportamiento financiero. |
| Resiliencia y calidad de información | 5 % | Fondo disponible frente a cuotas próximas, vigencia del expediente y consistencia de la información necesaria para evaluar al socio. |

El mayor monto de aportes contribuirá positivamente al score, pero su efecto tendrá límites y se analizará junto con la antigüedad, el ingreso y la regularidad. De esta manera, una persona con ingresos modestos y aportes constantes podrá demostrar buen comportamiento sin quedar desplazada únicamente por socios con mayor capacidad económica.

La cantidad de créditos activos no producirá por sí sola una penalización. Se evaluará en combinación con los saldos, las cuotas, el ingreso, el historial de pago y la capacidad para afrontar escenarios adversos. El cálculo de estrés simulará reducciones razonables del ingreso y aumentos de las obligaciones para estimar si el socio conserva margen suficiente para cumplir sus compromisos.

Los pesos, rangos, topes y fórmulas serán parametrizables, versionados y sometidos a pruebas. Cada cálculo conservará la versión del modelo, los datos de corte y los factores que explican el resultado. Los datos negativos no se duplicarán cuando una misma obligación aparezca en más de un registro. Los atributos sensibles o ajenos a la conducta financiera, como sexo, religión, discapacidad, origen étnico o preferencia política, no formarán parte del cálculo.

El score se recalculará cuando ocurra un evento financiero relevante y mediante un proceso periódico de verificación. Los usuarios podrán ver cuándo fue actualizado y si existen datos pendientes que impidan calcularlo con suficiente confianza. Los socios nuevos o con historial insuficiente recibirán la categoría **Sin historial suficiente** en lugar de una puntuación artificialmente baja.

El score será un insumo para las decisiones de crédito y para la asesoría al socio, no el único criterio para aprobar o rechazar una solicitud. Los empleados podrán consultar recomendaciones explicables para ayudar al socio a mejorar los factores sobre los que puede actuar. Toda decisión adversa deberá admitir revisión humana y registrar sus motivos. Antes de utilizar información entre cooperativas se deberán definir y validar el consentimiento del socio, la finalidad del tratamiento, los permisos de consulta, la retención de datos y el mecanismo de corrección o reclamación.

### Score como servicio externo futuro

ORCODOM podrá ofrecer el score a entidades externas mediante dos mecanismos complementarios:

#### Certificado de score

El socio podrá solicitar un documento PDF portable que contenga su identidad verificada, puntaje, categoría, fecha de cálculo, vigencia, versión del modelo y factores explicativos resumidos. El documento incluirá un identificador único y un código QR o enlace de verificación para confirmar que fue emitido por ORCODOM y que no ha sido alterado.

La certificación acreditará la autenticidad e integridad del documento emitido por ORCODOM. No se presentará como certificación gubernamental, calificación bancaria oficial ni informe de un buró de crédito. El certificado tendrá vigencia limitada y podrá ser revocado cuando se detecten errores, fraude o cambios relevantes en los datos.

#### API para entidades autorizadas

Las organizaciones externas previamente acreditadas podrán consultar el score mediante una API segura. Cada consulta deberá contar con autorización vigente del socio y declarar una finalidad específica, como evaluación de crédito, préstamo hipotecario, alquiler o compra de vivienda.

La respuesta mínima incluirá el puntaje, categoría, fecha de cálculo, vigencia, nivel de confianza y factores explicativos autorizados. No incluirá transacciones individuales, balances por cooperativa, documentos personales ni la identidad de las cooperativas de origen.

La API deberá incorporar:

- Registro y evaluación previa de cada entidad consumidora.
- Credenciales independientes, autenticación robusta y permisos por alcance.
- Consentimiento expreso, verificable, limitado por finalidad y período.
- Posibilidad de revocar futuras consultas sin alterar evidencias ya emitidas legalmente.
- Identificador único, sello de tiempo y bitácora de cada consulta.
- Límites de consumo, monitoreo de abuso y suspensión de credenciales.
- Cifrado en tránsito, rotación de secretos y protección contra reproducción de solicitudes.
- Versionado del contrato de datos y compatibilidad controlada.
- Portal para que el socio conozca qué entidad consultó su score, cuándo y con qué finalidad.
- Procedimiento para impugnar información y notificar correcciones cuando corresponda.

La entidad receptora deberá utilizar el score únicamente para la finalidad autorizada y conservarlo solo durante el período permitido. ORCODOM no garantizará la aprobación de una solicitud ni permitirá decisiones totalmente automatizadas sin revisión y mecanismo de reclamación.

Antes de comercializar este servicio se deberá determinar si su operación está sujeta a autorización, registro o supervisión especial en la República Dominicana, así como validar las obligaciones sobre protección de datos, información crediticia, derechos del titular, seguridad, conservación y responsabilidad frente a terceros.

### Potencial de propiedad intelectual

Por su enfoque consolidado entre múltiples cooperativas, su adaptación al sector cooperativo dominicano y su combinación de evaluación financiera, explicabilidad y portabilidad, el modelo de score de ORCODOM se considera una innovación con potencial comercial y un **candidato a evaluación de patentabilidad**.

La apreciación inicial del equipo es que no conoce una solución equivalente en el mercado. Sin embargo, esto no demuestra novedad jurídica ni garantiza la concesión de una patente. Antes de utilizar públicamente la expresión **algoritmo patentado** o divulgar los detalles técnicos, se deberá:

- Realizar una búsqueda formal de antecedentes, patentes y productos similares en la República Dominicana y otros mercados relevantes.
- Consultar a la Oficina Nacional de la Propiedad Industrial (ONAPI) y a un profesional especializado para determinar si el método cumple los requisitos legales de patentabilidad.
- Documentar autores, fechas, versiones, experimentos y decisiones que evidencien el proceso de creación.
- Mantener confidenciales la fórmula, los pesos, las reglas internas y las técnicas distintivas mientras se decide la estrategia de protección.
- Evaluar si conviene proteger distintos componentes mediante patente, secreto empresarial, derecho de autor sobre el código y acuerdos de confidencialidad.
- Evitar publicaciones o demostraciones que revelen el funcionamiento interno antes de determinar su efecto sobre una eventual solicitud.

Hasta completar esa evaluación, la documentación pública describirá el propósito, las entradas generales, las garantías y la explicabilidad del score, pero no expondrá la fórmula propietaria ni afirmará exclusividad legal.

### 10. ¿Se requerirán comprobantes, contratos, estados de cuenta o recibos imprimibles?

**Respuesta:**

Sí. El sistema generará comprobantes de transacciones, recibos, contratos, tablas de amortización, estados de cuenta y certificaciones en formatos imprimibles y exportables. Cada documento deberá incluir un identificador único, fecha de emisión, organización emisora y datos suficientes para verificar su origen.

### 11. ¿El sistema debe incluir reuniones, asambleas, votaciones o distribución de excedentes?

**Respuesta:**

La gestión de reuniones, asambleas y votaciones queda fuera del alcance funcional de la primera versión, ya que el sistema estará orientado principalmente a la administración financiera. Sí se incluirá la distribución de excedentes, con reglas configurables, proceso de aprobación, cálculo reproducible y trazabilidad por socio y período.

## 3. Procesos actuales y problemas

### 12. ¿Qué proceso manual o sistema actual pretende reemplazar la aplicación?

**Respuesta:**

La aplicación busca centralizar y digitalizar los procesos crediticios y financieros de una cooperativa formalmente constituida, sustituyendo registros dispersos, hojas de cálculo y controles manuales utilizados para socios, ahorros, aportes, préstamos, caja, cobranza, conciliación, contabilidad y reportes.

### 13. ¿Cuáles son los principales problemas que se desean resolver?

**Respuesta:**

Los principales problemas son la dispersión de información, la duplicidad de registros, la dificultad para conocer balances actualizados, el seguimiento manual de créditos y cobranzas, los errores de cálculo, la conciliación bancaria laboriosa, la escasa trazabilidad de cambios y la preparación tardía de reportes financieros y regulatorios.

### 14. ¿El equipo tiene acceso a una cooperativa o a personas que puedan actuar como usuarios entrevistados?

**Respuesta:**

No se dispone actualmente de acceso directo a una cooperativa ni a usuarios reales para entrevistas.

### 15. ¿Las entrevistas y pruebas serán reales, simuladas o una combinación de ambas?

**Respuesta:**

Las entrevistas, pruebas de usabilidad y validaciones de procesos serán simuladas mediante perfiles de usuario y escenarios fundamentados en normativa, documentación institucional y casos de uso plausibles. Las conclusiones deberán identificar expresamente esta limitación.

### 16. ¿Qué escenarios de interacción exige el profesor?

**Respuesta:**

El profesor deja los escenarios a discreción del equipo. Se diseñarán a partir de procesos reales documentados, incluyendo afiliación de socios, apertura y mantenimiento de productos, solicitud y aprobación de créditos, desembolso, pago de cuotas, mora, conciliación bancaria, reclamaciones, distribución de excedentes, generación de reportes y auditoría.

## 4. Requisitos académicos

### 17. ¿Existe una rúbrica, plantilla, guía, fecha de entrega o lista obligatoria de artefactos?

**Respuesta:**

La entrega final está prevista para mediados de noviembre de 2026. No se ha proporcionado todavía una rúbrica, plantilla ni lista cerrada de artefactos, por lo que el equipo mantendrá un inventario propio de entregables y lo ajustará ante nuevas instrucciones docentes.

### 18. ¿Qué metodología se debe simular o utilizar: cascada, Scrum, híbrida u otra?

**Respuesta:**

Se utilizará una metodología híbrida: fases del SDLC para ordenar análisis, planificación, diseño, implementación, pruebas y cierre; y prácticas iterativas inspiradas en Scrum para administrar el trabajo en Trello, revisar avances y producir incrementos verificables.

### 19. ¿El profesor exige diagramas UML específicos?

**Respuesta:**

Sí. Se requieren diagramas UML de casos de uso, actividades, secuencia, clases, estados, componentes y despliegue. La diagramación constituye una parte central del proyecto. Cada diagrama se mantendrá como código fuente PlantUML y se exportará a PNG para incorporarlo en los documentos Markdown y en las versiones finales en PDF.

### 20. ¿Se requieren diagramas adicionales?

**Respuesta:**

Sí. Se elaborarán diagramas de contexto, entidad-relación, procesos BPMN, arquitectura y flujo de datos. Estos artefactos complementarán UML y deberán mantener trazabilidad con los requisitos y procesos documentados.

### 21. ¿Qué profundidad y extensión aproximada debe tener el documento de análisis?

**Respuesta:**

La profundidad será intermedia y adecuada para estudiantes universitarios de término. El análisis deberá ser técnicamente sólido, comprensible y suficientemente detallado para justificar requisitos, arquitectura, datos, procesos y pruebas, sin pretender el nivel de una consultoría regulatoria o una implementación bancaria de producción.

### 22. ¿Se documentará el trabajo individual de cada integrante?

**Respuesta:**

No se documentará una evaluación individual como parte del producto. El equipo trabajará de forma multifuncional, con responsabilidades rotativas e intercambiables. Las asignaciones operativas sí permanecerán visibles en Trello para facilitar el seguimiento.

## 5. Gestión del proyecto

### 23. ¿Cuántos integrantes tiene el equipo y qué roles desempeñan?

**Respuesta:**

El equipo está integrado por tres estudiantes:

- Adalberto Valdez Peña, matrícula 100613265.
- Yerik J. Jiménez, matrícula 100509159.
- Marcos Mercedes Núñez, matrícula DE7923.

Todos los miembros actuarán de forma multifuncional y podrán participar en análisis, documentación, diagramación, desarrollo, pruebas y revisión. Las responsabilidades podrán rotar según las necesidades de cada entrega.

### 24. ¿Cómo está organizado el tablero de Trello?

**Respuesta:**

El tablero se organiza en las listas: Recursos del proyecto, Interrogantes, Tareas por hacer, En ejecución, Tareas bloqueadas, En revisión, Rechazado y Completado.

### 25. ¿El manifiesto debe definir convenciones para Trello, reuniones, decisiones y revisiones?

**Respuesta:**

No. El manifiesto podrá mencionar Trello como herramienta de seguimiento, pero no establecerá un reglamento detallado para el tablero, las reuniones o las revisiones.

### 26. ¿Se utilizará GitHub u otro repositorio? ¿Se necesita una estrategia de ramas, solicitudes de cambio y revisión?

**Respuesta:**

Sí. Se utilizará GitHub. La rama principal se mantendrá estable; el trabajo se realizará en ramas breves por funcionalidad o documento; y los cambios relevantes se integrarán mediante solicitudes de cambio con revisión de otro integrante. Los mensajes de confirmación y las ramas deberán describir claramente el propósito del cambio.

### 27. ¿Cuál es el calendario estimado del semestre y cuáles son los hitos conocidos?

**Respuesta:**

El único hito confirmado es la entrega final a mediados de noviembre de 2026. El calendario detallado se definirá en el plan del SDLC y deberá reservar tiempo para análisis, diagramación, implementación, pruebas, correcciones y preparación de la entrega.

## 6. Requisitos técnicos y operativos

### 28. ¿La aplicación será web responsiva? ¿Debe considerar uso móvil y accesibilidad?

**Respuesta:**

Sí. La aplicación web será responsiva porque no se desarrollará una aplicación móvil dedicada. Se considerarán navegación por teclado, contraste suficiente, etiquetas accesibles, mensajes comprensibles y compatibilidad con tamaños de pantalla móviles y de escritorio.

### 29. ¿Dónde se desplegará eventualmente: entorno local, servidor universitario, VPS o servicio en la nube?

**Respuesta:**

El desarrollo se realizará en entornos locales y la demostración se desplegará en un VPS de DigitalOcean. Los ambientes de desarrollo y despliegue deberán usar configuraciones y credenciales separadas.

### 30. ¿Se necesita autenticación institucional o se utilizarán cuentas independientes?

**Respuesta:**

Se utilizarán cuentas independientes con correo electrónico y contraseña. No se contempla autenticación institucional en la primera versión. Se requerirán verificación de correo, recuperación segura de contraseña, control de intentos, cierre de sesión y autenticación multifactor para perfiles administrativos o sensibles.

### 31. ¿Qué datos personales se almacenarán?

**Respuesta:**

Se almacenarán únicamente los datos necesarios para afiliación, operación financiera, contacto y cumplimiento: nombres y apellidos; cédula o documento de identidad; fecha de nacimiento; nacionalidad; estado civil; ocupación; empleador; ingresos declarados; dirección; teléfono; correo electrónico; fotografía y documentos de respaldo; datos de beneficiarios o relacionados; condición de persona expuesta políticamente cuando corresponda; firma o constancia de aceptación; cuentas bancarias registradas; aportes, ahorros, créditos, pagos, reclamaciones y demás historial transaccional.

También se conservarán las vinculaciones del socio con cada cooperativa, los puntajes históricos, la versión del algoritmo utilizada, los factores explicativos, las autorizaciones de consulta y las solicitudes de corrección relacionadas con el score. La identidad global deberá contar con controles de coincidencia y revisión manual para evitar que los datos de personas distintas sean consolidados por error.

No se almacenarán credenciales de banca electrónica, números de tarjetas completos ni códigos de seguridad. La recopilación deberá aplicar minimización de datos, finalidad definida, acceso restringido y datos ficticios o anonimizados en demostraciones académicas.

### 32. ¿Existen requisitos sobre seguridad, privacidad, copias de respaldo y trazabilidad?

**Respuesta:**

Sí. Se establecen los siguientes requisitos mínimos:

- Comunicación cifrada mediante HTTPS y cifrado de datos sensibles cuando corresponda.
- Contraseñas almacenadas mediante funciones de hash seguras provistas por Laravel.
- Autorización por organización, rol y permiso, con aislamiento estricto entre cooperativas.
- Servicio de score separado del contexto de cada cooperativa, con acceso limitado al resultado y a factores autorizados, nunca al detalle transaccional de otras entidades.
- Consentimiento verificable y bitácora de cada consulta o recálculo del score consolidado.
- Autenticación multifactor para administradores, gerentes, auditores y oficiales de cumplimiento.
- Bitácora inalterable de accesos y operaciones sensibles, incluyendo actor, fecha, acción y entidad afectada.
- Separación de funciones y doble aprobación para desembolsos, reversos, cambios de cuentas bancarias y otras operaciones de alto riesgo.
- Validación de archivos, límites de carga y análisis del tipo de contenido de documentos.
- Copias de respaldo cifradas, automatizadas y periódicamente restauradas en pruebas.
- Plan de recuperación con objetivos de pérdida y tiempo de recuperación definidos antes del despliegue.
- Políticas configurables de retención, archivo y eliminación conforme a la normativa aplicable.
- Protección contra vulnerabilidades web comunes, actualización de dependencias y gestión separada de secretos.
- Monitoreo de errores, intentos fallidos y actividades anómalas, con alertas para el personal autorizado.
- Uso exclusivo de datos ficticios o anonimizados durante desarrollo, pruebas y presentaciones.

### 33. ¿Se necesita importar o exportar datos mediante Excel, CSV o PDF?

**Respuesta:**

Sí. El sistema permitirá importar y exportar datos en CSV y XLSX, y generar documentos e informes en PDF. Toda importación deberá incluir validación, vista previa y reporte de errores; las exportaciones sensibles requerirán autorización y quedarán registradas en auditoría.

### 34. ¿La interfaz y toda la documentación estarán exclusivamente en español?

**Respuesta:**

Sí. La interfaz, los mensajes, los documentos generados y la documentación del proyecto estarán exclusivamente en español. No se implementará soporte multilingüe en esta etapa.

### 35. ¿Existe una versión acordada de PHP, Laravel, Livewire, Bootstrap y PostgreSQL?

**Respuesta:**

Se utilizarán las versiones estables con soporte vigente al iniciar la implementación, verificando compatibilidad entre PHP, Laravel, Livewire, Blade, Bootstrap y PostgreSQL. Las versiones exactas se fijarán en los archivos de dependencias y en la documentación técnica; no se actualizarán automáticamente durante el proyecto sin pruebas de regresión.

## 7. Documento de referencia

### 36. ¿El documento de referencia ya se encuentra dentro del workspace? Si no, ¿cuál es su ubicación?

**Respuesta:**

Sí. Los documentos normativos y demás fuentes de consulta se encuentran en `docs/referencias/`, acompañados por un índice de procedencia.

### 37. ¿Debe utilizarse únicamente para identificar estructura, requisitos y artefactos, sin citarlo, nombrarlo ni reproducir su redacción?

**Respuesta:**

Sí. El documento académico de referencia se utilizará únicamente para identificar posibles estructuras, requisitos y artefactos. No se citará directamente, no se mencionará por nombre ni se reproducirá su redacción.

### 38. ¿Qué partes del trabajo anterior se consideran válidas y cuáles se desean mejorar o evitar?

**Respuesta:**

Su estructura y cobertura se consideran puntos de partida útiles, pero ningún contenido se adoptará de forma automática. Todos los procesos, requisitos y diagramas estarán sujetos a revisión, mejora y adaptación al alcance, la normativa y las decisiones actuales del equipo.

### 39. ¿El contenido nuevo debe ser completamente original y adaptado a este proyecto?

**Respuesta:**

Sí. Todo el contenido deberá ser original, verificable y adaptado a las decisiones y necesidades de este proyecto.

## 8. Entregables de la primera etapa

### 40. ¿Se prefiere un documento maestro o varios documentos especializados?

Posibles documentos:

- `docs/manifiesto-del-proyecto.md`
- `docs/analisis-del-sistema.md`
- `docs/plan-sdlc.md`
- `docs/requisitos.md`
- `docs/plan-de-investigacion.md`

**Respuesta:**

Se crearán varios documentos especializados y un índice general que resuma el propósito, estado y relación de cada uno. El índice funcionará como punto de entrada a la documentación del proyecto.

### 41. ¿Los diagramas PlantUML deben conservarse como archivos `.puml` y exportarse también a PNG o SVG?

**Respuesta:**

Sí. Los diagramas se conservarán como archivos fuente `.puml` y se exportarán a PNG. Las imágenes generadas se referenciarán desde los documentos Markdown, mientras que PlantUML será la fuente editable oficial.

### 42. ¿Qué diagramas deben priorizarse para la primera entrega?

**Respuesta:**

Se priorizarán los diagramas de casos de uso, ya que el proyecto se encuentra en la fase de análisis. Antes de detallarlos se elaborará un diagrama de contexto breve para delimitar actores y sistemas externos.

### 43. ¿Se deben preparar plantillas para entrevistas, encuestas, historias de usuario, actas y registro de decisiones?

**Respuesta:**

Sí. Se prepararán plantillas para entrevistas simuladas, encuestas, historias de usuario, actas y registro de decisiones. Cada plantilla deberá indicar propósito, participantes, fecha, evidencia y conclusiones.

### 44. ¿Cuál será el nombre oficial o provisional del sistema?

**Respuesta:**

El nombre interno del proyecto será **coproUASD**. El nombre oficial del producto será **ORCODOM**, acrónimo de **Organizador de Cooperativas Dominicanas**.

### 45. ¿Quién es la audiencia principal de la documentación?

Ejemplos: profesor, compañeros, usuarios de la cooperativa o todos los anteriores.

**Respuesta:**

La documentación estará dirigida al profesor, los integrantes del equipo y los usuarios representativos de una cooperativa. Se empleará lenguaje académico y técnico, acompañado de explicaciones funcionales comprensibles para lectores no especializados.

## Decisiones pendientes consolidadas

Usar esta tabla para resumir las respuestas marcadas como **Por definir**.

| Número | Decisión pendiente | Responsable | Fecha objetivo | Estado |
|---:|---|---|---|---|
| 35 | Fijar las versiones exactas del stack | Equipo técnico | Inicio de la implementación | Pendiente |

## Aprobación del cuestionario

- **Revisado por:** Equipo del proyecto y GitHub Copilot
- **Fecha de revisión:** 23 de septiembre de 2026
- **Aprobado para iniciar la documentación:** Sí
- **Observaciones finales:** El núcleo académico priorizado comprende socios, ahorros, préstamos y score financiero. La entrega incluirá documentos Markdown vinculados, diagramas, maquetas navegables sin backend y un PDF maestro. Las versiones exactas del stack permanecen pendientes y no bloquean la fase documental.