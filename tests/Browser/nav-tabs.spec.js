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

    for (const mode of ['light', 'dark']) {
        test(`is accessible in ${mode} mode`, async ({ page }) => {
            await openFixture(page, 'nav-tabs', { mode });
            await expectAccessible(page);
        });
    }
});
