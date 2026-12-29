import { test, expect } from '@playwright/test';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

// The skills' page-list scripts (the optometrist's render-app.sh and capture.mjs, design-review's surface-scan.mjs)
// against a two-page app in tests/Browser/page-list/, with CAPTURE_AS set: a "-" person opens its page signed out,
// so the sign-in page is captured rather than the dashboard it sends a signed-in person to.
const list = 'tests/Browser/page-list/pages.txt';
const run = (command, args, base) => spawnSync(command, args, {
    encoding: 'utf8',
    env: { ...process.env, CAPTURE_BASE: `${base}/tests/Browser/page-list`, CAPTURE_LOGIN: '/login.php', CAPTURE_AS: 'Dana Ruiz', RENDER_MODES: 'light' },
});
const path = (url) => new URL(url).pathname.split('/').pop();

test.describe('page lists', () => {
    test.setTimeout(90_000);

    test('render-app.sh and capture.mjs open a "-" page signed out, whatever CAPTURE_AS holds', async ({ baseURL }) => {
        const out = mkdtempSync(join(tmpdir(), 'strux-page-list-'));
        try {
            const result = run('bash', ['.claude/skills/optometrist/scripts/render-app.sh', list, out], baseURL);
            expect(result.status, result.stderr).toBe(0);
            const line = (name) => JSON.parse(readFileSync(join(out, 'light', `${name}.json`), 'utf8').trim().split('\n').pop());
            expect(path(line('dashboard').url)).toBe('dashboard.php');
            expect(path(line('sign-in').url)).toBe('login.php');

            // capture.mjs on its own: --as=- replaces CAPTURE_AS
            const one = run('node', ['.claude/skills/optometrist/scripts/capture.mjs', '--path', '/login.php', '--as=-', '--out', join(out, 'one.png')], baseURL);
            expect(one.status, one.stderr).toBe(0);
            expect(path(JSON.parse(one.stdout.trim()).url)).toBe('login.php');
        } finally {
            rmSync(out, { recursive: true, force: true });
        }
    });

    test('surface-scan.mjs opens a "-" page in a context of its own, signed out', async ({ baseURL }) => {
        const result = run('node', ['.claude/skills/design-review/scripts/surface-scan.mjs', '--pages', list, '--modes', 'light'], baseURL);
        expect(result.status, result.stderr).not.toBe(2);
        const pages = JSON.parse(result.stdout).pages;
        expect(pages.map((p) => [p.name, path(p.url), p.signedOut ?? false])).toEqual([
            ['dashboard', 'dashboard.php', false],
            ['sign-in', 'login.php', true],
        ]);
    });
});
