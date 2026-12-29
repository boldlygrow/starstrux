{{--
    <x-strux::tooltip.script> — Registers the Alpine components that
    <x-strux::tooltip> (`struxTooltip`) and <x-strux::popover>
    (`struxPopover`) use, under the strict CSP. Loaded by
    <x-strux::layouts.app> on every page, since a tooltip can arrive in a
    Livewire update, and once by each component itself for other layouts.
    Registering twice is harmless: the guard keeps it to one.

    Both bubbles are native popovers (`popover="manual"` for a tooltip,
    `popover="auto"` for a popover), so the browser shows them in its top
    layer: above everything, modal dialogs included, and never clipped by an
    overflow container. `window.struxPlaceFloating`
    (<x-strux::floating.script>, which this script loads first) puts them
    beside their trigger in the window's coordinates: on the placement's
    side, or the other side when there's no room and the other side has it,
    shifted to stay 8px inside the window. A tooltip sits 6px from its
    trigger, a popover 8px.
--}}
<x-strux::floating.script />
<script @cspNonce>
    (() => {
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

            // A tap sends a hover first. Showing something for it would spend the tap in Safari on iPhone and iPad, which
            // then holds the click back until a second one, so a finger never opens a tooltip or a hover popover. Nor does
            // focus that a tap moved (into a drawer it opened), which Safari calls :focus-visible; a key press ends that.
            let touching = false;
            ['pointerover', 'pointerdown'].forEach((type) => document.addEventListener(type, (event) => {
                touching = event.pointerType === 'touch';
            }, { capture: true, passive: true }));
            document.addEventListener('keydown', () => {
                touching = false;
            }, { capture: true, passive: true });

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
                        // Set at once for the first frame, and through the binding so a Livewire morph keeps it
                        const at = window.struxPlaceFloating(root, el, { placement: root.dataset.placement || 'top', gap: 6 });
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
                        if (touching) {
                            return;
                        }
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
                        if (touching || ! event.target.matches(':focus-visible')) {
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
                        const at = window.struxPlaceFloating(from, el, { placement: root.dataset.placement || 'top', gap: 8 });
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
                        if (root.dataset.on === 'hover' && ! touching) {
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
