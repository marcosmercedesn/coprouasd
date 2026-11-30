import { createRequire } from 'node:module';
import { mkdir, readFile, writeFile } from 'node:fs/promises';
import { dirname, resolve } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { prepareUseCasePresentation } from './use-case-presentation.mjs';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const tools = createRequire(resolve(root, '.build/presentation-tools/package.json'));
const application = createRequire(resolve(root, 'application/package.json'));
const PptxGenJS = tools('pptxgenjs');
const { chromium } = application('@playwright/test');
const output = resolve(root, 'dist');
const evidence = resolve(root, 'docs/images/sistema');
const captured = new Intl.DateTimeFormat('es-DO', { dateStyle: 'long' }).format(new Date());
const colors = { ink: '152C25', green: '08634B', lime: 'D5F66B', muted: '52635E', paper: 'FFFFFF', line: 'DCE5E0', red: 'A13345' };

const defaultSlides = [
  {
    type: 'cover', section: 'TRABAJO FINAL · INF5220', title: 'ORCODOM',
    subtitle: 'Organizador de Cooperativas Dominicanas', image: '00-acceso.png',
    points: ['Universidad Autónoma de Santo Domingo', 'Ingeniería de Software I · Escuela de Informática', 'Adalberto Valdez Peña · 100613265', 'Yerik J. Jiménez · 100509159', 'Marcos Mercedes Núñez · DE7923'],
    note: 'Presentar al equipo. El proyecto es una aplicación académica funcional, no únicamente un prototipo. Profesor, sección y fecha exacta de entrega siguen pendientes en el documento maestro; no se inventan en esta portada.',
    source: 'docs/documento-maestro.md',
  },
  {
    type: 'stack', section: '01 / TECNOLOGÍA', title: 'Stack tecnológico utilizado', subtitle: 'Una aplicación Laravel, ejecutada localmente con Docker Compose.',
    rows: [
      ['Backend', 'PHP 8.4 + Laravel 12', 'Reglas de negocio, autenticación y servicios transaccionales.'],
      ['Interfaz', 'Blade + Livewire 4', 'CSS propio e iconos Lucide; interacción desde el servidor.'],
      ['Datos', 'PostgreSQL 17', 'Persistencia operativa; SQLite en memoria para pruebas.'],
      ['Documentos', 'Dompdf', 'Estados de cuenta y calendarios de cuotas en PDF.'],
      ['Ejecución', 'Docker + Compose', 'Servicios de aplicación y base de datos con healthchecks.'],
      ['Calidad', 'PHPUnit · Pint · Playwright', 'Pruebas funcionales, estilo de código y evidencia en navegador.'],
    ],
    note: 'El stack se muestra al principio para contextualizar la demostración. Node.js y Vite son herramientas de recursos y automatización, no el backend. No se presenta Bootstrap, React ni infraestructura futura como tecnología implementada.',
    source: 'docs/implementacion-del-sistema.md; application/compose.yaml',
  },
  {
    section: '02 / NECESIDAD', title: 'El problema: información fragmentada', subtitle: 'La gestión financiera necesita integridad, control y evidencia.',
    points: ['Información dispersa y duplicada entre expedientes y procesos.', 'Dificultad para consultar saldos y dar seguimiento a préstamos.', 'Correcciones sin un historial claro de responsables y motivos.', 'Visión incompleta de una persona vinculada a varias cooperativas.'],
    takeaway: 'Digitalizar formularios no basta: cada operación debe poder explicarse y rastrearse.',
    note: 'Exponer estas necesidades como motivación del análisis, no como resultados medidos en una cooperativa real. La investigación de usuarios fue simulada.',
    source: 'docs/presentacion-defensa.md; docs/score-socio.md',
  },
  {
    section: '03 / SOLUCIÓN', title: 'Una plataforma, cooperativas separadas', subtitle: 'Núcleo funcional implementado con datos académicos ficticios.',
    points: ['Socios, identidad global y membresías por cooperativa.', 'Ahorros: depósitos, retiros y movimientos compensatorios.', 'Préstamos: solicitudes, decisiones, desembolsos, cuotas y pagos.', 'Score explicable, documentos privados, reportes y auditoría.'],
    takeaway: 'Fuera del alcance: banca real, contabilidad integral y decisión crediticia automática.',
    note: 'Distinguir el núcleo disponible de contabilidad, cumplimiento e integraciones externas, que permanecen como evolución. La demostración incluye Horizonte y Progreso.',
    source: 'docs/implementacion-del-sistema.md; docs/documento-maestro.md',
  },
  {
    section: '04 / MÉTODO', title: 'Del análisis a una aplicación verificable', subtitle: 'Requisitos, casos de uso, diseño, implementación y evidencia.',
    points: ['Revisión documental del marco cooperativo y normativo dominicano.', 'Entrevistas, encuesta y recorrido cognitivo simulados.', 'Modelos de casos de uso, procesos, componentes y datos.', 'Trazabilidad entre necesidades, requisitos, diseño y pruebas.'],
    takeaway: 'La simulación ejercita el método; no sustituye investigación de campo.',
    note: 'Declarar de forma explícita que no se entrevistó a usuarios reales. El documento maestro compila los capítulos especializados; esta presentación sintetiza su hilo argumental.',
    source: 'docs/investigacion-simulada.md; docs/matriz-trazabilidad.md',
  },
  {
    type: 'architecture', section: '05 / ARQUITECTURA', title: 'Monolito modular, reglas fuera de las vistas', subtitle: 'Una estructura proporcionada al alcance y al equipo de tres estudiantes.',
    rows: [['Presentación', 'Blade · Livewire · validación'], ['Aplicación y dominio', 'SavingsService · LoanService · ScoreService · AuditService'], ['Persistencia y archivos', 'PostgreSQL · documentos privados · auditoría']],
    points: ['Persona global y membresía local.', 'Contexto operativo mediante cooperative_id.', 'Transacciones y bloqueo de registros en operaciones financieras.'],
    note: 'Explicar el aislamiento por tenant y la separación entre pantallas y servicios. El procesamiento asíncrono descrito en el diseño es una evolución; no afirmar que exista un trabajador de colas desplegado.',
    source: 'docs/implementacion-del-sistema.md',
  },
  {
    type: 'evidence', section: '06 / SISTEMA FUNCIONANDO', title: 'Dashboard: contexto y prioridades', image: '01-dashboard.png',
    points: ['Cooperativa y rol activos visibles.', 'Indicadores de socios, ahorros y cartera.', 'Solicitudes pendientes y actividad reciente.'],
    note: 'Señalar la cooperativa activa, los indicadores y las solicitudes. Los valores visibles corresponden a datos ficticios de la instancia local, no a indicadores de una institución real.',
    source: 'docs/implementacion-del-sistema.md §6–7',
  },
  {
    type: 'evidence', section: '07 / SOCIOS', title: 'Identidad global, membresía por cooperativa', image: '02-socios.png',
    points: ['Gestión de personas y membresías.', 'Consulta dentro del tenant autorizado.', 'Base común para ahorros, crédito y score.'],
    note: 'Diferenciar persona y membresía. Una identidad puede relacionarse con varias cooperativas sin dar acceso cruzado a sus expedientes operativos.',
    source: 'docs/implementacion-del-sistema.md §2–3',
  },
  {
    type: 'evidence', section: '08 / AHORROS', title: 'Saldos con trazabilidad de movimientos', image: '03-ahorros.png',
    points: ['Depósitos y retiros transaccionales.', 'Bloqueo de registros durante el cálculo.', 'Reversos vinculados al movimiento original.'],
    note: 'Explicar que una corrección financiera no borra ni reescribe el movimiento confirmado: crea una operación compensatoria. La captura presenta el módulo; no equivale por sí sola a una prueba de concurrencia.',
    source: 'docs/implementacion-del-sistema.md §4',
  },
  {
    type: 'evidence', section: '09 / PRÉSTAMOS', title: 'Un ciclo de crédito con revisión humana', image: '04-prestamos.png',
    points: ['Solicitud → análisis → decisión.', 'Desembolso, cuotas y registro de pagos.', 'Justificación y auditoría de decisiones.'],
    note: 'La aprobación genera el préstamo y el calendario con cuota nivelada. Los pagos se aplican primero a intereses pendientes y luego a capital. El desembolso es una etapa separada; el score no aprueba automáticamente.',
    source: 'docs/implementacion-del-sistema.md §4–5',
  },
  {
    type: 'evidence', section: '10 / SCORE', title: 'Más que un número: una explicación', image: '05-score.png',
    points: ['Puntuación de 0 a 1,000.', 'Factores, categoría y confianza separados.', 'Modelo versionado y fecha de corte.'],
    note: 'Utilizar los valores y categorías de la captura como ejemplos de la instancia, no recalcularlos oralmente con rangos preliminares de los documentos de propuesta. La puntuación no sustituye la decisión profesional.',
    source: 'docs/implementacion-del-sistema.md §5; docs/score-socio.md',
  },
  {
    section: '11 / CONTROL DEL SCORE', title: 'Explicabilidad sin aprobación automática', subtitle: 'El resultado orienta; la responsabilidad sigue siendo humana.',
    points: ['Seis factores: cumplimiento, capacidad, ahorros, exposición, estabilidad y resiliencia.', 'El cálculo conserva entradas, versión, factores y resultado.', 'Los datos insuficientes no deben convertirse en riesgo artificial.', 'El uso real exige validación estadística, jurídica y de sesgos.'],
    takeaway: 'API comercial y certificados externos: evolución futura, no servicio disponible.',
    note: 'Separar el score implementado de la propuesta de comercialización. No afirmar precisión predictiva ni validación de riesgo real: el modelo y los datos son académicos.',
    source: 'docs/implementacion-del-sistema.md §5 y §13; docs/score-socio.md §9–11',
  },
  {
    type: 'evidence', section: '12 / DOCUMENTOS', title: 'Expedientes privados, acceso limitado', image: '06-documentos.png',
    points: ['Documentación dentro de la cooperativa.', 'Acceso condicionado por rol y pertenencia.', 'PDF de estados de cuenta y cuotas.'],
    note: 'Diferenciar el almacenamiento de documentos privados de la generación de PDF. No mostrar documentación personal real. El socio solo consulta la información que le pertenece.',
    source: 'docs/implementacion-del-sistema.md §2–3 y §10',
  },
  {
    type: 'evidence', section: '13 / REPORTES', title: 'Información operativa al corte', image: '07-reportes.png',
    points: ['Métricas de socios, ahorro y cartera.', 'Consulta en el contexto autorizado.', 'Exportación CSV para análisis operativo.'],
    note: 'Aclarar que un reporte operativo no constituye contabilidad integral ni una presentación oficial ante reguladores.',
    source: 'docs/implementacion-del-sistema.md §2 y §7',
  },
  {
    type: 'evidence', section: '14 / AUDITORÍA', title: 'Quién hizo qué y cuándo', image: '08-auditoria.png',
    points: ['Registro de acciones sensibles.', 'Actor, operación y momento asociados.', 'Evidencia de accesos y cambios financieros.'],
    note: 'Conectar la auditoría con el problema inicial: las correcciones y las decisiones necesitan evidencia. No describir el registro como una certificación forense o de cumplimiento.',
    source: 'docs/implementacion-del-sistema.md §3–4',
  },
  {
    type: 'evidence', section: '15 / SEGURIDAD', title: 'Permisos por rol y por cooperativa', image: '09-usuarios.png',
    points: ['Plataforma, administrador y oficial de crédito.', 'Cajero, auditor y socio.', 'Controles en rutas y acciones sensibles.'],
    note: 'El administrador de plataforma es la excepción para vistas globales. El socio tiene acceso solo a sus propios registros. No presentar controles del diseño, como MFA, como implementados.',
    source: 'docs/implementacion-del-sistema.md §3',
  },
  {
    type: 'mobile', section: '16 / EXPERIENCIA', title: 'La misma operación, en una pantalla móvil', image: '10-dashboard-movil.png',
    subtitle: 'Vista real a 390 × 844 píxeles CSS.',
    points: ['Interfaz responsiva y navegación adaptada.', 'Temas claro, oscuro y del sistema.', 'Foco visible y navegación por teclado.'],
    note: 'Esta captura proviene de una sesión autenticada en un viewport móvil, no de un montaje del prototipo. La implementación documenta accesibilidad; no equivale a una certificación WCAG completa.',
    source: 'docs/implementacion-del-sistema.md §6–7',
  },
  {
    section: '17 / VERIFICACIÓN', title: 'Evidencia técnica y trazabilidad', subtitle: 'Pruebas automatizadas y comprobación de la plataforma ejecutándose.',
    points: ['El informe de implementación registra 12 pruebas y 51 aserciones.', 'Cobertura documentada: acceso, aislamiento, ahorro, crédito, score, documentos y exportaciones.', 'Capturas nuevas: 10 pantallas de escritorio y una vista móvil.', 'El plan define 20 casos prioritarios; no equivalen a 20 pruebas automatizadas ejecutadas.'],
    takeaway: 'Las capturas evidencian pantallas reales; no sustituyen pruebas de aceptación.',
    note: 'Distinguir el resultado histórico documentado de la suite respecto a esta preparación: aquí se ejecutó el recorrido Playwright de capturas. No afirmar que se volvió a ejecutar toda la suite PHPUnit.',
    source: 'docs/implementacion-del-sistema.md §10; docs/plan-pruebas.md §5',
  },
  {
    section: '18 / LÍMITES Y EVOLUCIÓN', title: 'Funcional para demostrar; no listo para operar', subtitle: 'La entrega académica no implica preparación para producción.',
    points: ['Validar procesos y terminología con cooperativas y usuarios reales.', 'Calibrar reglas financieras y evaluar el score antes de uso real.', 'Sustituir secretos de demostración, habilitar HTTPS y revisar seguridad.', 'Completar respaldos externos, aceptación e integraciones autorizadas.'],
    takeaway: 'No utilizar información financiera real sin revisión técnica, operativa y jurídica.',
    note: 'Las integraciones con correo, banca y servicios externos siguen simuladas. No hay despliegue público demostrado. Profesor, sección y fecha de entrega deben confirmarse antes de la defensa.',
    source: 'docs/documento-maestro.md; docs/implementacion-del-sistema.md §11–13',
  },
  {
    type: 'closing', section: '19 / CONCLUSIÓN', title: 'Integridad, aislamiento y trazabilidad',
    subtitle: 'Del análisis a un sistema académico funcional y verificable.',
    points: ['Un alcance concreto: socios, ahorro, crédito y score.', 'Reglas financieras separadas de la interfaz.', 'Evidencia real, límites explícitos y evolución responsable.'],
    takeaway: 'ORCODOM · Preguntas',
    note: 'Cerrar conectando la necesidad inicial con lo demostrado. Respuestas clave: monolito por simplicidad operativa; aislamiento por tenant y autorización; score como apoyo, no decisión; investigación simulada y validación real pendiente.',
    source: 'docs/documento-maestro.md: conclusiones y recomendaciones',
  },
];

