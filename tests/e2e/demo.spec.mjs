import { expect } from '@playwright/test';
import { test } from './fixture.mjs';

async function openDemoJobs(page, site, email = 'demo@estudiolumen.test') {
    await page.goto(new URL('/login.php', site.url).href);
    await page.getByLabel('Correo electrónico registrado').fill(email);
    await page.getByLabel('Contraseña', { exact: true }).fill('12345');
    await page.getByRole('button', { name: 'Iniciar sesión' }).click();
    await page.getByRole('navigation', { name: 'Navegación principal' })
        .getByRole('link', { name: 'Mis trabajos' }).click();
}

test('la carga manual crea dos trabajos demo una sola vez', async ({ page, site }) => {
    await page.goto(new URL('/servicios.php', site.url).href);
    await expect(page.getByRole('heading', { name: 'Retrato editorial demo' })).toHaveCount(0);
    await site.seedDemo();
    await site.seedDemo();
    await openDemoJobs(page, site);
    await expect(page.getByRole('article')).toHaveCount(2);
    await expect(page.getByText('Solicitado', { exact: true })).toBeVisible();
    await page.getByRole('link', { name: 'Elegir fotos' }).click();
    await expect(page.getByRole('checkbox')).toHaveCount(3);
});

test.describe('carga al desplegar', () => {
    test.use({ demoSeed: true });

    test('el despliegue prepara la galería y una cuenta sin trabajos', async ({ page, site }) => {
        await openDemoJobs(page, site);
        await expect(page.getByRole('article')).toHaveCount(2);
        await expect(page.getByRole('link', { name: 'Elegir fotos' })).toBeVisible();
        await page.getByRole('button', { name: 'Cerrar sesión' }).click();
        await openDemoJobs(page, site, 'visitante-demo@estudiolumen.test');
        await expect(page.getByText('Aún no tienes trabajos registrados.')).toBeVisible();
    });
});
