import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

// Whether the page behind the drawer can take focus (it's inert while a dialog is modal)
const canFocus = (page, id) => page.evaluate((target) => {
    document.getElementById(target).focus();
    return document.activeElement?.id === target;
}, id);

const isModal = (locator) => locator.evaluate((dialog) => dialog.matches(':modal'));

test.describe('describe-sidebar overlay (struxDialog)', () => {
    test('opens from its trigger, keeps Tab inside, closes on Escape and gives focus back', async ({ page }) => {
        const errors = await openFixture(page, 'describe-sidebar-overlay');
        const drawer = page.locator('#ticket-drawer');
        const close = page.locator('#ticket-drawer button[aria-label="Close"]');

        await expect(drawer).toBeHidden();
        await page.locator('#open-ticket').click();
        await expect(drawer).toBeVisible();
        expect(await isModal(drawer)).toBe(true);
        await expect(close).toBeFocused();
        expect(await canFocus(page, 'before')).toBe(false);

        // Through the footer's buttons and round again, both ways
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('ticket-reassign');
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('ticket-done');
        await page.keyboard.press('Tab');
        await expect(close).toBeFocused();
        await page.keyboard.press('Shift+Tab');
        await expect.poll(() => focused(page)).toBe('ticket-done');

        await page.keyboard.press('Escape');
        await expect(drawer).toBeHidden();
        await expect.poll(() => focused(page)).toBe('open-ticket');
        expect(await canFocus(page, 'before')).toBe(true);
        expectNoErrors(errors);
    });

    test('Enter on its trigger opens it; its close button and the backdrop close it', async ({ page }) => {
        const errors = await openFixture(page, 'describe-sidebar-overlay');
        const drawer = page.locator('#ticket-drawer');

        await page.locator('#open-ticket').focus();
        await page.keyboard.press('Enter');
        await expect(drawer).toBeVisible();
        await page.locator('#ticket-drawer button[aria-label="Close"]').click();
        await expect(drawer).toBeHidden();
        await expect.poll(() => focused(page)).toBe('open-ticket');

        // A click on the dimmed page, away from the drawer at the end edge
        await page.locator('#open-ticket').click();
        await expect(drawer).toBeVisible();
        await page.mouse.click(8, 780);
        await expect(drawer).toBeHidden();
        await expect.poll(() => focused(page)).toBe('open-ticket');
        expectNoErrors(errors);
    });

    test('with `open` it renders open but not modal; Escape inside it closes it, and focus moves on to the page', async ({ page }) => {
        const errors = await openFixture(page, 'describe-sidebar-overlay');
        const linked = page.locator('#linked-drawer');
        const close = page.locator('#linked-drawer button[aria-label="Close"]');

        await expect(linked).toBeVisible();
        expect(await isModal(linked)).toBe(false);
        // The page behind stays in reach, Escape there leaves the drawer open, and Tab passes in and out of it
        expect(await canFocus(page, 'before')).toBe(true);
        await page.keyboard.press('Escape');
        await expect(linked).toBeVisible();
        await page.locator('#open-ticket').focus();
        await page.keyboard.press('Tab');
        await expect(close).toBeFocused();
        await page.keyboard.press('Shift+Tab');
        await expect.poll(() => focused(page)).toBe('open-ticket');

        // With nothing that opened it to go back to, focus moves on to the page's <main>, not the body
        await page.keyboard.press('Tab');
        await page.keyboard.press('Escape');
        await expect(linked).toBeHidden();
        await expect(linked).toHaveJSProperty('open', false);
        await expect.poll(() => focused(page)).toBe('fixture');
        expectNoErrors(errors);
    });

    test('with `open`, its close button closes it, and focus moves on to the page', async ({ page }) => {
        const errors = await openFixture(page, 'describe-sidebar-overlay');
        const linked = page.locator('#linked-drawer');

        await page.locator('#linked-drawer button[aria-label="Close"]').click();
        await expect(linked).toBeHidden();
        await expect.poll(() => focused(page)).toBe('fixture');
        expectNoErrors(errors);
    });

    for (const mode of ['light', 'dark']) {
        test(`is accessible open, in ${mode} mode`, async ({ page }) => {
            await openFixture(page, 'describe-sidebar-overlay', { mode });
            await page.locator('#open-ticket').click();
            await expect(page.locator('#ticket-drawer')).toHaveCSS('translate', 'none'); // in place, after the slide
            await expectAccessible(page);
        });
    }
});
