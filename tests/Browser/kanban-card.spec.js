import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('kanban.card', () => {
    test('its title opens the drawer from the keyboard and the pointer, and focus comes back to it', async ({ page }) => {
        const errors = await openFixture(page, 'kanban-card');
        const card = page.locator('[data-kanban-card="TC-201"]');
        const title = card.locator('[data-kanban-open]');
        const drawer = page.locator('#ticket-drawer');
        const close = page.locator('#ticket-drawer button[aria-label="Close"]');

        await expect(title).toHaveAttribute('aria-controls', 'ticket-drawer');
        await expect(title).toHaveAttribute('aria-haspopup', 'dialog');

        // Keyboard focus on the title outlines the whole card
        await page.keyboard.press('Tab');
        await expect(title).toBeFocused();
        await expect(card).toHaveCSS('outline-style', 'solid');
        await page.keyboard.press('Enter');
        await expect(drawer).toBeVisible();
        await expect(close).toBeFocused();
        await page.keyboard.press('Escape');
        await expect(drawer).toBeHidden();
        await expect(title).toBeFocused();

        await title.click();
        await expect(drawer).toBeVisible();
        await close.click();
        await expect(drawer).toBeHidden();
        await expect(title).toBeFocused();
        expectNoErrors(errors);
    });

    test('its menu opens from the pointer and the keyboard; Escape closes it and focus returns', async ({ page }) => {
        const errors = await openFixture(page, 'kanban-card');
        const trigger = page.locator('#kanban-card-tc-201-menu');
        const menu = page.locator('#kanban-card-tc-201-menu-menu');

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(menu).toBeHidden();

        // Choosing an item closes it
        await trigger.click();
        await expect(menu).toBeVisible();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(trigger).toHaveAttribute('aria-controls', 'kanban-card-tc-201-menu-menu');
        await page.locator('#move-done').click();
        await expect(menu).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');

        await trigger.focus();
        await page.keyboard.press('Enter');
        await expect(menu).toBeVisible();
        await expect.poll(() => focused(page)).toBe('move-review');
        await page.keyboard.press('ArrowDown');
        await expect.poll(() => focused(page)).toBe('move-done');
        await page.keyboard.press('Escape');
        await expect(menu).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect.poll(() => focused(page)).toBe('kanban-card-tc-201-menu');
        expectNoErrors(errors);
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible with its menu open, in ${mode} mode`, async ({ page }) => {
            await openFixture(page, 'kanban-card', { mode });
            await page.locator('#kanban-card-tc-201-menu').click();
            await expect(page.locator('#kanban-card-tc-201-menu-menu')).toHaveCSS('opacity', '1'); // after the fade, for axe's contrast
            await expectAccessible(page);
        });
    }
});
