import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

test.describe('struxRepeater', () => {
    test('add copies the template with its own ids and names, up to the limit, and delete removes a row', async ({ page }) => {
        const errors = await openFixture(page, 'form-repeater');
        const add = page.getByRole('button', { name: 'Add Option' });
        const rows = page.locator('#options-wrapper > [data-repeater-row]');

        await expect(rows).toHaveCount(1);
        await add.focus();
        await page.keyboard.press('Enter');
        await expect(rows).toHaveCount(2);
        await expect.poll(() => focused(page)).toBe('option-1');
        await expect(page.locator('#option-1')).toHaveAttribute('name', 'options[1]');
        await expect(page.getByLabel('Option', { exact: true }).nth(1)).toHaveId('option-1');

        await add.click();
        await expect(rows).toHaveCount(3);
        await expect(page.locator('#option-2')).toHaveAttribute('name', 'options[2]');
        await expect(add).toBeDisabled();

        // Delete the middle row: focus goes to the next row's field, and the add button comes back
        await rows.nth(1).getByRole('button', { name: 'Delete Option' }).click();
        await expect(rows).toHaveCount(2);
        await expect.poll(() => focused(page)).toBe('option-2');
        await expect(add).toBeEnabled();

        // A new copy takes a number no row uses
        await add.click();
        await expect(page.locator('[id^="option-"]')).toHaveCount(3);
        expect(await page.locator('#options-wrapper input').evaluateAll((inputs) => new Set(inputs.map((i) => i.id)).size)).toBe(3);

        await expectAccessible(page);
        expectNoErrors(errors);
    });
});
