#!/usr/bin/env node
// The surface scan: load every page in a page list, in light and dark, and check what a person sees
// first in the shell: every surface on the shell has an edge, a flush body runs edge to edge, content
// starts at the top, the shell's lines meet, and no surface draws a second edge inside another.
//
//   node <this skill's folder>/scripts/surface-scan.mjs --pages pages.txt > "$SHOTS/scan.json"
//
// <this skill's folder> is .claude/skills/design-review in Starstrux and
// vendor/boldlygrow/starstrux/.claude/skills/design-review in a product. Run --help for the options.
//
// It prints JSON on stdout, a short summary on stderr, and exits 1 when any check fails (2 for a usage
// or sign-in problem), so it can gate a pull request.
import { createRequire } from 'node:module';
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { pathToFileURL } from 'node:url';
import { parseArgs } from 'node:util';

const HELP = `Check the shell's surfaces on every page of a product built on Starstrux.

  node surface-scan.mjs --pages pages.txt > scan.json
  node surface-scan.mjs --path /settings/team --modes light

Which pages
  --pages <file>        a page list, one page per line as name|path|person (the optometrist's
                        whole-app render uses the same file). person empty: $CAPTURE_AS; "-":
                        nobody, so the page opens signed out (a sign-in page, a public page) in a
                        new context with no cookies, whatever $CAPTURE_AS holds
  --path <path>         one page instead
  --base <url>          the running app      [$CAPTURE_BASE, default http://127.0.0.1:8000]
  --login <path|url>    the sign-in page     [$CAPTURE_LOGIN, default /login]
  --as <text>           who to sign in as    [$CAPTURE_AS]; --as-selector <css> [$CAPTURE_AS_SELECTOR];
                        --as=- for nobody

How
  --modes <list>        light,dark (default) or one of them
  --width <px>          default 1440 (the checks are for the shell, from md up)
  --height <px>         default 900
  -h, --help            this text

The checks (each failure names the page, the mode, the element and why)
  edges    a surface sitting on the shell background (an opaque background, not inside another
           surface) has an edge on all four sides: a visible border on each, or a ring (a box-shadow
           with spread and no blur). A bottom rule alone isn't an edge, nor is a transparent outline.
  flush    a flush page body has no margin, radius or ring, and meets the header's line and the
           nav panel's edge.
  top      content starts 16px under the header (a flush body: at its top), never centred top to
           bottom.
  lines    the title row and the nav panel's header end at 60px; the page header's bar and the nav
           panel's bar at 104px.
  double   no edge drawn inside another on the same box (within 2px), and no table frame with an
           edge inside a wrapper or card that has one.`;

const LINE_TITLE = 60;
const LINE_BAR = 104;
const GUTTER = 16;

class Stop extends Error {}

// The person that opens a page signed out: a dash, which no one is called, where an empty field means
// $CAPTURE_AS. The optometrist's capture.mjs and render-app.sh read it the same way.
const SIGNED_OUT = '-';

