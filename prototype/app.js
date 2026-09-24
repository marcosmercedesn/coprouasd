const views = {
  inicio: () => `
    <section class="page-head"><div><span class="eyebrow">Resumen operativo</span><h1>Buenos días, Adalberto</h1><p class="subtext">Operaciones de Cooperativa Horizonte al 23 de septiembre de 2026.</p></div><button class="button action" data-message="Reporte diario preparado para revisión"><i data-lucide="file-down"></i>Generar reporte</button></section>
    <section class="metrics" aria-label="Indicadores principales">
      ${metric("users", "Socios activos", "1,248", "+18 este mes")}
      ${metric("landmark", "Ahorros administrados", "RD$ 28.4 M", "+3.2 % mensual")}
      ${metric("hand-coins", "Cartera vigente", "RD$ 16.9 M", "94.1 % al día")}
      ${metric("circle-alert", "Cuotas vencidas", "37", "12 requieren gestión")}
    </section>
    <section class="grid-2"><article class="panel"><div class="panel-head"><h2>Solicitudes recientes</h2><a href="#" data-view="prestamos">Ver todas</a></div>${loansTable()}</article><aside class="panel"><div class="panel-head"><h2>Tareas pendientes</h2></div><div class="task-list">${task("file-clock", "3 expedientes por revisar", "Crédito", "Hoy")}${task("badge-check", "2 afiliaciones listas", "Membresías", "Hoy")}${task("refresh-cw", "Conciliación de caja", "Operaciones", "4:00 p. m.")}</div></aside></section>`,
  socios: () => pageWithTable("Gestión de socios", "Expedientes y membresías de Cooperativa Horizonte.", "Nueva afiliación", "user-plus", membersTable()),
  ahorros: () => pageWithTable("Aportes y ahorros", "Saldos y movimientos simulados de las cuentas activas.", "Registrar operación", "plus-circle", savingsTable()),
  prestamos: () => `
    <section class="page-head"><div><span class="eyebrow">Crédito</span><h1>Solicitudes de préstamo</h1><p class="subtext">Evaluación por capacidad, políticas vigentes y revisión humana.</p></div><button class="button action" data-message="Simulador de préstamo abierto"><i data-lucide="calculator"></i>Nueva simulación</button></section>
    <div class="toolbar"><label class="search"><i data-lucide="search"></i><input aria-label="Buscar solicitudes" placeholder="Buscar por socio o solicitud"></label><select aria-label="Filtrar por estado"><option>Todos los estados</option><option>En análisis</option><option>Requiere información</option><option>Aprobada</option></select></div>
    <article class="panel"><div class="panel-head"><h2>Expedientes activos</h2><span class="status info">4 por gestionar</span></div>${loansTable(true)}</article>
    <article class="panel" style="margin-top:20px"><div class="panel-head"><h2>Flujo de la solicitud PR-2026-0184</h2><button class="button ghost small action" data-message="Expediente ficticio consultado"><i data-lucide="folder-open"></i>Expediente</button></div><div class="flow"><div class="flow-step done"><span></span>Presentada</div><div class="flow-step done"><span></span>Validada</div><div class="flow-step current"><span></span>En análisis</div><div class="flow-step"><span></span>Decisión</div></div><div class="notice"><strong>Control activo:</strong> la persona que registra la recomendación no podrá aprobar ni desembolsar esta solicitud.</div></article>`,
  score: () => `
    <section class="page-head"><div><span class="eyebrow">Salud financiera</span><h1>Score del socio</h1><p class="subtext">Resultado consolidado, explicable y sujeto a revisión humana.</p></div><button class="button secondary action" data-message="Reclamación iniciada con el identificador REC-0042"><i data-lucide="message-square-warning"></i>Reclamar un dato</button></section>
    <section class="profile-band"><div class="profile-main"><span class="avatar">LM</span><div><h2>Lucía Martínez</h2><p>Socia HZ-004812 · Membresía activa desde marzo de 2021</p></div></div><button class="button ghost action" data-message="Vista de expediente ficticio abierta"><i data-lucide="folder-open"></i>Ver expediente local</button></section>
    <section class="score-layout" style="margin-top:20px"><article class="panel score-card"><h3>Resultado vigente</h3><div class="score-ring"><div class="score-value"><strong>742</strong><small>de 1,000</small></div></div><span class="status ok">Bueno</span><p class="subtext">Confianza alta · Actualizado hoy</p></article><article class="panel"><div class="panel-head"><h2>Factores principales</h2><span class="status info">Modelo 0.1</span></div>${factor("badge-check", "Pagos puntuales", "Has pagado 11 de 12 cuotas a tiempo durante el último año.", "+")}${factor("piggy-bank", "Aportes constantes", "Registras aportes en cada uno de los últimos seis meses.", "+")}${factor("triangle-alert", "Margen mensual ajustado", "Tus obligaciones ocupan una proporción elevada del ingreso declarado.", "Por mejorar", true)}<div class="notice" style="margin-top:16px">Este score apoya la evaluación y no determina por sí solo la aprobación de un crédito. No revela las demás cooperativas vinculadas.</div></article></section>`,
  auditoria: () => pageWithTable("Auditoría", "Eventos sensibles registrados sin permitir su modificación ordinaria.", "Exportar evidencia", "download", auditTable())
};

