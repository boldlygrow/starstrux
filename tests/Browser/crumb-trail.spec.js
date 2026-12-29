import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors, focused } from './support.js';

// How a page header's title row lays out: its title, the parents beside it, the line under it, and its actions
const header = (page, id) => page.evaluate((headerId) => {
    const root = document.getElementById(headerId);
    const h1 = root.querySelector('h1');
    const title = h1.querySelector('[data-slot="crumb-trail-title"]');
    const shown = (el) => el.checkVisibility() && el.getBoundingClientRect().width > 0;
    const line = root.querySelector('[data-slot="page-header-title"] p');
    // A button's words as they show: the text whose rendered width isn't zero (an icon-only action's label is set at 0)
    const words = (el) => {
        const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
        const shownText = [];
        for (let node = walker.nextNode(); node; node = walker.nextNode()) {
            const range = document.createRange();
            range.selectNodeContents(node);
            if (node.textContent.trim() !== '' && range.getBoundingClientRect().width > 0) shownText.push(node.textContent.trim());
        }
        return shownText.join(' ');
    };
    const buttons = [...root.querySelectorAll('[data-slot="page-header-actions"] .btn')].filter(shown)
        .map((b) => ({ text: words(b), width: Math.round(b.getBoundingClientRect().width), height: Math.round(b.getBoundingClientRect().height) }));

    return {
        title: h1.innerText.trim(),
        titleSize: getComputedStyle(title).fontSize,
        titleWhole: title.scrollWidth <= title.clientWidth && title.getBoundingClientRect().right <= h1.getBoundingClientRect().right + 0.5,
        parents: [...h1.querySelectorAll('[data-slot="crumb-trail-parents"] a')].map((a) => ({ label: a.textContent.trim(), shown: shown(a), cut: a.scrollWidth > a.clientWidth })),
        line: line && shown(line) ? line.innerText.trim() : null,
        buttons,
    };
}, id);

test.describe('page header title row', () => {
    for (const mode of ['light', 'dark']) {
        test(`keeps the page's own name whole; narrow, its parent under it and its action an icon (${mode})`, async ({ page }) => {
            // A phone: the title row is under 36rem
            await page.setViewportSize({ width: 390, height: 800 });
            const errors = await openFixture(page, 'crumb-trail', { mode });
            const three = await header(page, 'trail-three');
            expect(three.title).toBe('Platform Team');
            expect(three.titleWhole).toBe(true);
            expect(three.titleSize).toBe('16px');
            expect(three.parents.map((p) => p.shown)).toEqual([false, false]);
            // The line under it holds the nearest parent alone: no description, no sync time
            expect(three.line).toBe('Northwind Traders');
            await expect(page.locator('#trail-three [data-slot="page-header-parent"] a')).toHaveAttribute('href', '/customers/northwind');
            expect((await header(page, 'trail-two')).line).toBe('Customers');

            // The main action is its icon, the same 38px square as the "…", named by its label
            expect(three.buttons).toEqual([{ text: '', width: 38, height: 38 }, { text: '', width: 38, height: 38 }]);
            const action = page.locator('#trail-three [data-slot="page-header-action"] .btn');
            await expect(action).toHaveAccessibleName('Sync Now');
            // Its label shows as a tooltip, on hover and on keyboard focus
            const tip = page.locator('#trail-three [data-slot="page-header-action"] [role="tooltip"]');
            await action.hover();
            await expect(tip).toBeVisible();
            await expect(tip).toHaveText('Sync Now');
            await page.mouse.move(5, 790);
            await expect(tip).toBeHidden();
            await action.focus();
            await expect(tip).toBeVisible();
            await page.keyboard.press('Escape');
            await expect(tip).toBeHidden();

            // A form's Cancel and Save keep their words, a size down
            const form = await header(page, 'trail-form');
            expect(form.buttons).toEqual([{ text: 'Cancel', width: form.buttons[0].width, height: 32 }, { text: 'Create Team', width: form.buttons[1].width, height: 32 }]);
            await expectAccessible(page);

            // With room: the whole trail, the description and its time, the action's words and no tooltip
            await page.setViewportSize({ width: 900, height: 800 });
            const wide = await header(page, 'trail-three');
            expect(wide.titleWhole).toBe(true);
            expect(wide.parents.map((p) => [p.label, p.shown, p.cut])).toEqual([['Customers', true, false], ['Northwind Traders', true, false]]);
            expect(wide.line).toBe("Northwind's engineering platform group · Synced 2026-12-19 09:24 UTC");
            expect(wide.buttons.map((b) => [b.text, b.height])).toEqual([['Sync Now', 38], ['', 38]]);
            await expect(action).toHaveAccessibleName('Sync Now');
            await action.hover();
            await page.waitForTimeout(700);
            await expect(tip).toBeHidden();
            await page.mouse.move(5, 790);
            expect((await header(page, 'trail-form')).buttons.map((b) => b.height)).toEqual([38, 38]);

            // A parent too long for a wide row shortens before the title does
            await page.setViewportSize({ width: 700, height: 800 });
            const long = await header(page, 'trail-long');
            expect(long.titleWhole).toBe(true);
            expect(long.parents.map((p) => p.shown)).toEqual([true, true]);
            expect(long.parents[1].cut).toBe(true);
            await expectAccessible(page);
            expectNoErrors(errors);
        });
    }
});