function options() {
    let parsed;
    try {
        parsed = parseArgs({
            options: {
                pages: { type: 'string' },
                path: { type: 'string' },
                base: { type: 'string' },
                login: { type: 'string' },
                as: { type: 'string' },
                'as-selector': { type: 'string' },
                modes: { type: 'string' },
                width: { type: 'string' },
                height: { type: 'string' },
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
    const flagged = v.as !== undefined || v['as-selector'] !== undefined;
    const signedOut = (flagged ? v.as : env.CAPTURE_AS) === SIGNED_OUT;
    const o = {
        base: (v.base || env.CAPTURE_BASE || 'http://127.0.0.1:8000').replace(/\/+$/, ''),
        login: v.login || env.CAPTURE_LOGIN || '/login',
        as: signedOut ? '' : (flagged ? v.as : env.CAPTURE_AS),
        asSelector: signedOut ? undefined : (flagged ? v['as-selector'] : env.CAPTURE_AS_SELECTOR),
        modes: (v.modes || 'light,dark').split(',').map((m) => m.trim()).filter(Boolean),
        width: Number(v.width ?? 1440),
        height: Number(v.height ?? 900),
    };
    if (o.modes.some((m) => !['light', 'dark'].includes(m))) {
        throw new Stop('--modes takes light and dark.');
    }
    if (!v.pages === !v.path) {
        throw new Stop('Pass --pages or --path. Run with --help for the options.');
    }
    o.pages = v.path ? [{ name: v.path, path: v.path, person: '' }] : pageList(v.pages);
    return o;
}

function pageList(file) {
    let text;
    try {
        text = readFileSync(file, 'utf8');
    } catch {
        throw new Stop(`No page list at ${file}.`);
    }
    const pages = text.split(/\r?\n/).map((line) => line.split('|').map((part) => part.trim()))
        .filter(([name]) => name && !name.startsWith('#'))
        .map(([name, path = '', person = '']) => ({ name, path, person }));
    const bad = pages.filter((p) => !p.path);
    if (bad.length) {
        throw new Stop(`No path for ${bad.map((p) => p.name).join(', ')} in ${file}.`);
    }
    return pages;
}

const slashed = (path) => `/${path.replace(/^\/+/, '')}`;
const absolute = (o, path) => (/^https?:\/\//.test(path) ? path : `${o.base}${slashed(path)}`);

// Found the way the optometrist's capture.mjs finds it: from this file's folder, or the folder the
// command runs in (a symlinked package resolves to its real folder).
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
                + "and run the script from the product's folder.");
        }
    }
    return module.chromium ? module : module.default;
}

// The same sign-in as capture.mjs: press the button or link whose name contains the person's name.
async function signIn(page, o, person) {
    await page.goto(absolute(o, o.login));
    const loginPath = new URL(page.url()).pathname;
    const target = o.asSelector && !person
        ? page.locator(o.asSelector)
        : page.getByRole('button', { name: person }).or(page.getByRole('link', { name: person }));
    try {
        await target.first().click({ timeout: 10000 });
        await page.waitForURL((url) => url.pathname !== loginPath, { timeout: 15000 });
    } catch {
        throw new Stop(`Couldn't sign in as "${person || o.asSelector}" at ${page.url()}.`);
    }
}

// Runs in the page. Returns { checks, measured, notes }: what failed, how many things each check
// actually measured (so a pass with nothing measured shows), and what it couldn't check.
function inspect({ LINE_TITLE, LINE_BAR, GUTTER }) {
    const rect = (el) => el.getBoundingClientRect();
    // Lines, the start and the flush body's edges are exact, to the CSS pixel; a 1px miss is a miss
    const same = (a, b) => Math.round(a) === Math.round(b);
    const near = (a, b, d) => Math.abs(a - b) <= d;
    const alpha = (color) => {
        if (!color || color === 'transparent') return 0;
        const slash = color.match(/\/\s*([\d.]+)(%?)\s*\)\s*$/);
        if (slash) return slash[2] ? parseFloat(slash[1]) / 100 : parseFloat(slash[1]);
        const rgba = color.match(/^rgba\((?:[^,]+,){3}\s*([\d.]+)\s*\)$/);
        return rgba ? parseFloat(rgba[1]) : 1;
    };
    const describe = (el) => {
        const slot = el.getAttribute('data-slot');
        const cls = [...el.classList].filter((c) => !c.includes(':') && !c.includes('[')).slice(0, 3).join('.');
        const r = rect(el);
        return `${el.tagName.toLowerCase()}${slot ? `[data-slot=${slot}]` : ''}${el.id ? `#${el.id}` : ''}`
            + `${cls ? `.${cls}` : ''} at ${Math.round(r.left)},${Math.round(r.top)} `
            + `(${Math.round(r.width)}x${Math.round(r.height)})`;
    };
    const visible = (el) => {
        const s = getComputedStyle(el);
        const r = rect(el);
        return s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0;
    };
    // Box shadows, split on the commas between shadows (not those inside a colour)
    const shadows = (value) => {
        if (!value || value === 'none') return [];
        const parts = [];
        let depth = 0;
        let start = 0;
        for (let i = 0; i < value.length; i++) {
            if (value[i] === '(') depth++;
            else if (value[i] === ')') depth--;
            else if (value[i] === ',' && depth === 0) {
                parts.push(value.slice(start, i));
                start = i + 1;
            }
        }
        parts.push(value.slice(start));
        return parts.map((part) => {
            const color = (part.match(/[a-z]+\([^)]*\)|#[0-9a-f]+|\btransparent\b/i) || ['transparent'])[0];
            const lengths = part.replace(color, '').match(/-?[\d.]+px/g)?.map(parseFloat) ?? [];
            const [x = 0, y = 0, blur = 0, spread = 0] = lengths;
            return { color, x, y, blur, spread };
        });
    };
    const ring = (s) => shadows(s.boxShadow).some((sh) => sh.spread >= 0.5 && sh.blur === 0 && sh.x === 0
        && sh.y === 0 && alpha(sh.color) > 0);
    const sides = ['Top', 'Right', 'Bottom', 'Left'];
    const borderOn = (s, side) => parseFloat(s[`border${side}Width`]) >= 0.5 && s[`border${side}Style`] !== 'none'
        && s[`border${side}Style`] !== 'hidden' && alpha(s[`border${side}Color`]) > 0;
    const edge = (el) => {
        const s = getComputedStyle(el);
        if (sides.every((side) => borderOn(s, side))) return 'border';
        if (ring(s)) return 'ring';
        return null;
    };
    const why = (el) => {
        const s = getComputedStyle(el);
        const drawn = sides.filter((side) => borderOn(s, side));
        if (drawn.length === 1 && drawn[0] === 'Bottom') return 'only a bottom rule';
        if (drawn.length) return `a border on ${drawn.join(', ').toLowerCase()} only`;
        if (s.outlineStyle !== 'none' && parseFloat(s.outlineWidth) > 0 && alpha(s.outlineColor) === 0) {
            return 'only a transparent outline';
        }
        return 'no border or ring';
    };
    const opaque = (el) => alpha(getComputedStyle(el).backgroundColor) >= 0.5;

    const checks = { edges: [], flush: [], top: [], lines: [], double: [] };
    const measured = { edges: 0, flush: 0, top: 0, 'title row': 0, 'nav header': 0, 'page bar': 0, 'nav bar': 0, double: 0 };
    const notes = [];
    const header = document.querySelector('[data-slot="page-header"]');
    const body = document.querySelector('[data-slot="page-body"]');
    const shell = document.querySelector('[data-shell="page"]');
    if (!body) {
        notes.push('no <x-strux::page-body> on this page: edges, flush and top not checked');
    }

    // edges: opaque surfaces inside the body whose ancestors up to the body are all transparent
    if (body && !body.hasAttribute('data-flush')) {
        let shellColor = null;
        for (let el = body; el; el = el.parentElement) {
            if (opaque(el)) {
                shellColor = getComputedStyle(el).backgroundColor;
                break;
            }
        }
        const onShell = (el) => {
            for (let up = el.parentElement; up && up !== body; up = up.parentElement) {
                if (opaque(up)) return false;
            }
            return true;
        };
        for (const el of body.querySelectorAll('*')) {
            if (!opaque(el) || !visible(el) || !onShell(el)) continue;
            const r = rect(el);
            if (r.width < 64 || r.height < 32) continue;
            const s = getComputedStyle(el);
            if (s.position === 'fixed' || el.closest('[popover], [role="tooltip"], dialog')) continue;
            if (s.backgroundColor === shellColor) continue;
            measured.edges++;
            if (!edge(el)) checks.edges.push(`${describe(el)}: a surface on the shell with ${why(el)}`);
        }
    }

    // flush: no margin, radius or ring; meets the header's line and the nav panel's edge
    if (body && body.hasAttribute('data-flush')) {
        measured.flush++;
        const s = getComputedStyle(body);
        if (['Top', 'Right', 'Bottom', 'Left'].some((side) => parseFloat(s[`margin${side}`]) !== 0)) {
            checks.flush.push(`flush page body has a margin (${s.margin})`);
        }
        if (parseFloat(s.borderTopLeftRadius) || parseFloat(s.borderTopRightRadius)) {
            checks.flush.push(`flush page body has rounded corners (${s.borderRadius})`);
        }
        if (ring(s) || sides.some((side) => borderOn(s, side))) {
            checks.flush.push('flush page body draws an edge of its own');
        }
        const b = rect(body);
        if (header && !same(b.top, rect(header).bottom)) {
            checks.flush.push(`flush page body starts at y=${Math.round(b.top)}, not under the header (y=${Math.round(rect(header).bottom)})`);
        }
        const nav = document.querySelector('aside[aria-label="Secondary"]');
        if (nav && visible(nav) && !same(b.left, rect(nav).right)) {
            checks.flush.push(`flush page body starts at x=${Math.round(b.left)}, not at the nav panel's edge (x=${Math.round(rect(nav).right)})`);
        }
    }

    // top: content starts at the top
    if (body && header) {
        const first = [...body.children].find(visible);
        const s = getComputedStyle(body);
        if (/center|end/.test(s.justifyContent)) {
            checks.top.push(`the page body centres its content top to bottom (justify-content: ${s.justifyContent})`);
        }
        if (first) {
            measured.top++;
            const gap = Math.round(rect(first).top - rect(header).bottom);
            const want = body.hasAttribute('data-flush') ? 0 : GUTTER;
            if (gap !== want) {
                checks.top.push(`content starts ${gap}px under the header, not ${want}px: ${describe(first)}`);
            }
        }
    }

    // lines: 60px and 104px, exactly
    const lineCheck = (key, selector, want, what) => {
        const el = [...document.querySelectorAll(selector)].find(visible);
        if (!el) return false;
        measured[key]++;
        if (!same(rect(el).bottom, want)) {
            checks.lines.push(`${what} ends at y=${Math.round(rect(el).bottom * 10) / 10}, not ${want}`);
        }
        return true;
    };
    const nav = document.querySelector('aside[aria-label="Secondary"]');
    if (!lineCheck('title row', '[data-slot="page-header-title"]', LINE_TITLE, "the page header's title row") && header) {
        notes.push('the page header has no page-header-title hook (Starstrux before 0.6.1?): its line is not checked');
    }
    if (!lineCheck('nav header', '[data-slot="sidebar-header"]', LINE_TITLE, "the nav panel's header") && nav && visible(nav)) {
        notes.push('the nav panel has no sidebar-header hook (an older nav, or Starstrux before 0.6.1?): its line is not checked');
    }
    if (!lineCheck('page bar', '[data-slot="page-header-bar"]', LINE_BAR, "the page header's bar") && header && rect(header).height > LINE_TITLE + 1) {
        notes.push('the page header is taller than its title row but has no page-header-bar hook: the bar\'s line is not checked');
    }
    if (!lineCheck('nav bar', '[data-slot="sidebar-bar"], [data-nav-tabs] > [role="tablist"]', LINE_BAR, "the nav panel's bar") && nav && visible(nav)) {
        notes.push('the nav panel has no bar (no sidebar-bar or tab strip): its line is not checked');
    }

    // double: an edge inside another on the same box, or a table frame inside an edged wrapper or card
    if (body) {
        const edged = [...body.querySelectorAll('*')].filter((el) => visible(el) && rect(el).width >= 64 && edge(el));
        measured.double += edged.length;
        for (const el of edged) {
            for (let up = el.parentElement; up && up !== body.parentElement; up = up.parentElement) {
                if (!edge(up)) continue;
                const a = rect(el);
                const b = rect(up);
                if (near(a.top, b.top, 2) && near(a.left, b.left, 2) && near(a.right, b.right, 2) && near(a.bottom, b.bottom, 2)) {
                    checks.double.push(`${describe(el)} draws its edge on top of ${describe(up)}'s`);
                } else if (el.classList.contains('fi-ta-ctn')) {
                    checks.double.push(`a table frame with an edge inside ${describe(up)}, which has one too`);
                }
                break;
            }
        }
    }
    if (!shell) notes.push('not in <x-strux::layouts.app>: the shell checks may not apply');
    return { checks, measured, notes };
}

async function main() {
    const o = options();
    const { chromium } = await playwright();
    const browser = await chromium.launch();
    const results = [];
    try {
        for (const mode of o.modes) {
            const open = async () => (await browser.newContext({
                viewport: { width: o.width, height: o.height },
                colorScheme: mode,
                reducedMotion: 'reduce',
            })).newPage();
            const contexts = new Map();
            for (const p of o.pages) {
                // A "-" person opens the page signed out: a context of its own, no cookies, no sign-in
                const signedOut = p.person === SIGNED_OUT;
                const person = p.person || o.as || '';
                const key = person || (o.asSelector ? `selector:${o.asSelector}` : '');
                if (!signedOut && !contexts.has(key)) {
                    const page = await open();
                    if (person || o.asSelector) await signIn(page, o, person);
                    contexts.set(key, page);
                }
                const page = signedOut ? await open() : contexts.get(key);
                const entry = { name: p.name, path: p.path, mode, ...(signedOut ? { signedOut } : {}) };
                try {
                    await page.goto(absolute(o, p.path), { waitUntil: 'networkidle' });
                    await page.evaluate(() => document.fonts.ready);
                    // Starstrux sets the mode from the person's saved setting; set it on the page instead.
                    await page.evaluate((dark) => document.documentElement.classList.toggle('dark', dark), mode === 'dark');
                    entry.url = page.url();
                    Object.assign(entry, await page.evaluate(inspect, { LINE_TITLE, LINE_BAR, GUTTER }));
                } catch (error) {
                    entry.error = error.message.split('\n')[0];
                }
                if (signedOut) await page.context().close();
                results.push(entry);
            }
            for (const page of contexts.values()) await page.context().close();
        }
    } finally {
        await browser.close();
    }

    let failures = 0;
    const summary = [];
    const totals = {};
    const noted = new Map();
    for (const r of results) {
        if (r.error) {
            failures++;
            summary.push(`✗ ${r.name} (${r.mode}): ${r.error}`);
            continue;
        }
        for (const [check, found] of Object.entries(r.checks)) {
            failures += found.length;
            found.forEach((f) => summary.push(`✗ ${r.name} (${r.mode}) ${check}: ${f}`));
        }
        for (const [what, n] of Object.entries(r.measured)) {
            totals[what] ??= { loads: 0, count: 0 };
            totals[what].count += n;
            if (n) totals[what].loads++;
        }
        r.notes.forEach((n) => noted.set(n, (noted.get(n) ?? 0) + 1));
    }
    const loads = results.length;
    const unit = { edges: 'surfaces', double: 'edged elements' };
    const measuredLine = Object.entries(totals).map(([what, t]) => (unit[what]
        ? `${what} ${t.count} ${unit[what]} on ${t.loads}/${loads}` : `${what} ${t.loads}/${loads}`)).join(' · ');
    console.log(JSON.stringify({ base: o.base, width: o.width, failures, measured: totals, notes: Object.fromEntries(noted), pages: results }, null, 2));
    console.error(summary.join('\n'));
    noted.forEach((count, note) => console.error(`note (${count}/${loads} loads): ${note}`));
    console.error(`${loads} page loads. Measured: ${measuredLine || 'nothing'}.`);
    console.error(failures ? `${failures} failure${failures === 1 ? '' : 's'}.` : 'All checks pass on what was measured.');
    process.exitCode = failures ? 1 : 0;
}

main().catch((error) => {
    console.error(error instanceof Stop ? error.message : error);
    process.exitCode = 2;
});
