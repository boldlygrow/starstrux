#!/usr/bin/env node
// Captures the documentation's screenshots: every component in docs/components/, in light and dark mode, from the
// examples in its docblock, written to docs/images/components/<page>-light.webp and -dark.webp; then regenerates the
// component reference, which shows them.
//
//   npm run docs:screenshots                    every component, and the docs home page's picture
//   npm run docs:screenshots -- button card     only these pages (docs/components/<page>.mdx), or `home`
//
// 1. tests/Browser/RenderScreenshotsTest.php renders a page per screenshot into tests/Browser/build/screenshots/,
//    as tests/Browser/screenshots/config.php says (which examples, how wide, in what pose), and a manifest.
// 2. The Tailwind CLI builds their stylesheet from tests/Browser/screenshots/app.css.
// 3. Playwright opens each page from a PHP server at the repository root (for Livewire's script in vendor/), poses it,
//    crops it to what it draws with 24px around it, at a device scale of 2, centres the crop on a canvas the docs'
//    column wide, and Chromium encodes it as WebP.
// 4. bin/docs-components regenerates docs/components/.
//
// One browser, one page at a time, closed before exit. It needs Playwright's Chromium: npx playwright install chromium.
import { spawn, spawnSync } from 'node:child_process';
import { readdirSync, readFileSync, statSync, writeFileSync, mkdirSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const build = join(root, 'tests/Browser/build/screenshots');
const port = Number(process.env.STRUX_SCREENSHOTS_PORT || 8766);
const base = `http://127.0.0.1:${port}`;
const SCALE = 2;
const QUALITY = 0.85;
const PADDING = 24;
// The docs' text column, in CSS pixels: Mintlify draws a Frame's images its full width, so a crop narrower than it
// sits in the middle of a canvas this wide (and at least this tall), on the page's own background, and shows at the
// size it was drawn. A wider one is scaled down to the column.
const COLUMN = 712;
const MIN_HEIGHT = 160;
const only = process.argv.slice(2).filter((arg) => !arg.startsWith('-'));

function run(command, args, env = {}) {
    const result = spawnSync(command, args, { cwd: root, stdio: 'inherit', env: { ...process.env, ...env } });
    if (result.status !== 0) {
        throw new Error(`${command} ${args.join(' ')} failed`);
    }
}

async function serve() {
    const server = spawn('php', ['-S', `127.0.0.1:${port}`, '-t', root], { cwd: root, stdio: 'ignore' });
    for (let i = 0; i < 100; i++) {
        try {
            if ((await fetch(`${base}/composer.json`)).ok) {
                return server;
            }
        } catch {
            // not up yet
        }
        await new Promise((r) => setTimeout(r, 100));
    }
    server.kill();
    throw new Error(`The PHP server didn't start on port ${port}; set STRUX_SCREENSHOTS_PORT to another.`);
}

// What the example draws, in page coordinates: the union of every visible element that paints (a background, a
// border, an image, a control) and every run of text, each clipped by the scrolling or clipping boxes it sits in, with
// the padding around it, inside the window. With `crop`, only what that selector finds.
function measure({ crop, padding }) {
    const transparent = (c) => c === 'transparent' || /(?:,\s*|\/\s*)0(?:\.0+)?\)$/.test(c);
    const replaced = new Set(['IMG', 'svg', 'CANVAS', 'VIDEO', 'INPUT', 'SELECT', 'TEXTAREA', 'BUTTON', 'IFRAME', 'HR', 'PROGRESS', 'METER']);
    const fills = (s) => s.backgroundImage !== 'none'
        || !transparent(s.backgroundColor)
        || ['Top', 'Right', 'Bottom', 'Left'].some((side) => parseFloat(s[`border${side}Width`]) > 0
            && s[`border${side}Style`] !== 'none' && !transparent(s[`border${side}Color`]));
    // A line drawn by ::before or ::after (a labelled divider's rules) counts as its element.
    const pseudo = (el) => ['::before', '::after'].some((p) => {
        const s = getComputedStyle(el, p);
        return s.content !== 'none' && s.content !== 'normal' && fills(s);
    });
    const paints = (el, s) => replaced.has(el.tagName) || fills(s) || pseudo(el);
    // Hidden by clipping, like Tailwind's sr-only: a screen-reader table lays out at full size (a table ignores the
    // 1px box) and only its clip-path hides it.
    const clippedAway = (el) => {
        for (let a = el; a; a = a.parentElement) {
            const s = getComputedStyle(a);
            if (s.clipPath === 'inset(50%)' || /^rect\(0(px)?,? 0(px)?/.test(s.clip)) {
                return true;
            }
        }
        return false;
    };
    const clipFor = (node) => {
        let clip = { left: -Infinity, top: -Infinity, right: Infinity, bottom: Infinity };
        for (let a = node.parentElement; a && a !== document.documentElement; a = a.parentElement) {
            const s = getComputedStyle(a);
            if (s.overflowX !== 'visible' || s.overflowY !== 'visible') {
                const r = a.getBoundingClientRect();
                clip = { left: Math.max(clip.left, r.left), top: Math.max(clip.top, r.top), right: Math.min(clip.right, r.right), bottom: Math.min(clip.bottom, r.bottom) };
            }
            // The top layer and fixed boxes escape their ancestors' clipping.
            if (a.matches(':popover-open, dialog:modal') || s.position === 'fixed') {
                break;
            }
        }
        return clip;
    };
    let box = null;
    const add = (rect, clip) => {
        const r = { left: Math.max(rect.left, clip.left), top: Math.max(rect.top, clip.top), right: Math.min(rect.right, clip.right), bottom: Math.min(rect.bottom, clip.bottom) };
        if (r.right - r.left < 2 || r.bottom - r.top < 2) {
            return;
        }
        box = box === null ? r : { left: Math.min(box.left, r.left), top: Math.min(box.top, r.top), right: Math.max(box.right, r.right), bottom: Math.max(box.bottom, r.bottom) };
    };
    const roots = crop ? [...document.querySelectorAll(crop)] : [document.getElementById('shot')];
    for (const rootEl of roots) {
        if (crop) {
            add(rootEl.getBoundingClientRect(), clipFor(rootEl));
        }
        const walker = document.createTreeWalker(rootEl, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
        for (let node = walker.currentNode; node; node = walker.nextNode()) {
            if (node.nodeType === Node.TEXT_NODE) {
                if (node.textContent.trim() === '' || !node.parentElement.checkVisibility({ opacityProperty: true, visibilityProperty: true }) || clippedAway(node.parentElement)) {
                    continue;
                }
                const range = document.createRange();
                range.selectNodeContents(node);
                const clip = clipFor(node);
                for (const rect of range.getClientRects()) {
                    add(rect, clip);
                }
            } else if (node.checkVisibility({ opacityProperty: true, visibilityProperty: true }) && paints(node, getComputedStyle(node)) && !clippedAway(node)) {
                add(node.getBoundingClientRect(), clipFor(node));
            }
        }
    }
    if (box === null) {
        return null;
    }
    const x = Math.max(0, Math.floor(box.left - padding));
    const y = Math.max(0, Math.floor(box.top - padding));
    return {
        x,
        y,
        width: Math.min(window.innerWidth, Math.ceil(box.right + padding)) - x,
        height: Math.min(window.innerHeight, Math.ceil(box.bottom + padding)) - y,
    };
}

// The examples' pictures (/img/people/dana.jpg, /img/logos/slack.svg) are an app's files. Each is drawn here instead,
// in a colour from its name: a person for a photo of one, a lettered tile for a logo, a landscape for anything else.
function placeholder(path) {
    const name = path.split('/').pop().replace(/\.\w+$/, '');
    const hue = [...path].reduce((h, c) => (h * 31 + c.charCodeAt(0)) % 360, 7);
    let svg;
    if (/\/people\/|\/(jane|dana)\./.test(path)) {
        svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect width="96" height="96" fill="hsl(${hue} 40% 84%)"/>`
            + `<circle cx="48" cy="38" r="18" fill="hsl(${hue} 30% 52%)"/><ellipse cx="48" cy="96" rx="34" ry="30" fill="hsl(${hue} 30% 52%)"/></svg>`;
    } else if (/\/(logos|orgs|banks)\/|logo|mark/.test(path)) {
        svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="hsl(${hue} 55% 42%)"/>`
            + `<text x="32" y="43" text-anchor="middle" font-family="Libre Franklin, sans-serif" font-size="30" font-weight="700" fill="#fff">${name[0].toUpperCase()}</text></svg>`;
    } else {
        svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 360"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">`
            + `<stop offset="0" stop-color="hsl(${hue} 45% 78%)"/><stop offset="1" stop-color="hsl(${(hue + 40) % 360} 45% 58%)"/></linearGradient></defs>`
            + `<rect width="640" height="360" fill="url(#g)"/><circle cx="470" cy="110" r="44" fill="#fff" fill-opacity=".55"/>`
            + `<path d="M0 300 L170 170 L300 260 L420 190 L640 320 L640 360 L0 360Z" fill="#fff" fill-opacity=".35"/></svg>`;
    }
    return svg;
}

async function pose(page, steps) {
    for (const [action, target, detail] of steps) {
        if (action === 'click') {
            await page.locator(target).first().click();
        } else if (action === 'hover') {
            await page.locator(target).first().hover();
        } else if (action === 'focus') {
            await page.locator(target).first().focus();
        } else if (action === 'press') {
            await page.keyboard.press(target);
        } else if (action === 'event') {
            await page.evaluate(([name, d]) => window.dispatchEvent(new CustomEvent(name, { detail: d })), [target, detail ?? null]);
        } else if (action === 'wait') {
            await page.waitForTimeout(target);
        } else {
            throw new Error(`Unknown pose step: ${action}`);
        }
        // Let a menu or dialog finish opening (transitions are 120ms and 200ms).
        await page.waitForTimeout(250);
    }
}

async function capture(browser, encoder, shot, mode) {
    const [width, height] = shot.viewport;
    const context = await browser.newContext({ viewport: { width, height }, deviceScaleFactor: SCALE, colorScheme: mode, reducedMotion: 'reduce' });
    await context.route(/\/(img|images|tutorials)\//, (route) => route.fulfill({
        contentType: 'image/svg+xml',
        body: placeholder(new URL(route.request().url()).pathname),
    }));
    // Filament loads a component's script when it's needed, from the app's published assets.
    await context.route(/\/js\/filament\/(\w+)\/components\/([\w-]+)\.js/, (route) => {
        const [, pkg, name] = new URL(route.request().url()).pathname.match(/\/js\/filament\/(\w+)\/components\/([\w-]+)\.js/);
        route.fulfill({ path: join(root, `vendor/filament/${pkg}/dist/components/${name}.js`), contentType: 'text/javascript' });
    });
    // A video embed shows a dark frame with a play button: the screenshots carry no one else's video.
    await context.route(/youtube(-nocookie)?\.com|youtu\.be|vimeo\.com|ytimg\.com/, (route) => route.fulfill({
        contentType: 'text/html',
        body: '<body style="margin:0;height:100vh;display:grid;place-items:center;background:#1c1d20">'
            + '<svg width="68" height="48" viewBox="0 0 68 48"><rect width="68" height="48" rx="12" fill="#3a3c40"/><path d="M27 15v18l16-9z" fill="#fff"/></svg></body>',
    }));
    // There's no app behind the page: a Livewire component that asks the server for an update (a Filament table
    // loading) gets an empty answer instead of an error dialog.
    await context.route('**/livewire/update', (route) => route.fulfill({ contentType: 'application/json', body: '{"components":[],"assets":[]}' }));
    const page = await context.newPage();
    const errors = [];
    page.on('pageerror', (error) => errors.push(error.message));
    try {
        await page.goto(`${base}/${shot.page}`, { waitUntil: 'networkidle' });
        await page.evaluate((dark) => document.documentElement.classList.toggle('dark', dark), mode === 'dark');
        await page.evaluate(() => document.fonts.ready);
        if (!shot.full) {
            const tall = await page.evaluate(() => document.documentElement.scrollHeight);
            if (tall > height) {
                await page.setViewportSize({ width, height: tall });
            }
        }
        await page.waitForTimeout(150);
        await pose(page, shot.pose);
        const clip = shot.full ? undefined : await page.evaluate(measure, { crop: shot.crop, padding: PADDING });
        if (!shot.full && clip === null) {
            throw new Error(`${shot.name}: nothing visible to capture${shot.crop ? ` in ${shot.crop}` : ''}`);
        }
        const png = await page.screenshot({ clip, animations: 'disabled', caret: 'hide' });
        const background = await page.evaluate(() => getComputedStyle(document.body).backgroundColor);
        const webp = await encoder.evaluate(async ({ data, quality, width, height, background }) => {
            const image = new Image();
            image.src = `data:image/png;base64,${data}`;
            await image.decode();
            const canvas = document.createElement('canvas');
            canvas.width = Math.max(image.naturalWidth, width);
            canvas.height = Math.max(image.naturalHeight, height);
            const context = canvas.getContext('2d');
            context.fillStyle = background;
            context.fillRect(0, 0, canvas.width, canvas.height);
            context.drawImage(image, Math.round((canvas.width - image.naturalWidth) / 2), Math.round((canvas.height - image.naturalHeight) / 2));
            return canvas.toDataURL('image/webp', quality);
        }, {
            data: png.toString('base64'),
            quality: QUALITY,
            width: shot.full ? 0 : COLUMN * SCALE,
            height: shot.full ? 0 : MIN_HEIGHT * SCALE,
            background,
        });
        if (!webp.startsWith('data:image/webp')) {
            throw new Error('Chromium did not encode WebP');
        }
        const file = join(root, `${shot.out}-${mode}.webp`);
        mkdirSync(dirname(file), { recursive: true });
        writeFileSync(file, Buffer.from(webp.split(',')[1], 'base64'));
        return { file, errors };
    } finally {
        await context.close();
    }
}

// Light and dark in one picture, split on a diagonal: light to the left of it, dark to the right, written to the file
// the shot's `split` names.
async function split(encoder, shot) {
    const read = (mode) => readFileSync(join(root, `${shot.out}-${mode}.webp`)).toString('base64');
    const webp = await encoder.evaluate(async ({ light, dark, quality }) => {
        const load = async (data) => {
            const image = new Image();
            image.src = `data:image/webp;base64,${data}`;
            await image.decode();
            return image;
        };
        const [l, d] = [await load(light), await load(dark)];
        const canvas = document.createElement('canvas');
        canvas.width = l.naturalWidth;
        canvas.height = l.naturalHeight;
        const context = canvas.getContext('2d');
        context.drawImage(l, 0, 0);
        context.beginPath();
        context.moveTo(canvas.width * 0.62, 0);
        context.lineTo(canvas.width, 0);
        context.lineTo(canvas.width, canvas.height);
        context.lineTo(canvas.width * 0.38, canvas.height);
        context.closePath();
        context.clip();
        context.drawImage(d, 0, 0);
        return canvas.toDataURL('image/webp', quality);
    }, { light: read('light'), dark: read('dark'), quality: QUALITY });
    const file = join(root, shot.split);
    mkdirSync(dirname(file), { recursive: true });
    writeFileSync(file, Buffer.from(webp.split(',')[1], 'base64'));
    return file;
}

function megabytes(bytes) {
    return `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}

async function main() {
    run('vendor/bin/pest', ['tests/Browser/RenderScreenshotsTest.php'], {
        STRUX_SCREENSHOTS_BUILD: '1',
        STRUX_SCREENSHOTS_ONLY: only.join(','),
    });
    run('node_modules/.bin/tailwindcss', ['-i', 'tests/Browser/screenshots/app.css', '-o', 'tests/Browser/build/screenshots/app.css']);

    const manifest = JSON.parse(readFileSync(join(build, 'manifest.json'), 'utf8'));
    const server = await serve();
    const browser = await chromium.launch();
    let failed = 0;
    try {
        const encoder = await browser.newPage();
        for (const shot of manifest) {
            for (const mode of ['light', 'dark']) {
                try {
                    const { file, errors } = await capture(browser, encoder, shot, mode);
                    const note = errors.length ? `  (page errors: ${errors.join('; ')})` : '';
                    console.log(`${shot.name} ${mode}: ${(statSync(file).size / 1024).toFixed(0)} KB${note}`);
                } catch (error) {
                    failed++;
                    console.error(`${shot.name} ${mode}: ${error.message}`);
                }
            }
            if (shot.split) {
                const file = await split(encoder, shot);
                console.log(`${shot.name} split: ${(statSync(file).size / 1024).toFixed(0)} KB`);
            }
        }
    } finally {
        await browser.close();
        server.kill();
    }

    const dir = join(root, 'docs/images/components');
    const files = readdirSync(dir).filter((f) => f.endsWith('.webp'));
    const total = files.reduce((sum, f) => sum + statSync(join(dir, f)).size, 0);
    console.log(`\n${files.length} screenshots in docs/images/components/, ${megabytes(total)} in all.`);

    run('php', ['bin/docs-components']);
    if (failed > 0) {
        console.error(`${failed} captures failed.`);
        process.exit(1);
    }
}

await main();
