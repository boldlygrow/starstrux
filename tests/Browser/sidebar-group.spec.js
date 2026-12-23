import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('sidebar.group collapsible (struxCollapsible)', () => {
    test('a click, Enter and Space hide and show its rows, and aria-expanded follows', async ({ page }) => {
        const errors = await openFixture(page, 'sidebar-group');
        const toggle = page.locator('#sidebar-group-workspace-toggle');
        const region = page.locator('#sidebar-group-workspace-content');

        await expect(toggle).toHaveAttribute('aria-expanded', 'true');
        await expect(toggle).toHaveAttribute('aria-controls', 'sidebar-group-workspace-content');
        await expect(region).toHaveAttribute('role', 'region');
        await expect(region).toHaveAccessibleName('Workspace');
        await expect(region).toBeVisible();

        await toggle.click();
        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(region).toBeHidden();
        await toggle.click();
        await expect(toggle).toHaveAttribute('aria-expanded', 'true');
        await expect(region).toBeVisible();

        await toggle.focus();
        await page.keyboard.press('Enter');
        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(region).toBeHidden();
        await page.keyboard.press(' ');
        await expect(toggle).toHaveAttribute('aria-expanded', 'true');
        await expect(region).toBeVisible();
        await expect.poll(() => focused(page)).toBe('sidebar-group-workspace-toggle');
        expectNoErrors(errors);
    });

    test('a group rendered shut opens on Space, and its rows join the tab order', async ({ page }) => {
        const errors = await openFixture(page, 'sidebar-group');
        const toggle = page.locator('#sidebar-group-archive-toggle');
        const region = page.locator('#sidebar-group-archive-content');

        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(region).toBeHidden();

        await toggle.focus();
        await page.keyboard.press(' ');
        await expect(toggle).toHaveAttribute('aria-expanded', 'true');
        await expect(region).toBeVisible();
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('nav-retired');
        expectNoErrors(errors);
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible in ${mode} mode`, async ({ page }) => {
            await openFixture(page, 'sidebar-group', { mode });
            await expectAccessible(page);
        });
    }
});
