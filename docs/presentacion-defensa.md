# Presentación del trabajo final de ORCODOM

Duración sugerida: 15 a 18 minutos, más preguntas.

Basada en el documento maestro y sus capítulos, con prioridad al estado implementado descrito en el informe del sistema. Capturas reales renovadas el 21 de octubre de 2026; todos los datos son ficticios.

## Archivos

- [PowerPoint editable](../dist/orcodom-presentacion.pptx).
- [PDF para exposición](../dist/orcodom-presentacion.pdf).
- [Versión HTML autocontenida](../dist/orcodom-presentacion.html).

## Regeneración

Desde la raíz del repositorio, con la plataforma disponible en localhost:8000:

```bash
npm --prefix application run capture:evidence
npm install --prefix .build/presentation-tools --no-audit --no-fund pptxgenjs@4.0.1
node scripts/build-presentation.mjs
```

Requiere Node.js y las dependencias de desarrollo de application, incluido Chromium de Playwright. Si falta el navegador: ejecutar `npx playwright install chromium` desde application. La generación verifica imágenes y desbordamientos antes de producir el PDF. Los textos y formas del PowerPoint son editables; las pantallas son imágenes incrustadas. Las notas de exposición y fuentes también se incluyen en el PowerPoint.

## Guion

### 1. ORCODOM

Organizador de Cooperativas Dominicanas


- Universidad Autónoma de Santo Domingo
- Ingeniería de Software I · Escuela de Informática
- Adalberto Valdez Peña · 100613265
- Yerik J. Jiménez · 100509159
- Marcos Mercedes Núñez · DE7923

Captura: [00-acceso.png](images/sistema/00-acceso.png).

**Nota de exposición:** Presentar al equipo. El proyecto es una aplicación académica funcional, no únicamente un prototipo. Profesor, sección y fecha exacta de entrega siguen pendientes en el documento maestro; no se inventan en esta portada.

**Fuente:** docs/documento-maestro.md

### 2. Stack tecnológico utilizado

Una aplicación Laravel, ejecutada localmente con Docker Compose.

- Backend: PHP 8.4 + Laravel 12: Reglas de negocio, autenticación y servicios transaccionales.
- Interfaz: Blade + Livewire 4: CSS propio e iconos Lucide; interacción desde el servidor.
- Datos: PostgreSQL 17: Persistencia operativa; SQLite en memoria para pruebas.
- Documentos: Dompdf: Estados de cuenta y calendarios de cuotas en PDF.
- Ejecución: Docker + Compose: Servicios de aplicación y base de datos con healthchecks.
- Calidad: PHPUnit · Pint · Playwright: Pruebas funcionales, estilo de código y evidencia en navegador.


**Nota de exposición:** El stack se muestra al principio para contextualizar la demostración. Node.js y Vite son herramientas de recursos y automatización, no el backend. No se presenta Bootstrap, React ni infraestructura futura como tecnología implementada.

**Fuente:** docs/implementacion-del-sistema.md; application/compose.yaml

### 3. El problema: información fragmentada

La gestión financiera necesita integridad, control y evidencia.


- Información dispersa y duplicada entre expedientes y procesos.
- Dificultad para consultar saldos y dar seguimiento a préstamos.
- Correcciones sin un historial claro de responsables y motivos.
- Visión incompleta de una persona vinculada a varias cooperativas.

**Nota de exposición:** Exponer estas necesidades como motivación del análisis, no como resultados medidos en una cooperativa real. La investigación de usuarios fue simulada.

**Fuente:** docs/presentacion-defensa.md; docs/score-socio.md

### 4. Una plataforma, cooperativas separadas

Núcleo funcional implementado con datos académicos ficticios.


- Socios, identidad global y membresías por cooperativa.
- Ahorros: depósitos, retiros y movimientos compensatorios.
- Préstamos: solicitudes, decisiones, desembolsos, cuotas y pagos.
- Score explicable, documentos privados, reportes y auditoría.

**Nota de exposición:** Distinguir el núcleo disponible de contabilidad, cumplimiento e integraciones externas, que permanecen como evolución. La demostración incluye Horizonte y Progreso.

**Fuente:** docs/implementacion-del-sistema.md; docs/documento-maestro.md

### 5. Del análisis a una aplicación verificable

Requisitos, casos de uso, diseño, implementación y evidencia.


- Revisión documental del marco cooperativo y normativo dominicano.
- Entrevistas, encuesta y recorrido cognitivo simulados.
- Modelos de casos de uso, procesos, componentes y datos.
- Trazabilidad entre necesidades, requisitos, diseño y pruebas.

