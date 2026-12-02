import { defineConfig, devices } from '@playwright/test';

export default defineConfig({
    testDir: './tests/e2e',
    timeout: 90_000,
    reporter: [['list'], ['html', { open: 'never' }]],
    projects: [{
        name: 'chromium',
        use: {
            ...devices['Desktop Chrome'],
            viewport: { width: 1440, height: 1000 },
            screenshot: 'only-on-failure',
            trace: 'retain-on-failure',
        },
    }],
});
