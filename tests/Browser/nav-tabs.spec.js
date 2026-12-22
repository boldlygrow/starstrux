import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('app-sidebar.tabs', () => {
    test('arrow keys move the selection and its panel, Home and End jump to the ends', async ({ page }) => {
        const errors = await openFixture(page, 'nav-tabs');
        const tab = (name) => page.locator(`#tools-tab-${name}`);

        await expect(tab('navigate')).toHaveAttribute('aria-selected', 'true');
        await expect(page.locator('#tools-panel-navigate')).toBeVisible();

        await tab('navigate').focus();
        await page.keyboard.press('ArrowRight');
        await expect(tab('search')).toHaveAttribute('aria-selected', 'true');
        await expect.poll(() => focused(page)).toBe('tools-tab-search');
        await expect(page.locator('#tools-panel-search')).toBeVisible();
        await expect(page.locator('#tools-panel-navigate')).toBeHidden();

        await page.keyboard.press('End');
        await expect(tab('docs')).toHaveAttribute('aria-selected', 'true');
        await page.keyboard.press('Home');
        await expect(tab('navigate')).toHaveAttribute('aria-selected', 'true');
        expectNoErrors(errors);
    });

    test('a click selects a tab and it is remembered; Ctrl+K opens Search with its field focused', async ({ page }) => {
        const errors = await openFixture(page, 'nav-tabs');
        const tab = (name) => page.locator(`#tools-tab-${name}`);

        await tab('docs').click();
        await expect(tab('docs')).toHaveAttribute('aria-selected', 'true');
        await expect(page.locator('#tools-panel-docs')).toBeVisible();

        // The panel keeps the tab for the session
        await openFixture(page, 'nav-tabs');
        await expect(tab('docs')).toHaveAttribute('aria-selected', 'true');
        await expect(page.locator('#tools-panel-navigate')).toBeHidden();

        await page.keyboard.press('Control+k');
        await expect(tab('search')).toHaveAttribute('aria-selected', 'true');
        await expect(page.locator('#tools-search')).toBeFocused();
        expectNoErrors(errors);
    });

    test('search shows grouped results; Down and Up move through them, Escape clears', async ({ page }) => {
        const errors = await openFixture(page, 'nav-tabs');
        const field = page.locator('#tools-search');
        const options = page.locator('#tools-search-results [role="option"]');
        const status = page.locator('[data-nav-search-status]');

        await page.keyboard.press('Control+k');
        await field.pressSequentially('bridge');
        // Three results in two groups; the javascript: link is skipped
        await expect(status).toHaveText('3 results.');
        await expect(options).toHaveCount(3);
        await expect(page.locator('#tools-search-results [role="group"]')).toHaveCount(2);
        await expect(field).toHaveAttribute('aria-expanded', 'true');

        await page.keyboard.press('ArrowDown');
        await page.keyboard.press('ArrowDown');
        await expect(options.nth(1)).toHaveAttribute('aria-selected', 'true');
        await expect(field).toHaveAttribute('aria-activedescendant', (await options.nth(1).getAttribute('id')) ?? '');
        await page.keyboard.press('ArrowUp');
        await expect(options.nth(0)).toHaveAttribute('aria-selected', 'true');
        await expect(options.nth(1)).toHaveAttribute('href', /\/workspaces\/bridge-operations$/);
        await expect(field).toBeFocused();

        await page.keyboard.press('Escape');
        await expect(field).toHaveValue('');
        await expect(options).toHaveCount(0);
        await expect(status).toHaveText('Search pages and records.');
        await expect(field).toHaveAttribute('aria-expanded', 'false');
        expectNoErrors(errors);
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible in ${mode} mode`, async ({ page }) => {
            await openFixture(page, 'nav-tabs', { mode });
            await expectAccessible(page);
        });
    }
});
