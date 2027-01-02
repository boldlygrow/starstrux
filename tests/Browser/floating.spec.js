import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors } from './support.js';

// window.struxPlaceFloating (<x-strux::floating.script>) places the menus, tooltips and the select's list. Near the
// window's edges each flips to the side with room and stays 8px inside (tests/Browser/fixtures/floating.blade.php).
// Positions are rounded to whole pixels, so edges are compared to within half a pixel.
const bubbleOf = (page, id) => page.locator(`#${id}`).locator('xpath=ancestor::div[@x-data="struxTooltip"][1]/span[@role="tooltip"]');

const expectInside = async (page, box) => {
    const win = await page.evaluate(() => ({ width: document.documentElement.clientWidth, height: document.documentElement.clientHeight }));
    expect(box.x).toBeGreaterThanOrEqual(7.5);
    expect(box.y).toBeGreaterThanOrEqual(7.5);
    expect(box.x + box.width).toBeLessThanOrEqual(win.width - 7.5);
    expect(box.y + box.height).toBeLessThanOrEqual(win.height - 7.5);
};

test.describe('floating placement', () => {
    test('a menu in the bottom-right corner opens above its trigger, shifted to stay inside the window', async ({ page }) => {
        const errors = await openFixture(page, 'floating');
        const trigger = page.locator('#corner-menu');
        const menu = page.locator('#corner-menu-menu');

        await trigger.click();
        await expect(menu).toBeVisible();
        const [button, panel] = [await trigger.boundingBox(), await menu.boundingBox()];
        // Above, with the 8px gap, rather than below its start
        expect(Math.abs(panel.y + panel.height - (button.y - 8))).toBeLessThanOrEqual(0.5);
        // Lined up with the trigger's start it would run past the right edge, so it moves left
        expect(panel.x).toBeLessThan(button.x);
        await expectInside(page, panel);

        await page.keyboard.press('Escape');
        await expect(menu).toBeHidden();
        expectNoErrors(errors);
    });

    test('tooltips at the bottom and right edges open on the other side, inside the window', async ({ page }) => {
        const errors = await openFixture(page, 'floating');

        await page.locator('#corner-tip').hover();
        await expect(bubbleOf(page, 'corner-tip')).toBeVisible();
        const [below, belowTrigger] = [await bubbleOf(page, 'corner-tip').boundingBox(), await page.locator('#corner-tip').boundingBox()];
        expect(Math.abs(below.y + below.height - (belowTrigger.y - 6))).toBeLessThanOrEqual(0.5);
        await expectInside(page, below);

        await page.locator('#edge-tip').hover();
        await expect(bubbleOf(page, 'edge-tip')).toBeVisible();
        const [right, rightTrigger] = [await bubbleOf(page, 'edge-tip').boundingBox(), await page.locator('#edge-tip').boundingBox()];
        // Its width follows its text, which isn't a whole number of pixels, and the script places it by its width
        // rounded (offsetWidth), so its far edge is within a pixel, not half of one
        expect(Math.abs(right.x + right.width - (rightTrigger.x - 6))).toBeLessThanOrEqual(1);
        await expectInside(page, right);

        expectNoErrors(errors);
    });

    test('a select in the bottom-right corner opens its list above, as wide as the button', async ({ page }) => {
        const errors = await openFixture(page, 'floating');
        const trigger = page.locator('#select-region');
        const list = page.locator('#select-region-popup');

        await trigger.click();
        await expect(list).toBeVisible();
        await expect(list).toHaveAttribute('data-side', 'top');
        const [button, panel] = [await trigger.boundingBox(), await list.boundingBox()];
        expect(Math.abs(panel.y + panel.height - (button.y - 8))).toBeLessThanOrEqual(0.5);
        expect(Math.abs(panel.width - button.width)).toBeLessThanOrEqual(0.5);
        await expectInside(page, panel);

        await page.keyboard.press('Escape');
        await expect(list).toBeHidden();
        await expectAccessible(page);
        expectNoErrors(errors);
    });

    test('a select that always opens upward keeps its list above when it\'s capped to a fraction of a pixel', async ({ page }) => {
        const errors = await openFixture(page, 'floating');
        const trigger = page.locator('#select-zone');
        const list = page.locator('#select-zone-popup');

        // The fixture's premise: less room above than the list needs, with a fraction of half a pixel or more
        const button = await trigger.boundingBox();
        const room = button.y - 16;
        expect(room % 1).toBeGreaterThanOrEqual(0.5);

        await trigger.click();
        await expect(list).toBeVisible();
        await expect(list).toHaveAttribute('data-side', 'top');
        const panel = await list.boundingBox();
        expect(panel.height).toBeLessThan(await list.evaluate((el) => el.scrollHeight));
        expect(Math.abs(panel.y + panel.height - (button.y - 8))).toBeLessThanOrEqual(0.5);
        await expectInside(page, panel);

        expectNoErrors(errors);
    });
});