const deck = process.argv.includes('--use-cases') ? await prepareUseCasePresentation(root) : null;
const slides = deck?.slides ?? defaultSlides;
const stem = deck?.stem ?? 'orcodom-presentacion';
const imagePath = (filename) => deck ? resolve(root, filename) : resolve(evidence, filename);
const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[character]);
const imageData = new Map();
const imageDimensions = new Map();
for (const slide of slides) {
  if (slide.image && !imageData.has(slide.image)) {
    const buffer = await readFile(imagePath(slide.image));
    imageData.set(slide.image, `data:image/png;base64,${buffer.toString('base64')}`);
    imageDimensions.set(slide.image, [buffer.readUInt32BE(16), buffer.readUInt32BE(20)]);
  }
}

await mkdir(output, { recursive: true });
const pptx = new PptxGenJS();
pptx.layout = 'LAYOUT_WIDE';
pptx.author = 'Adalberto Valdez Peña; Yerik J. Jiménez; Marcos Mercedes Núñez';
pptx.subject = 'Trabajo final · Ingeniería de Software I · UASD';
pptx.title = deck?.title ?? 'ORCODOM · Presentación del trabajo final';
pptx.company = 'Universidad Autónoma de Santo Domingo';
pptx.lang = 'es-DO';
pptx.theme = { headFontFace: 'Georgia', bodyFontFace: 'Aptos', lang: 'es-DO' };

