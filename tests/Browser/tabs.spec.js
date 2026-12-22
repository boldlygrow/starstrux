import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

// Morph the fixture back to the HTML the server sent, as a Livewire update would.
async function morphToServerHtml(page) {
    await page.evaluate(async () => {
        const html = await (await fetch(window.location.href)).text();
        const fresh = new DOMParser().parseFromString(html, 'text/html').getElementById('fixture');
        window.Alpine.morph(document.getElementById('fixture'), fresh.outerHTML);
    });
}

test.describe('struxTabs', () => {
    test('click and the arrow keys switch tabs and panels, and the choice survives a morph', async ({ page }) => {
        const errors = await openFixture(page, 'tabs');
        const tab = (name) => page.locator(`#account-tab-${name}`);
        const panel = (name) => page.locator(`#account-panel-${name}`);

        await expect(tab('profile')).toHaveAttribute('aria-selected', 'true');
        await expect(tab('security')).toHaveAttribute('tabindex', '-1');
        await expect(panel('profile')).toBeVisible();
        await expect(panel('security')).toBeHidden();
        // A panel with nothing focusable takes focus itself; one with a button doesn't
        await expect(panel('profile')).toHaveAttribute('tabindex', '0');
        await expect(panel('security')).not.toHaveAttribute('tabindex');

        await tab('api').click();
        await expect(panel('api')).toBeVisible();
        await expect(panel('profile')).toBeHidden();

        await page.keyboard.press('Home');
        await expect.poll(() => focused(page)).toBe('account-tab-profile');
        await page.keyboard.press('ArrowRight');
        await expect.poll(() => focused(page)).toBe('account-tab-security');
        await expect(tab('security')).toHaveAttribute('aria-selected', 'true');
        await expect(tab('security')).toHaveAttribute('tabindex', '0');
        await expect(panel('security')).toBeVisible();
        await page.keyboard.press('End');
        await expect(tab('api')).toHaveAttribute('aria-selected', 'true');
        await page.keyboard.press('ArrowRight');
        await expect(tab('profile')).toHaveAttribute('aria-selected', 'true');
        await page.keyboard.press('ArrowLeft');
        await expect(tab('api')).toHaveAttribute('aria-selected', 'true');
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('account-panel-api');

        await morphToServerHtml(page);
        await expect(tab('api')).toHaveAttribute('aria-selected', 'true');
        await expect(tab('profile')).toHaveAttribute('aria-selected', 'false');
        await expect(panel('api')).toBeVisible();
        await expect(panel('profile')).toBeHidden();

        await expectAccessible(page);
        expectNoErrors(errors);
    });

    test('a narrow kanban shows one column at a time through its tabs', async ({ page }) => {
        const errors = await openFixture(page, 'tabs');

        await expect(page.locator('#board-col-todo')).toBeVisible();
        await expect(page.locator('#board-col-doing')).toBeHidden();

        await page.locator('#board-tab-todo').focus();
        await page.keyboard.press('ArrowRight');
        await expect(page.locator('#board-tab-doing')).toHaveAttribute('aria-selected', 'true');
        await expect(page.locator('#board-col-doing')).toBeVisible();
        await expect(page.locator('#board-col-todo')).toBeHidden();

        await morphToServerHtml(page);
        await expect(page.locator('#board-col-doing')).toBeVisible();
        await expect(page.locator('#board-col-todo')).toBeHidden();
        expectNoErrors(errors);
    });
});
