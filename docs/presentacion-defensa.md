# Defensa final de ORCODOM

**12 minutos de exposición, incluidos apertura, demo, transiciones y cierre.** Reservar 3 minutos para preguntas. Detenerse en la diapositiva 12; las 3 siguientes son respaldo.

| Bloque | Participante | Enfoque |
|---|---|---|
| 0:00–4:00 | Yerik | Informe, actividades, planificación, UML y diccionario |
| 4:00–8:00 | Adalberto | Multiempresa, demo de crédito, cobros, ahorros y socios |
| 8:00–12:00 | Marcos | Arquitectura, código, ER, migraciones y despliegue |

## Archivos

- [PowerPoint editable con notas del expositor](../dist/orcodom-presentacion.pptx)
- [PDF de la presentación](../dist/orcodom-presentacion.pdf)
- [HTML autocontenido](../dist/orcodom-presentacion.html)
- [Informe final](../dist/orcodom-trabajo-final.pdf)

## Preparación de la demo

1. Abrir dos perfiles separados: administrador de Horizonte y cajero de Horizonte. Dejar preparada una misma solicitud ficticia ya evaluada. Si se muestran dos organizaciones, abrir Progreso en otro perfil, sin volver a iniciar sesión frente al profesor.
2. Ensayar el cambio de PowerPoint a navegador y de vuelta. Si la aprobación no puede mostrarse sin alterar datos persistentes o falla la navegación, usar las tres capturas de la diapositiva de crédito sin salir de la PPT.
3. En el editor, dejar abiertos [CreditWorkflow.php](../application/app/Services/CreditWorkflow.php) y la [migración de desvinculación](../application/database/migrations/2026_12_02_000001_create_membership_departures.php). No ejecutar comandos de despliegue ni mostrar credenciales.
4. Verificar de antemano que la demo elegida tiene los módulos que se van a mostrar. Llevar abiertos también el PDF y el [ER vectorial](../diagrams/general/modelo-er.svg).

## Guion

### 1. Una plataforma.
Cooperativas separadas.

**Yerik · 0:00–0:35**

Abre con la pregunta que unifica la defensa: “¿Cómo puede una cooperativa aprobar un préstamo sin mezclar organizaciones ni perder quién tomó la decisión?”. Presenta a los tres. Yerik explica la decisión de diseño, Adalberto la muestra en uso y Marcos la sigue en el código y los datos. No leas las matrículas. Los datos son ficticios.

**Fuente:** docs/documento-maestro.md

### 2. Del plan a la evidencia

**Yerik · 0:35–2:05**

Recorre las cuatro actividades sin leer el cronograma: cada una produce una evidencia. Distingue la lista de actividades del calendario base, que planifica fases e hitos y no implica fechas reales inventadas. Muestra un solo campo del diccionario: memberships.person_id exige una persona existente, y PostgreSQL impide dejarlo nulo. Di dónde encontrar el resto en el informe. La investigación es simulada.

**Fuente:** docs/plan-proyecto-sdlc.md; docs/plan-ejecucion-implementacion.md; docs/diccionario-de-datos.md

### 3. Una decisión de diseño: separar funciones

**Yerik · 2:05–4:00**

Usa este único ejemplo para explicar la diferencia entre caso de uso y secuencia. Pasa por los cuatro actores, señala la bifurcación de la decisión y termina con la regla que se va a probar en pantalla: aprobar no ejecuta el desembolso. El socio también consulta sus ahorros y el score orienta sin decidir. Las láminas del anexo incluyen el UML original para preguntas. Transición al minuto 4: “Adalberto va a mostrar el punto exacto en que la solicitud pasa de administración a Caja”.

**Fuente:** diagrams/use-cases/uc-d08-originacion.puml; diagrams/general/secuencia-solicitud-prestamo.puml; docs/especificacion-casos-uso.md

### 4. Misma aplicación. Distinta cooperativa.

**Adalberto · 4:00–4:40**

Compara el contexto activo y los paneles. No es un selector para saltar a otra cooperativa; son dos cuentas. Explica que una persona puede tener múltiples membresías sin compartir sus operaciones. Pasa directo a crédito, sin volver a iniciar sesión.

**Fuente:** application/app/Models/Concerns/BelongsToCooperative.php; application/app/Livewire/Dashboard.php

### 5. Aprobado todavía no es desembolsado

**Adalberto · 4:40–6:10**

Primeros 20 s: ubica la solicitud y el rol que la evaluó. Siguientes 35 s: aprueba con motivo en una base desechable y comprueba “Pendiente de desembolso”. En los últimos 35 s, abre la solicitud con Caja y muestra el botón sin ejecutarlo en vivo. Si el entorno no está listo, recorre las tres capturas de esta misma lámina. El score orienta; nunca aprueba.

