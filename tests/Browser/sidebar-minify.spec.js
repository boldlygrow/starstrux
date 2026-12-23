import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors } from './support.js';

const width = (locator) => locator.evaluate((el) => el.getBoundingClientRect().width);

test.describe('push-mini sidebar minify toggle (struxMinify)', () => {
    test('a click, Enter and Space minify the sidebar to its icons and back', async ({ page }) => {
        const errors = await openFixture(page, 'sidebar-minify');
        const sidebar = page.locator('#app-sidebar');
        const toggle = page.getByRole('button', { name: 'Minify Navigation' });
        const minified = page.locator('#app-sidebar [data-minified]');
        const label = page.locator('#nav-home span');

        await expect(sidebar).toBeVisible();
        await expect(minified).toHaveCount(0);
        await expect(toggle).toHaveAttribute('aria-pressed', 'false');
        await expect.poll(() => width(label)).toBeGreaterThan(20);

        await toggle.click();
        await expect(minified).toHaveCount(1);
        await expect(toggle).toHaveAttribute('aria-pressed', 'true');
        await expect.poll(() => width(sidebar)).toBe(64);
        // The labels leave the screen but stay the rows' names, and a group's toggle hides with its label
        await expect.poll(() => width(label)).toBeLessThanOrEqual(1);
        await expect(page.locator('#nav-home')).toHaveAccessibleName('Home');
        await expect(page.locator('#sidebar-group-settings-toggle')).toBeHidden();
        await expect(page.locator('#nav-members')).toBeVisible();

        await toggle.focus();
        await page.keyboard.press('Enter');
        await expect(minified).toHaveCount(0);
        await expect(toggle).toHaveAttribute('aria-pressed', 'false');
        await expect.poll(() => width(label)).toBeGreaterThan(20);
        await expect.poll(() => width(sidebar)).toBe(260);

        await page.keyboard.press(' ');
        await expect(minified).toHaveCount(1);
        await expect(toggle).toBeFocused();
        expectNoErrors(errors);
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible expanded and minified, in ${mode} mode`, async ({ page }) => {
            await openFixture(page, 'sidebar-minify', { mode });
            await expectAccessible(page);
            await page.getByRole('button', { name: 'Minify Navigation' }).click();
            await expect(page.locator('#app-sidebar [data-minified]')).toHaveCount(1);
            await expectAccessible(page);
        });
    }
});
