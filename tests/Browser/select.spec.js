import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

// <x-strux::select>: a combobox button over a hidden native <select> (tests/Browser/fixtures/select.blade.php)
test.describe('select', () => {
    const native = (page) => page.locator('#select-client-value');
    const trigger = (page) => page.locator('#select-client');
    const list = (page) => page.locator('#select-client-popup');
    const option = (page, name) => page.locator('#select-client-listbox [role="option"]', { hasText: name });

    test('chooses with the pointer, sets the native select and dispatches input and change', async ({ page }) => {
        const errors = await openFixture(page, 'select');

        await expect(trigger(page)).toHaveText('Globex');
        await expect(trigger(page)).toHaveAttribute('aria-expanded', 'false');
        await expect(list(page)).toBeHidden();

        await trigger(page).click();
        await expect(trigger(page)).toHaveAttribute('aria-expanded', 'true');
        await expect(list(page)).toBeVisible();
        await expect(option(page, 'Globex')).toHaveAttribute('aria-selected', 'true');
        // The list sits under the button, as wide as it
        const [box, panel] = [await trigger(page).boundingBox(), await list(page).boundingBox()];
        expect(Math.round(panel.y)).toBe(Math.round(box.y + box.height + 8));
        expect(Math.round(panel.width)).toBe(Math.round(box.width));

        // A disabled option can't be chosen
        await option(page, 'Initech').click({ force: true });
        await expect(native(page)).toHaveValue('globex');

        await option(page, 'Umbrella').click();
        await expect(list(page)).toBeHidden();
        await expect(native(page)).toHaveValue('umbrella');
        await expect(trigger(page)).toHaveText('Umbrella');
        await expect.poll(() => focused(page)).toBe('select-client');
        expect(await page.evaluate(() => window.__events)).toEqual(['input:umbrella', 'change:umbrella']);

        // Outside click closes, leaving focus where the click put it
        await trigger(page).click();
        await page.mouse.click(1000, 700);
        await expect(list(page)).toBeHidden();
        // Leaving the field tells wire:model.blur
        expect(await page.evaluate(() => window.__events)).toEqual(['input:umbrella', 'change:umbrella', 'blur']);
        expectNoErrors(errors);
    });

    test('follows the keyboard map, skips disabled options, and returns focus on Escape', async ({ page }) => {
        const errors = await openFixture(page, 'select');
        const active = () => page.evaluate(() => {
            const id = document.getElementById('select-client').getAttribute('aria-activedescendant');
            return id ? document.getElementById(id).dataset.label : null;
        });

        await trigger(page).focus();
        await page.keyboard.press('ArrowDown');
        await expect(trigger(page)).toHaveAttribute('aria-expanded', 'true');
        expect(await active()).toBe('Globex');
        await page.keyboard.press('ArrowDown');
        expect(await active()).toBe('Umbrella');
        await page.keyboard.press('ArrowUp');
        expect(await active()).toBe('Globex');
        await page.keyboard.press('End');
        expect(await active()).toBe('Stark Industries');
        await page.keyboard.press('Home');
        expect(await active()).toBe('Acme');
        await page.keyboard.press('PageDown');
        expect(await active()).toBe('Stark Industries');
        await page.keyboard.press('PageUp');
        expect(await active()).toBe('Acme');

        // Escape closes without choosing, focus still on the button
        await page.keyboard.press('ArrowDown');
        await page.keyboard.press('Escape');
        await expect(list(page)).toBeHidden();
        await expect(native(page)).toHaveValue('globex');
        await expect.poll(() => focused(page)).toBe('select-client');

        // Typeahead opens on the first match; Enter chooses and closes
        await page.keyboard.press('h');
        await expect(list(page)).toBeVisible();
        expect(await active()).toBe('Hooli');
        await page.keyboard.press('Enter');
        await expect(list(page)).toBeHidden();
        await expect(native(page)).toHaveValue('hooli');

        // Space opens, Up moves, Space chooses
        await page.keyboard.press(' ');
        await page.keyboard.press('ArrowUp');
        await page.keyboard.press(' ');
        await expect(native(page)).toHaveValue('umbrella');

        // Tab chooses the active option and moves on
        await page.keyboard.press('Enter');
        await page.keyboard.press('Home');
        await page.keyboard.press('Tab');
        await expect(list(page)).toBeHidden();
        await expect(native(page)).toHaveValue('acme');
        await expect.poll(() => focused(page)).not.toBe('select-client');
        expectNoErrors(errors);
    });

    test('follows a value set on the native select by a script', async ({ page }) => {
        const errors = await openFixture(page, 'select');

        await page.evaluate(() => { document.getElementById('select-client-value').value = 'stark'; });
        await expect(trigger(page)).toHaveText('Stark Industries');
        // As Alpine's x-model (wire:model) does it, option by option
        await page.evaluate(() => {
            Array.from(document.getElementById('select-client-value').options).forEach((o) => { o.selected = o.value === 'acme'; });
        });
        await expect(trigger(page)).toHaveText('Acme');
        await trigger(page).click();
        await expect(option(page, 'Acme')).toHaveAttribute('aria-selected', 'true');
        await expect(option(page, 'Stark Industries')).toHaveAttribute('aria-selected', 'false');

        // A form reset goes back to the server's value
        await page.keyboard.press('Escape');
        await page.evaluate(() => document.getElementById('form').reset());
        await expect(trigger(page)).toHaveText('Globex');
        expectNoErrors(errors);
    });

    test('shows the placeholder, the floating label and an error', async ({ page }) => {
        const errors = await openFixture(page, 'select');

        await expect(page.locator('#select-plan')).toHaveText('Choose a plan');
        await expect(page.locator('#select-plan')).toHaveAttribute('aria-invalid', 'true');
        await expect(page.locator('#select-plan')).toHaveAttribute('aria-describedby', 'select-plan-helper');
        await expect(page.locator('#select-plan-helper')).toHaveText('Choose a plan.');
        await expect(page.locator('#select-plan-value')).toHaveValue('');
        await expect(page.getByRole('combobox', { name: 'Client' })).toHaveText('Globex');
        expectNoErrors(errors);
    });

    test('filters with its search field, says when nothing matches, and lists an empty value', async ({ page }) => {
        const errors = await openFixture(page, 'select');
        const country = page.locator('#select-country');
        const search = page.locator('#select-country-search');
        const rows = page.locator('#select-country-listbox [role="option"]:visible');

        await country.click();
        await expect.poll(() => focused(page)).toBe('select-country-search');
        await expect(rows).toHaveCount(4);
        await page.keyboard.type('fra');
        await expect(rows).toHaveText(['France']);
        await page.keyboard.type('nce!');
        await expect(rows).toHaveCount(0);
        await expect(page.locator('#select-country-popup [role="status"]')).toHaveText('No results found');

        // Escape clears the search first, then closes, back on the button
        await page.keyboard.press('Escape');
        await expect(search).toHaveValue('');
        await expect(rows).toHaveCount(4);
        await page.keyboard.press('Escape');
        await expect(page.locator('#select-country-popup')).toBeHidden();
        await expect.poll(() => focused(page)).toBe('select-country');

        await page.keyboard.press('Enter');
        await page.keyboard.type('germ');
        await page.keyboard.press('Enter');
        await expect(page.locator('#select-country-value')).toHaveValue('de');
        await expect(country).toHaveText('Germany');
        await country.click();
        await page.locator('#select-country-listbox [role="option"]', { hasText: 'None' }).click();
        await expect(page.locator('#select-country-value')).toHaveValue('');
        await expect(country).toHaveText('None');
        expectNoErrors(errors);
    });

    test('works as the member list\'s role picker, its list aligned to its end', async ({ page }) => {
        const errors = await openFixture(page, 'select');
        const role = page.getByRole('combobox', { name: 'Change role' });

        await expect(role).toHaveText('Admin');
        await role.focus();
        await page.keyboard.press('Enter');
        const popup = page.locator('#role-select-roles-dana-popup');
        await expect(popup).toBeVisible();
        const [box, panel] = [await role.boundingBox(), await popup.boundingBox()];
        expect(Math.round(panel.x + panel.width)).toBe(Math.round(box.x + box.width));
        await page.keyboard.press('ArrowUp');
        await page.keyboard.press('Enter');
        await expect(page.locator('select[name="roles[dana]"]')).toHaveValue('Can edit');
        await expect(role).toHaveText('Can edit');
        await expect.poll(() => focused(page)).toBe('role-select-roles-dana-toggle');
        expectNoErrors(errors);
    });

    test('is accessible, closed and open', async ({ page }) => {
        await openFixture(page, 'select');
        await expectAccessible(page);
        await trigger(page).click();
        await expect(list(page)).toHaveCSS('opacity', '1');
        await expectAccessible(page);
    });
});
