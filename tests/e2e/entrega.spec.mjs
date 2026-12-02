import { readFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
import { expect } from '@playwright/test';
import { unzipSync } from 'fflate';
import { studio, test } from './fixture.mjs';

const photos = ['retrato.jpg', 'arquitectura.jpg', 'boda.jpg'];
const chosen = photos.slice(0, 2);
const asset = name => fileURLToPath(new URL(`../../public/assets/${name}`, import.meta.url));
const owner = { name: 'Cliente E2E titular', email: 'titular@example.test', password: 'Lumen-E2E-cliente-1!' };
const other = { name: 'Cliente E2E invitado', email: 'invitado@example.test', password: 'Lumen-E2E-cliente-2!' };

async function register(page, { name, email, password }) {
    await page.getByLabel('Nombre completo').fill(name);
    await page.getByLabel('Correo electrónico', { exact: true }).fill(email);
    await page.getByLabel('Contraseña', { exact: true }).fill(password);
    await page.getByLabel('Confirmación de contraseña', { exact: true }).fill(password);
    await page.getByRole('button', { name: 'Crear cuenta' }).click();
    await expect(page.getByRole('status')).toHaveText('Tu cuenta está lista. Ya puedes iniciar sesión.');
}

async function signIn(page, { email, password }) {
    await page.getByLabel('Correo electrónico registrado').fill(email);
    await page.getByLabel('Contraseña', { exact: true }).fill(password);
    await page.getByRole('button', { name: 'Iniciar sesión' }).click();
    await expect(page.getByRole('button', { name: 'Cerrar sesión' })).toBeVisible();
}

async function signOut(page) {
    await page.getByRole('button', { name: 'Cerrar sesión' }).click();
    await expect(page.getByRole('heading', { name: /La luz que revela lo invisible/ })).toBeVisible();
}

function myJobs(page) {
    return page.getByRole('navigation', { name: 'Navegación principal' }).getByRole('link', { name: 'Mis trabajos' });
}

async function checkMobileFit(page) {
    const desktop = page.viewportSize();
    try {
        await page.setViewportSize({ width: 390, height: 844 });
        await expect.poll(() => page.evaluate(() => {
            const root = document.documentElement;
            return root.scrollWidth <= root.clientWidth;
        })).toBe(true);
    } finally {
        await page.setViewportSize(desktop);
    }
}

async function downloadZip(page, link, folio) {
    const [download] = await Promise.all([page.waitForEvent('download'), link.click()]);
    expect(download.suggestedFilename()).toBe(`Estudio-Lumen-${folio}.zip`);
    return download;
}

test('del registro a la entrega de dos fotos con acceso privado y persistencia', async ({ page, site }, testInfo) => {
    let base = site.url;
    const visit = pathname => page.goto(new URL(pathname, base).href);
    let folio;
    let galleryPath;
    let photoPath;
    let downloadPath;
    let originalZip;

    await test.step('El visitante se registra y confirma una solicitud', async () => {
        await visit('/');
        await page.getByRole('link', { name: 'Ver servicios' }).click();
        await page.getByRole('link', { name: 'Solicitar Sesión individual' }).click();
        await expect(page).toHaveURL(/\/login\.php\?continuar=solicitud&servicio=\d+$/);
        await page.getByRole('link', { name: 'Crear cuenta' }).click();
        await register(page, owner);
        await signIn(page, owner);

        await expect(page.getByRole('radio', { name: /Sesión individual/ })).toBeChecked();
        await page.getByRole('radio', { name: /Paquete digital/ }).check();
        await page.getByRole('radio', { name: 'Color', exact: true }).check();
        await expect(page.locator('[data-summary-for="formato"]')).toHaveText('Color');
        await page.getByRole('radio', { name: 'Blanco y negro' }).check();
        await expect(page.locator('[data-summary-for="formato"]')).toHaveText('Blanco y negro');
        await page.getByLabel(/Comparte fechas tentativas/).fill('Prueba de aceptación con Playwright');
        await page.getByRole('button', { name: 'Confirmar solicitud' }).click();

        const job = page.getByRole('article').filter({ hasText: 'Sesión individual' });
        await expect(job.getByText('Solicitado', { exact: true })).toBeVisible();
        await expect(job.getByRole('link', { name: /Elegir fotos|Descargar ZIP/ })).toHaveCount(0);
        folio = (await job.innerText()).match(/LUM-\d+/)[0];
    });

    await test.step('El estudio carga y publica tres fotos', async () => {
        await signOut(page);
        await visit('/login.php');
        await signIn(page, studio);
        await page.getByRole('article').filter({ hasText: folio }).getByRole('link', { name: 'Abrir detalle' }).click();
        await expect(page.getByRole('button', { name: 'Publicar galería' })).toHaveCount(0);
        await page.getByLabel('Fotos de la galería').setInputFiles(photos.map(asset));
        await page.getByRole('button', { name: 'Cargar fotos', exact: true }).click();
        await expect(page.getByRole('heading', { name: 'Fotos de la galería · 3' })).toBeVisible();
        await expect(page.getByText('Solicitado', { exact: true })).toBeVisible();
        await checkMobileFit(page);
        photoPath = await page.getByRole('link', { name: `Abrir ${chosen[0]}` }).getAttribute('href');
        await page.getByRole('button', { name: 'Publicar galería' }).click();
        await expect(page.getByText('En selección', { exact: true })).toBeVisible();
    });

    await test.step('El cliente elige dos fotos y la selección queda cerrada', async () => {
        await signOut(page);
        await visit('/login.php');
        await signIn(page, owner);
        await myJobs(page).click();
        const openGallery = page.getByRole('link', { name: 'Elegir fotos' });
        galleryPath = await openGallery.getAttribute('href');
        await openGallery.click();
        await expect(page.getByRole('checkbox')).toHaveCount(3);
        await checkMobileFit(page);
        await page.getByRole('button', { name: 'Confirmar selección' }).click();
        await expect(page.getByRole('alert')).toHaveText('Selecciona al menos una foto de esta galería.');

        const counter = page.locator('[data-selection-count]');
        await expect(counter).toHaveText('0');
        for (const name of chosen) await page.getByRole('checkbox', { name }).check();
        await expect(counter).toHaveText('2');
        await page.getByRole('checkbox', { name: chosen[0] }).uncheck();
        await expect(counter).toHaveText('1');
        await page.getByRole('checkbox', { name: chosen[0] }).check();
        await expect(counter).toHaveText('2');
        await page.getByRole('button', { name: 'Confirmar selección' }).click();
        await expect(page.getByText('Selección confirmada', { exact: true })).toBeVisible();
        await page.reload();
        await expect(page.getByRole('checkbox')).toHaveCount(0);
        await expect(page.getByText('Elegida', { exact: true })).toHaveCount(2);
    });

    await test.step('El estudio genera la entrega y el cliente descarga el ZIP real', async () => {
        await signOut(page);
        await visit('/login.php');
        await signIn(page, studio);
        await page.getByRole('article').filter({ hasText: folio }).getByRole('link', { name: 'Abrir detalle' }).click();
        await expect(page.getByRole('heading', { name: 'Fotos elegidas · 2' })).toBeVisible();
        await expect(page.getByText(photos[2], { exact: true })).toHaveCount(0);
        await page.getByRole('button', { name: 'Generar entrega' }).click();
        await expect(page.getByText('Listo', { exact: true })).toBeVisible();

        await signOut(page);
        await visit('/login.php');
        await signIn(page, owner);
        await myJobs(page).click();
        const link = page.getByRole('article').filter({ hasText: folio }).getByRole('link', { name: 'Descargar ZIP' });
        downloadPath = await link.getAttribute('href');
        const download = await downloadZip(page, link, folio);
        const zipPath = testInfo.outputPath(download.suggestedFilename());
        await download.saveAs(zipPath);
        originalZip = await readFile(zipPath);
        const names = [];
        const entries = unzipSync(originalZip, { filter: file => {
            names.push(file.name);
            return true;
        } });
        expect(names.sort()).toEqual([...chosen].sort());
        for (const name of chosen) {
            expect(Buffer.from(entries[name]).equals(await readFile(asset(name))), name).toBe(true);
        }
        await testInfo.attach('Entrega descargada', { path: zipPath, contentType: 'application/zip' });
    });

    await test.step('Otra cuenta y los visitantes quedan fuera de las tres URL privadas', async () => {
        await signOut(page);
        await visit('/registro.php');
        await register(page, other);
        await signIn(page, other);
        await myJobs(page).click();
        await expect(page.getByText('Aún no tienes trabajos registrados.')).toBeVisible();
        for (const route of [galleryPath, photoPath, downloadPath]) {
            expect((await visit(route)).status()).toBe(404);
            await expect(page.getByRole('heading', { name: 'Registro no disponible' })).toBeVisible();
        }
        await signOut(page);
        for (const route of [galleryPath, photoPath, downloadPath]) {
            await visit(route);
            await expect(page.getByRole('heading', { name: 'Acceso al portal' })).toBeVisible();
        }
    });

    await test.step('El trabajo, la galería y el ZIP sobreviven a recrear el contenedor', async () => {
        base = await site.recreate();
        await visit('/login.php');
        await signIn(page, owner);
        await myJobs(page).click();
        const job = page.getByRole('article').filter({ hasText: folio });
        await expect(job.getByText('Listo', { exact: true })).toBeVisible();
        const download = await downloadZip(page, job.getByRole('link', { name: 'Descargar ZIP' }), folio);
        expect((await readFile(await download.path())).equals(originalZip)).toBe(true);
        await job.getByRole('link', { name: 'Ver galería' }).click();
        await expect(page.getByText('Elegida', { exact: true })).toHaveCount(2);
        for (const name of photos) {
            const image = page.getByRole('img', { name, exact: true });
            await image.scrollIntoViewIfNeeded();
            await expect(image).toHaveJSProperty('complete', true);
            await expect.poll(() => image.evaluate(img => img.naturalWidth)).toBeGreaterThan(0);
        }
    });
});
