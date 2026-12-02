import { execFile } from 'node:child_process';
import { randomUUID } from 'node:crypto';
import { fileURLToPath } from 'node:url';
import { promisify } from 'node:util';
import { expect, test as base } from '@playwright/test';

const exec = promisify(execFile);
const root = fileURLToPath(new URL('../../', import.meta.url));

export const studio = { email: 'estudio-e2e@example.test', password: 'Lumen-E2E-2026!' };

export const test = base.extend({
    demoSeed: [false, { option: true }],
    site: [async ({ demoSeed }, use) => {
        const project = `lumen-e2e-${randomUUID().slice(0, 8)}`;
        const compose = (...args) => exec('docker', [
            'compose', '-p', project, '-f', 'compose.yaml', '-f', 'tests/e2e/compose.yaml', ...args,
        ], {
            cwd: root,
            env: {
                ...process.env,
                COMPOSE_DISABLE_ENV_FILE: '1',
                COMPOSE_PROFILES: '',
                ESTUDIO_EMAIL: studio.email,
                ESTUDIO_PASSWORD: studio.password,
                SESSION_SECURE: '0',
                DEMO_SEED: demoSeed ? '1' : '0',
                DEMO_CLIENT_PASSWORD: '12345',
            },
            timeout: 180_000,
        });

        async function address() {
            const { stdout } = await compose('port', 'app', '80');
            const host = stdout.trim();
            expect(host).toMatch(/^127\.0\.0\.1:\d+$/);
            const url = `http://${host}`;
            await expect.poll(async () => {
                try {
                    const response = await fetch(`${url}/servicios.php`, { signal: AbortSignal.timeout(1500) });
                    return response.ok;
                } catch {
                    return false;
                }
            }, { timeout: 25_000, message: 'Apache responde desde el puerto aislado' }).toBe(true);
            return url;
        }

        try {
            await compose('up', '-d', '--build', 'app');
            await use({
                url: await address(),
                async seedDemo() {
                    await compose('exec', '-T', '--user', 'www-data', 'app', 'php', 'app/demo.php');
                },
                async recreate() {
                    await compose('up', '-d', '--force-recreate', 'app');
                    return address();
                },
            });
        } finally {
            await compose('down', '--volumes', '--rmi', 'local');
        }
    }, { timeout: 215_000 }],
});
