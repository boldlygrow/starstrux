import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('describe-sidebar rail (struxTabs)', () => {
    test('a click selects a tab and shows its panel', async ({ page }) => {
        const errors = await openFixture(page, 'describe-sidebar-rail');
        const tab = (name) => page.locator(`#identity-tab-${name}`);
        const panel = (name) => page.locator(`#identity-panel-${name}`);

        await expect(tab('details')).toHaveAttribute('aria-selected', 'true');
        await expect(panel('details')).toBeVisible();
        await expect(panel('access')).toBeHidden();

        await tab('access').click();
        await expect(tab('access')).toHaveAttribute('aria-selected', 'true');
        await expect(tab('details')).toHaveAttribute('aria-selected', 'false');
        await expect(panel('access')).toBeVisible();
        await expect(panel('details')).toBeHidden();
        expectNoErrors(errors);
    });

    test('Up and Down move the selection and wrap, Home and End jump to the ends, one tab in the tab order', async ({ page }) => {
        const errors = await openFixture(page, 'describe-sidebar-rail');
        const tab = (name) => page.locator(`#identity-tab-${name}`);
        const panel = (name) => page.locator(`#identity-panel-${name}`);
        const stops = () => page.locator('[role="tab"]').evaluateAll((tabs) => tabs.map((t) => t.tabIndex));

        await expect.poll(stops).toEqual([0, -1, -1]);
        await tab('details').focus();
        await page.keyboard.press('ArrowDown');
        await expect.poll(() => focused(page)).toBe('identity-tab-access');
        await expect(tab('access')).toHaveAttribute('aria-selected', 'true');
        await expect(panel('access')).toBeVisible();
        await expect(panel('details')).toBeHidden();
        await expect.poll(stops).toEqual([-1, 0, -1]);

        await page.keyboard.press('ArrowUp');
        await expect.poll(() => focused(page)).toBe('identity-tab-details');
        await page.keyboard.press('ArrowUp');
        await expect.poll(() => focused(page)).toBe('identity-tab-activity');
        await expect(panel('activity')).toBeVisible();
        await page.keyboard.press('Home');
        await expect.poll(() => focused(page)).toBe('identity-tab-details');
        await page.keyboard.press('End');
        await expect.poll(() => focused(page)).toBe('identity-tab-activity');
        await page.keyboard.press('ArrowDown');
        await expect.poll(() => focused(page)).toBe('identity-tab-details');
        await expect(tab('details')).toHaveAttribute('aria-selected', 'true');
        await expect.poll(stops).toEqual([0, -1, -1]);

        // Left and Right do nothing in a vertical list
        await page.keyboard.press('ArrowRight');
        await expect(tab('details')).toHaveAttribute('aria-selected', 'true');

        // Shift+Tab leaves the rail for the panel it shows, which has nothing focusable and so takes focus itself
        await page.keyboard.press('Shift+Tab');
        await expect.poll(() => focused(page)).toBe('identity-panel-details');
        expectNoErrors(errors);
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible with a tab's tooltip open, in ${mode} mode`, async ({ page }) => {
            await openFixture(page, 'describe-sidebar-rail', { mode });
            // Hovered, not clicked: pressing a trigger puts its tooltip away
            await page.locator('#identity-tab-access').hover();
            // The bubble is aria-hidden (a tab list may own only tabs), so it's found by its text
            await expect(page.locator('[role="tooltip"]').filter({ hasText: /^Access$/ })).toHaveCSS('opacity', '1'); // after the fade, for axe's contrast
            await expectAccessible(page);
        });
    }
});
