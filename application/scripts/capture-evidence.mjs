import { chromium } from '@playwright/test';
import { mkdir } from 'node:fs/promises';
import { resolve } from 'node:path';

const baseUrl = process.env.APP_URL ?? 'http://localhost:8000';
const outputDirectory = resolve('../docs/images/sistema');
const desktopViewport = { width: 1440, height: 900 };
const mobileViewport = { width: 390, height: 844 };

const pages = [
    ['01-dashboard.png', '/dashboard'],
    ['02-socios.png', '/socios'],
    ['03-ahorros.png', '/ahorros'],
    ['04-prestamos.png', '/prestamos'],
    ['05-score.png', '/score'],
    ['06-documentos.png', '/documentos'],
    ['07-reportes.png', '/reportes'],
    ['08-auditoria.png', '/auditoria'],
    ['09-usuarios.png', '/usuarios'],
];

async function assertViewport(page, expected) {
    const actual = await page.evaluate(() => ({ width: innerWidth, height: innerHeight }));

    if (actual.width !== expected.width || actual.height !== expected.height) {
        throw new Error(`Viewport inválido: ${actual.width}x${actual.height}; esperado ${expected.width}x${expected.height}`);
    }
}

async function capture(page, filename, path, viewport) {
    await page.goto(`${baseUrl}${path}`, { waitUntil: 'networkidle' });
    await assertViewport(page, viewport);
    await page.screenshot({ path: resolve(outputDirectory, filename), fullPage: false });
    console.log(`${filename}: ${viewport.width}x${viewport.height} CSS`);
}

await mkdir(outputDirectory, { recursive: true });

const browser = await chromium.launch({ headless: true });

try {
    const desktop = await browser.newContext({
        viewport: desktopViewport,
        deviceScaleFactor: 1,
        colorScheme: 'light',
    });
    const page = await desktop.newPage();

    await capture(page, '00-acceso.png', '/acceso', desktopViewport);
    await page.getByLabel('Correo electrónico').fill('admin@horizonte.test');
    await page.getByLabel('Contraseña').fill('Orcodom2026!');
    await page.locator('form').evaluate((form) => form.requestSubmit());
    await page.waitForURL('**/dashboard');

    for (const [filename, path] of pages) {
        await capture(page, filename, path, desktopViewport);
    }

    await desktop.close();

    const mobile = await browser.newContext({
        viewport: mobileViewport,
        deviceScaleFactor: 1,
        colorScheme: 'light',
    });
    const mobilePage = await mobile.newPage();
    await mobilePage.goto(`${baseUrl}/acceso`, { waitUntil: 'networkidle' });
    await mobilePage.getByLabel('Correo electrónico').fill('admin@horizonte.test');
    await mobilePage.getByLabel('Contraseña').fill('Orcodom2026!');
    await mobilePage.locator('form').evaluate((form) => form.requestSubmit());
    await mobilePage.waitForURL('**/dashboard');
    await capture(mobilePage, '10-dashboard-movil.png', '/dashboard', mobileViewport);
    await mobile.close();
} finally {
    await browser.close();
}