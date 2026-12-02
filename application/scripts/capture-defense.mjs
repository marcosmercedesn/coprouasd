import { chromium } from '@playwright/test';
import { mkdir } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
import assert from 'node:assert/strict';

const demo = 'http://127.0.0.1:8078';
const password = process.env.DEFENSE_DEMO_PASSWORD;
assert(password, 'Configura DEFENSE_DEMO_PASSWORD para la instancia desechable de la defensa.');
const directory = new URL('../../docs/images/defensa/', import.meta.url);
await mkdir(directory, { recursive: true });

const browser = await chromium.launch();
try {
  async function login(email) {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, colorScheme: 'light' });
    const page = await context.newPage();
    await page.goto(`${demo}/acceso`);
    await page.getByLabel('Correo electrónico').fill(email);
    await page.getByLabel('Contraseña').fill(password);
    await page.getByRole('button', { name: 'Iniciar sesión' }).click();
    await page.waitForURL('**/dashboard');
    return page;
  }

  async function open(page, path) {
    const response = await page.goto(`${demo}${path}`);
    assert(response?.ok(), `${path}: HTTP ${response?.status()}`);
  }

  async function capture(locator, file) {
    await locator.screenshot({ path: fileURLToPath(new URL(`${file}.png`, directory)), animations: 'disabled' });
  }

  function panel(page, title) {
    return page.getByRole('heading', { name: title, exact: true }).locator('xpath=ancestor::section[1]');
  }

  const admin = await login('admin@horizonte.test');
  await capture(admin, '01-horizonte');
  const progreso = await login('admin@progreso.test');
  await progreso.getByText('Cooperativa Progreso', { exact: true }).first().waitFor();
  await capture(progreso, '02-progreso');
  const officer = await login('credito@horizonte.test');
  const cashier = await login('caja@horizonte.test');
  const member = await login('socio1@horizonte.test');

  await open(admin, '/socios');
  await admin.getByRole('button', { name: 'Nueva afiliación' }).click();
  await capture(panel(admin, 'Nueva solicitud de afiliación'), '09-afiliacion');

  await open(officer, '/prestamos');
  await officer.getByRole('row').filter({ hasText: 'En evaluación' }).first().getByRole('link', { name: /Ver solicitud/ }).click();
  const application = new URL(officer.url()).pathname;
  await officer.getByLabel(/^Evaluación:/).fill('Evaluación académica: verificados ingresos, capacidad y obligaciones.');
  await officer.getByRole('button', { name: 'Enviar evaluación' }).click();
  await officer.getByText('Pendiente de decisión', { exact: true }).waitFor();

  await open(admin, application);
  await admin.getByRole('button', { name: 'Aprobar solicitud' }).waitFor();
  await capture(panel(admin, 'Próximo paso'), '03-aprobacion');
  await admin.getByLabel('Motivo de la decisión').fill('Aprobación de ejemplo. Capacidad y condiciones verificadas.');
  await admin.getByRole('button', { name: 'Aprobar solicitud' }).click();
  await admin.getByText('Pendiente de desembolso', { exact: true }).waitFor();
  await capture(panel(admin, 'Condiciones de la solicitud').getByText('Pendiente de desembolso', { exact: true }), '10-estado-aprobado');

  await open(cashier, application);
  await cashier.getByRole('button', { name: 'Confirmar desembolso' }).waitFor();
  await capture(cashier.getByRole('button', { name: 'Confirmar desembolso' }), '04-caja');
  await cashier.getByRole('button', { name: 'Confirmar desembolso' }).click();
  const loanLink = cashier.getByRole('link', { name: 'Ver préstamo desembolsado' });
  await loanLink.waitFor();
  await loanLink.click();
  await capture(cashier.getByLabel('Tipo de pago').locator('xpath=ancestor::form[1]'), '05-cobros');

  await open(cashier, '/ahorros');
  await capture(cashier.getByRole('heading', { name: 'Registrar depósito' }).locator('xpath=ancestor::form[1]'), '06-deposito');
  await cashier.getByRole('link', { name: /^Gestionar retiros de la cuenta/ }).first().click();
  await capture(panel(cashier, 'Registrar retiro'), '07-retiro');

  await open(member, '/socios');
  await member.getByRole('link', { name: /^Ver ficha/ }).click();
  await member.getByRole('link', { name: 'Desvinculación del socio' }).click();
  const departure = new URL(member.url()).pathname;
  await member.getByLabel('Motivo de la solicitud').fill('Solicitud ficticia para la defensa académica.');
  await member.getByRole('button', { name: 'Solicitar desvinculación' }).click();
  await member.getByText('Pendiente', { exact: true }).waitFor();
  await open(admin, departure);
  await admin.getByText('La aprobación está bloqueada:', { exact: true }).waitFor();
  await capture(panel(admin, 'Historial de solicitudes'), '08-baja');
  console.log('Diez capturas de la instancia desechable: paneles, crédito, cobros, ahorros, afiliación y baja.');
} finally {
  await browser.close();
}
