import { createRequire } from 'node:module';
import { mkdir, readFile, writeFile } from 'node:fs/promises';
import { dirname, resolve } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { renderDefenseSlide } from './defense-layout.mjs';
import { prepareDefensePresentation } from './defense-presentation.mjs';
import { prepareUseCasePresentation } from './use-case-presentation.mjs';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const tools = createRequire(resolve(root, '.build/presentation-tools/package.json'));
const application = createRequire(resolve(root, 'application/package.json'));
const PptxGenJS = tools('pptxgenjs');
const { chromium } = application('@playwright/test');
const output = resolve(root, 'dist');
const colors = { ink: '152C25', green: '08634B', lime: 'D5F66B', muted: '52635E', paper: 'FFFFFF' };

const useCases = process.argv.includes('--use-cases');
const deck = useCases ? prepareUseCasePresentation() : prepareDefensePresentation();
const { slides, stem } = deck;
const timedSlides = slides.filter(({ speaker }) => speaker).length;
const imagePath = (filename) => resolve(root, filename);
const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[character]);
const imageData = new Map();
const imageDimensions = new Map();
const filenames = new Set(slides.flatMap((slide) => [slide.image, ...(slide.panels ?? []).map(([, name]) => name)].filter(Boolean)));
for (const filename of filenames) {
  const buffer = await readFile(imagePath(filename));
  imageData.set(filename, `data:image/png;base64,${buffer.toString('base64')}`);
  imageDimensions.set(filename, [buffer.readUInt32BE(16), buffer.readUInt32BE(20)]);
}

await mkdir(output, { recursive: true });
const pptx = new PptxGenJS();
pptx.layout = 'LAYOUT_WIDE';
pptx.author = 'Adalberto Valdez Peña; Yerik J. Jiménez; Marcos Mercedes Núñez';
pptx.subject = 'Trabajo final · Ingeniería de Software I · UASD';
pptx.title = deck.title;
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
  slide.addNotes(`${data.speaker ? `${data.speaker} · ${data.time}\n\n` : ''}${data.note}\n\nFuente: ${data.source}`);
  if (!useCases) {
    htmlSections.push(renderDefenseSlide(data, { index, total: slides.length, slide, pptx, text, image, imageData, escapeHtml }));
    continue;
  }
  const dark = ['cover', 'closing'].includes(data.type);
  const accent = dark ? colors.lime : colors.green;
  slide.background = { color: dark ? colors.ink : colors.paper };
  slide.addShape(pptx.ShapeType.rect, { x: 0, y: 0, w: 0.14, h: 7.5, line: { transparency: 100 }, fill: { color: accent } });
  const section = data.section;
  text(slide, section, 0.55, 0.3, 11.8, 0.3, { fontSize: 11, bold: true, color: accent, charSpacing: 0 });
  text(slide, data.title, 0.55, 0.91, 12.1, 0.73, { fontFace: 'Georgia', fontSize: data.type === 'cover' ? 46 : 30, color: dark ? 'FFFFFF' : colors.ink, bold: true });
  text(slide, 'ORCODOM · UASD · Ingeniería de Software I', 0.55, 7.12, 10.5, 0.18, { fontSize: 9, color: dark ? 'DCE5E0' : colors.muted });
  text(slide, `${String(index + 1).padStart(2, '0')} / ${slides.length}`, 11.9, 7.09, 0.85, 0.25, { fontSize: 10, align: 'right', color: dark ? 'DCE5E0' : colors.muted });
  if (data.type === 'cover') {
    text(slide, data.subtitle, 0.58, 1.85, 5.1, 0.85, { fontSize: 25, color: 'FFFFFF' });
    data.points.forEach((item, itemIndex) => text(slide, item, 0.58, 3.15 + itemIndex * 0.43, 5.1, 0.4, { fontSize: itemIndex < 2 ? 15 : 14, color: 'E5EEE9' }));
    image(slide, data.image, 5.9, 2.0, 6.85, 4.29);
    text(slide, 'Modelado UML · Vistas generales y temáticas', 0.58, 6.23, 10, 0.35, { fontSize: 14, color: colors.lime });
  } else if (data.type === 'diagram') {
    image(slide, data.image, 0.55, 1.8, 8.7, 4.95);
    points(slide, data.points, 9.5, 2.05, 3.2, data.points.length > 3 ? 1.1 : 1.45, 17);
  } else {
    if (data.subtitle) text(slide, data.subtitle, 0.6, 1.8, 12, 0.6, { fontSize: 20, color: dark ? 'DCE5E0' : colors.muted });
    points(slide, data.points, 0.6, 2.7, 11.9, data.points.length === 4 ? 0.78 : 0.92, 23, dark);
    if (data.takeaway) text(slide, data.takeaway, 0.6, 6.18, 12.0, 0.65, { fontSize: 19, bold: true, color: dark ? colors.lime : colors.green });
  }
  const list = `<ol>${data.points?.map((item) => `<li>${escapeHtml(item)}</li>`).join('') ?? ''}</ol>`;
  const screenshot = data.image ? `<img src="${imageData.get(data.image)}" alt="${escapeHtml(data.title)}">` : '';
  htmlSections.push(`<section class="slide ${data.type ?? 'text'} ${dark ? 'dark' : ''}"><header>${escapeHtml(section)}</header><h1>${escapeHtml(data.title)}</h1>${data.subtitle ? `<p class="subtitle">${escapeHtml(data.subtitle)}</p>` : ''}<main>${screenshot}${list}</main>${data.takeaway ? `<p class="takeaway">${escapeHtml(data.takeaway)}</p>` : ''}<footer><span>ORCODOM · UASD · Ingeniería de Software I</span><span>${String(index + 1).padStart(2, '0')} / ${slides.length}</span></footer></section>`);
}

