import { execFile } from 'node:child_process';
import { mkdir, readFile, writeFile } from 'node:fs/promises';
import { resolve } from 'node:path';
import { promisify } from 'node:util';

export async function prepareUseCasePresentation(root) {
  const output = resolve(root, '.build/casos-uso');
  await mkdir(output, { recursive: true });
  const diagrams = [
    {
      name: 'afiliacion-ahorros',
      body: String.raw`actor Socio
actor "Administrador de cooperativa" as Admin
actor Cajero
rectangle "ORCODOM · Afiliación y ahorros" {
  usecase "CU-02\nSolicitar afiliación" as Afiliacion
  usecase "CU-03\nDecidir afiliación" as Decision
  usecase "CU-07\nConsultar productos propios" as Productos
  usecase "CU-05 / CU-06\nRegistrar depósito o retiro" as Movimiento
}
Socio --> Afiliacion
Socio --> Productos
Admin --> Decision
Cajero --> Movimiento`,
    },
    {
      name: 'prestamos',
      body: String.raw`actor Socio
actor "Analista de crédito" as Analista
actor Gerente
actor Cajero
rectangle "ORCODOM · Crédito" {
  usecase "CU-08\nSolicitar préstamo" as Solicitar
  usecase "CU-09\nEvaluar solicitud" as Evaluar
  usecase "CU-10\nDecidir solicitud" as Decidir
  usecase "CU-11\nDesembolsar préstamo" as Desembolsar
  usecase "CU-12\nRegistrar pago" as Pagar
  usecase "CU-13\nConsultar score" as Score
}
Socio --> Solicitar
Analista --> Evaluar
Gerente --> Decidir
Cajero --> Desembolsar
Cajero --> Pagar
Solicitar .> Score : <<include>>
Evaluar .> Score : <<include>>`,
    },
    {
      name: 'score-consulta',
      body: String.raw`actor Socio
actor "Empleado autorizado" as Empleado
actor "Analista de crédito" as Analista
actor "Asesor del socio" as Asesor
Analista --|> Empleado
Asesor --|> Empleado
rectangle "ORCODOM · Consulta y explicación del score" {
  usecase "Consultar score propio" as Propio
  usecase "Ver factores y\nrecomendaciones" as Factores
  usecase "Solicitar corrección\nde datos" as Correccion
  usecase "Consultar score\nde un socio" as Consulta
  usecase "Usar score en evaluación\nde crédito" as Evaluacion
  usecase "Asesorar al socio" as Asesoria
}
Socio --> Propio
Socio --> Correccion
Socio --> Factores
Empleado --> Consulta
Analista --> Evaluacion
Asesor --> Asesoria
Propio .> Factores : <<include>>
Consulta .> Factores : <<include>>
Evaluacion .> Consulta : <<include>>
Asesoria .> Consulta : <<include>>`,
    },
    {
      name: 'score-control',
      body: String.raw`actor Auditor
actor "Administrador de plataforma" as Admin
rectangle "ORCODOM · Gobierno del score" {
  usecase "Auditar consultas, cálculos\ny decisiones" as Auditar
  usecase "Calcular o recalcular\nel score" as Calcular
  usecase "Consolidar indicadores\nautorizados" as Consolidar
  usecase "Gestionar versiones\ndel modelo" as Versiones
}
Auditor --> Auditar
Admin --> Calcular
Admin --> Versiones
Calcular .> Consolidar : <<include>>`,
    },
  ];
  for (const diagram of diagrams) {
    const source = `@startuml ${diagram.name}\nleft to right direction\nskinparam dpi 160\nskinparam shadowing false\nskinparam backgroundColor white\nskinparam defaultFontName Helvetica\nskinparam defaultFontSize 18\nskinparam nodesep 35\nskinparam ranksep 45\nskinparam packageStyle rectangle\nskinparam usecase {\nBackgroundColor #EEF4F1\nBorderColor #08634B\nArrowColor #08634B\n}\n${diagram.body}\n@enduml\n`;
    await writeFile(resolve(output, `${diagram.name}.puml`), source);
  }
  await promisify(execFile)('plantuml', ['-charset', 'UTF-8', '-tpng', ...diagrams.map((diagram) => resolve(output, `${diagram.name}.puml`))]);
  const generalSource = await readFile(resolve(root, 'diagrams/general/casos-uso-general.puml'), 'utf8');
  const scoreSource = await readFile(resolve(root, 'diagrams/score/casos-uso-score.puml'), 'utf8');
  for (const diagram of diagrams) {
    const original = diagram.name.startsWith('score') ? scoreSource : generalSource;
    const labels = [...diagram.body.matchAll(/usecase "([\s\S]*?)" as /g)].map((match) => match[1]);
    for (const label of labels) {
      const normalized = label.replaceAll('\\n', '').replaceAll(' ', '');
      if (!original.replaceAll('\\n', '').replaceAll(' ', '').includes(normalized)) {
        if (label.startsWith('CU-05')) continue;
        throw new Error(`Caso no encontrado en el diagrama fuente: ${label}`);
      }
    }
  }
  return {
    stem: 'orcodom-casos-de-uso',
    title: 'ORCODOM · Diagramas de casos de uso',
    guide: 'presentacion-casos-uso.md',
    duration: '8 a 10 minutos',
    slides: [
      {
        type: 'cover', section: 'TRABAJO FINAL · INGENIERÍA DE SOFTWARE I', title: 'ORCODOM', subtitle: 'Diagramas de casos de uso',
        image: '.build/casos-uso/afiliacion-ahorros.png',
        points: ['Universidad Autónoma de Santo Domingo', 'Actores, funcionalidades y límites del sistema', 'Adalberto Valdez Peña · 100613265', 'Yerik J. Jiménez · 100509159', 'Marcos Mercedes Núñez · DE7923'],
        note: 'Presentar el objetivo: explicar qué servicios ofrece el sistema y quién interactúa con ellos. Las vistas temáticas se derivan de los dos diagramas oficiales; no son nuevos requisitos.',
        source: 'diagrams/general/casos-uso-general.puml; diagrams/score/casos-uso-score.puml',
      },
      {
        section: '01 / LECTURA UML', title: 'Cómo interpretar los diagramas', subtitle: 'Describen responsabilidades y objetivos, no la secuencia de pantallas.',
        points: ['Actor: rol externo que interactúa con ORCODOM.', 'Óvalo: funcionalidad u objetivo del actor; rectángulo: límite del sistema.', 'Asociación: participación. Generalización: un rol especializado hereda relaciones.', '«include»: comportamiento incorporado al caso base; no representa orden temporal.'],
        takeaway: 'Los flujos y las precondiciones se detallan en la especificación de casos de uso.',
        note: 'Las líneas de participación pueden aparecer con flechas en los originales; no deben interpretarse como flujo de datos. La notación include representa inclusión de comportamiento, no un paso anterior.',
        source: 'docs/especificacion-casos-uso.md; diagramas oficiales de casos de uso',
      },
      {
        type: 'diagram', section: '02 / DIAGRAMA GENERAL', title: 'ORCODOM: visión completa', image: 'diagrams/general/casos-uso-general.png',
        points: ['Socio: afiliación, productos, préstamos, score y reclamación.', 'Personal: ahorro, crédito, administración, auditoría y cumplimiento.', 'Las vistas siguientes amplían los grupos principales.'],
        note: 'Diagrama oficial completo, conservado sin modificaciones. Los roles gerente y cumplimiento pertenecen al diseño académico; no se debe inferir que existan como roles separados en la versión implementada.',
        source: 'diagrams/general/casos-uso-general.puml; docs/especificacion-casos-uso.md',
      },
      {
        type: 'diagram', section: '03 / AFILIACIÓN Y AHORROS', title: 'Membresía y operaciones del socio', image: '.build/casos-uso/afiliacion-ahorros.png',
        points: ['El socio solicita afiliación y consulta sus productos.', 'El administrador decide la afiliación.', 'El cajero registra depósitos y retiros autorizados.'],
        note: 'Vista parcial derivada del diagrama general: CU-02, CU-03, CU-05/CU-06 y CU-07. La afiliación inicia el vínculo con la cooperativa. Los movimientos de ahorro requieren validación, actualización de saldo y auditoría según la especificación.',
        source: 'diagrams/general/casos-uso-general.puml; docs/especificacion-casos-uso.md §2–3',
      },
      {
        type: 'diagram', section: '04 / PRÉSTAMOS', title: 'Responsabilidades en el ciclo de crédito', image: '.build/casos-uso/prestamos.png',
        points: ['Socio solicita; analista evalúa; gerente decide.', 'Cajero desembolsa y registra pagos.', 'El score apoya el análisis; la decisión es humana.'],
        note: 'Vista parcial del diagrama general. Desembolsar exige aprobación previa como precondición; se omite aquí la relación include CU-11 → CU-10 del original para no confundir una decisión previa con comportamiento ejecutado dentro del desembolso. La especificación contempla que una solicitud continúe con advertencia si el score no está disponible.',
        source: 'diagrams/general/casos-uso-general.puml; docs/especificacion-casos-uso.md §4–7',
      },
      {
        type: 'diagram', section: '05 / SCORE: USUARIOS', title: 'Consultar, comprender y corregir', image: '.build/casos-uso/score-consulta.png',
        points: ['Socio: resultado propio, factores y corrección de datos.', 'Empleado: consulta de socios vinculados; analista y asesor especializan ese rol.', 'La consulta incluye factores y recomendaciones.'],
        note: 'Vista parcial del diagrama especializado del score. La consulta de un empleado está limitada por autorización y relación con la cooperativa. No revela nombres ni datos operativos de otras entidades. La corrección de datos representa un caso del diseño, no una afirmación de implementación completa.',
        source: 'diagrams/score/casos-uso-score.puml; docs/especificacion-casos-uso.md §8',
      },
      {
        type: 'diagram', section: '06 / SCORE: CONTROL', title: 'Cálculo, versiones y auditoría', image: '.build/casos-uso/score-control.png',
        points: ['Administrador: calcula y gestiona versiones del modelo.', 'El cálculo incluye consolidar indicadores autorizados.', 'Auditor: revisa consultas, cálculos y decisiones.'],
        note: 'Vista parcial del diagrama del score. Separar la responsabilidad de calcular de la de consultar y auditar. Un modelo versionado permite identificar las reglas aplicadas a un resultado histórico.',
        source: 'diagrams/score/casos-uso-score.puml',
      },
      {
        type: 'diagram', section: '07 / DIAGRAMA DEL SCORE', title: 'Score: visión completa y evolución', image: 'diagrams/score/casos-uso-score.png',
        points: ['Integra consulta, explicación, cálculo y supervisión.', 'Bloque futuro: autorización externa, certificado y API.', 'Una entidad acreditada consultaría con autorización del socio.'],
        note: 'Diagrama oficial completo, sin cambios. El bloque Evolución futura no es un servicio disponible. La API incluye autorización externa en el modelo; el certificado es verificable, no una certificación gubernamental ni bancaria.',
        source: 'diagrams/score/casos-uso-score.puml; docs/score-socio.md §9–11',
      },
      {
        section: '08 / ALCANCE DEL MODELO', title: 'Diseño académico e implementación no son lo mismo', subtitle: 'Los diagramas expresan el alcance del análisis y su evolución.',
        points: ['El catálogo identifica CU-01 a CU-15; el diagrama general es una vista resumida.', 'Los nombres internos del diagrama del score no sustituyen los identificadores del catálogo general.', 'Gerente, asesor y cumplimiento son roles del diseño; los permisos implementados se documentan aparte.', 'API externa y certificados permanecen como evolución futura.'],
        takeaway: 'Consultar las precondiciones y excepciones antes de interpretar una relación UML.',
        note: 'El diagrama general no representa todos los casos del catálogo, como autenticarse o gestionar cuenta. También agrupa CU-05 y CU-06. Las vistas temáticas son explicativas y no modifican las fuentes oficiales. La relación desembolso-decisión del original requiere interpretarse con cuidado: una aprobación previa es una precondición, no necesariamente include.',
        source: 'docs/especificacion-casos-uso.md; docs/implementacion-del-sistema.md §3; diagramas oficiales',
      },
      {
        type: 'closing', section: '09 / RESUMEN', title: 'Quién participa y qué necesita lograr', subtitle: 'Los casos de uso conectan las necesidades con responsabilidades verificables.',
        points: ['El diagrama general organiza las operaciones de la cooperativa.', 'El diagrama del score detalla consulta, explicación y control.', 'Autorización, privacidad y revisión humana delimitan ambos modelos.'],
        takeaway: 'ORCODOM · Preguntas',
        note: 'Cerrar con la diferencia entre caso de uso y flujo: el primero identifica objetivos; los diagramas de actividad y secuencia describen cómo se realizan. Las dos fuentes PlantUML originales permanecen sin cambios.',
        source: 'docs/especificacion-casos-uso.md; diagrams/README.md',
      },
    ],
  };
}