import { defineConfig, devices } from '@playwright/test';

// STRUX_BROWSER_PORT lets two checkouts run their browser tests at once without one serving the other's files.
const port = Number(process.env.STRUX_BROWSER_PORT || 8765);

// The browser tests: each spec opens a fixture page that tests/Browser/RenderFixturesTest.php rendered, served from the
// repository root so the page can load Livewire's CSP build from vendor/ under a strict Content Security Policy.
export default defineConfig({
    testDir: 'tests/Browser',
    testMatch: '**/*.spec.js',
    fullyParallel: true,
    reporter: [['list']],
    use: {
        baseURL: `http://127.0.0.1:${port}`,
        ...devices['Desktop Chrome'],
        viewport: { width: 1280, height: 800 },
    },
    webServer: {
        command: `php -S 127.0.0.1:${port} -t .`,
        url: `http://127.0.0.1:${port}/tests/Browser/build/app.css`,
        reuseExistingServer: false,
        timeout: 20_000,
        stdout: 'ignore',
        stderr: 'ignore',
    },
});
