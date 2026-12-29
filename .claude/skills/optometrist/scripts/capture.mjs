#!/usr/bin/env node
// Screenshot one page of a product built on Starstrux, running locally and signed in through its local
// sign-in, or any public page (a reference) with --url. Run it with --help for the options.
//
//   node <this skill's folder>/scripts/capture.mjs --path /admin --out "$SHOTS/a.png"
//
// <this skill's folder> is .claude/skills/optometrist in Starstrux and
// vendor/boldlygrow/starstrux/.claude/skills/optometrist in a product.
//
// It prints one JSON line: the file, the engine, how long the run took, the page's final URL and its
// scroll width. One browser per run, closed before exit, so nothing is left running.
import { createRequire } from 'node:module';
import { join } from 'node:path';
import { pathToFileURL } from 'node:url';
import { parseArgs } from 'node:util';

const HELP = `Screenshot one page of a product built on Starstrux, running locally and signed in
through its local sign-in, or any public page (a reference) with --url.

  node capture.mjs --path /admin --out "$SHOTS/admin.png"
  node capture.mjs --url https://example.com/pricing --full --out "$SHOTS/reference.png"

Which page
  --path <path>         the product's page, after the base URL, e.g. /admin
  --url <url>           a public page instead, opened with no sign-in
  --base <url>          the running app      [$CAPTURE_BASE, default http://127.0.0.1:8000]

Signing in (only when --as or --as-selector is set)
  --login <path|url>    the sign-in page     [$CAPTURE_LOGIN, default /login]
  --as <text>           press the button or link there whose name contains this text, such as
                        a seeded person's name on a development sign-in    [$CAPTURE_AS]
  --as-selector <css>   press the element this selector finds instead    [$CAPTURE_AS_SELECTOR]
                        Either flag replaces both variables. --as=- captures signed out, whatever
                        the variables hold (--as '' does too): no sign-in, and a new browser with
                        no cookies, as every run has. A page list's "-" person passes it.

What to capture
  --out <file.png>      the PNG to write (required)
  --selector <css>      only this element, e.g. main
  --full                the whole page, not the first screen
  --width <px>          viewport width, default 1440
  --height <px>         viewport height, default 900
  --dark                dark mode (light by default)
  --remove <css>        delete what this selector finds before the capture, for a "fewer
                        items" option; repeat it for more selectors
  --engine <name>       chromium (default) or firefox
  -h, --help            this text

Example: a product serves on port 8080, and its development sign-in at /login lists the
seeded people by name:
  export CAPTURE_BASE=http://127.0.0.1:8080 CAPTURE_AS="Jordan Reyes"
  node capture.mjs --path /admin --full --out "$SHOTS/admin.png"

It warns when the page is wider than the window (it scrolls sideways). It needs Playwright
and its Chromium in the product: npm install --save-dev playwright, then
npx playwright install chromium-headless-shell.`;

class Stop extends Error {}

// Who a page list's person field, or --as, names to open a page signed out: a dash, which no one is
// called, where an empty field means $CAPTURE_AS.
const SIGNED_OUT = '-';

function options() {
    let parsed;
    try {
        parsed = parseArgs({
            options: {
                path: { type: 'string' },
                url: { type: 'string' },
                base: { type: 'string' },
                login: { type: 'string' },
                as: { type: 'string' },
                'as-selector': { type: 'string' },
                out: { type: 'string' },
                selector: { type: 'string' },
                full: { type: 'boolean' },
                width: { type: 'string' },
                height: { type: 'string' },
                dark: { type: 'boolean' },
                remove: { type: 'string', multiple: true },
                engine: { type: 'string' },
                help: { type: 'boolean', short: 'h' },
            },
        });
    } catch (error) {
        throw new Stop(`${error.message}\nRun with --help for the options.`);
    }

    const v = parsed.values;
    if (v.help) {
        console.log(HELP);
        process.exit(0);
    }

    const env = process.env;
    // A sign-in flag on the command line replaces both variables, so --as=- (or --as '') signs nobody in.
    const flagged = v.as !== undefined || v['as-selector'] !== undefined;
    const signedOut = (flagged ? v.as : env.CAPTURE_AS) === SIGNED_OUT;
    const o = {
        path: v.path,
        url: v.url,
        base: (v.base || env.CAPTURE_BASE || 'http://127.0.0.1:8000').replace(/\/+$/, ''),
        login: v.login || env.CAPTURE_LOGIN || '/login',
        as: signedOut ? '' : (flagged ? v.as : env.CAPTURE_AS),
        asSelector: signedOut ? undefined : (flagged ? v['as-selector'] : env.CAPTURE_AS_SELECTOR),
        out: v.out,
        selector: v.selector,
        full: Boolean(v.full),
        width: Number(v.width ?? 1440),
        height: Number(v.height ?? 900),
        dark: Boolean(v.dark),
        remove: v.remove ?? [],
        engine: v.engine ?? 'chromium',
    };

    if (!o.out || (!o.path && !o.url)) {
        throw new Stop('Pass --path (or --url) and --out. Run with --help for the options.');
    }
    if (o.path && o.url) {
        throw new Stop('Pass --path or --url, not both.');
    }
    for (const [name, value] of [['width', o.width], ['height', o.height]]) {
        if (!Number.isInteger(value) || value < 1) {
            throw new Stop(`--${name} is a whole number of CSS pixels.`);
        }
    }
    if (!['chromium', 'firefox'].includes(o.engine)) {
        throw new Stop('--engine is chromium or firefox.');
    }
    return o;
}