**Fuente:** application/app/Services/CreditWorkflow.php; application/resources/views/loans/application.blade.php

### 6. Un pago, tres resultados

**Adalberto · 6:10–6:55**

Señala el selector de tipo de pago. Contrasta los tres efectos, sin discutir fórmulas ni abrir una segunda demo. Reducir cuota y acortar plazo son modalidades del abono a capital, no dos cobros ordinarios.

**Fuente:** application/resources/views/payments/form.blade.php; application/app/Services/LoanService.php

### 7. El retiro tiene un límite verificable

**Adalberto · 6:55–7:25**

Compara los dos formularios. En el retiro, apunta al saldo y explica la validación antes del débito. No hagas un retiro en vivo.

**Fuente:** application/app/Services/SavingsService.php

### 8. Entrar y salir requiere una decisión

**Adalberto · 7:25–8:00**

Muestra los formularios reales en paralelo. A la izquierda se registra el alta, que se decide después. A la derecha está la solicitud de baja con un bloqueador visible. Conecta con el control de servidor: “Marcos explicará dónde vive la regla”.

**Fuente:** application/app/Http/Controllers/MemberController.php; application/app/Http/Controllers/MemberDepartureController.php

### 9. La regla no vive en el botón

**Marcos · 8:00–9:00**

Conecta con “aprobar no es desembolsar”: el controlador pasa la intención y el servicio vuelve a comprobar acceso y acción permitida, aunque el usuario no venga del botón. En el bloque transaccional se bloquean membresía y solicitud antes de aplicar cambios. Muestra el extracto auténtico en pantalla sin abrir todo el repositorio.

**Fuente:** application/app/Services/CreditWorkflow.php

### 10. Dos relaciones que explican la base

**Marcos · 9:00–9:55**

Identidad: en memberships, la combinación de cooperativa y persona no se repite. Crédito: loan_application_id es único en loans, por eso una solicitud crea como máximo un préstamo. Cada préstamo tiene cuotas y puede registrar pagos. Si preguntan por campos, abre el ER ampliable o el diccionario.

**Fuente:** diagrams/general/modelo-er.svg; docs/diccionario-de-datos.md

### 11. Migraciones y seeders no hacen lo mismo

**Marcos · 9:55–10:50**

Usa la tabla de baja para señalar PK y las tres FK del extracto. El seeder no cambia el esquema: crea filas de prueba. En producción, el script conserva los datos y aplica migraciones pendientes; no ejecutar comandos durante la exposición.

**Fuente:** application/database/migrations/2026_12_02_000001_create_membership_departures.php; application/database/seeders/DatabaseSeeder.php

### 12. Un servidor, una entrada pública

**Marcos · 10:50–12:00**

Explica el recorrido en 55 segundos: primero el dominio, luego la conexión HTTPS al origen y el servicio local. Distingue que Cloudflare administra DNS; el navegador no ejecuta despliegues y PostgreSQL no se expone. Señala la secuencia SSH sin revelar IP, credenciales ni variables. Cierra en los últimos 15 segundos con las tres garantías; deja 3 minutos para preguntas.

**Fuente:** README.md: Acceso público por HTTPS; application/compose.production.yaml; scripts/deploy-orcodom.sh

### 13. Anexo A · Casos de uso de crédito

**Respaldo · fuera de los 12 minutos**

Usar si preguntan por roles o por operaciones no mostradas en vivo, como devolver una solicitud.

**Fuente:** diagrams/use-cases/uc-d08-originacion.puml

### 14. Anexo B · Secuencia de crédito

**Respaldo · fuera de los 12 minutos**

Usar si preguntan por el proceso técnico completo o por una alternativa de decisión.

**Fuente:** diagrams/general/secuencia-solicitud-prestamo.puml

### 15. Anexo C · Modelo entidad–relación físico

**Respaldo · fuera de los 12 minutos**

Usar si solicitan el esquema completo. La versión vectorial permite ampliar los detalles.

**Fuente:** diagrams/general/modelo-er.svg; docs/diccionario-de-datos.md

## Regeneración

Con los PNG de respaldo y los diagramas ya generados, ejecutar `node scripts/build-presentation.mjs` desde la raíz. Requiere Node.js, PptxGenJS en `.build/presentation-tools` y Chromium de Playwright en las dependencias de la aplicación. La generación no necesita conectarse a una demo. Las capturas son de una instancia local desechable con datos ficticios.
