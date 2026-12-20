{{--
    <x-strux::tooltip.script> — Registers the Alpine components that
    <x-strux::tooltip> (`struxTooltip`) and <x-strux::popover>
    (`struxPopover`) use, under the strict CSP, and the placement routine they
    share. Loaded by <x-strux::layouts.app> on every page, since a tooltip can
    arrive in a Livewire update, and once by each component itself for other
    layouts. Registering twice is harmless: the guard keeps it to one.

    Both bubbles are native popovers (`popover="manual"` for a tooltip,
    `popover="auto"` for a popover), so the browser shows them in its top
    layer: above everything, modal dialogs included, and never clipped by an
    overflow container. `struxPlaceFloating` puts them beside their trigger
    in the window's coordinates.

    Why not x-anchor: the Floating UI bundled with Livewire's Alpine treats a
    `container-type` ancestor (every @container card header) as the box a
    fixed element is placed in, and doesn't know the top layer, so it puts a
    top-layer bubble off by that ancestor's position. In the top layer the
    window is always that box, which makes the placement a few lines.
--}}
<script @cspNonce>
    (() => {
        // Where a floating element goes beside its anchor, in the window's coordinates, for `position: fixed` in the
        // top layer. `placement` is top, bottom, left, right or auto (top when it fits, else bottom). The side flips
        // to the opposite one when the element doesn't fit and the opposite side has room, then the element shifts
        // along its side to stay `margin` inside the window. Self-contained: no state, no Alpine, measures only.
        const struxPlaceFloating = (anchor, floating, placement, gap = 6, margin = 8) => {
            const a = anchor.getBoundingClientRect();
            const w = floating.offsetWidth;
            const h = floating.offsetHeight;
            const vw = document.documentElement.clientWidth;
            const vh = document.documentElement.clientHeight;
            const room = { top: a.top - margin, bottom: vh - a.bottom - margin, left: a.left - margin, right: vw - a.right - margin };
            const need = { top: h + gap, bottom: h + gap, left: w + gap, right: w + gap };
            const opposite = { top: 'bottom', bottom: 'top', left: 'right', right: 'left' };

            let side = ['top', 'bottom', 'left', 'right'].includes(placement) ? placement : (room.top >= need.top ? 'top' : 'bottom');
            if (room[side] < need[side] && room[opposite[side]] >= need[opposite[side]]) {
                side = opposite[side];
            }

            let x = side === 'left' ? a.left - gap - w : side === 'right' ? a.right + gap : a.left + (a.width - w) / 2;
            let y = side === 'top' ? a.top - gap - h : side === 'bottom' ? a.bottom + gap : a.top + (a.height - h) / 2;
            x = Math.min(Math.max(x, margin), Math.max(margin, vw - margin - w));
            y = Math.min(Math.max(y, margin), Math.max(margin, vh - margin - h));

            return { x: Math.round(x), y: Math.round(y), side };
        };

        const register = () => {
            if (window.__struxTooltip) {
                return;
            }
            window.__struxTooltip = true;

            const OPEN_DELAY = 300; // before a tooltip shows on hover or focus
            const WARM = 300; // after one closes, the next opens at once (moving along a rail)
            const GRACE = 100; // after the pointer leaves, to cross the gap onto the bubble

            // One tooltip at a time, and the open popovers, for Escape and for following a scroll
            let current = null;
            let lastClosed = 0;
            const popovers = new Set();

            // Escape closes the open tooltip and stops there, so the same press doesn't also close a menu or dialog
            // behind it; focus stays where it is. With no tooltip open, Escape passes on (an open popover closes itself).
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && current) {
                    current.dismiss();
                    event.preventDefault();
                    event.stopPropagation();
                }
            }, true);

            const follow = () => {
                if (current) {
                    current.position();
                }
                popovers.forEach((popover) => popover.position());
            };
            window.addEventListener('scroll', follow, { capture: true, passive: true });
            window.addEventListener('resize', follow, { passive: true });

            const showing = (el) => el.matches(':popover-open');

            // Every name these components expose starts with `tooltip` or `popover`: the trigger sits inside them,
            // and a parent component's method called from it (a tab's `select`) looks names up through this scope
            // first, so a plain `show` or `open` here would answer for the parent's. The rest lives in closures.
            window.Alpine.data('struxTooltip', () => {
                let timer = null;
                let root = null;
                let self = null;
                let shown = false;
                let hovered = false;
                let focused = false;
                // Escape, or a press on the trigger, keeps it closed until the pointer and focus have left
                let quiet = false;

                const bubble = () => root && root.querySelector(':scope > [role="tooltip"]');
                const settle = () => {
                    if (! hovered && ! focused) {
                        quiet = false;
                    }
                };
                const tip = {
                    show() {
                        const el = bubble();
                        if (! el || ! root.isConnected) {
                            return;
                        }
                        if (current && current !== tip) {
                            current.hide();
                        }
                        current = tip;
                        if (! showing(el)) {
                            el.showPopover();
                        }
                        shown = true;
                        tip.position();
                    },
                    hide() {
                        clearTimeout(timer);
                        if (current === tip) {
                            current = null;
                        }
                        if (! shown) {
                            return;
                        }
                        shown = false;
                        lastClosed = Date.now();
                        const el = bubble();
                        if (el && showing(el)) {
                            el.hidePopover();
                        }
                    },
                    dismiss() {
                        quiet = true;
                        tip.hide();
                    },
                    position() {
                        const el = bubble();
                        if (! shown || ! el) {
                            return;
                        }
                        const at = struxPlaceFloating(root, el, root.dataset.placement || 'top', 6);
                        // Set at once for the first frame, and through the binding so a Livewire morph keeps it
                        el.style.left = at.x + 'px';
                        el.style.top = at.y + 'px';
                        self.tooltipAt = { x: at.x, y: at.y };
                    },
                };
                const sync = (wait) => {
                    clearTimeout(timer);
                    const want = (hovered || focused) && ! quiet;
                    if (want === shown) {
                        return;
                    }
                    const warm = current !== null || Date.now() - lastClosed < WARM;
                    const delay = want ? (warm ? 0 : OPEN_DELAY) : wait;
                    const run = () => (want ? tip.show() : tip.hide());
                    if (delay > 0) {
                        timer = setTimeout(run, delay);
                    } else {
                        run();
                    }
                };

                return {
                    tooltipAt: null,

                    get tooltipStyle() {
                        return this.tooltipAt ? { left: this.tooltipAt.x + 'px', top: this.tooltipAt.y + 'px' } : {};
                    },

                    init() {
                        root = this.$root;
                        self = this;
                    },
                    destroy() {
                        clearTimeout(timer);
                        if (current === tip) {
                            current = null;
                        }
                    },
                    tooltipEnter() {
                        hovered = true;
                        sync(0);
                    },
                    tooltipLeave() {
                        hovered = false;
                        settle();
                        sync(GRACE);
                    },
                    // Keyboard focus only: a click focuses the button too, and the tooltip shouldn't stay up after it
                    tooltipFocusIn(event) {
                        if (! event.target.matches(':focus-visible')) {
                            return;
                        }
                        focused = true;
                        sync(0);
                    },
                    tooltipFocusOut(event) {
                        if (root.contains(event.relatedTarget)) {
                            return;
                        }
                        focused = false;
                        settle();
                        sync(0);
                    },
                    // Pressing the trigger (a click, Enter, Space, or an arrow that opens its menu) puts the tooltip away
                    tooltipPress() {
                        quiet = true;
                        sync(0);
                    },
                    tooltipKey(event) {
                        if (['Enter', ' ', 'ArrowDown', 'ArrowUp'].includes(event.key)) {
                            quiet = true;
                            sync(0);
                        }
                    },
                    // A trigger that only looks disabled (aria-disabled, so the keyboard can reach its tooltip) mustn't
                    // act: its click is stopped here, on the way down, before the button's own listeners or its form
                    // see it. Enter and Space click a button, so they're stopped too.
                    tooltipGuard(event) {
                        const off = event.target.closest('[aria-disabled="true"]');
                        if (off && root.contains(off)) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                    },
                };
            });

            window.Alpine.data('struxPopover', () => {
                let timer = null;
                let root = null;
                let self = null;

                const panel = () => root && root.querySelector(':scope > [popover]');
                const trigger = () => root && root.querySelector('[data-popover-trigger]');
                const pop = {
                    position() {
                        const el = panel();
                        const from = trigger();
                        if (! el || ! from || ! showing(el)) {
                            return;
                        }
                        const at = struxPlaceFloating(from, el, root.dataset.placement || 'top', 8);
                        el.style.left = at.x + 'px';
                        el.style.top = at.y + 'px';
                        self.popoverAt = { x: at.x, y: at.y };
                    },
                };
                const show = () => {
                    clearTimeout(timer);
                    const el = panel();
                    if (el && root.isConnected && ! showing(el)) {
                        el.showPopover();
                    }
                };
                const hide = () => {
                    clearTimeout(timer);
                    const el = panel();
                    if (el && showing(el)) {
                        el.hidePopover();
                    }
                };

                return {
                    popoverOpen: false,
                    popoverAt: null,

                    get popoverStyle() {
                        return this.popoverAt ? { left: this.popoverAt.x + 'px', top: this.popoverAt.y + 'px' } : {};
                    },

                    init() {
                        root = this.$root;
                        self = this;
                    },
                    destroy() {
                        clearTimeout(timer);
                        popovers.delete(pop);
                    },
                    // The browser shows and hides the panel (the trigger's popovertarget, Escape, a click outside);
                    // this keeps aria-expanded with it, places it once it's shown, and hands focus back to the trigger
                    // when it closes with focus inside it
                    popoverToggle(event) {
                        if (event.newState === 'open') {
                            this.popoverOpen = true;
                            popovers.add(pop);
                            // beforetoggle fires before the panel is shown, so it's measured in the next frame,
                            // which runs before that frame is painted
                            requestAnimationFrame(() => pop.position());
                            return;
                        }
                        this.popoverOpen = false;
                        popovers.delete(pop);
                        if (panel().contains(document.activeElement)) {
                            queueMicrotask(() => trigger() && trigger().focus());
                        }
                    },
                    // on="hover": the pointer opens it too, after the tooltip's delay, and leaving both closes it
                    popoverEnter() {
                        if (root.dataset.on === 'hover') {
                            clearTimeout(timer);
                            timer = setTimeout(show, OPEN_DELAY);
                        }
                    },
                    popoverLeave() {
                        if (root.dataset.on === 'hover') {
                            clearTimeout(timer);
                            timer = setTimeout(hide, GRACE);
                        }
                    },
                    // on="focus": keyboard focus on the trigger opens it, and focus leaving both closes it
                    popoverFocusIn(event) {
                        if (root.dataset.on === 'focus' && event.target === trigger() && event.target.matches(':focus-visible')) {
                            show();
                        }
                    },
                    popoverFocusOut(event) {
                        if (root.dataset.on === 'focus' && ! root.contains(event.relatedTarget)) {
                            hide();
                        }
                    },
                };
            });
        };

        if (window.Alpine) {
            register();
        } else {
            document.addEventListener('alpine:init', register);
        }
    })();
</script>
