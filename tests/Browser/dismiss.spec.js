import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('struxDismiss', () => {
    test('dismissing an alert or a badge hides it and moves focus to the next control', async ({ page }) => {
        const errors = await openFixture(page, 'dismiss');
        await expectAccessible(page);

        const alert = page.locator('.card-alert');
        await alert.getByRole('button', { name: 'Dismiss' }).focus();
        await page.keyboard.press('Enter');
        await expect(alert).toBeHidden();
        await expect.poll(() => focused(page)).toBe('after-alert');

        const badge = page.getByRole('button', { name: 'Dismiss Pending Review' });
        await badge.focus();
        await page.keyboard.press('Space');
        await expect(badge).toBeHidden();
        await expect.poll(() => focused(page)).toBe('after-badge');

        // The last one on the page: focus goes back to the control before it
        await page.locator('[role="alert"]', { hasText: 'running late' }).getByRole('button', { name: 'Dismiss' }).click();
        await expect(page.getByText('The sync is running late.')).toBeHidden();
        await expect.poll(() => focused(page)).toBe('after-badge');
        expectNoErrors(errors);
    });
});
