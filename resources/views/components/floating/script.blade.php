{{--
    <x-strux::floating.script> — Defines `window.struxPlaceFloating`, the one
    placement every floating part of Starstrux uses: menus
    (<x-strux::dropdown> and the menus built on it), tooltips and popovers
    (<x-strux::tooltip>, <x-strux::popover>) and the select's list
    (<x-strux::select>). Loaded by <x-strux::layouts.app> before their
    scripts, and by each of their scripts, so it's there wherever one of them
    is. Running it twice is harmless: the guard keeps the first.

    window.struxPlaceFloating(anchor, floating, options)
        Puts `floating`, an element in the browser's top layer (a popover,
        position: fixed), beside `anchor` in the window's coordinates: it
        sets the element's left and top, in whole pixels, and returns
        `{ x, y, side }`. It goes on the placement's side; with `flip: 'room'`
        it first moves to the other side when it doesn't fit and that side
        has more room. Then its height is capped to the room there (with
        `maxHeight`), and if it still doesn't fit, it moves to the other side
        when it fits there. Last, it shifts along its side to stay `margin`
        inside the window. Window coordinates are right in any context,
        since the top layer's containing block is the window: an
        @container, a transformed dialog or a scrolling panel around the
        anchor changes nothing.

    Options
        placement   side[-align]: top, right, bottom or left, then start or
                    end to line up with that edge of the anchor (centred
                    without one; start and end follow the anchor's
                    direction). `'auto'`: top when it fits there, else bottom.
                    Default `'bottom'`.
        gap         px between the anchor and the element. Default 8.
        margin      px the element keeps inside the window. Default 8.
        flip        `'fit'` (default): to the other side only when it doesn't
                    fit on its own and fits whole there. `'room'`: first to
                    the other side when it doesn't fit and that side has
                    more room, for an element whose height is capped.
        matchWidth  `true`: as wide as the anchor. Default false.
        maxHeight   `true`: on the top or bottom, its height is capped to the
                    room there, so it scrolls. Default false.
        minHeight   px the cap never goes below. Default 0.

    Who uses what
        menus       the menu's `data-placement` (`'bottom-start'` by
                    default), `gap` from `data-offset` (8), `flip: 'room'`,
                    `maxHeight`
        tooltips    `data-placement` (`'top'` by default), `gap: 6`
        popovers    `data-placement` (`'top'` by default), `gap: 8`
        select      `'bottom'` with `flip: 'room'`, or its `placement` side
                    with `flip: 'fit'`; start or end from `data-align`;
                    `matchWidth` unless `data-width="auto"`; `maxHeight`,
                    `minHeight: 96`

    Why not x-anchor
        The Floating UI bundled with Livewire's Alpine treats a
        `container-type` ancestor (forms, card headers and field groups set
        it) as the box a fixed element is placed in, and doesn't know the top
        layer, so it puts a top-layer element off by that ancestor's
        position. In the top layer the window is always that box, which
        makes placement this one function.
--}}
<script @cspNonce>
    (() => {
        if (window.__struxFloating) {
            return;
        }
        window.__struxFloating = true;

        // Its options, and the order they apply in: the docblock of components/floating/script.blade.php
        window.struxPlaceFloating = (anchor, floating, options = {}) => {
            const { placement = 'bottom', gap = 8, margin = 8, flip = 'fit', matchWidth = false, maxHeight = false, minHeight = 0 } = options;
            const a = anchor.getBoundingClientRect();
            const vw = document.documentElement.clientWidth;
            const vh = document.documentElement.clientHeight;
            const opposite = { top: 'bottom', bottom: 'top', left: 'right', right: 'left' };

            if (maxHeight) {
                floating.style.maxHeight = '';
            }
            if (matchWidth) {
                floating.style.width = a.width + 'px';
            }
            const w = floating.offsetWidth;
            let h = floating.offsetHeight;
            // The room on each side once the gap and the margin are taken off
            const room = {
                top: a.top - gap - margin,
                bottom: vh - a.bottom - gap - margin,
                left: a.left - gap - margin,
                right: vw - a.right - gap - margin,
            };
            const fits = (on) => (on === 'top' || on === 'bottom' ? h : w) <= room[on];

            let [side, align] = String(placement).split('-');
            if (side === 'auto') {
                side = fits('top') ? 'top' : 'bottom';
            } else if (! ['top', 'right', 'bottom', 'left'].includes(side)) {
                side = 'bottom';
            }
            if (align && window.getComputedStyle(anchor).direction === 'rtl') {
                align = align === 'start' ? 'end' : 'start';
            }
            const vertical = side === 'top' || side === 'bottom';

            if (flip === 'room' && ! fits(side) && room[opposite[side]] > room[side]) {
                side = opposite[side];
            }
            if (maxHeight && vertical) {
                const cap = Math.max(room[side], minHeight);
                if (h > cap) {
                    h = cap;
                    floating.style.maxHeight = h + 'px';
                }
            }
            if (! fits(side) && fits(opposite[side])) {
                side = opposite[side];
            }

            let x;
            let y;
            if (vertical) {
                y = side === 'bottom' ? a.bottom + gap : a.top - gap - h;
                x = align === 'start' ? a.left : align === 'end' ? a.right - w : a.left + (a.width - w) / 2;
            } else {
                x = side === 'right' ? a.right + gap : a.left - gap - w;
                y = align === 'start' ? a.top : align === 'end' ? a.bottom - h : a.top + (a.height - h) / 2;
            }
            x = Math.round(Math.max(margin, Math.min(x, vw - margin - w)));
            y = Math.round(Math.max(margin, Math.min(y, vh - margin - h)));
            Object.assign(floating.style, { left: x + 'px', top: y + 'px', right: 'auto', bottom: 'auto' });

            return { x, y, side };
        };
    })();
</script>