function metric(icon, label, value, note) { return `<article class="metric"><div class="metric-head"><span>${label}</span><span class="metric-icon"><i data-lucide="${icon}"></i></span></div><strong>${value}</strong><small class="good">${note}</small></article>`; }
function task(icon, title, area, time) { return `<div class="task"><span class="task-icon"><i data-lucide="${icon}"></i></span><div><strong>${title}</strong><small>${area}</small></div><time>${time}</time></div>`; }
function person(initials, name, detail) { return `<div class="person"><span class="avatar">${initials}</span><div><strong>${name}</strong><small>${detail}</small></div></div>`; }
function pageWithTable(title, subtitle, action, icon, table) { return `<section class="page-head"><div><span class="eyebrow">Operaciones</span><h1>${title}</h1><p class="subtext">${subtitle}</p></div><button class="button action" data-message="${action}: función representada en la maqueta"><i data-lucide="${icon}"></i>${action}</button></section><div class="toolbar"><label class="search"><i data-lucide="search"></i><input aria-label="Buscar" placeholder="Buscar por nombre, número o documento"></label><select aria-label="Filtrar estado"><option>Todos los estados</option><option>Activo</option><option>Pendiente</option></select></div><article class="panel">${table}</article>`; }
function loansTable(showActions = false) { return `<div class="table-wrap"><table><thead><tr><th>Socio</th><th>Solicitud</th><th>Monto</th><th>Estado</th>${showActions ? "<th>Acción</th>" : ""}</tr></thead><tbody><tr><td>${person("LM", "Lucía Martínez", "HZ-004812")}</td><td>PR-2026-0184</td><td>RD$ 80,000</td><td><span class="status warn">En análisis</span></td>${showActions ? actionCell("Revisar") : ""}</tr><tr><td>${person("CR", "Carlos Ramírez", "HZ-003117")}</td><td>PR-2026-0182</td><td>RD$ 145,000</td><td><span class="status info">Información</span></td>${showActions ? actionCell("Revisar") : ""}</tr><tr><td>${person("AS", "Ana Santos", "HZ-005203")}</td><td>PR-2026-0179</td><td>RD$ 42,000</td><td><span class="status ok">Aprobada</span></td>${showActions ? actionCell("Abrir") : ""}</tr></tbody></table></div>`; }
function membersTable() { return `<div class="table-wrap"><table><thead><tr><th>Socio</th><th>Ingreso</th><th>Estado</th><th>Última actividad</th><th>Acción</th></tr></thead><tbody><tr><td>${person("LM", "Lucía Martínez", "HZ-004812")}</td><td>14 mar. 2021</td><td><span class="status ok">Activa</span></td><td>Hoy, 9:42</td>${actionCell("Abrir")}</tr><tr><td>${person("JG", "José García", "HZ-005341")}</td><td>22 sep. 2026</td><td><span class="status warn">En revisión</span></td><td>Ayer, 16:18</td>${actionCell("Revisar")}</tr><tr><td>${person("MR", "María Rodríguez", "HZ-005338")}</td><td>20 sep. 2026</td><td><span class="status info">Corrección</span></td><td>20 sep., 11:03</td>${actionCell("Abrir")}</tr></tbody></table></div>`; }
function savingsTable() { return `<div class="table-wrap"><table><thead><tr><th>Socio</th><th>Cuenta</th><th>Saldo total</th><th>Disponible</th><th>Estado</th></tr></thead><tbody><tr><td>${person("LM", "Lucía Martínez", "HZ-004812")}</td><td>AH-009184</td><td>RD$ 48,320.00</td><td>RD$ 43,320.00</td><td><span class="status ok">Activa</span></td></tr><tr><td>${person("CR", "Carlos Ramírez", "HZ-003117")}</td><td>AP-003726</td><td>RD$ 21,450.00</td><td>RD$ 21,450.00</td><td><span class="status ok">Activa</span></td></tr><tr><td>${person("AS", "Ana Santos", "HZ-005203")}</td><td>AH-010022</td><td>RD$ 7,800.00</td><td>RD$ 7,800.00</td><td><span class="status warn">Conciliación</span></td></tr></tbody></table></div>`; }
function auditTable() { return `<div class="table-wrap"><table><thead><tr><th>Fecha</th><th>Actor</th><th>Acción</th><th>Objeto</th><th>Resultado</th></tr></thead><tbody><tr><td>23 sep. 09:42</td><td>cajero.01</td><td>Confirmó depósito</td><td>MV-018822</td><td><span class="status ok">Exitoso</span></td></tr><tr><td>23 sep. 09:31</td><td>analista.02</td><td>Consultó score</td><td>HZ-004812</td><td><span class="status ok">Autorizado</span></td></tr><tr><td>23 sep. 09:04</td><td>usuario.18</td><td>Consultó membresía</td><td>PR-005117</td><td><span class="status bad">Denegado</span></td></tr></tbody></table></div>`; }
function factor(icon, title, detail, value, negative = false) { return `<div class="factor ${negative ? "negative" : ""}"><i data-lucide="${icon}"></i><div><strong>${title}</strong><small>${detail}</small></div><b>${value}</b></div>`; }
function actionCell(label) { return `<td><button class="button ghost small action" data-message="${label}: expediente ficticio abierto">${label}</button></td>`; }

