import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

// The bubble that describes, or names, the element with this id
const bubbleOf = (page, id) => page.locator(`#${id}`).locator('xpath=ancestor::div[@x-data="struxTooltip"][1]/span[@role="tooltip"]');

test.describe('tooltip', () => {
    test('opens on hover after a delay and on keyboard focus, closes on leave, blur and Escape', async ({ page }) => {
        const errors = await openFixture(page, 'tooltip');
        const exportTip = bubbleOf(page, 'export');

        // Hover: nothing at once, the bubble after the delay; the pointer can move onto it; leaving closes it
        await page.locator('#export').hover();
        await page.waitForTimeout(100);
        await expect(exportTip).toBeHidden();
        await expect(exportTip).toBeVisible();
        await exportTip.hover();
        await page.waitForTimeout(250);
        await expect(exportTip).toBeVisible();
        await page.mouse.move(5, 790);
        await expect(exportTip).toBeHidden();

        // Keyboard focus opens it, Escape closes it and focus stays, Tab on closes it for good
        await page.locator('#rail-tenants').focus();
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('export');
        await expect(exportTip).toBeVisible();
        await expect(page.locator('#export')).toHaveAccessibleDescription('Download a CSV of the current view');
        await page.keyboard.press('Escape');
        await expect(exportTip).toBeHidden();
        await expect.poll(() => focused(page)).toBe('export');

        // An icon-only button is named by its tooltip's words and not described twice; one tooltip at a time
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('invite');
        await expect(page.locator('#invite')).toHaveAccessibleName('Invite People');
        await expect(page.locator('#invite')).not.toHaveAttribute('aria-describedby');
        await expect(bubbleOf(page, 'invite')).toBeVisible();
        await expect(exportTip).toBeHidden();

        // A disabled button with a reason stays in the tab order, says why, and doesn't submit its form
        await page.keyboard.press('Tab');
        await expect.poll(() => focused(page)).toBe('save');
        await expect(page.locator('#save')).toHaveAttribute('aria-disabled', 'true');
        await expect(page.locator('#save')).toHaveAccessibleDescription('Fill in all required fields');
        await expect(bubbleOf(page, 'save')).toBeVisible();
        await page.keyboard.press('Enter');
        await page.keyboard.press('Space');
        await page.waitForTimeout(200);
        expect(page.url()).toContain('/tooltip.html');

        // Blur closes it
        await page.keyboard.press('Tab');
        await expect(bubbleOf(page, 'save')).toBeHidden();
        expectNoErrors(errors);
    });

    test('sits beside its trigger, inside the window, in a card header and on the rail', async ({ page }) => {
        const errors = await openFixture(page, 'tooltip');
        const width = page.viewportSize().width;

        await page.locator('#edge').hover();
        await expect(bubbleOf(page, 'edge')).toBeVisible();
        const edge = await bubbleOf(page, 'edge').boundingBox();
        const trigger = await page.locator('#edge').boundingBox();
        expect(edge.x + edge.width).toBeLessThanOrEqual(width - 7);
        expect(edge.y + edge.height).toBeLessThanOrEqual(trigger.y);

        // The rail's tooltip opens to the right, outside the rail's overflow
        await page.locator('#rail-tenants').hover();
        await expect(bubbleOf(page, 'rail-tenants')).toBeVisible();
        const rail = await bubbleOf(page, 'rail-tenants').boundingBox();
        const icon = await page.locator('#rail-tenants').boundingBox();
        expect(rail.x).toBeGreaterThanOrEqual(icon.x + icon.width);

        // The card menu's "…", inside an @container card header, gets its name as a tooltip right above it
        const more = page.getByRole('button', { name: 'Members Actions' });
        await more.hover();
        const tip = page.getByRole('tooltip', { name: 'Members Actions' });
        await expect(tip).toBeVisible();
        const box = await tip.boundingBox();
        const moreBox = await more.boundingBox();
        expect(Math.abs(box.x + box.width / 2 - (moreBox.x + moreBox.width / 2))).toBeLessThan(2);
        expect(moreBox.y - (box.y + box.height)).toBeGreaterThan(0);
        expect(moreBox.y - (box.y + box.height)).toBeLessThan(12);

        await expectAccessible(page);
        expectNoErrors(errors);
    });
});
