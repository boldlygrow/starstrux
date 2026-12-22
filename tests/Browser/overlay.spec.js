import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

// Whether the page behind the open dialog can take focus (it's inert while a dialog is modal)
const canFocus = (page, id) => page.evaluate((target) => {
    document.getElementById(target).focus();
    return document.activeElement?.id === target;
}, id);

test.describe('modal (struxDialog)', () => {
    test('opens from its trigger, keeps Tab inside, closes on Escape and gives focus back', async ({ page }) => {
        const errors = await openFixture(page, 'overlay');
        const dialog = page.locator('#confirm-delete');

        await page.locator('#open-modal').click();
        await expect(dialog).toBeVisible();
        await expect(dialog).toHaveJSProperty('open', true);
        await expect.poll(() => focused(page)).toBe('modal-x');
        expect(await canFocus(page, 'before')).toBe(false);
        await page.locator('#modal-x').focus();

        await page.keyboard.press('Shift+Tab');
        await expect.poll(() => focused(page)).toBe('modal-confirm');
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('modal-x');
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('modal-name');

        await page.keyboard.press('Escape');
        await expect(dialog).toBeHidden();
        await expect.poll(() => focused(page)).toBe('open-modal');
        expect(await canFocus(page, 'before')).toBe(true);
        expectNoErrors(errors);
    });

    test('opens by its trigger and by event; closes by its buttons, the backdrop and an event', async ({ page }) => {
        const errors = await openFixture(page, 'overlay');
        const dialog = page.locator('#confirm-delete');

        // Alpine's $dispatch, under the CSP build
        await page.locator('#event-open').click();
        await expect(dialog).toBeVisible();
        await page.locator('#modal-cancel').click();
        await expect(dialog).toBeHidden();
        await expect.poll(() => focused(page)).toBe('event-open');

        // A click on the dimmed page closes it, and focus goes back to its trigger
        await page.locator('#open-modal').click();
        await expect(dialog).toBeVisible();
        await page.mouse.click(8, 780);
        await expect(dialog).toBeHidden();
        await expect.poll(() => focused(page)).toBe('open-modal');

        // What Livewire's $this->dispatch('strux-open-dialog', id: …) sends
        await page.evaluate(() => window.dispatchEvent(new CustomEvent('strux-open-dialog', { detail: { id: 'confirm-delete' } })));
        await expect(dialog).toBeVisible();
        await page.evaluate(() => window.dispatchEvent(new CustomEvent('strux-close-dialog', { detail: { id: 'confirm-delete' } })));
        await expect(dialog).toBeHidden();
        expectNoErrors(errors);
    });

    test('is accessible open, in light mode', async ({ page }) => {
        await openFixture(page, 'overlay');
        await page.locator('#open-modal').click();
        await expect(page.locator('#confirm-delete')).toBeVisible();
        await expectAccessible(page);
    });
});

test.describe('sidebar drawer (struxDialog) and its collapsible group', () => {
    test.use({ viewport: { width: 600, height: 800 } });

    test('opens from the menu button, keeps Tab inside, toggles a group, closes on Escape and at md', async ({ page }) => {
        const errors = await openFixture(page, 'overlay');
        const drawer = page.locator('#mobile-nav');
        const group = page.locator('#sidebar-group-workspace-toggle');

        await page.locator('#open-drawer').click();
        await expect(drawer).toBeVisible();
        await expect(page.locator('#mobile-nav button[aria-label="Close Menu"]')).toBeFocused();
        expect(await canFocus(page, 'before')).toBe(false);

        // Down the drawer and round again
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('sidebar-group-workspace-toggle');
        await page.keyboard.press('Shift+Tab');
        await page.keyboard.press('Shift+Tab');
        await expect.poll(() => focused(page)).toBe('nav-billing');
        await page.keyboard.press('Tab');
        await expect(page.locator('#mobile-nav button[aria-label="Close Menu"]')).toBeFocused();

        // The group: Enter shuts it and opens it again (x-collapse under the CSP build)
        await group.focus();
        await page.keyboard.press('Enter');
        await expect(group).toHaveAttribute('aria-expanded', 'false');
        await expect(page.locator('#nav-home')).toBeHidden();
        await page.keyboard.press('Enter');
        await expect(group).toHaveAttribute('aria-expanded', 'true');
        await expect(page.locator('#nav-home')).toBeVisible();

        await page.keyboard.press('Escape');
        await expect(drawer).toBeHidden();
        await expect.poll(() => focused(page)).toBe('open-drawer');

        // Left open as the window reaches md, it closes itself
        await page.locator('#open-drawer').click();
        await expect(drawer).toBeVisible();
        await page.setViewportSize({ width: 1024, height: 800 });
        await expect(drawer).toHaveJSProperty('open', false);
        expect(await canFocus(page, 'before')).toBe(true);
        expectNoErrors(errors);
    });

    test('is accessible open, in light mode', async ({ page }) => {
        await openFixture(page, 'overlay');
        await page.locator('#open-drawer').click();
        await expect(page.locator('#mobile-nav')).toBeVisible();
        await expectAccessible(page);
    });
});