**Nota de exposición:** Declarar de forma explícita que no se entrevistó a usuarios reales. El documento maestro compila los capítulos especializados; esta presentación sintetiza su hilo argumental.

**Fuente:** docs/investigacion-simulada.md; docs/matriz-trazabilidad.md

### 6. Monolito modular, reglas fuera de las vistas

Una estructura proporcionada al alcance y al equipo de tres estudiantes.

- Presentación: Blade · Livewire · validación
- Aplicación y dominio: SavingsService · LoanService · ScoreService · AuditService
- Persistencia y archivos: PostgreSQL · documentos privados · auditoría
- Persona global y membresía local.
- Contexto operativo mediante cooperative_id.
- Transacciones y bloqueo de registros en operaciones financieras.

**Nota de exposición:** Explicar el aislamiento por tenant y la separación entre pantallas y servicios. El procesamiento asíncrono descrito en el diseño es una evolución; no afirmar que exista un trabajador de colas desplegado.

**Fuente:** docs/implementacion-del-sistema.md

### 7. Dashboard: contexto y prioridades




- Cooperativa y rol activos visibles.
- Indicadores de socios, ahorros y cartera.
- Solicitudes pendientes y actividad reciente.

Captura: [01-dashboard.png](images/sistema/01-dashboard.png).

**Nota de exposición:** Señalar la cooperativa activa, los indicadores y las solicitudes. Los valores visibles corresponden a datos ficticios de la instancia local, no a indicadores de una institución real.

**Fuente:** docs/implementacion-del-sistema.md §6–7

### 8. Identidad global, membresía por cooperativa




- Gestión de personas y membresías.
- Consulta dentro del tenant autorizado.
- Base común para ahorros, crédito y score.

Captura: [02-socios.png](images/sistema/02-socios.png).

**Nota de exposición:** Diferenciar persona y membresía. Una identidad puede relacionarse con varias cooperativas sin dar acceso cruzado a sus expedientes operativos.

**Fuente:** docs/implementacion-del-sistema.md §2–3

### 9. Saldos con trazabilidad de movimientos




- Depósitos y retiros transaccionales.
- Bloqueo de registros durante el cálculo.
- Reversos vinculados al movimiento original.

Captura: [03-ahorros.png](images/sistema/03-ahorros.png).

**Nota de exposición:** Explicar que una corrección financiera no borra ni reescribe el movimiento confirmado: crea una operación compensatoria. La captura presenta el módulo; no equivale por sí sola a una prueba de concurrencia.

**Fuente:** docs/implementacion-del-sistema.md §4

### 10. Un ciclo de crédito con revisión humana




- Solicitud → análisis → decisión.
- Desembolso, cuotas y registro de pagos.
- Justificación y auditoría de decisiones.

Captura: [04-prestamos.png](images/sistema/04-prestamos.png).

**Nota de exposición:** La aprobación genera el préstamo y el calendario con cuota nivelada. Los pagos se aplican primero a intereses pendientes y luego a capital. El desembolso es una etapa separada; el score no aprueba automáticamente.

**Fuente:** docs/implementacion-del-sistema.md §4–5

### 11. Más que un número: una explicación




- Puntuación de 0 a 1,000.
- Factores, categoría y confianza separados.
- Modelo versionado y fecha de corte.

Captura: [05-score.png](images/sistema/05-score.png).

**Nota de exposición:** Utilizar los valores y categorías de la captura como ejemplos de la instancia, no recalcularlos oralmente con rangos preliminares de los documentos de propuesta. La puntuación no sustituye la decisión profesional.

**Fuente:** docs/implementacion-del-sistema.md §5; docs/score-socio.md

### 12. Explicabilidad sin aprobación automática

El resultado orienta; la responsabilidad sigue siendo humana.


- Seis factores: cumplimiento, capacidad, ahorros, exposición, estabilidad y resiliencia.
- El cálculo conserva entradas, versión, factores y resultado.
- Los datos insuficientes no deben convertirse en riesgo artificial.
- El uso real exige validación estadística, jurídica y de sesgos.

**Nota de exposición:** Separar el score implementado de la propuesta de comercialización. No afirmar precisión predictiva ni validación de riesgo real: el modelo y los datos son académicos.

**Fuente:** docs/implementacion-del-sistema.md §5 y §13; docs/score-socio.md §9–11

### 13. Expedientes privados, acceso limitado




- Documentación dentro de la cooperativa.
- Acceso condicionado por rol y pertenencia.
- PDF de estados de cuenta y cuotas.

Captura: [06-documentos.png](images/sistema/06-documentos.png).

**Nota de exposición:** Diferenciar el almacenamiento de documentos privados de la generación de PDF. No mostrar documentación personal real. El socio solo consulta la información que le pertenece.

