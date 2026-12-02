export function prepareUseCasePresentation() {
  const general = 'diagrams/general/casos-uso-general';
  const socios = 'diagrams/use-cases/uc-d04-socios';
  const baja = 'diagrams/use-cases/uc-d05-desvinculacion';
  const ahorros = 'diagrams/use-cases/uc-d07-ahorros';
  const credito = 'diagrams/use-cases/uc-d08-originacion';
  const cobros = 'diagrams/use-cases/uc-d09-cobros';
  const score = 'diagrams/score/casos-uso-score';
  const reportes = 'diagrams/use-cases/uc-d11-reportes';
  const diagram = (section, title, source, points, note) => ({
    type: 'diagram', section, title, image: `${source}.png`, points, note, source: `${source}.puml`,
  });

  return {
    stem: 'orcodom-casos-de-uso',
    title: 'ORCODOM · Diagramas de casos de uso',
    guide: 'presentacion-casos-uso.md',
    duration: '8 a 10 minutos',
    slides: [
      {
        type: 'cover', section: 'TRABAJO FINAL · INGENIERÍA DE SOFTWARE I', title: 'ORCODOM', subtitle: 'Diagramas de casos de uso',
        image: `${general}.png`,
        points: ['Universidad Autónoma de Santo Domingo', 'Actores, objetivos y límites del sistema', 'Adalberto Valdez Peña · 100613265', 'Yerik J. Jiménez · 100509159', 'Marcos Mercedes Núñez · DE7923'],
        note: 'Presentar quién utiliza el sistema y qué puede hacer cada rol. El PDF final contiene también las secuencias y el anexo técnico.',
        source: `${general}.puml; docs/especificacion-casos-uso.md`,
      },
      {
        section: '01 / LECTURA UML', title: 'Cómo interpretar los diagramas', subtitle: 'Describen objetivos y participación, no el orden de los pasos.',
        points: ['Actor: rol externo que interactúa con ORCODOM.', 'Óvalo: objetivo del actor; rectángulo: límite del sistema.', '«include» incorpora comportamiento; «extend» agrega un paso condicional.', 'Los mensajes, las decisiones y el orden pertenecen a los diagramas de secuencia.'],
        takeaway: 'Usamos los roles de la aplicación actual.',
        note: 'La aprobación previa es precondición del desembolso, no una nueva aprobación ejecutada por Caja.',
        source: 'docs/especificacion-casos-uso.md; diagrams/README.md',
      },
      diagram('02 / UC-D01', 'ORCODOM: visión completa', general,
        ['Socios, ahorros, préstamos, cobros y score.', 'Administración local, plataforma y auditoría.'],
        'El mapa general resume capacidades; las vistas temáticas precisan los controles y permisos.'),
      diagram('03 / UC-D04', 'Afiliación y ficha del socio', socios,
        ['El administrador registra y decide la afiliación.', 'El socio consulta su ficha y pide correcciones.', 'Las notas internas no se muestran al socio.'],
        'La aprobación activa la membresía. La invitación al portal se emite por separado.'),
      diagram('04 / UC-D05', 'Desvinculación del socio', baja,
        ['El socio solicita y el administrador decide.', 'Saldos o créditos pendientes bloquean la baja.', 'Solo se revoca el acceso a esa cooperativa.'],
        'El historial se conserva; el auditor lo consulta sin resolver solicitudes.'),
      diagram('05 / UC-D07', 'Ahorros y Caja', ahorros,
        ['Caja abre cuentas, deposita y registra retiros.', 'El administrador registra reversos con motivo.', 'El historial enlaza comprobantes PDF.'],
        'El retiro no procede con saldo insuficiente, y el reverso no borra el movimiento original.'),
      diagram('06 / UC-D08', 'Productos y originación de crédito', credito,
        ['El oficial evalúa y el administrador decide.', 'Las condiciones se congelan al enviar.', 'Caja confirma el desembolso por separado.'],
        'La decisión es humana y las funciones de evaluación, aprobación y desembolso se mantienen separadas.'),
      diagram('07 / UC-D09', 'Cobros y administración de préstamos', cobros,
        ['Pago ordinario y abono a capital son distintos.', 'El abono puede reducir cuota o acortar plazo.', 'Solo se reversa el último pago elegible.'],
        'El reverso restaura el calendario y saldo anteriores a partir de la instantánea.'),
      diagram('08 / UC-D10', 'Score financiero y consentimiento', score,
        ['El socio controla la consolidación.', 'El cálculo conserva la versión y los factores.', 'API y certificado externos son futuros.'],
        'El puntaje orienta la evaluación; no decide el crédito ni revela operaciones de otras cooperativas.'),
      diagram('09 / UC-D11', 'Reportes de cartera y cuadre de Caja', reportes,
        ['Cartera: filtros, totales y CSV.', 'Caja: entradas, salidas y reversos registrados.', 'Las exportaciones quedan auditadas.'],
        'El cuadre no equivale a un cierre físico de efectivo.'),
      {
        type: 'closing', section: '10 / RESUMEN', title: 'Roles, operaciones y trazabilidad', subtitle: 'Los casos de uso conectan los objetivos de cada actor con la aplicación.',
        points: ['El trabajo final incluye 12 diagramas de casos de uso y 30 secuencias.', 'El anexo amplía acceso, documentos y recorridos complementarios.', 'La API externa de score y la integración bancaria no se presentan como disponibles.'],
        takeaway: 'ORCODOM · Preguntas',
        note: 'Cerrar con la distinción entre responsabilidades (casos de uso) y validaciones y orden de ejecución (secuencias).',
        source: 'docs/especificacion-casos-uso.md; docs/anexo-diagramas-uml.md; diagrams/README.md',
      },
    ],
  };
}
