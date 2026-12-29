// Helpers for the browser specs. Every spec opens a fixture page (see RenderFixturesTest.php), checks behaviour with the
// keyboard as well as the pointer, and runs axe in light and dark mode.
import { expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

/**
 * Open a fixture in the given mode and wait for Alpine and for the colours to settle. Returns the page's errors (uncaught
 * exceptions, console errors and Content Security Policy refusals) so a spec can assert there were none.
 */
export async function openFixture(page, name, { mode = 'light' } = {}) {
    const errors = [];
    page.on('pageerror', (e) => errors.push(e.message));
    page.on('console', (m) => {
        if (m.type() === 'error') errors.push(m.text());
    });
    await page.goto(`/tests/Browser/build/${name}.html`);
    if (mode === 'dark') {
        await page.evaluate(() => document.documentElement.classList.add('dark'));
    }
    await page.waitForFunction(() => window.Alpine !== undefined);
    await page.evaluate(() => new Promise((resolve) => requestAnimationFrame(() => resolve())));
    // Colours that ease into the mode (a row's 120ms colour transition) settle first
    await settled(page);

    return errors;
}

/** Every CSS transition under way has finished. */
const settled = (page) => page.evaluate(() => Promise.all(document.getAnimations()
    .filter((animation) => animation instanceof CSSTransition)
    .map((animation) => animation.finished.catch(() => null))));

/** No WCAG 2.2 A or AA violations, as axe sees the page now. */
export async function expectAccessible(page, include = 'body') {
    // A tooltip still fading out would be read at half its contrast
    await settled(page);
    const results = await new AxeBuilder({ page })
        .include(include)
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
        .analyze();
    expect(results.violations.map((v) => `${v.id}: ${v.nodes.map((n) => n.target.join(' ')).join(', ')}`)).toEqual([]);
}

/** The page logged no errors and the policy refused nothing. */
export function expectNoErrors(errors) {
    expect(errors).toEqual([]);
}

/** The element that has focus, as its id (or its tag if it has none). */
export async function focused(page) {
    return page.evaluate(() => document.activeElement?.id || document.activeElement?.tagName.toLowerCase());
}
