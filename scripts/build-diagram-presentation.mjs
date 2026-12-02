import { execFileSync } from 'node:child_process';
import { mkdirSync, readdirSync, readFileSync, writeFileSync } from 'node:fs';
import { basename, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('../', import.meta.url));
const read = (file) => readFileSync(join(root, file), 'utf8');
const run = (program, args) => execFileSync(program, args, { cwd: root, stdio: 'inherit' });
const notes = JSON.parse(read('docs/guion-diagramas.json'));
const escape = (text) => String(text).replace(/[&<>"']/g, (c) => (
  { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
));

const groups = [
  { id: 'casos', title: 'Casos de uso', guide: 'Actores, objetivos y permisos. No representan el orden de ejecución.' },
  { id: 'secuencias', title: 'Secuencias', guide: 'Mensajes entre actores y componentes, en orden temporal y con alternativas.' },
  { id: 'modelos', title: 'Modelos complementarios', guide: 'Vistas de contexto, información, arquitectura, estados y estructura de datos.' },
];
const models = {
  'contexto-sistema': ['M01', 'Diagrama de contexto'],
  'dfd-nivel-1': ['M02', 'Diagrama de flujo de datos (DFD), nivel 1'],
  'estados-solicitud-prestamo': ['M03', 'Diagrama de estados UML'],
  componentes: ['M04', 'Diagrama de componentes UML'],
  'clases-dominio': ['M05', 'Diagrama de clases UML'],
  'modelo-er': ['M06', 'Diagrama entidad–relación (ER)'],
  'clases-score': ['M07', 'Diagrama de clases UML'],
  despliegue: ['M08', 'Diagrama de despliegue UML'],
};

const files = ['general', 'score', 'use-cases', 'sequences'].flatMap((folder) => (
  readdirSync(join(root, 'diagrams', folder))
    .filter((name) => name.endsWith('.puml'))
    .map((name) => `diagrams/${folder}/${name}`)
));
const diagrams = files.map((source) => {
  const file = basename(source, '.puml');
  const heading = read(source).match(/^title (.+)$/m);
  if (!heading) throw new Error(`El diagrama no tiene título: ${source}`);
  const numbered = heading[1].match(/^(UC-D\d+|S\d+) · (.+)$/);
  const [id, type] = numbered
    ? [numbered[1], numbered[1].startsWith('UC') ? 'Diagrama de casos de uso UML' : 'Diagrama de secuencia UML']
    : (models[file] ?? []);
  const group = id?.startsWith('UC') ? groups[0] : id?.startsWith('S') ? groups[1] : groups[2];
  const title = numbered?.[2] ?? heading[1].replace(/^ORCODOM (?:-|·) /, '').replace(/^Diagrama de /, '');
  if (!id || !notes[id]) throw new Error(`Falta la ficha de exposición para ${source}`);
  return { id, type, group, title: title.charAt(0).toUpperCase() + title.slice(1), source, ...notes[id] };
}).sort((a, b) => groups.indexOf(a.group) - groups.indexOf(b.group) || a.id.localeCompare(b.id));

const ids = new Set(diagrams.map(({ id }) => id));
if (ids.size !== diagrams.length || Object.keys(notes).some((id) => !ids.has(id))) {
  throw new Error('Las fichas y las fuentes de diagramas deben corresponder una a una.');
}

for (const diagram of diagrams) {
  for (const key of ['resumen', 'elementos', 'alcance', 'guion']) {
    if (typeof diagram[key] !== 'string' || diagram[key].trim() === '') {
      throw new Error(`Falta «${key}» en ${diagram.id}`);
    }
  }
  if (!Array.isArray(diagram.lectura) || diagram.lectura.length !== 3 || diagram.lectura.some((line) => !line?.trim())) {
    throw new Error(`Incluye tres claves de lectura en ${diagram.id}`);
  }
}

const anchor = (diagram) => diagram.id.toLowerCase();
const counts = groups.map((group) => diagrams.filter((d) => d.group === group).length);
const firstDiagramPage = 2 + groups.length;
const cover = `<section class="sheet cover" id="portada">
  <p class="eyebrow">ORCODOM · INGENIERÍA DE SOFTWARE I · UASD</p>
  <h1>Diagramas de ORCODOM</h1>
  <p class="deck-note">Guía visual y notas para la defensa del proyecto</p>
  <div class="cover-groups">${groups.map((group, i) => `
    <div><a href="#indice-${group.id}"><strong>${counts[i]}</strong><span>${group.title}</span></a></div>
  `).join('')}</div>
  <p class="cover-how"><strong>Cómo usarla:</strong> abre el índice; cada figura tiene un resumen y, en la página siguiente, su descripción, una lectura guiada y un guion sugerido. Las vistas conceptuales se distinguen del sistema implementado.</p>
  <a class="cover-link" href="#indice-casos">Abrir el índice →</a>
</section>`;

const indexes = groups.map((group, i) => {
  const entries = diagrams.filter((d) => d.group === group);
  const middle = Math.ceil(entries.length / 2);
  const column = (values) => `<ul>${values.map((d) => {
    const number = firstDiagramPage + diagrams.indexOf(d) * 2;
    return `<li><a href="#${anchor(d)}"><b>${d.id}</b> ${escape(d.title)}</a> <span>${number}</span></li>`;
  }).join('')}</ul>`;
  return `<section class="sheet index" id="indice-${group.id}">
    <p class="eyebrow">ÍNDICE DE DIAGRAMAS · ${i + 1} DE ${groups.length}</p>
    <h1>${group.title}</h1><p class="lead">${group.guide}</p>
    <nav>${groups.map((g) => `<a href="#indice-${g.id}"${g === group ? ' aria-current="true"' : ''}>${g.title}</a>`).join('')}</nav>
    <div class="index-columns">${column(entries.slice(0, middle))}${column(entries.slice(middle))}</div>
    <p class="index-note">El enlace abre la figura. Las notas de exposición están en la página siguiente.</p>
  </section>`;
});

const pairs = diagrams.map((d) => {
  const id = anchor(d);
  const index = `indice-${d.group.id}`;
  const title = escape(d.title);
  const type = escape(d.type);
  const svg = `../${d.source.replace(/\.puml$/, '.svg')}`;
  return `<section class="sheet visual" id="${id}">
    <p class="eyebrow">${d.id} · ${type}</p>
    <h2>${title}</h2>
    <p class="summary"><strong>Qué significa:</strong> ${escape(d.resumen)}</p>
    <figure><img src="${svg}" alt="${type}: ${title}"></figure>
    <nav><a href="#${index}">← Índice: ${d.group.title}</a><a href="#${id}-detalle">Detalle y guion →</a></nav>
  </section>
  <section class="sheet detail" id="${id}-detalle">
    <p class="eyebrow">${d.id} · ${type} · NOTAS DE EXPOSICIÓN</p>
    <h2>${title}</h2>
    <div class="detail-grid">
      <div>
        <h3>Elementos clave</h3><p>${escape(d.elementos)}</p>
        <h3>Cómo leer el diagrama</h3><ol>${d.lectura.map((step) => `<li>${escape(step)}</li>`).join('')}</ol>
      </div>
      <aside>
        <h3>Alcance y precisión</h3><p>${escape(d.alcance)}</p>
        <h3>Guion sugerido</h3><p class="script">«${escape(d.guion)}»</p>
      </aside>
    </div>
    <p class="source">Fuente editable: <code>${escape(d.source)}</code></p>
    <nav><a href="#${id}">← Figura ${d.id}</a><a href="#${index}">Volver al índice</a></nav>
  </section>`;
});

mkdirSync(join(root, '.build'), { recursive: true });
mkdirSync(join(root, 'dist'), { recursive: true });
const html = '.build/orcodom-presentacion-diagramas.html';
const raw = '.build/orcodom-presentacion-diagramas.raw.pdf';
const output = 'dist/orcodom-presentacion-diagramas.pdf';
writeFileSync(join(root, html), `<!doctype html><html lang="es"><meta charset="utf-8">
<title>ORCODOM · Presentación de diagramas</title>
<meta name="author" content="Equipo ORCODOM · UASD">
<link rel="stylesheet" href="../docs/presentacion-diagramas.css"><body>
${[cover, ...indexes, ...pairs].join('\n')}
</body></html>`);

run('plantuml', ['-charset', 'UTF-8', '-failfast2', '-tsvg', ...files]);
run('weasyprint', [html, raw]);
run('python3', ['scripts/report-pdf-links.py', raw, output]);
console.log(`Documento generado: ${output} · ${diagrams.length} diagramas y sus notas.`);