const main = document.querySelector("#mainContent");
const sidebar = document.querySelector("#sidebar");
const scrim = document.querySelector("#scrim");
const toast = document.querySelector("#toast");

function render(view) {
  main.innerHTML = views[view]();
  document.querySelectorAll(".nav-item").forEach((item) => item.classList.toggle("is-active", item.dataset.view === view));
  if (window.lucide) window.lucide.createIcons();
  window.scrollTo({ top: 0, behavior: "instant" });
  main.focus({ preventScroll: true });
  closeMenu();
}
function showToast(message) { toast.textContent = message; toast.classList.add("is-visible"); window.clearTimeout(showToast.timer); showToast.timer = window.setTimeout(() => toast.classList.remove("is-visible"), 2600); }
function closeMenu() { sidebar.classList.remove("is-open"); scrim.classList.remove("is-visible"); }

document.addEventListener("click", (event) => {
  const viewLink = event.target.closest("[data-view]");
  if (viewLink) { event.preventDefault(); render(viewLink.dataset.view); }
  const action = event.target.closest(".action");
  if (action) showToast(action.dataset.message);
});
document.querySelector("#menuButton").addEventListener("click", () => { sidebar.classList.add("is-open"); scrim.classList.add("is-visible"); });
scrim.addEventListener("click", closeMenu);
render("inicio");