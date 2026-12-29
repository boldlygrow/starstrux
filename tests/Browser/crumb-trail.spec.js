import { test, expect } from '@playwright/test';
import { openFixture, expectAccessible, expectNoErrors } from './support.js';

// How a trail lays out in its page header: the page's own name, whether a parent shows, and whether it's shortened
const trail = (page, id) => page.evaluate((headerId) => {
    const h1 = document.querySelector(`#${headerId} h1`);
    const title = h1.querySelector('[data-slot="crumb-trail-title"]');
    const parents = [...h1.querySelectorAll('[data-slot="crumb-trail-parents"] a')].map((a) => ({
        label: a.textContent.trim(),
        shown: a.checkVisibility() && a.getBoundingClientRect().width > 0,
        cut: a.scrollWidth > a.clientWidth,
    }));
    const right = h1.getBoundingClientRect().right;

    return {
        size: getComputedStyle(title).fontSize,
        title: title.textContent.trim(),
        titleWhole: title.scrollWidth <= title.clientWidth && title.getBoundingClientRect().right <= right + 0.5,
        parents,
    };
}, id);

test.describe('crumb trail', () => {
    for (const mode of ['light', 'dark']) {
        test(`keeps the page's own name whole while the parents give way (${mode})`, async ({ page }) => {
            // A phone: under 24rem of title, only the nearest parent shows
            await page.setViewportSize({ width: 390, height: 800 });
            const errors = await openFixture(page, 'crumb-trail', { mode });
            const three = await trail(page, 'trail-three');
            expect(three.titleWhole).toBe(true);
            expect(three.parents.map((p) => [p.label, p.shown])).toEqual([['Customers', false], ['Northwind Traders', true]]);
            // and the whole trail a size down, 14px from 16px
            expect(three.size).toBe('14px');
            expect((await trail(page, 'trail-two')).titleWhole).toBe(true);
            await expect(page.locator('#trail-three h1')).toHaveAccessibleName(/Northwind Traders\s*Platform Team/);
            await expectAccessible(page);

            // A wide window: the whole trail; and, narrower, a parent too long for the row shortens before the title does
            await page.setViewportSize({ width: 900, height: 800 });
            const wide = await trail(page, 'trail-three');
            expect(wide.titleWhole).toBe(true);
            expect(wide.size).toBe('16px');
            expect(wide.parents.map((p) => [p.label, p.shown, p.cut])).toEqual([['Customers', true, false], ['Northwind Traders', true, false]]);
            await page.setViewportSize({ width: 600, height: 800 });
            const long = await trail(page, 'trail-long');
            expect(long.titleWhole).toBe(true);
            expect(long.parents.map((p) => p.shown)).toEqual([true, true]);
            expect(long.parents[1].cut).toBe(true);
            await expectAccessible(page);
            expectNoErrors(errors);
        });
    }
});