function text(slide, value, x, y, width, height, options = {}) {
  slide.addText(value, { x, y, w: width, h: height, fontFace: 'Aptos', fontSize: 17, color: colors.ink, margin: 0, breakLine: false, valign: 'mid', ...options });
}

function points(slide, items, x, y, width, step = 0.8, fontSize = 21, dark = false) {
  items.forEach((item, index) => {
    text(slide, String(index + 1).padStart(2, '0'), x, y + index * step, 0.42, 0.52, { fontSize: 13, color: dark ? colors.lime : colors.green, bold: true });
    text(slide, item, x + 0.56, y + index * step, width - 0.56, step - 0.15, { fontSize, color: dark ? 'FFFFFF' : colors.ink });
  });
}

function image(slide, filename, x, y, width, height) {
  const original = imageDimensions.get(filename);
  const scale = Math.min(width / original[0], height / original[1]);
  const fittedWidth = original[0] * scale;
  const fittedHeight = original[1] * scale;
  slide.addImage({ path: imagePath(filename), x: x + (width - fittedWidth) / 2, y: y + (height - fittedHeight) / 2, w: fittedWidth, h: fittedHeight });
}

const htmlSections = [];
for (const [index, data] of slides.entries()) {
  const slide = pptx.addSlide();
  const dark = ['cover', 'closing'].includes(data.type);
  slide.background = { color: dark ? colors.ink : colors.paper };
  slide.addShape(pptx.ShapeType.rect, { x: 0, y: 0, w: 0.14, h: 7.5, line: { transparency: 100 }, fill: { color: dark ? colors.lime : colors.green } });
  text(slide, data.section, 0.55, 0.3, 11.8, 0.3, { fontSize: 11, bold: true, color: dark ? colors.lime : colors.green, charSpacing: 0 });
  text(slide, data.title, 0.55, 0.91, 12.1, 0.73, { fontFace: 'Georgia', fontSize: data.type === 'cover' ? 46 : 30, color: dark ? 'FFFFFF' : colors.ink, bold: true });
  text(slide, 'ORCODOM · UASD · Ingeniería de Software I', 0.55, 7.12, 10.5, 0.18, { fontSize: 9, color: dark ? 'DCE5E0' : colors.muted });
  text(slide, `${String(index + 1).padStart(2, '0')} / ${slides.length}`, 11.9, 7.09, 0.85, 0.25, { fontSize: 10, align: 'right', color: dark ? 'DCE5E0' : colors.muted });
  if (data.type === 'cover') {
    text(slide, data.subtitle, 0.58, 1.85, 5.1, 0.85, { fontSize: 25, color: 'FFFFFF' });
    data.points.forEach((item, itemIndex) => text(slide, item, 0.58, 3.15 + itemIndex * 0.43, 5.1, 0.4, { fontSize: itemIndex < 2 ? 15 : 14, color: 'E5EEE9' }));
    image(slide, data.image, 5.9, 2.0, 6.85, 4.29);
    text(slide, deck ? 'Modelado UML · Vistas generales y temáticas' : 'Sistema académico funcional · Datos ficticios', 0.58, 6.23, 10, 0.35, { fontSize: 14, color: colors.lime });
  } else if (data.type === 'diagram') {
    image(slide, data.image, 0.55, 1.8, 8.7, 5.1);
    points(slide, data.points, 9.5, 2.05, 3.2, 1.45, 17);
  } else if (data.type === 'evidence') {
    image(slide, data.image, 0.55, 1.87, 8.08, 5.05);
    points(slide, data.points, 9.0, 2.25, 3.7, 1.32, 19);
    text(slide, `Captura real · ${captured} · Datos ficticios`, 9.0, 6.45, 3.65, 0.4, { fontSize: 10, color: colors.muted });
  } else if (data.type === 'stack') {
    text(slide, data.subtitle, 0.58, 1.75, 12, 0.45, { color: colors.muted, fontSize: 17 });
    data.rows.forEach(([label, value, description], rowIndex) => {
      const rowY = 2.4 + rowIndex * 0.7;
      slide.addShape(pptx.ShapeType.line, { x: 0.58, y: rowY + 0.61, w: 12.12, h: 0, line: { color: colors.line, width: 1 } });
      text(slide, label, 0.6, rowY, 1.6, 0.45, { fontSize: 15, color: colors.green, bold: true });
      text(slide, value, 2.25, rowY, 4.15, 0.45, { fontSize: 19, bold: true });
      text(slide, description, 6.65, rowY, 6.0, 0.5, { fontSize: 15, color: colors.muted });
    });
  } else if (data.type === 'architecture') {
    text(slide, data.subtitle, 0.58, 1.8, 12, 0.55, { color: colors.muted });
    data.rows.forEach(([label, value], rowIndex) => {
      const rowY = 2.65 + rowIndex * 1.05;
      slide.addShape(pptx.ShapeType.rect, { x: 0.6, y: rowY, w: 7.35, h: 0.85, fill: { color: rowIndex === 1 ? colors.green : 'EEF4F1' }, line: { transparency: 100 } });
      text(slide, label, 0.85, rowY + 0.08, 6.9, 0.25, { fontSize: 15, bold: true, color: rowIndex === 1 ? 'FFFFFF' : colors.green });
      text(slide, value, 0.85, rowY + 0.41, 6.9, 0.32, { fontSize: 14, color: rowIndex === 1 ? 'FFFFFF' : colors.ink });
    });
    points(slide, data.points, 8.5, 2.65, 4.12, 1.12, 19);
  } else if (data.type === 'mobile') {
    image(slide, data.image, 8.3, 1.8, 3.8, 5.1);
    text(slide, data.subtitle, 0.6, 1.9, 7, 0.5, { color: colors.muted });
    points(slide, data.points, 0.6, 2.9, 7.0, 1.03, 23);
  } else {
    if (data.subtitle) text(slide, data.subtitle, 0.6, 1.8, 12, 0.6, { fontSize: 20, color: dark ? 'DCE5E0' : colors.muted });
    points(slide, data.points, 0.6, 2.7, 11.9, data.points.length === 4 ? 0.78 : 0.92, 23, dark);
    if (data.takeaway) text(slide, data.takeaway, 0.6, 6.18, 12.0, 0.65, { fontSize: 19, bold: true, color: dark ? colors.lime : colors.green });
  }
  slide.addNotes(`${data.note}\n\nFuente: ${data.source}\n${deck ? 'Presentación de modelos UML. Los diagramas completos son los originales del repositorio.' : `Capturas de la plataforma local: ${captured}. Datos ficticios.`}`);
  const list = `<ol>${data.points?.map((item) => `<li>${escapeHtml(item)}</li>`).join('') ?? ''}</ol>`;
  const screenshot = data.image ? `<img src="${imageData.get(data.image)}" alt="${escapeHtml(data.title)}">` : '';
  const rows = data.rows?.map((row) => `<div class="row">${row.map((cell) => `<span>${escapeHtml(cell)}</span>`).join('')}</div>`).join('') ?? '';
  htmlSections.push(`<section class="slide ${data.type ?? 'text'} ${dark ? 'dark' : ''}"><header>${escapeHtml(data.section)}</header><h1>${escapeHtml(data.title)}</h1>${data.subtitle ? `<p class="subtitle">${escapeHtml(data.subtitle)}</p>` : ''}<main>${screenshot}${rows ? `<div class="rows">${rows}</div>` : ''}${list}</main>${data.takeaway ? `<p class="takeaway">${escapeHtml(data.takeaway)}</p>` : ''}<footer><span>ORCODOM · UASD · Ingeniería de Software I</span><span>${String(index + 1).padStart(2, '0')} / ${slides.length}</span></footer></section>`);
}

