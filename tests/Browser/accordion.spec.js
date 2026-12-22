import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('struxAccordion and struxDisclosure', () => {
    test('one item open at a time, the arrow keys move between items, and a group can keep several open', async ({ page }) => {
        const errors = await openFixture(page, 'accordion');
        const toggle = (slug) => page.locator(`#accordion-item-${slug}-toggle`);
        const content = (slug) => page.locator(`#accordion-item-${slug}-content`);
        const first = 'can-i-cancel-at-any-time';
        const second = 'do-you-offer-discounts';
        const third = 'where-is-my-data-stored';

        await expect(toggle(first)).toHaveAttribute('aria-expanded', 'true');
        await expect(content(first)).toBeVisible();
        await expect(content(second)).toBeHidden();

        await toggle(first).focus();
        await page.keyboard.press('ArrowDown');
        await expect.poll(() => focused(page)).toBe(`accordion-item-${second}-toggle`);
        await page.keyboard.press('Enter');
        await expect(toggle(second)).toHaveAttribute('aria-expanded', 'true');
        await expect(content(second)).toBeVisible();
        await expect(toggle(first)).toHaveAttribute('aria-expanded', 'false');
        await expect(content(first)).toBeHidden();

        await page.keyboard.press('End');
        await expect.poll(() => focused(page)).toBe(`accordion-item-${third}-toggle`);
        await page.keyboard.press('Home');
        await expect.poll(() => focused(page)).toBe(`accordion-item-${first}-toggle`);
        await page.keyboard.press('ArrowUp');
        await expect.poll(() => focused(page)).toBe(`accordion-item-${third}-toggle`);
        await page.keyboard.press('Space');
        await expect(content(third)).toBeVisible();
        await expect(content(second)).toBeHidden();
        await page.keyboard.press('Space');
        await expect(toggle(third)).toHaveAttribute('aria-expanded', 'false');
        await expect(content(third)).toBeHidden();

        // Always open: the two items open independently
        await toggle('first-question').click();
        await toggle('second-question').click();
        await expect(content('first-question')).toBeVisible();
        await expect(content('second-question')).toBeVisible();

        await expectAccessible(page);
        expectNoErrors(errors);
    });

    test('show more reveals the rows, hides its button and moves focus into them', async ({ page }) => {
        const errors = await openFixture(page, 'accordion');
        const button = page.locator('#more-teammates-toggle');

        await expect(page.locator('#more-teammates')).toBeHidden();
        await button.focus();
        await page.keyboard.press('Enter');
        await expect(page.locator('#more-teammates')).toBeVisible();
        await expect(button).toBeHidden();
        await expect(page.locator('a[href="#bob"]')).toBeFocused();
        expectNoErrors(errors);
    });

    test('the subnav toggle in the header opens and closes the folded list below lg', async ({ page }) => {
        await page.setViewportSize({ width: 800, height: 800 });
        const errors = await openFixture(page, 'accordion');
        const toggle = page.locator('#workspace-subnav-toggle');
        const list = page.locator('#workspace-subnav');

        await expect(list).toBeHidden();
        await toggle.focus();
        await page.keyboard.press('Enter');
        await expect(toggle).toHaveAttribute('aria-expanded', 'true');
        await expect(list).toBeVisible();
        await page.keyboard.press('Enter');
        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(list).toBeHidden();
        expectNoErrors(errors);
    });
});
