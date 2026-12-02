const palette = {
  ink: '152C28', muted: '415851', white: 'FFFFFF', paper: 'F5F8F6', line: 'D6E4DD',
  midnight: '102723', jade: '08634B', mint: 'C2F064', darkLine: '32544A', soft: 'D9E7E1',
};

const chapters = {
  Yerik: { accent: '08634B', light: 'E3F3EB', label: '01 / DISEÑO', order: 0 },
  Adalberto: { accent: '185B82', light: 'E6F2F9', label: '02 / DEMOSTRACIÓN', order: 1 },
  Marcos: { accent: '764587', light: 'F1E9F5', label: '03 / IMPLEMENTACIÓN', order: 2 },
};

const css = (hex) => `#${hex}`;
const rect = (x, y, w, h) => `left:${x}px;top:${y}px;width:${w}px;height:${h}px`;

export function renderDefenseSlide(data, { index, total, slide, pptx, text, image, imageData, escapeHtml }) {
  const c = chapters[data.speaker] ?? { accent: palette.muted, light: palette.soft, label: 'ANEXO', order: -1 };
  const dark = data.type === 'hero' || data.type === 'deploy';
  const foreground = dark ? palette.white : palette.ink;
  const muted = dark ? palette.soft : palette.muted;
  const accent = dark ? palette.mint : c.accent;
  const html = [];
  slide.background = { color: dark ? palette.midnight : palette.paper };

  function box(x, y, w, h, fill, border = fill) {
    slide.addShape(pptx.ShapeType.rect, {
      x: x / 96, y: y / 96, w: w / 96, h: h / 96,
      fill: { color: fill }, line: { color: border, width: 0.6 },
    });
    html.push(`<div class="defense-box" style="${rect(x,y,w,h)};background:${css(fill)};border:1px solid ${css(border)}"></div>`);
  }

  function label(value, x, y, w, h, size, { color = foreground, bold = false, font = 'Aptos', align = 'left' } = {}) {
    text(slide, value, x / 96, y / 96, w / 96, h / 96, {
      color, bold, fontFace: font, align, fontSize: size * 0.75, valign: 'top',
      lineSpacingMultiple: 1.04,
    });
    html.push(`<div class="defense-text" style="${rect(x,y,w,h)};font-family:'${font}','Helvetica Neue',sans-serif;font-size:${size}px;color:${css(color)};font-weight:${bold ? 700 : 400};text-align:${align}">${escapeHtml(value)}</div>`);
  }

  function picture(filename, x, y, w, h, alt) {
    image(slide, filename, x / 96, y / 96, w / 96, h / 96);
    html.push(`<img class="defense-image" src="${imageData.get(filename)}" alt="${escapeHtml(alt)}" style="${rect(x,y,w,h)}">`);
  }

  function card(x, y, w, h, title, detail, { fill = palette.white, color = palette.ink, detailColor = palette.muted, badge, fontSize = 25 } = {}) {
    box(x, y, w, h, fill, dark ? palette.darkLine : palette.line);
    if (badge) label(badge, x + 20, y + 16, w - 40, 20, 14, { color: accent, bold: true });
    const shift = badge ? 38 : 17;
    label(title, x + 20, y + shift, w - 40, 58, fontSize, { bold: true, color });
    label(detail, x + 20, y + shift + 58, w - 40, h - shift - 65, 20, { color: detailColor });
  }

  function evidence([title, filename, detail], x, y, w, h) {
    box(x, y, w, h, palette.white, palette.line);
    box(x, y, w, 46, c.light);
    label(title, x + 16, y + 12, w - 32, 29, 21, { color: accent, bold: true });
    const caption = detail ? 66 : 18;
    picture(filename, x + 14, y + 56, w - 28, h - 56 - caption, title);
    if (detail) label(detail, x + 16, y + h - 58, w - 32, 49, 18, { color: palette.ink, bold: true });
  }

  function takeaway(value, y = 597) {
    box(56, y, 1168, 52, dark ? palette.darkLine : c.light);
    box(56, y, 5, 52, accent);
    label(value, 73, y + 13, 1134, 33, 21, { color: dark ? palette.white : accent, bold: true });
  }

  function flow(labels, y, { x = 56, width = 1168, height = 50 } = {}) {
    const gap = 34;
    const w = (width - gap * (labels.length - 1)) / labels.length;
    labels.forEach((value, i) => {
      const start = x + i * (w + gap);
      box(start, y, w, height, dark ? palette.darkLine : c.light);
      label(value, start + 5, y + 12, w - 10, height - 14, 19, { color: accent, align: 'center', bold: true });
      if (i < labels.length - 1) label('→', start + w, y + 9, gap, 30, 23, { color: accent, align: 'center' });
    });
  }

  function code(lines, x, y, w, h) {
    box(x, y, w, h, palette.midnight);
    label(lines.join('\n'), x + 22, y + 20, w - 44, h - 30, 21, { font: 'Menlo', color: palette.soft });
  }

  box(0, 0, 7, 720, accent);
  label(c.label, 56, 32, 295, 26, 16, { bold: true, color: accent });
  label(data.speaker ? `${data.speaker.toUpperCase()}  ·  ${data.time}` : 'FUERA DE LOS 12 MINUTOS', 800, 32, 424, 26, 16, { bold: true, color: muted, align: 'right' });
  box(56, 66, 1168, 1, dark ? palette.darkLine : palette.line);
  label('ORCODOM  /  UASD · INGENIERÍA DE SOFTWARE I', 56, 676, 600, 22, 14, { color: muted, bold: true });
  ['DISEÑO', 'DEMO', 'IMPLEMENTACIÓN'].forEach((value, i) => {
    const x = 683 + i * 139;
    if (c.order === i) box(x, 666, 136, 4, accent);
    label(value, x, 676, 136, 22, 13, { color: c.order === i ? accent : muted, bold: c.order === i, align: 'center' });
  });
  label(`${String(index + 1).padStart(2, '0')} / ${total}`, 1114, 675, 110, 22, 15, { color: muted, align: 'right' });

  if (data.type !== 'hero') label(data.title, 56, 89, 1168, 60, 44, { bold: true });
  if (data.subtitle && data.type !== 'hero') label(data.subtitle, 58, 153, 1164, 34, 22, { color: muted });

  switch (data.type) {
    case 'hero':
      label('ORCODOM', 56, 118, 520, 94, 77, { bold: true });
      label(data.subtitle, 60, 215, 475, 33, 24, { color: muted });
      label(data.title, 58, 272, 512, 122, 42, { bold: true });
      label(data.points.join('\n'), 60, 463, 506, 88, 19, { color: palette.soft });
      box(582, 124, 642, 420, palette.darkLine);
      picture(data.image, 593, 135, 620, 386, 'Panel real de la cooperativa Horizonte');
      label('APLICACIÓN EN USO · DATOS FICTICIOS', 595, 519, 610, 21, 14, { color: accent, bold: true });
      takeaway('12 minutos de exposición · 4 por estudiante · 3 minutos de preguntas');
      break;
    case 'roadmap':
      data.cards.forEach(([title, detail], i) => card(56 + i * 296, 213, 280, 224, title, detail, { badge: `0${i + 1}` }));
      box(56, 461, 1168, 177, palette.white, palette.line);
      label('MUESTRA DEL DICCIONARIO', 75, 480, 420, 22, 15, { color: accent, bold: true });
      label('memberships.person_id', 75, 512, 520, 35, 29, { bold: true, font: 'Menlo' });
      label('bigint · no nulo · FK → people.id', 75, 563, 520, 30, 21, { color: muted });
      label('27 tablas / 265 columnas', 625, 510, 560, 37, 28, { color: accent, bold: true });
      label('El informe documenta tipos, claves, restricciones y significado.', 625, 561, 550, 53, 21, { color: muted });
      break;
    case 'trace':
      data.cards.forEach(([title, detail, badge], i) => card(56 + i * 296, 206, 280, 226, title, detail, { badge }));
      data.points.forEach((s, i) => {
        box(56 + i * 590, 451, 578, 112, palette.white, palette.line);
        label(s, 75 + i * 590, 471, 540, 77, 24, { bold: true });
      });
      takeaway(data.takeaway);
      break;
    case 'duo':
      data.panels.forEach((panel, i) => evidence(panel, 56 + i * 590, 193, 578, 384));
      takeaway(data.takeaway);
      break;
    case 'credit':
      flow(['Solicitud', 'Evaluación', 'Aprobación', 'Desembolso'], 197);
      evidence(data.panels[0], 56, 264, 612, 313);
      evidence(data.panels[1], 682, 264, 542, 150);
      evidence(data.panels[2], 682, 426, 542, 151);
      takeaway(data.takeaway);
      break;
    case 'options':
      evidence(data.panels[0], 56, 191, 1168, 225);
      data.cards.forEach(([title, detail], i) => card(56 + i * 393, 435, 382, 202, title, detail, { fontSize: 24 }));
      break;
    case 'code':
      flow(data.flow, 198);
      code(data.code, 56, 267, 1168, 164);
      data.cards.forEach(([title, detail], i) => card(56 + i * 393, 452, 382, 185, title, detail, { fontSize: 23 }));
      break;
    case 'schema':
      for (const [heading, nodes, y] of [
        ['IDENTIDAD Y COOPERATIVA', ['people / cooperatives', 'memberships'], 204],
        ['CRÉDITO Y COBROS', ['loan_applications', 'loans', 'installments / payments'], 389],
      ]) {
        box(56, y, 1168, 156, palette.white, palette.line);
        label(heading, 76, y + 17, 430, 25, 16, { bold: true, color: accent });
        flow(nodes, y + 53, { x: 76, width: 1128 });
        label(y === 204 ? 'Una identidad global. Una membresía por pareja persona–cooperativa.' : 'Una solicitud tiene 0 o 1 préstamo. Un préstamo puede tener varias cuotas y pagos.', 77, y + 115, 1118, 29, 20, { color: muted });
      }
      takeaway(data.takeaway);
      break;
    case 'deploy':
      flow(data.flow, 208);
      data.cards.forEach(([title, detail], i) => card(56 + i * 393, 279, 382, 254, title, detail, {
        badge: `0${i + 1}`, fill: palette.midnight, color: palette.white, detailColor: palette.soft,
      }));
      takeaway(data.takeaway, 578);
      break;
    case 'reference':
      box(56, 190, 1168, 453, palette.white, palette.line);
      picture(data.image, 69, 202, 1142, 428, data.title);
      break;
    default:
      throw new Error(`Diseño no definido para ${data.type}`);
  }

  return `<section class="slide defense-slide" style="background:${css(dark ? palette.midnight : palette.paper)}">${html.join('')}</section>`;
}