const html = `<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>ORCODOM · Trabajo final</title><style>
*{box-sizing:border-box}body{margin:0;background:#e9eeeb;color:#152c25;font-family:'Aptos','Helvetica Neue',sans-serif}.slide{position:relative;width:1280px;height:720px;background:white;border-left:14px solid #08634b;padding:30px 42px 55px;margin:24px auto;overflow:hidden;break-after:page;page-break-after:always}.slide:last-child{break-after:auto}header{font-size:13px;font-weight:700;color:#08634b}h1{font-family:Georgia,serif;font-size:38px;line-height:1.12;margin:31px 0 20px;letter-spacing:0}.subtitle{font-size:20px;line-height:1.35;color:#52635e;margin:0 0 28px}main{display:flex;gap:32px}ol{list-style:none;counter-reset:point;padding:0;margin:20px 0;width:100%}li{counter-increment:point;position:relative;padding-left:50px;font-size:25px;line-height:1.32;margin-bottom:25px}li:before{content:counter(point,decimal-leading-zero);position:absolute;left:0;top:6px;font-size:14px;font-weight:700;color:#08634b}.takeaway{position:absolute;bottom:63px;left:44px;right:42px;font-size:21px;line-height:1.35;font-weight:700;color:#08634b}footer{position:absolute;bottom:22px;left:44px;right:42px;display:flex;justify-content:space-between;font-size:11px;color:#52635e}.dark{background:#152c25;color:white;border-color:#d5f66b}.dark header,.dark li:before,.dark .takeaway{color:#d5f66b}.dark footer,.dark .subtitle{color:#dce5e0}.cover h1{font-size:60px;margin-top:38px}.cover .subtitle{width:43%;font-size:27px;color:white}.cover main{display:block}.cover img{position:absolute;right:42px;top:200px;width:650px;height:406px;object-fit:contain}.cover ol{width:43%;margin-top:42px}.cover li{font-size:17px;padding:0;margin-bottom:19px}.cover li:before{display:none}.evidence main{align-items:flex-start;gap:32px;margin-top:24px}.evidence img{width:776px;height:485px;object-fit:contain}.evidence ol{flex:1;margin-top:35px}.evidence li{font-size:21px;line-height:1.35;padding-left:36px;margin-bottom:46px}.stack .rows{width:100%}.stack .row{display:grid;grid-template-columns:150px 400px 1fr;gap:12px;border-bottom:1px solid #dce5e0;padding:17px 0;min-height:67px;align-items:center}.stack .row span:nth-child(1){font-size:16px;color:#08634b;font-weight:700}.stack .row span:nth-child(2){font-size:21px;font-weight:700}.stack .row span:nth-child(3){font-size:16px;color:#52635e}.stack ol{display:none}.architecture main{gap:50px;margin-top:32px;align-items:start}.architecture .rows{width:700px;flex-shrink:0}.architecture .row{background:#eef4f1;margin-bottom:20px;padding:15px 22px;display:flex;flex-direction:column;gap:9px;font-size:16px}.architecture .row span:first-child{font-size:19px;font-weight:700}.architecture .row:nth-child(2){background:#08634b;color:white}.architecture li{font-size:22px;margin-bottom:35px;padding-left:36px}.mobile main{flex-direction:row-reverse;justify-content:space-between}.mobile img{width:270px;height:490px;object-fit:contain;margin-right:110px}.mobile ol{width:680px;padding-top:35px}.mobile li{margin-bottom:40px}.closing main{margin-top:35px}.closing li{margin-bottom:35px}
@media screen and (max-width:1280px){body{width:1280px}}@media print{@page{size:13.333333in 7.5in;margin:0}body{background:white}.slide{margin:0;print-color-adjust:exact;-webkit-print-color-adjust:exact}}
</style></head><body>${htmlSections.join('\n')}</body></html>`;
const htmlPath = resolve(output, `${stem}.html`);
const diagramStyle = '<style>.diagram main{align-items:flex-start;gap:25px;margin-top:22px}.diagram img{width:835px;height:490px;object-fit:contain}.diagram ol{flex:1;margin-top:20px}.diagram li{font-size:20px;line-height:1.35;padding-left:32px;margin-bottom:35px}</style>';
await writeFile(htmlPath, html.replace('</head>', `${diagramStyle}</head>`));
await pptx.writeFile({ fileName: resolve(output, `${stem}.pptx`) });