const slashed = (path) => `/${path.replace(/^\/+/, '')}`;
const absolute = (o, path) => (/^https?:\/\//.test(path) ? path : `${o.base}${slashed(path)}`);

// Playwright resolves from this file's folder upward, which reaches the product's node_modules when the
// script sits in vendor/. A symlinked package (a Composer path repository) resolves to its real folder
// instead, so fall back to the folder the command runs in.
async function playwright() {
    let module;
    try {
        module = await import('playwright');
    } catch {
        try {
            const require = createRequire(join(process.cwd(), 'package.json'));
            module = await import(pathToFileURL(require.resolve('playwright')).href);
        } catch {
            throw new Stop("Playwright isn't installed where this script can find it. In the product, run "
                + 'npm install --save-dev playwright, then npx playwright install chromium-headless-shell, '
                + 'and run the script from the product\'s folder.');
        }
    }
    return module.chromium ? module : module.default;
}

async function signIn(page, o) {
    await page.goto(absolute(o, o.login));
    const loginPath = new URL(page.url()).pathname;
    const target = o.asSelector
        ? page.locator(o.asSelector)
        : page.getByRole('button', { name: o.as }).or(page.getByRole('link', { name: o.as }));

    try {
        await target.first().click({ timeout: 10000 });
    } catch {
        const names = await page.locator('button, a[href], [role="button"]').evaluateAll((elements) =>
            elements.map((el) => (el.innerText || el.getAttribute('aria-label') || '').trim().replace(/\s+/g, ' '))
                .filter(Boolean));
        const asked = o.asSelector ? `--as-selector ${o.asSelector}` : `--as "${o.as}"`;
        throw new Stop(`Nothing to press for ${asked} on ${page.url()}. `
            + `Its buttons and links: ${names.slice(0, 20).join(' | ') || 'none'}`);
    }

    try {
        await page.waitForURL((url) => url.pathname !== loginPath, { timeout: 15000 });
    } catch {
        throw new Stop(`Pressed it, but stayed on the sign-in page (${page.url()}).`);
    }
}

async function capture(o) {
    const { chromium, firefox } = await playwright();
    const started = Date.now();
    const browser = await (o.engine === 'firefox' ? firefox : chromium).launch();

    try {
        const context = await browser.newContext({
            viewport: { width: o.width, height: o.height },
            deviceScaleFactor: 1,
            colorScheme: o.dark ? 'dark' : 'light',
            reducedMotion: 'reduce',
        });
        const page = await context.newPage();

        if (o.url) {
            await page.goto(o.url, { waitUntil: 'networkidle' });
            await page.evaluate(() => document.fonts.ready);
        } else {
            if (o.as || o.asSelector) {
                await signIn(page, o);
            }

            await page.goto(absolute(o, o.path), { waitUntil: 'networkidle' });
            // Web fonts and Livewire's first render settle after network idle.
            await page.evaluate(() => document.fonts.ready);

            // Starstrux's app layout sets the mode from the signed-in person's saved ui_mode, not the browser,
            // so set it on the page itself, as the mode switch does, without changing anyone's data.
            await page.evaluate((dark) => document.documentElement.classList.toggle('dark', dark), o.dark);

            const loginPath = new URL(absolute(o, o.login)).pathname;
            if (new URL(page.url()).pathname === loginPath && slashed(o.path) !== loginPath) {
                console.error('warning: the page sent the browser to the sign-in page; set --as or CAPTURE_AS');
            }
        }

        const removed = {};
        for (const selector of o.remove) {
            removed[selector] = await page.locator(selector).evaluateAll((elements) => {
                elements.forEach((el) => el.remove());
                return elements.length;
            });
            if (removed[selector] === 0) {
                console.error(`warning: --remove ${selector} found nothing`);
            }
        }

        if (o.full && !o.selector) {
            // Starstrux's app layout scrolls inside <main>, not the window, so a full-page screenshot stops at
            // the first screen. Grow the viewport by however much the tallest scrolling panel overflows.
            const overflow = await page.evaluate(() =>
                Math.max(0, ...[...document.querySelectorAll('*')].map((el) => el.scrollHeight - el.clientHeight)
                    .filter((extra) => extra > 0 && extra < 50000)));
            if (overflow > 0) {
                await page.setViewportSize({ width: o.width, height: o.height + overflow });
            }
        }
        await page.waitForTimeout(300);

        // A page wider than the window scrolls sideways, which a screenshot only shows as a wider image.
        // Hidden content counts (an invisible tooltip still takes layout), so report it on every capture.
        const scrollWidth = await page.evaluate(() => document.documentElement.scrollWidth);
        if (scrollWidth > o.width) {
            console.error(`warning: the page is ${scrollWidth}px wide in a ${o.width}px window, so it scrolls sideways`);
        }

        const target = o.selector ? page.locator(o.selector).first() : page;
        await target.screenshot({ path: o.out, fullPage: o.selector ? undefined : o.full, animations: 'disabled' });

        console.log(JSON.stringify({
            out: o.out,
            engine: o.engine,
            ms: Date.now() - started,
            url: page.url(),
            scrollWidth,
            ...(o.remove.length ? { removed } : {}),
        }));
    } finally {
        await browser.close();
    }
}

try {
    await capture(options());
} catch (error) {
    console.error(error instanceof Stop ? error.message : error);
    process.exitCode = error instanceof Stop ? 2 : 1;
}