const html = `<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>ORCODOM · Trabajo final</title><style>
*{box-sizing:border-box}body{margin:0;background:#e9eeeb;color:#152c25;font-family:'Aptos','Helvetica Neue',sans-serif}.slide{position:relative;width:1280px;height:720px;background:white;border-left:14px solid #08634b;padding:30px 42px 55px;margin:24px auto;overflow:hidden;break-after:page;page-break-after:always}.slide:last-child{break-after:auto}header{font-size:13px;font-weight:700;color:#08634b}h1{font-family:Georgia,serif;font-size:38px;line-height:1.12;margin:31px 0 20px;letter-spacing:0}.subtitle{font-size:20px;line-height:1.35;color:#52635e;margin:0 0 28px}main{display:flex;gap:32px}ol{list-style:none;counter-reset:point;padding:0;margin:20px 0;width:100%}li{counter-increment:point;position:relative;padding-left:50px;font-size:25px;line-height:1.32;margin-bottom:25px}li:before{content:counter(point,decimal-leading-zero);position:absolute;left:0;top:6px;font-size:14px;font-weight:700;color:#08634b}.takeaway{position:absolute;bottom:63px;left:44px;right:42px;font-size:21px;line-height:1.35;font-weight:700;color:#08634b}footer{position:absolute;bottom:22px;left:44px;right:42px;display:flex;justify-content:space-between;font-size:11px;color:#52635e}.dark{background:#152c25;color:white;border-color:#d5f66b}.dark header,.dark li:before,.dark .takeaway{color:#d5f66b}.dark footer,.dark .subtitle{color:#dce5e0}.cover h1{font-size:60px;margin-top:38px}.cover .subtitle{width:43%;font-size:27px;color:white}.cover main{display:block}.cover img{position:absolute;right:42px;top:200px;width:650px;height:406px;object-fit:contain}.cover ol{width:43%;margin-top:42px}.cover li{font-size:17px;padding:0;margin-bottom:19px}.cover li:before{display:none}.evidence main{align-items:flex-start;gap:32px;margin-top:24px}.evidence img{width:776px;height:485px;object-fit:contain}.evidence ol{flex:1;margin-top:35px}.evidence li{font-size:21px;line-height:1.35;padding-left:36px;margin-bottom:46px}.stack .rows{width:100%}.stack .row{display:grid;grid-template-columns:150px 400px 1fr;gap:12px;border-bottom:1px solid #dce5e0;padding:17px 0;min-height:67px;align-items:center}.stack .row span:nth-child(1){font-size:16px;color:#08634b;font-weight:700}.stack .row span:nth-child(2){font-size:21px;font-weight:700}.stack .row span:nth-child(3){font-size:16px;color:#52635e}.stack ol{display:none}.architecture main{gap:50px;margin-top:32px;align-items:start}.architecture .rows{width:700px;flex-shrink:0}.architecture .row{background:#eef4f1;margin-bottom:20px;padding:15px 22px;display:flex;flex-direction:column;gap:9px;font-size:16px}.architecture .row span:first-child{font-size:19px;font-weight:700}.architecture .row:nth-child(2){background:#08634b;color:white}.architecture li{font-size:22px;margin-bottom:35px;padding-left:36px}.mobile main{flex-direction:row-reverse;justify-content:space-between}.mobile img{width:270px;height:490px;object-fit:contain;margin-right:110px}.mobile ol{width:680px;padding-top:35px}.mobile li{margin-bottom:40px}.closing main{margin-top:35px}.closing li{margin-bottom:35px}
@media screen and (max-width:1280px){body{width:1280px}}@media print{@page{size:13.333333in 7.5in;margin:0}body{background:white}.slide{margin:0;print-color-adjust:exact;-webkit-print-color-adjust:exact}}
</style></head><body>${htmlSections.join('\n')}</body></html>`;
const htmlPath = resolve(output, `${stem}.html`);
const diagramStyle = `<style>
.diagram main{align-items:flex-start;gap:25px;margin-top:22px}.diagram img{width:835px;height:470px;object-fit:contain}.diagram ol{flex:1;margin-top:20px}.diagram li{font-size:20px;line-height:1.35;padding-left:32px;margin-bottom:25px}
.defense-slide{border:0;padding:0}.defense-box,.defense-text,.defense-image{position:absolute}.defense-text{line-height:1.12;white-space:pre-wrap}.defense-image{object-fit:contain}
</style>`;
await writeFile(htmlPath, html.replace('</head>', `${diagramStyle}</head>`));
await pptx.writeFile({ fileName: resolve(output, `${stem}.pptx`) });