const browser = await chromium.launch({ headless: true });
try {
  const page = await browser.newPage({ viewport: { width: 1280, height: 768 } });
  await page.goto(pathToFileURL(htmlPath).href, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  const defects = await page.evaluate(() => [...document.querySelectorAll('.slide')].flatMap((slide, index) => {
    const issues = [];
    for (const element of slide.querySelectorAll('h1, p, li, .row, img, footer')) {
      const bounds = element.getBoundingClientRect();
      const parent = slide.getBoundingClientRect();
      if (bounds.right > parent.right + 1 || bounds.bottom > parent.bottom + 1 || element.scrollHeight > element.clientHeight + 2) issues.push(`Diapositiva ${index + 1}: desbordamiento en ${element.tagName}`);
      if (element.tagName === 'IMG' && (!element.complete || element.naturalWidth === 0)) issues.push(`Diapositiva ${index + 1}: imagen no cargada`);
    }
    return issues;
  }));
  if (defects.length) throw new Error(defects.join('\n'));
  await page.pdf({ path: resolve(output, `${stem}.pdf`), printBackground: true, preferCSSPageSize: true });
  console.log(`Validación: ${slides.length} diapositivas; ${imageData.size} imágenes cargadas; sin desbordamientos.`);
} finally {
  await browser.close();
}

const outline = `# Presentación del trabajo final de ORCODOM\n\nDuración sugerida: 15 a 18 minutos, más preguntas.\n\nBasada en el documento maestro y sus capítulos, con prioridad al estado implementado descrito en el informe del sistema. Capturas reales renovadas el ${captured}; todos los datos son ficticios.\n\n## Archivos\n\n- [PowerPoint editable](../dist/orcodom-presentacion.pptx).\n- [PDF para exposición](../dist/orcodom-presentacion.pdf).\n- [Versión HTML autocontenida](../dist/orcodom-presentacion.html).\n\n## Regeneración\n\nDesde la raíz del repositorio, con la plataforma disponible en localhost:8000:\n\n\`\`\`bash\nnpm --prefix application run capture:evidence\nnpm install --prefix .build/presentation-tools --no-audit --no-fund pptxgenjs@4.0.1\nnode scripts/build-presentation.mjs\n\`\`\`\n\nRequiere Node.js y las dependencias de desarrollo de application, incluido Chromium de Playwright. Si falta el navegador: ejecutar \`npx playwright install chromium\` desde application. La generación verifica imágenes y desbordamientos antes de producir el PDF. Los textos y formas del PowerPoint son editables; las pantallas son imágenes incrustadas. Las notas de exposición y fuentes también se incluyen en el PowerPoint.\n\n## Guion\n\n${slides.map((slide, index) => `### ${index + 1}. ${slide.title}\n\n${slide.subtitle ?? ''}\n\n${(slide.rows ?? []).map((row) => `- ${row.join(': ')}`).join('\n')}\n${(slide.points ?? []).map((point) => `- ${point}`).join('\n')}\n\n${slide.image ? `Captura: [${slide.image}](images/sistema/${slide.image}).\n\n` : ''}**Nota de exposición:** ${slide.note}\n\n**Fuente:** ${slide.source}\n`).join('\n')}\n## Precauciones para la defensa\n\n- No presentar investigación simulada como entrevistas reales.\n- Las 12 pruebas y 51 aserciones son resultados registrados en el informe, no una nueva ejecución durante esta generación.\n- Los 20 casos prioritarios del plan no equivalen a pruebas automatizadas ejecutadas.\n- El score no aprueba créditos y requiere validación antes de uso real.\n- Confirmar profesor, sección y fecha exacta de entrega con la institución.\n`;
const useCaseOutline = deck ? `# ${deck.title}\n\nDuración sugerida: ${deck.duration}. Presentación independiente de la defensa general.\n\n- [PowerPoint](../dist/${stem}.pptx).\n- [PDF](../dist/${stem}.pdf).\n- [HTML](../dist/${stem}.html).\n\nIncluye los dos diagramas originales completos y cuatro vistas temáticas derivadas para facilitar su lectura. Las vistas temáticas son imágenes; los títulos y descripciones del PowerPoint son editables. Los originales no se modifican. Las notas de cada diapositiva documentan las fuentes y las diferencias entre diseño, implementación y evolución futura.\n\n## Regenerar\n\nCon PlantUML instalado y las dependencias del generador preparadas:\n\n\`\`\`bash\nnpm install --prefix .build/presentation-tools --no-audit --no-fund pptxgenjs@4.0.1\nnode scripts/build-presentation.mjs --use-cases\n\`\`\`\n\nNo requiere tener la aplicación iniciada. Las fuentes y PNG de las vistas temáticas se generan en .build/casos-uso a partir del módulo scripts/use-case-presentation.mjs. El PDF se genera con Chromium de Playwright, usando las dependencias de desarrollo de application.\n\n## Guion\n\n${slides.map((slide, index) => `### ${index + 1}. ${slide.title}\n\n${slide.points.map((point) => `- ${point}`).join('\n')}\n\n**Exposición:** ${slide.note}\n\n**Fuente:** ${slide.source}\n`).join('\n')}` : null;
await writeFile(resolve(root, 'docs', deck?.guide ?? 'presentacion-defensa.md'), useCaseOutline ?? outline);
console.log(`Generados: dist/${stem}.{pptx,pdf,html} y docs/${deck?.guide ?? 'presentacion-defensa.md'}`);