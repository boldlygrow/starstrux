// The app shell on phones, tablets and desktops (<x-strux::layouts.app>): the nav panel docked, hidden and as a drawer, the header
// in a short window, and compact density (theme-compact.css). Sizes are CSS pixels of page: an iPad mini is 744 or 756 wide.
import { expect, test } from '@playwright/test';
import { expectAccessible, expectNoErrors, focused, openFixture } from './support.js';

const PORTRAIT = { width: 744, height: 1040 };
const LANDSCAPE = { width: 1158, height: 660 };
const PHONE = { width: 393, height: 660 };
// `screen` is the whole device: its short side tells an iPhone from an iPad (theme-compact.css)
const touch = (viewport, screen = { width: 744, height: 1133 }) => ({ viewport, screen, hasTouch: true, isMobile: true });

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
        await expect(page.locator('[data-shell-nav] [data-strux-nav-toggle]')).toHaveAttribute('aria-expanded', 'true');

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

test.describe('an iPhone', () => {
    test.use(touch(PHONE, { width: 393, height: 852 }));
    const menu = (page) => page.getByRole('button', { name: 'Menu' });

    test('shows the page under a top bar, which stays as the document scrolls', async ({ page }) => {
        const errors = await openFixture(page, 'shell');
        await expect(page.getByRole('heading', { level: 1, name: 'Dana Ruiz' })).toBeVisible();
        await expect(page.getByText('Active', { exact: true })).toBeVisible();
        expect((await main(page).boundingBox()).width).toBe(393);
        expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
        await page.evaluate(() => window.scrollTo(0, 500));
        expect(await page.evaluate(() => window.scrollY)).toBe(500);
        await expect(menu(page)).toBeInViewport();
        await expect(page.getByRole('heading', { level: 1 })).not.toBeInViewport();
        expectNoErrors(errors);
    });

    test('opens the rail and the nav panel in one drawer; its button, the dimmed page and a link close it', async ({ page }) => {
        const errors = await openFixture(page, 'shell');
        const section = page.getByRole('link', { name: 'Directory', exact: true });
        await expect(section).toBeHidden();
        await menu(page).tap();
        await expect(page.getByRole('dialog', { name: 'Navigation' })).toBeVisible();
        await expect(section).toBeVisible();
        await expect(users(page)).toBeVisible();

        await toggle(page).tap();
        await expect(users(page)).toBeHidden();
        await expect(menu(page)).toBeFocused();
        await expect(menu(page)).toHaveAttribute('aria-expanded', 'false');

        await menu(page).tap();
        await expect(users(page)).toBeVisible();
        await page.touchscreen.tap(385, 400);
        await expect(users(page)).toBeHidden();

        await menu(page).tap();
        await page.locator('#nav-groups').tap();
        await expect(users(page)).toBeHidden();
        expectNoErrors(errors);
    });

    test('a page with no nav panel still has the rail in its menu', async ({ page }) => {
        await openFixture(page, 'shell-form');
        await menu(page).tap();
        await expect(page.getByRole('link', { name: 'Workspaces' })).toBeVisible();
        await toggle(page).tap();
        await expect(page.getByRole('link', { name: 'Workspaces' })).toBeHidden();
    });

    test('a rail in an app\'s own drawer has no nav panel button, which would open a second drawer', async ({ page }) => {
        await openFixture(page, 'shell-own-drawer');
        await menu(page).tap();
        await expect(page.locator('#own-drawer').getByRole('link', { name: 'Directory' })).toBeVisible();
        await expect(toggle(page)).toHaveCount(0);

        // The shell's own rail keeps it, from `md`
        await page.setViewportSize({ width: 756, height: 900 });
        await expect(toggle(page)).toHaveCount(1);
    });

    test('keeps a form\'s Save in view, and its fields at 16px so Safari doesn\'t zoom in', async ({ page }) => {
        await openFixture(page, 'shell-form');
        await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
        await expect(page.getByRole('button', { name: 'Create Workspace' })).toBeInViewport({ ratio: 1 });
        const sizes = await page.evaluate(() => [...document.querySelectorAll('input:not([type=checkbox], [type=radio]), textarea, select')]
            .filter((el) => el.getClientRects().length > 0).map((el) => getComputedStyle(el).fontSize));
        expect(sizes.length).toBeGreaterThan(0);
        expect([...new Set(sizes)]).toEqual(['16px']);
    });

    test('tightens spacing but not text', async ({ page }) => {
        await openFixture(page, 'shell');
        expect(await spacing(page)).toBe('0.2rem');
        expect(await page.evaluate(() => getComputedStyle(document.body).fontSize)).toBe('14px');
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible in ${mode} mode, with the menu closed and open, and on a form`, async ({ page }) => {
            await openFixture(page, 'shell', { mode });
            await expectAccessible(page);
            await menu(page).tap();
            await page.waitForTimeout(300);
            await expectAccessible(page);
            await openFixture(page, 'shell-form', { mode });
            await expectAccessible(page);
        });
    }
});

test.describe('an iPhone Duo, unfolded and turned sideways', () => {
    test.use(touch({ width: 890, height: 520 }, { width: 626, height: 890 }));

    test('gets the tablet\'s shell, with fields at 16px', async ({ page }) => {
        await openFixture(page, 'shell-form');
        await expect(page.getByRole('link', { name: 'Workspaces' })).toBeVisible();
        expect(await page.locator('#details-name').evaluate((el) => getComputedStyle(el).fontSize)).toBe('16px');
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
            // An iPad doesn't zoom in on a field, so its fields keep the compact size
            if (fixture === 'shell-form') {
                expect(await page.locator('#details-name').evaluate((el) => getComputedStyle(el).fontSize)).toBe('12px');
            }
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

    test('docked navigation is a group to a screen reader, not a dialog', async ({ page }) => {
        await openFixture(page, 'shell');
        await expect(page.getByRole('dialog')).toHaveCount(0);
        await expect(page.getByRole('group', { name: 'Navigation' })).toHaveCount(1);
    });

    test('zoomed to 200%, shows the page, not a message', async ({ page }) => {
        await page.setViewportSize({ width: 640, height: 400 });
        await openFixture(page, 'shell');
        await expect(page.getByRole('heading', { level: 1, name: 'Dana Ruiz' })).toBeVisible();
        expect(await spacing(page)).toBe('0.25rem');
    });

    test('a page with no nav panel has no toggle', async ({ page }) => {
        await openFixture(page, 'shell-form');
        await expect(page.locator('[data-shell-nav] [data-strux-nav-toggle]')).toBeHidden();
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