const browser = await chromium.launch({ headless: true });
try {
  const page = await browser.newPage({ viewport: { width: 1280, height: 768 } });
  await page.goto(pathToFileURL(htmlPath).href, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  const defects = await page.evaluate(() => [...document.querySelectorAll('.slide')].flatMap((slide, index) => {
    const issues = [];
    for (const element of slide.querySelectorAll('h1, p, li, img, footer, .defense-text')) {
      const bounds = element.getBoundingClientRect();
      const parent = slide.getBoundingClientRect();
      if (bounds.right > parent.right + 1 || bounds.bottom > parent.bottom + 1 || element.scrollHeight > element.clientHeight + 2 || element.scrollWidth > element.clientWidth + 2) issues.push(`Diapositiva ${index + 1}: desbordamiento en «${element.textContent.trim().slice(0, 80) || element.tagName}»`);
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

const outline = `# Defensa final de ORCODOM

**12 minutos de exposición, incluidos apertura, demo, transiciones y cierre.** Reservar 3 minutos para preguntas. Detenerse en la diapositiva ${timedSlides}; las ${slides.length - timedSlides} siguientes son respaldo.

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

${slides.map((slide, index) => `### ${index + 1}. ${slide.title}

**${slide.speaker ? `${slide.speaker} · ${slide.time}` : 'Respaldo · fuera de los 12 minutos'}**

${slide.note}

**Fuente:** ${slide.source}
`).join('\n')}
## Regeneración

Con los PNG de respaldo y los diagramas ya generados, ejecutar \`node scripts/build-presentation.mjs\` desde la raíz. Requiere Node.js, PptxGenJS en \`.build/presentation-tools\` y Chromium de Playwright en las dependencias de la aplicación. La generación no necesita conectarse a una demo. Las capturas son de una instancia local desechable con datos ficticios.
`;
const useCaseOutline = useCases ? `# ${deck.title}\n\nDuración sugerida: ${deck.duration}. Presentación independiente de la defensa general.\n\n- [PowerPoint](../dist/${stem}.pptx).\n- [PDF](../dist/${stem}.pdf).\n- [HTML](../dist/${stem}.html).\n\nIncluye los ocho diagramas de casos de uso del cuerpo del trabajo final. Usa las mismas imágenes de las fuentes PlantUML oficiales. El [inventario UML](../diagrams/README.md) enlaza las secuencias y los diagramas del anexo.\n\n## Regenerar\n\nCon las dependencias del generador preparadas:\n\n\`\`\`bash\nbash scripts/build-docs.sh\nnpm install --prefix .build/presentation-tools --no-audit --no-fund pptxgenjs@4.0.1\nnode scripts/build-presentation.mjs --use-cases\n\`\`\`\n\nNo requiere tener la aplicación iniciada. El PDF de la presentación se genera con Chromium de Playwright, usando las dependencias de desarrollo de application.\n\n## Guion\n\n${slides.map((slide, index) => `### ${index + 1}. ${slide.title}\n\n${slide.points.map((point) => `- ${point}`).join('\n')}\n\n**Exposición:** ${slide.note}\n\n**Fuente:** ${slide.source}\n`).join('\n')}` : null;
await writeFile(resolve(root, 'docs', deck.guide), useCaseOutline ?? outline);
console.log(`Generados: dist/${stem}.{pptx,pdf,html} y docs/${deck.guide}`);