**Fuente:** docs/implementacion-del-sistema.md §2–3 y §10

### 14. Información operativa al corte




- Métricas de socios, ahorro y cartera.
- Consulta en el contexto autorizado.
- Exportación CSV para análisis operativo.

Captura: [07-reportes.png](images/sistema/07-reportes.png).

**Nota de exposición:** Aclarar que un reporte operativo no constituye contabilidad integral ni una presentación oficial ante reguladores.

**Fuente:** docs/implementacion-del-sistema.md §2 y §7

### 15. Quién hizo qué y cuándo




- Registro de acciones sensibles.
- Actor, operación y momento asociados.
- Evidencia de accesos y cambios financieros.

Captura: [08-auditoria.png](images/sistema/08-auditoria.png).

**Nota de exposición:** Conectar la auditoría con el problema inicial: las correcciones y las decisiones necesitan evidencia. No describir el registro como una certificación forense o de cumplimiento.

**Fuente:** docs/implementacion-del-sistema.md §3–4

### 16. Permisos por rol y por cooperativa




- Plataforma, administrador y oficial de crédito.
- Cajero, auditor y socio.
- Controles en rutas y acciones sensibles.

Captura: [09-usuarios.png](images/sistema/09-usuarios.png).

**Nota de exposición:** El administrador de plataforma es la excepción para vistas globales. El socio tiene acceso solo a sus propios registros. No presentar controles del diseño, como MFA, como implementados.

**Fuente:** docs/implementacion-del-sistema.md §3

### 17. La misma operación, en una pantalla móvil

Vista real a 390 × 844 píxeles CSS.


- Interfaz responsiva y navegación adaptada.
- Temas claro, oscuro y del sistema.
- Foco visible y navegación por teclado.

Captura: [10-dashboard-movil.png](images/sistema/10-dashboard-movil.png).

**Nota de exposición:** Esta captura proviene de una sesión autenticada en un viewport móvil, no de un montaje del prototipo. La implementación documenta accesibilidad; no equivale a una certificación WCAG completa.

**Fuente:** docs/implementacion-del-sistema.md §6–7

### 18. Evidencia técnica y trazabilidad

Pruebas automatizadas y comprobación de la plataforma ejecutándose.


- El informe de implementación registra 12 pruebas y 51 aserciones.
- Cobertura documentada: acceso, aislamiento, ahorro, crédito, score, documentos y exportaciones.
- Capturas nuevas: 10 pantallas de escritorio y una vista móvil.
- El plan define 20 casos prioritarios; no equivalen a 20 pruebas automatizadas ejecutadas.

**Nota de exposición:** Distinguir el resultado histórico documentado de la suite respecto a esta preparación: aquí se ejecutó el recorrido Playwright de capturas. No afirmar que se volvió a ejecutar toda la suite PHPUnit.

**Fuente:** docs/implementacion-del-sistema.md §10; docs/plan-pruebas.md §5

### 19. Funcional para demostrar; no listo para operar

La entrega académica no implica preparación para producción.


- Validar procesos y terminología con cooperativas y usuarios reales.
- Calibrar reglas financieras y evaluar el score antes de uso real.
- Sustituir secretos de demostración, habilitar HTTPS y revisar seguridad.
- Completar respaldos externos, aceptación e integraciones autorizadas.

**Nota de exposición:** Las integraciones con correo, banca y servicios externos siguen simuladas. No hay despliegue público demostrado. Profesor, sección y fecha de entrega deben confirmarse antes de la defensa.

**Fuente:** docs/documento-maestro.md; docs/implementacion-del-sistema.md §11–13

### 20. Integridad, aislamiento y trazabilidad

Del análisis a un sistema académico funcional y verificable.


- Un alcance concreto: socios, ahorro, crédito y score.
- Reglas financieras separadas de la interfaz.
- Evidencia real, límites explícitos y evolución responsable.

**Nota de exposición:** Cerrar conectando la necesidad inicial con lo demostrado. Respuestas clave: monolito por simplicidad operativa; aislamiento por tenant y autorización; score como apoyo, no decisión; investigación simulada y validación real pendiente.

**Fuente:** docs/documento-maestro.md: conclusiones y recomendaciones

## Precauciones para la defensa

- No presentar investigación simulada como entrevistas reales.
- Las 12 pruebas y 51 aserciones son resultados registrados en el informe, no una nueva ejecución durante esta generación.
- Los 20 casos prioritarios del plan no equivalen a pruebas automatizadas ejecutadas.
- El score no aprueba créditos y requiere validación antes de uso real.
- Confirmar profesor, sección y fecha exacta de entrega con la institución.
