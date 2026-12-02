const report = 'docs/documento-maestro.md';
const screenshot = (name) => `docs/images/defensa/${name}.png`;
const migration = 'application/database/migrations/2026_12_02_000001_create_membership_departures.php';
const er = 'diagrams/general/modelo-er.png';

export function prepareDefensePresentation() {
  const slides = [
    {
      type: 'hero', speaker: 'Yerik', seconds: 35,
      title: 'Una plataforma.\nCooperativas separadas.',
      subtitle: 'Organizador de Cooperativas Dominicanas',
      image: screenshot('01-horizonte'),
      points: ['Yerik J. Jiménez · 100509159', 'Adalberto Valdez Peña · 100613265', 'Marcos Mercedes Núñez · DE7923'],
      note: 'Abre con la pregunta que unifica la defensa: “¿Cómo puede una cooperativa aprobar un préstamo sin mezclar organizaciones ni perder quién tomó la decisión?”. Presenta a los tres. Yerik explica la decisión de diseño, Adalberto la muestra en uso y Marcos la sigue en el código y los datos. No leas las matrículas. Los datos son ficticios.',
      source: report,
    },
    {
      type: 'roadmap', speaker: 'Yerik', seconds: 90,
      title: 'Del plan a la evidencia',
      subtitle: 'Cuatro grupos de actividades organizaron el informe y la construcción.',
      cards: [
        ['Analizar', 'Identificar actores, requisitos y reglas del negocio.'],
        ['Diseñar', 'Preparar maquetas, casos de uso, secuencias y datos.'],
        ['Construir', 'Priorizar identidad, ahorros, crédito y reportes.'],
        ['Verificar', 'Contrastar el sistema con pruebas y trazabilidad.'],
      ],
      note: 'Recorre las cuatro actividades sin leer el cronograma: cada una produce una evidencia. Distingue la lista de actividades del calendario base, que planifica fases e hitos y no implica fechas reales inventadas. Muestra un solo campo del diccionario: memberships.person_id exige una persona existente, y PostgreSQL impide dejarlo nulo. Di dónde encontrar el resto en el informe. La investigación es simulada.',
      source: 'docs/plan-proyecto-sdlc.md; docs/plan-ejecucion-implementacion.md; docs/diccionario-de-datos.md',
    },
    {
      type: 'trace', speaker: 'Yerik', seconds: 115,
      title: 'Una decisión de diseño: separar funciones',
      subtitle: 'Usamos el préstamo como hilo de la defensa: del caso de uso al cambio de estado.',
      cards: [
        ['Solicitar', 'Se guardan monto, plazo y condiciones del producto.', 'CU-08 · SOCIO'],
        ['Evaluar', 'Se registra la revisión humana del expediente.', 'CU-09 · OFICIAL'],
        ['Decidir', 'Otro usuario aprueba, rechaza o devuelve con motivo.', 'CU-10 · ADMINISTRADOR'],
        ['Desembolsar', 'Caja confirma. Nacen el préstamo y las cuotas.', 'CU-11 · CAJA'],
      ],
      points: ['Caso de uso: el objetivo del actor.', 'Secuencia: el orden de validaciones y cambios de estado.'],
      takeaway: 'El informe desarrolla 12 diagramas de casos de uso y 30 secuencias.',
      note: 'Usa este único ejemplo para explicar la diferencia entre caso de uso y secuencia. Pasa por los cuatro actores, señala la bifurcación de la decisión y termina con la regla que se va a probar en pantalla: aprobar no ejecuta el desembolso. El socio también consulta sus ahorros y el score orienta sin decidir. Las láminas del anexo incluyen el UML original para preguntas. Transición al minuto 4: “Adalberto va a mostrar el punto exacto en que la solicitud pasa de administración a Caja”.',
      source: 'diagrams/use-cases/uc-d08-originacion.puml; diagrams/general/secuencia-solicitud-prestamo.puml; docs/especificacion-casos-uso.md',
    },
    {
      type: 'duo', speaker: 'Adalberto', seconds: 40,
      title: 'Misma aplicación. Distinta cooperativa.',
      subtitle: 'Dos sesiones de demostración y un contexto operativo por cuenta.',
      panels: [
        ['01 / Horizonte', screenshot('01-horizonte'), 'El panel y las operaciones corresponden a Horizonte.'],
        ['02 / Progreso', screenshot('02-progreso'), 'Otra sesión, sus propios socios, ahorros y créditos.'],
      ],
      takeaway: 'Compartir aplicación no concede acceso a los registros de otra organización.',
      note: 'Compara el contexto activo y los paneles. No es un selector para saltar a otra cooperativa; son dos cuentas. Explica que una persona puede tener múltiples membresías sin compartir sus operaciones. Pasa directo a crédito, sin volver a iniciar sesión.',
      source: 'application/app/Models/Concerns/BelongsToCooperative.php; application/app/Livewire/Dashboard.php',
    },
    {
      type: 'credit', speaker: 'Adalberto', seconds: 90,
      title: 'Aprobado todavía no es desembolsado',
      subtitle: 'Lo comprobamos sobre la misma solicitud ficticia y dos roles distintos.',
      panels: [
        ['Administrador · registra la decisión', screenshot('03-aprobacion'), 'Una vez evaluada, la solicitud puede aprobarse con un motivo.'],
        ['Resultado: pendiente de desembolso', screenshot('10-estado-aprobado')],
        ['Caja · confirma el desembolso', screenshot('04-caja')],
      ],
      takeaway: 'Solo al desembolsar se crean el préstamo y su calendario de cuotas.',
      note: 'Primeros 20 s: ubica la solicitud y el rol que la evaluó. Siguientes 35 s: aprueba con motivo en una base desechable y comprueba “Pendiente de desembolso”. En los últimos 35 s, abre la solicitud con Caja y muestra el botón sin ejecutarlo en vivo. Si el entorno no está listo, recorre las tres capturas de esta misma lámina. El score orienta; nunca aprueba.',
      source: 'application/app/Services/CreditWorkflow.php; application/resources/views/loans/application.blade.php',
    },
    {
      type: 'options', speaker: 'Adalberto', seconds: 45,
      title: 'Un pago, tres resultados',
      subtitle: 'La modalidad determina el efecto sobre el saldo y el calendario.',
      panels: [['Formulario real de Cobros', screenshot('05-cobros')]],
      cards: [
        ['Pago de cuotas', 'Aplica intereses y capital, sin rehacer el calendario.'],
        ['Abono a capital', 'Cubre cuotas exigibles. El excedente reduce cuota o acorta plazo.'],
        ['Liquidación anticipada', 'Paga lo exigible y el capital pendiente, sin interés futuro.'],
      ],
      note: 'Señala el selector de tipo de pago. Contrasta los tres efectos, sin discutir fórmulas ni abrir una segunda demo. Reducir cuota y acortar plazo son modalidades del abono a capital, no dos cobros ordinarios.',
      source: 'application/resources/views/payments/form.blade.php; application/app/Services/LoanService.php',
    },
    {
      type: 'duo', speaker: 'Adalberto', seconds: 30,
      title: 'El retiro tiene un límite verificable',
      subtitle: 'Caja registra los movimientos; el saldo no se edita a mano.',
      panels: [
        ['Depósito · elegir cuenta e importe', screenshot('06-deposito'), 'El depósito aumenta el saldo y queda en el historial.'],
        ['Retiro · consultar el saldo disponible', screenshot('07-retiro'), 'El sistema rechaza un retiro que supera el saldo.'],
      ],
      takeaway: 'Saldo y movimiento se guardan juntos. El historial conserva el comprobante.',
      note: 'Compara los dos formularios. En el retiro, apunta al saldo y explica la validación antes del débito. No hagas un retiro en vivo.',
      source: 'application/app/Services/SavingsService.php',
    },
    {
      type: 'duo', speaker: 'Adalberto', seconds: 35,
      title: 'Entrar y salir requiere una decisión',
      subtitle: 'La afiliación activa el vínculo; la desvinculación no borra el expediente.',
      panels: [
        ['Afiliación · administración registra', screenshot('09-afiliacion'), 'El administrador registra y decide; el acceso se invita después.'],
        ['Desvinculación · el socio solicita', screenshot('08-baja'), 'Con ahorros o créditos pendientes, la aprobación está bloqueada.'],
      ],
      takeaway: 'Aprobar la baja revoca el acceso solo a esa cooperativa.',
      note: 'Muestra los formularios reales en paralelo. A la izquierda se registra el alta, que se decide después. A la derecha está la solicitud de baja con un bloqueador visible. Conecta con el control de servidor: “Marcos explicará dónde vive la regla”.',
      source: 'application/app/Http/Controllers/MemberController.php; application/app/Http/Controllers/MemberDepartureController.php',
    },
    {
      type: 'code', speaker: 'Marcos', seconds: 60,
      title: 'La regla no vive en el botón',
      subtitle: 'Monolito modular: la interfaz envía; el servicio decide dentro de una transacción.',
      flow: ['Blade / Livewire', 'Controlador', 'CreditWorkflow', 'PostgreSQL'],
      code: [
        "$application->setRelation('membership', $membership);",
        'abort_unless($user->canViewMembership($application->membership), 404);',
        'abort_unless(in_array($action, $this->actions($user, $application), true), 403);',
      ],
      cards: [
        ['Presentación', 'Blade y Livewire muestran las acciones permitidas.'],
        ['Reglas en PHP / Laravel', 'CreditWorkflow vuelve a validar el alcance y la transición.'],
        ['Persistencia', 'El servicio bloquea registros antes de guardar el cambio.'],
      ],
      note: 'Conecta con “aprobar no es desembolsar”: el controlador pasa la intención y el servicio vuelve a comprobar acceso y acción permitida, aunque el usuario no venga del botón. En el bloque transaccional se bloquean membresía y solicitud antes de aplicar cambios. Muestra el extracto auténtico en pantalla sin abrir todo el repositorio.',
      source: 'application/app/Services/CreditWorkflow.php',
    },
    {
      type: 'schema', speaker: 'Marcos', seconds: 55,
      title: 'Dos relaciones que explican la base',
      subtitle: 'Lectura del ER físico de PostgreSQL, simplificada para la defensa.',
      takeaway: 'El ER completo y sus 19 tablas de negocio están en el anexo y en el informe.',
      note: 'Identidad: en memberships, la combinación de cooperativa y persona no se repite. Crédito: loan_application_id es único en loans, por eso una solicitud crea como máximo un préstamo. Cada préstamo tiene cuotas y puede registrar pagos. Si preguntan por campos, abre el ER ampliable o el diccionario.',
      source: 'diagrams/general/modelo-er.svg; docs/diccionario-de-datos.md',
    },
    {
      type: 'code', speaker: 'Marcos', seconds: 55,
      title: 'Migraciones y seeders no hacen lo mismo',
      subtitle: 'Extracto real: las claves de la tabla de solicitudes de desvinculación.',
      flow: ['Migración', 'Esquema versionado', 'Seeder de demostración'],
      code: [
        "Schema::create('membership_departures', function (Blueprint $table) {",
        '    $table->id();',
        "    $table->foreignId('cooperative_id')->constrained();",
        "    $table->foreignId('membership_id')->constrained();",
        "    $table->foreignId('user_id')->constrained();",
      ],
      cards: [
        ['Migración', 'Define estructura, claves foráneas e índices.'],
        ['Seeder', 'Carga cooperativas, socios y préstamos ficticios.'],
        ['Al actualizar', 'Se aplican migraciones sin resembrar los registros.'],
      ],
      note: 'Usa la tabla de baja para señalar PK y las tres FK del extracto. El seeder no cambia el esquema: crea filas de prueba. En producción, el script conserva los datos y aplica migraciones pendientes; no ejecutar comandos durante la exposición.',
      source: `${migration}; application/database/seeders/DatabaseSeeder.php`,
    },
    {
      type: 'deploy', speaker: 'Marcos', seconds: 70,
      title: 'Un servidor, una entrada pública',
      subtitle: 'DigitalOcean · dominio en Cloudflare · conexión cifrada por HTTPS.',
      flow: ['Dominio en Cloudflare', 'HTTPS · Nginx', 'Web + Laravel', 'PostgreSQL privado'],
      cards: [
        ['Entrada pública', 'Nginx termina HTTPS con un certificado de Let’s Encrypt.'],
        ['Servicios internos', 'Web, Laravel y PostgreSQL corren en un servidor. La base no se expone.'],
        ['Actualización por SSH', 'Respaldo → migraciones → actualización → verificación de salud.'],
      ],
      takeaway: 'Aislamiento por cooperativa · decisiones por rol · operaciones trazables.',
      note: 'Explica el recorrido en 55 segundos: primero el dominio, luego la conexión HTTPS al origen y el servicio local. Distingue que Cloudflare administra DNS; el navegador no ejecuta despliegues y PostgreSQL no se expone. Señala la secuencia SSH sin revelar IP, credenciales ni variables. Cierra en los últimos 15 segundos con las tres garantías; deja 3 minutos para preguntas.',
      source: 'README.md: Acceso público por HTTPS; application/compose.production.yaml; scripts/deploy-orcodom.sh',
    },
    {
      type: 'reference',
      title: 'Anexo A · Casos de uso de crédito',
      subtitle: 'Vista oficial UC-D08: responsabilidades del socio, oficial, administración y Caja.',
      image: 'diagrams/use-cases/uc-d08-originacion.png',
      note: 'Usar si preguntan por roles o por operaciones no mostradas en vivo, como devolver una solicitud.',
      source: 'diagrams/use-cases/uc-d08-originacion.puml',
    },
    {
      type: 'reference',
      title: 'Anexo B · Secuencia de crédito',
      subtitle: 'S18 complementa la demostración con las validaciones del recorrido.',
      image: 'diagrams/general/secuencia-solicitud-prestamo.png',
      note: 'Usar si preguntan por el proceso técnico completo o por una alternativa de decisión.',
      source: 'diagrams/general/secuencia-solicitud-prestamo.puml',
    },
    {
      type: 'reference',
      title: 'Anexo C · Modelo entidad–relación físico',
      subtitle: 'Para consultar nombres, claves y cardinalidades, abrir la versión vectorial del informe.',
      image: er,
      note: 'Usar si solicitan el esquema completo. La versión vectorial permite ampliar los detalles.',
      source: 'diagrams/general/modelo-er.svg; docs/diccionario-de-datos.md',
    },
  ];

  const clock = (seconds) => `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`;
  let elapsed = 0;
  for (const [speaker, block] of [['Yerik', 0], ['Adalberto', 240], ['Marcos', 480]]) {
    if (elapsed !== block) throw new Error(`El bloque de ${speaker} no empieza en ${clock(block)}.`);
    for (const slide of slides.filter((item) => item.speaker === speaker)) {
      slide.time = `${clock(elapsed)}–${clock(elapsed + slide.seconds)}`;
      elapsed += slide.seconds;
    }
    if (elapsed !== block + 240) throw new Error(`El bloque de ${speaker} no dura cuatro minutos.`);
  }
  return {
    stem: 'orcodom-presentacion',
    title: 'ORCODOM · Defensa del trabajo final',
    guide: 'presentacion-defensa.md',
    slides,
  };
}
