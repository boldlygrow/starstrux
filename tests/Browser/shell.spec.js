// The app shell on tablets and desktops (<x-strux::layouts.app>): the nav panel docked, hidden and as a drawer, the header
// in a short window, and compact density (theme-compact.css). Sizes are CSS pixels of page: an iPad mini is 744 or 756 wide.
import { expect, test } from '@playwright/test';
import { expectAccessible, expectNoErrors, focused, openFixture } from './support.js';

const PORTRAIT = { width: 744, height: 1040 };
const LANDSCAPE = { width: 1158, height: 660 };
const touch = (viewport) => ({ viewport, hasTouch: true, isMobile: true });

const toggle = (page) => page.getByRole('button', { name: 'Navigation Panel' });
const nav = (page) => page.locator('#strux-shell-nav');
const users = (page) => page.locator('#nav-users');
const main = (page) => page.locator('#main');
const spacing = (page) => page.evaluate(() => getComputedStyle(document.documentElement).getPropertyValue('--spacing').trim());

test.describe('an iPad mini in portrait', () => {
    test.use(touch(PORTRAIT));

    test('shows the page beside the rail, not the narrow-window fallback', async ({ page }) => {
        const errors = await openFixture(page, 'shell');
        await expect(page.getByRole('heading', { level: 1, name: 'Dana Ruiz' })).toBeVisible();
        await expect(page.getByText('too narrow')).toBeHidden();
        await expect(users(page)).toBeHidden();
        expect((await main(page).boundingBox()).width).toBeGreaterThan(680);
        expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
        expectNoErrors(errors);
    });

    test('opens the nav panel as a drawer on the first tap; Escape, the dimmed page and a link close it', async ({ page }) => {
        const errors = await openFixture(page, 'shell');
        await toggle(page).tap();
        await expect(users(page)).toBeVisible();
        expect(await nav(page).evaluate((el) => el.matches(':modal'))).toBe(true);
        await expect(page.locator('[data-strux-nav-toggle]')).toHaveAttribute('aria-expanded', 'true');

        await page.keyboard.press('Escape');
        await expect(users(page)).toBeHidden();
        await expect(toggle(page)).toHaveAttribute('aria-expanded', 'false');
        await expect(toggle(page)).toBeFocused();

        await toggle(page).tap();
        await expect(users(page)).toBeVisible();
        await page.touchscreen.tap(700, 500);
        await expect(users(page)).toBeHidden();

        await toggle(page).tap();
        await page.locator('#nav-groups').tap();
        await expect(users(page)).toBeHidden();
        expect(page.url()).toContain('#groups');
        expectNoErrors(errors);
    });

    test('Ctrl+K opens the drawer at its Search tab, the field focused', async ({ page }) => {
        await openFixture(page, 'shell');
        await page.keyboard.press('Control+k');
        await expect(page.getByPlaceholder('Search Directory')).toBeFocused();
    });

    test('a drawer left open docks when the tablet turns', async ({ page }) => {
        await openFixture(page, 'shell');
        await toggle(page).tap();
        await page.setViewportSize(LANDSCAPE);
        await expect(nav(page)).not.toHaveAttribute('open');
        await expect(users(page)).toBeVisible();
        await expect(toggle(page)).toHaveAttribute('aria-expanded', 'true');
    });

    test('a tap shows no tooltip', async ({ page }) => {
        await openFixture(page, 'shell');
        await toggle(page).tap();
        await page.waitForTimeout(500);
        await expect(page.locator('[role="tooltip"]:popover-open')).toHaveCount(0);
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible in ${mode} mode, with the drawer closed and open, and on a form`, async ({ page }) => {
            await openFixture(page, 'shell', { mode });
            await expectAccessible(page);
            await toggle(page).tap();
            await page.waitForTimeout(300);
            await expectAccessible(page);
            await openFixture(page, 'shell-form', { mode });
            await expectAccessible(page);
        });
    }
});

test.describe('an iPad mini in landscape', () => {
    test.use(touch(LANDSCAPE));

    test('scrolls the title row away and keeps the tabs', async ({ page }) => {
        await openFixture(page, 'shell');
        const tab = page.getByRole('link', { name: 'Overview' });
        const title = page.locator('[data-slot="page-header-title"]');
        await main(page).evaluate((el) => el.scrollTo(0, 600));
        const at = async (locator) => (await locator.boundingBox()).y;
        expect(await at(title) + (await title.boundingBox()).height).toBeLessThanOrEqual(1);
        expect(await at(tab)).toBeGreaterThanOrEqual(-1);
        expect(await at(tab)).toBeLessThan(10);
        // On top of the content under it, and pressable
        await tab.tap();
        expect(page.url()).toContain('#overview');
    });

    test('keeps a form\'s Save in view', async ({ page }) => {
        await openFixture(page, 'shell-form');
        await page.locator('[data-slot="page-body"]').evaluate((el) => el.scrollTo(0, 9999));
        await expect(page.getByRole('button', { name: 'Create Workspace' })).toBeInViewport();
        expect(await main(page).evaluate((el) => el.scrollTop)).toBe(0);
    });
});

test.describe('compact density', () => {
    test.use(touch(PORTRAIT));

    test('tightens spacing and text on a tablet, and keeps every target at 24px', async ({ page }) => {
        for (const fixture of ['shell', 'shell-form']) {
            await openFixture(page, fixture);
            expect(await spacing(page)).toBe('0.2rem');
            expect(await page.evaluate(() => getComputedStyle(document.body).fontSize)).toBe('13px');
            const small = await page.evaluate(() => [...document.querySelectorAll('button, [role="tab"], header a, .sidebar-item, .sidebar-icon')]
                .map((el) => [el.outerHTML.slice(0, 80), el.getBoundingClientRect()])
                .filter(([, box]) => box.width > 0 && (box.width < 24 || box.height < 24))
                .map(([html]) => html));
            expect(small).toEqual([]);
        }
    });
});

test.describe('a desktop', () => {
    test('hides the docked panel, remembers it across pages, and Ctrl+K brings it back', async ({ page }) => {
        const errors = await openFixture(page, 'shell');
        await expect(users(page)).toBeVisible();
        await expect(toggle(page)).toHaveAttribute('aria-expanded', 'true');
        const before = (await main(page).boundingBox()).width;

        await toggle(page).click();
        await expect(users(page)).toBeHidden();
        expect((await main(page).boundingBox()).width).toBe(before + 260);
        expect(await focused(page)).toBe(await toggle(page).evaluate((el) => el.id || 'button'));

        await openFixture(page, 'shell');
        await expect(users(page)).toBeHidden();
        await expect(toggle(page)).toHaveAttribute('aria-expanded', 'false');

        await page.keyboard.press('Control+k');
        await expect(page.getByPlaceholder('Search Directory')).toBeFocused();
        await expect(toggle(page)).toHaveAttribute('aria-expanded', 'true');
        expectNoErrors(errors);
    });

    test('keeps its density in a narrow or zoomed window, and its header in a short one', async ({ page }) => {
        await page.setViewportSize({ width: 800, height: 500 });
        await openFixture(page, 'shell');
        expect(await spacing(page)).toBe('0.25rem');
        expect(await page.evaluate(() => getComputedStyle(document.body).fontSize)).toBe('14px');
        expect(await main(page).evaluate((el) => getComputedStyle(el).overflowY)).toBe('hidden');
    });

    test('a page with no nav panel has no toggle', async ({ page }) => {
        await openFixture(page, 'shell-form');
        await expect(page.locator('[data-strux-nav-toggle]')).toBeHidden();
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible in ${mode} mode, with the panel docked and hidden`, async ({ page }) => {
            await openFixture(page, 'shell', { mode });
            await expectAccessible(page);
            await toggle(page).click();
            // The pointer away from the button, and its tooltip gone
            await page.mouse.move(600, 400);
            await expect(page.locator('[role="tooltip"]:popover-open')).toHaveCount(0);
            await page.waitForTimeout(200);
            await expectAccessible(page);
        });
    }
});
