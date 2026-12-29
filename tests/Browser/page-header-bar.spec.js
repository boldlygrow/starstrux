import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors } from './support.js';

// The tabs row of a record's page header: how much of the state, the other badges, the bookmark and the ID chip shows
// after every clipping box, whether the tabs scroll, and whether a tab is cut off where they don't
const bar = (page, id) => page.evaluate((headerId) => {
    const nav = document.querySelector(`#${headerId} nav`);
    const tail = nav.nextElementSibling;
    const shown = (el) => {
        const r = el.getBoundingClientRect();
        let left = Math.max(r.left, 0);
        let right = Math.min(r.right, window.innerWidth);
        for (let a = el.parentElement; a; a = a.parentElement) {
            if (getComputedStyle(a).overflowX !== 'visible') {
                const ar = a.getBoundingClientRect();
                left = Math.max(left, ar.left);
                right = Math.min(right, ar.right);
            }
        }
        return { whole: r.width > 0 && right - left >= r.width - 0.5, gone: right - left <= 0 || !el.checkVisibility() };
    };
    const badges = [...tail.querySelectorAll('span')].filter((s) => s.children.length === 0 && ['Active', 'Read Only'].includes(s.textContent.trim()))
        .map((s) => [s.textContent.trim(), shown(s.parentElement).whole]);
    const bookmark = tail.querySelector('[data-slot="page-header-trailing"] button');
    const chip = shown(tail.querySelector('[data-copy-text]'));

    return {
        badges,
        bookmark: bookmark ? shown(bookmark).whole : null,
        // The ID chip is either whole, shortened inside its own box, or gone: never cut by the row
        chip: chip.whole || chip.gone,
        tabsScroll: nav.scrollWidth > nav.clientWidth,
    };
}, id);

test.describe('page header bar', () => {
    for (const mode of ['light', 'dark']) {
        test(`keeps the state, badges and bookmark whole, scrolling the tabs instead (${mode})`, async ({ page }) => {
            await page.setViewportSize({ width: 390, height: 800 });
            const errors = await openFixture(page, 'page-header-bar', { mode });
            for (const width of [390, 768]) {
                await page.setViewportSize({ width, height: 800 });
                const three = await bar(page, 'bar-three');
                const four = await bar(page, 'bar-four');
                expect(three.badges, `${width}px`).toEqual([['Active', true]]);
                expect(four.badges, `${width}px`).toEqual([['Active', true], ['Read Only', true]]);
                expect(four.bookmark, `${width}px`).toBe(true);
                expect([three.chip, four.chip], `${width}px`).toEqual([true, true]);
            }
            // On a phone the tabs give way, scrolling
            await page.setViewportSize({ width: 390, height: 800 });
            expect((await bar(page, 'bar-four')).tabsScroll).toBe(true);
            await expectAccessible(page);

            // With room, nothing gives way: the tabs don't scroll and the ID shows whole
            await page.setViewportSize({ width: 1280, height: 800 });
            const wide = await bar(page, 'bar-four');
            expect(wide.tabsScroll).toBe(false);
            const chipWhole = await page.evaluate(() => {
                const chip = document.querySelector('#bar-four [data-copy-text] code');
                return chip.checkVisibility() && chip.scrollWidth <= chip.clientWidth;
            });
            expect(chipWhole).toBe(true);
            await expectAccessible(page);
            expectNoErrors(errors);
        });
    }
});
