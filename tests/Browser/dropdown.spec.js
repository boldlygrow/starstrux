import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('dropdown', () => {
    test('the keyboard opens it, moves through its items and closes it back on the trigger', async ({ page }) => {
        const errors = await openFixture(page, 'dropdown');
        const trigger = page.locator('#actions');
        const menu = page.locator('#actions-menu');

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(trigger).toHaveAttribute('aria-controls', 'actions-menu');
        await expect(menu).toBeHidden();

        // Enter opens on the first item; the arrow keys skip the disabled one and wrap
        await trigger.focus();
        await page.keyboard.press('Enter');
        await expect(menu).toBeVisible();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect.poll(() => focused(page)).toBe('item-archive');
        await page.keyboard.press('ArrowDown');
        await expect.poll(() => focused(page)).toBe('item-copy');
        await page.keyboard.press('End');
        await expect.poll(() => focused(page)).toBe('item-delete');
        await page.keyboard.press('ArrowDown');
        await expect.poll(() => focused(page)).toBe('item-archive');
        await page.keyboard.press('Home');
        await expect.poll(() => focused(page)).toBe('item-archive');
        await page.keyboard.press('d');
        await expect.poll(() => focused(page)).toBe('item-delete');

        // Escape closes it and returns focus to the trigger
        await page.keyboard.press('Escape');
        await expect(menu).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect.poll(() => focused(page)).toBe('actions');

        // ArrowUp opens on the last item; Tab closes it and moves on
        await page.keyboard.press('ArrowUp');
        await expect.poll(() => focused(page)).toBe('item-delete');
        await page.keyboard.press('Tab');
        await expect(menu).toBeHidden();
        await expect.poll(() => focused(page)).toBe('after');

        // Space opens it too
        await trigger.focus();
        await page.keyboard.press(' ');
        await expect.poll(() => focused(page)).toBe('item-archive');
        await page.keyboard.press('Escape');
        expectNoErrors(errors);
    });

    test('the pointer opens it; choosing an item or clicking outside closes it', async ({ page }) => {
        const errors = await openFixture(page, 'dropdown');
        const trigger = page.locator('#actions');
        const menu = page.locator('#actions-menu');

        await trigger.click();
        await expect(menu).toBeVisible();
        await page.locator('#item-archive').click();
        await expect(page).toHaveURL(/#archived$/);
        await expect(menu).toBeHidden();

        await trigger.click();
        await expect(menu).toBeVisible();
        await page.mouse.click(5, 790);
        await expect(menu).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        expectNoErrors(errors);
    });

    test('the page header\'s "…" menu opens inside the window and only one menu is open at a time', async ({ page }) => {
        const errors = await openFixture(page, 'dropdown');
        const more = page.locator('#page-actions-okta-connection-actions');
        const menu = page.locator('#page-actions-okta-connection-actions-menu');

        await page.locator('#actions').click();
        await more.click();
        await expect(menu).toBeVisible();
        await expect(page.locator('#actions-menu')).toBeHidden();
        await expect(menu).toHaveAttribute('role', 'menu');
        await expect(menu).toHaveAttribute('aria-labelledby', 'page-actions-okta-connection-actions');

        const box = await menu.boundingBox();
        const width = await page.evaluate(() => document.documentElement.clientWidth);
        expect(box.x).toBeGreaterThanOrEqual(0);
        expect(box.x + box.width).toBeLessThanOrEqual(width);

        await expectAccessible(page);
        await page.keyboard.press('Escape');
        await expect.poll(() => focused(page)).toBe('page-actions-okta-connection-actions');
        expectNoErrors(errors);
    });
});
