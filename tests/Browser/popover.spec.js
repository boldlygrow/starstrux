import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('popover', () => {
    test('opens from its button, closes on Escape and outside, and hands focus back', async ({ page }) => {
        const errors = await openFixture(page, 'popover');
        const trigger = page.locator('#sync-trigger');
        const panel = page.locator('#sync-help-panel');

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(trigger).toHaveAttribute('aria-controls', 'sync-help-panel');
        await expect(panel).toBeHidden();

        // Pointer: open below the button, a click outside closes it
        await trigger.click();
        await expect(panel).toBeVisible();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        const button = await trigger.boundingBox();
        await expect.poll(async () => (await panel.boundingBox()).y).toBeGreaterThan(button.y + button.height);
        await page.locator('#elsewhere').click();
        await expect(panel).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');

        // Keyboard: Enter opens, Tab moves into the panel, Escape closes and focus goes back to the button
        await trigger.focus();
        await page.keyboard.press('Enter');
        await expect(panel).toBeVisible();
        await expect.poll(() => focused(page)).toBe('sync-trigger');
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('sync-docs');
        await page.keyboard.press('Escape');
        await expect(panel).toBeHidden();
        await expect.poll(() => focused(page)).toBe('sync-trigger');
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');

        // An icon trigger is wrapped in a button named by `label`
        const icon = page.getByRole('button', { name: 'About Members' });
        await icon.click();
        await expect(page.locator('#members-help-panel')).toHaveCSS('opacity', '1'); // after the fade, for axe's contrast
        await expectAccessible(page);
        await page.keyboard.press('Escape');
        await expect(page.locator('#members-help-panel')).toBeHidden();
        expectNoErrors(errors);
    });
});
