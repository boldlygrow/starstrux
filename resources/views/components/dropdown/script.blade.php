{{--
    <x-strux::dropdown.script> — Registers the `struxDropdown` Alpine component
    that <x-strux::dropdown> and the menus built on it use (the page header's
    "…", subnav sections, the mega menu, the org switcher), under the strict
    CSP. Loaded once by each of them; <x-strux::layouts.app> should load it on
    every page too, since a menu can first arrive in a Livewire update.
    Registering twice is harmless: the guard keeps it to one.

    The root carries x-data="struxDropdown" and data-dropdown; inside it, the
    trigger ([data-dropdown-trigger], else the first element with
    aria-haspopup, else the first button) and the panel
    ([data-dropdown-menu], a popover="manual" element). Options are data
    attributes on the root:
        data-placement   side[-align]: bottom-start (default), bottom-end,
                         top-start, top-end, right-start, left-start, …
        data-offset      px between trigger and panel (default 8)
        data-auto-close  true (default): choosing an item or a click outside
                         closes it; inside | outside: a click inside keeps it
                         open, one outside closes it; false: neither does
        data-hover       opens on hover too (where the panel floats)
        data-disclosure  a panel of links or controls, not a menu: Tab moves
                         through it, no arrow keys or typeahead
--}}
<script @cspNonce>
    (() => {
        // Register on alpine:init and also right away when Alpine is already
        // running (a wire:navigate swap never fires alpine:init again).
        const register = () => {
            if (window.__struxDropdown) {
                return;
            }
            window.__struxDropdown = true;

            /**
             * struxPlace: puts a floating element in the top layer (popover, position: fixed) against its anchor.
             * `placement` is side[-align] (side top, right, bottom or left; align start or end, or centred when
             * left out; start and end follow the anchor's direction). It flips to the other side when the
             * element doesn't fit and the other side has more room, shifts along the window's edges so it never
             * leaves the window, and caps its height (it scrolls) when neither side has room for all of it.
             * Window coordinates are right in any context, since the top layer's containing block is the window:
             * an @container, a transformed dialog or a scrolling panel around the anchor changes nothing.
             * Returns the side it used.
             */
            const struxPlace = (anchor, floating, placement = 'bottom-start', offset = 8, padding = 8) => {
                const a = anchor.getBoundingClientRect();
                const width = document.documentElement.clientWidth;
                const height = document.documentElement.clientHeight;
                let [side, align] = String(placement).split('-');
                if (! ['top', 'right', 'bottom', 'left'].includes(side)) {
                    side = 'bottom';
                }
                if (align && window.getComputedStyle(anchor).direction === 'rtl') {
                    align = align === 'start' ? 'end' : 'start';
                }

                floating.style.maxHeight = '';
                const w = floating.offsetWidth;
                let h = floating.offsetHeight;
                const room = {
                    top: a.top - offset - padding,
                    bottom: height - a.bottom - offset - padding,
                    left: a.left - offset - padding,
                    right: width - a.right - offset - padding,
                };
                const opposite = { top: 'bottom', bottom: 'top', left: 'right', right: 'left' };
                const vertical = side === 'top' || side === 'bottom';
                if ((vertical ? h : w) > room[side] && room[opposite[side]] > room[side]) {
                    side = opposite[side];
                }
                if (vertical && h > room[side]) {
                    h = Math.max(room[side], 0);
                    floating.style.maxHeight = h + 'px';
                }

                let x;
                let y;
                if (vertical) {
                    y = side === 'bottom' ? a.bottom + offset : a.top - offset - h;
                    x = align === 'start' ? a.left : align === 'end' ? a.right - w : a.left + (a.width - w) / 2;
                } else {
                    x = side === 'right' ? a.right + offset : a.left - offset - w;
                    y = align === 'start' ? a.top : align === 'end' ? a.bottom - h : a.top + (a.height - h) / 2;
                }
                x = Math.max(padding, Math.min(x, width - padding - w));
                y = Math.max(padding, Math.min(y, height - padding - h));
                Object.assign(floating.style, { left: x + 'px', top: y + 'px', right: 'auto', bottom: 'auto' });

                return side;
            };

            const ITEMS = '[role=menuitem], [role=menuitemradio], [role=menuitemcheckbox]';
            const CONTROLS = 'a[href], button, input, select, textarea, summary';
            const popovers = typeof HTMLElement.prototype.showPopover === 'function';
            // The open dropdowns, outermost first: opening one closes every other that doesn't hold it
            let opened = [];

            // A Livewire morph resets attributes to the server's HTML. Keep the ones the script owns (the
            // trigger's aria-expanded, the panel's position and state) on an element it's managing.
            const keepThroughMorphs = () => {
                if (window.__struxDropdownMorph || ! window.Livewire || ! window.Livewire.hook) {
                    return;
                }
                window.__struxDropdownMorph = true;
                window.Livewire.hook('morph.updating', ({ el, toEl }) => {
                    if (! el || ! el._struxKeep || ! toEl || toEl.nodeType !== 1) {
                        return;
                    }
                    el._struxKeep.forEach((name) => {
                        const value = el.getAttribute(name);
                        if (value === null) {
                            toEl.removeAttribute(name);
                        } else {
                            toEl.setAttribute(name, value);
                        }
                    });
                });
            };
            keepThroughMorphs();
            document.addEventListener('livewire:init', keepThroughMorphs);

            // One dropdown's behaviour, kept out of Alpine's scope: nested x-data scopes merge, so a method named
            // here (show, open, hide) could answer another widget's call. Alpine sees only init and destroy.
            const createDropdown = (root) => {
                // Once per element: Alpine can start a component again on the same root
                if (root._struxDropdown) {
                    return root._struxDropdown;
                }
                let open = false;
                // Opened by hovering: a click on the trigger then keeps it open
                let hovered = false;
                let frame = 0;
                let leaveTimer = 0;
                let typed = '';
                let typedAt = 0;

                const dd = { root };

                // The dropdown's own parts, not those of a dropdown nested in its panel
                const owns = (el) => !! el && el.closest('[data-dropdown]') === root;
                const panel = () => Array.from(root.querySelectorAll('[data-dropdown-menu]')).find(owns) || null;
                const trigger = () => {
                    const menu = panel();
                    const outsideMenu = (el) => owns(el) && ! (menu && menu.contains(el));
                    for (const selector of ['[data-dropdown-trigger]', '[aria-haspopup]', 'button']) {
                        const found = Array.from(root.querySelectorAll(selector)).find(outsideMenu);
                        if (found) {
                            return found;
                        }
                    }

                    return null;
                };
                const disclosure = () => root.hasAttribute('data-disclosure');
                const autoClose = () => root.dataset.autoClose || 'true';
                // The panel floats in the top layer, unless the page lays it out inline (position: static, as the
                // subnav and the mega menu do on small screens)
                const floats = (menu) => window.getComputedStyle(menu).position !== 'static';
                // The items the arrow keys and typeahead move through: this menu's, enabled and shown
                const items = () => {
                    const menu = panel();

                    return menu ? Array.from(menu.querySelectorAll(ITEMS)).filter((item) => item.closest('[data-dropdown-menu]') === menu
                        && item.getAttribute('aria-disabled') !== 'true'
                        && ! item.disabled
                        && item.getClientRects().length > 0) : [];
                };

                const sync = () => {
                    const button = trigger();
                    const menu = panel();
                    const state = open ? 'open' : 'closed';
                    root.dataset.state = state;
                    if (button) {
                        button.setAttribute('aria-expanded', open ? 'true' : 'false');
                        if (menu && menu.id) {
                            button.setAttribute('aria-controls', menu.id);
                        }
                        if (! disclosure() && ! button.hasAttribute('aria-haspopup')) {
                            button.setAttribute('aria-haspopup', 'menu');
                        }
                        button._struxKeep = ['aria-expanded', 'aria-controls', 'aria-haspopup'];
                    }
                    if (menu) {
                        menu.dataset.state = state;
                        menu._struxKeep = ['data-state', 'style'];
                    }
                };

                const place = () => {
                    const menu = panel();
                    const button = trigger();
                    if (menu && button) {
                        struxPlace(button, menu, root.dataset.placement || 'bottom-start', Number(root.dataset.offset || 8));
                    }
                };

                // Follow the trigger while open (scrolling, resizing, layout shifts), each frame it moves; close when
                // it's gone (removed, or hidden with its dialog or tab)
                const track = () => {
                    let last = '';
                    const step = () => {
                        if (! open) {
                            return;
                        }
                        const menu = panel();
                        const button = trigger();
                        if (! menu || ! button || ! button.isConnected || button.getClientRects().length === 0
                            || (popovers && ! menu.matches(':popover-open'))) {
                            dd.hide(false);

                            return;
                        }
                        if (button.getAttribute('aria-expanded') !== 'true') {
                            sync();
                        }
                        const r = button.getBoundingClientRect();
                        const now = [r.left, r.top, r.width, r.height, window.innerWidth, window.innerHeight, menu.offsetWidth, menu.offsetHeight].join();
                        if (now !== last) {
                            last = now;
                            place();
                        }
                        frame = requestAnimationFrame(step);
                    };
                    cancelAnimationFrame(frame);
                    frame = requestAnimationFrame(step);
                };

                // where: 'first' or 'last' item, 'menu' (the panel itself), or null to leave focus alone
                const focusOn = (where) => {
                    const menu = panel();
                    if (! where || ! menu) {
                        return;
                    }
                    const list = items();
                    const target = where === 'first' ? list[0] : where === 'last' ? list[list.length - 1] : null;
                    (target || menu).focus({ preventScroll: true });
                };

                const outside = (event) => {
                    if (! root.contains(event.target) && ['true', 'inside', 'outside'].includes(autoClose())) {
                        dd.hide(false);
                    }
                };

                dd.show = (where) => {
                    const menu = panel();
                    if (! menu || ! trigger()) {
                        return;
                    }
                    clearTimeout(leaveTimer);
                    if (! open) {
                        opened.filter((other) => other !== dd && ! other.root.contains(root)).forEach((other) => other.hide(false));
                        open = true;
                        opened.push(dd);
                        sync();
                        if (floats(menu)) {
                            if (popovers && ! menu.matches(':popover-open')) {
                                menu.showPopover();
                            }
                            place();
                            track();
                        }
                        document.addEventListener('pointerdown', outside, true);
                    }
                    focusOn(where);
                };

                dd.hide = (returnFocus) => {
                    clearTimeout(leaveTimer);
                    if (! open) {
                        return;
                    }
                    const menu = panel();
                    const button = trigger();
                    const focusInside = !! menu && menu.contains(document.activeElement);
                    open = false;
                    hovered = false;
                    opened = opened.filter((other) => other !== dd);
                    opened.filter((other) => root.contains(other.root)).forEach((other) => other.hide(false));
                    cancelAnimationFrame(frame);
                    document.removeEventListener('pointerdown', outside, true);
                    sync();
                    if (menu && popovers && menu.matches(':popover-open')) {
                        menu.hidePopover();
                    }
                    // Back to the trigger, unless focus has already gone somewhere else (a dialog an item opened)
                    if (returnFocus && button && (focusInside || document.activeElement === document.body)) {
                        button.focus();
                    }
                };

                // The next item whose label starts with what's been typed in the last half second; the same letter
                // again moves on to the next item starting with it
                const typeahead = (list, at, key) => {
                    const now = Date.now();
                    typed = now - typedAt > 500 ? key : typed + key;
                    typedAt = now;
                    const repeated = typed.split('').every((c) => c === typed[0]);
                    const query = repeated ? typed[0] : typed;
                    const start = repeated || at < 0 ? at + 1 : at;
                    for (let i = 0; i < list.length; i++) {
                        const item = list[(start + i + list.length) % list.length];
                        if (item.textContent.replace(/\s+/g, ' ').trim().toLowerCase().startsWith(query)) {
                            return item;
                        }
                    }

                    return null;
                };

                root.addEventListener('click', (event) => {
                    if (! owns(event.target)) {
                        return;
                    }
                    const button = trigger();
                    if (button && button.contains(event.target)) {
                        if (button.disabled || button.getAttribute('aria-disabled') === 'true') {
                            return;
                        }
                        if (open && hovered) {
                            hovered = false;
                        } else if (open) {
                            dd.hide(true);
                        } else {
                            // A click from the keyboard (Enter or Space) has no pointer detail: open on the first
                            // item. From the pointer, focus the menu, so the arrow keys work from there.
                            dd.show(disclosure() ? null : event.detail === 0 ? 'first' : 'menu');
                        }

                        return;
                    }
                    const menu = panel();
                    if (! open || ! menu || ! menu.contains(event.target)) {
                        return;
                    }
                    const item = event.target.closest(disclosure() ? CONTROLS : ITEMS);
                    if (! item || ! menu.contains(item)) {
                        return;
                    }
                    if (item.getAttribute('aria-disabled') === 'true') {
                        event.preventDefault();

                        return;
                    }
                    // The item's own handlers (wire:click, x-on:click) have run by now: it bubbled here
                    if (autoClose() === 'true' && (! disclosure() || item.matches('a[href], button'))) {
                        dd.hide(true);
                    }
                });

                root.addEventListener('keydown', (event) => {
                    if (event.defaultPrevented || ! owns(event.target)) {
                        return;
                    }
                    if (event.key === 'Escape') {
                        // Only the menu: a dialog around it stays open until the next Escape
                        if (open) {
                            event.preventDefault();
                            event.stopPropagation();
                            dd.hide(true);
                        }

                        return;
                    }
                    const button = trigger();
                    const menu = panel();
                    if (button && button.contains(event.target)) {
                        if (! disclosure() && (event.key === 'ArrowDown' || event.key === 'ArrowUp')) {
                            event.preventDefault();
                            dd.show(event.key === 'ArrowDown' ? 'first' : 'last');
                        }

                        return;
                    }
                    if (! open || ! menu || ! menu.contains(event.target) || disclosure()) {
                        return;
                    }
                    if (event.key === 'Tab') {
                        // Close and let Tab move on from the trigger, to what follows the menu button
                        if (button) {
                            button.focus({ preventScroll: true });
                        }
                        dd.hide(false);

                        return;
                    }
                    const list = items();
                    const at = list.indexOf(document.activeElement);
                    let next = null;
                    if (event.key === 'ArrowDown') {
                        next = list[(at + 1) % list.length];
                    } else if (event.key === 'ArrowUp') {
                        next = list[at < 0 ? list.length - 1 : (at - 1 + list.length) % list.length];
                    } else if (event.key === 'Home' || event.key === 'PageUp') {
                        next = list[0];
                    } else if (event.key === 'End' || event.key === 'PageDown') {
                        next = list[list.length - 1];
                    } else if (event.key === ' ' && at >= 0 && list[at].tagName === 'A') {
                        // Space activates a link item, as it does a button
                        event.preventDefault();
                        list[at].click();

                        return;
                    } else if (event.key.length === 1 && event.key !== ' ' && ! event.ctrlKey && ! event.metaKey && ! event.altKey) {
                        next = typeahead(list, at, event.key.toLowerCase());
                    } else {
                        return;
                    }
                    event.preventDefault();
                    if (next) {
                        next.focus();
                    }
                });

                // Focus moved to something outside (not a click: outside() has that): the menu goes
                root.addEventListener('focusout', (event) => {
                    if (open && event.relatedTarget && ! root.contains(event.relatedTarget) && autoClose() !== 'false') {
                        dd.hide(false);
                    }
                });

                root.addEventListener('mouseenter', () => {
                    const menu = panel();
                    if (! root.hasAttribute('data-hover') || ! menu || ! floats(menu) || ! window.matchMedia('(hover: hover)').matches) {
                        return;
                    }
                    clearTimeout(leaveTimer);
                    if (! open) {
                        dd.show(null);
                        hovered = true;
                    }
                });

                root.addEventListener('mouseleave', () => {
                    if (! open || ! hovered) {
                        return;
                    }
                    // A moment's grace, to cross the gap between trigger and panel
                    clearTimeout(leaveTimer);
                    leaveTimer = setTimeout(() => {
                        if (hovered) {
                            dd.hide(false);
                        }
                    }, 150);
                });

                root._struxKeep = ['data-state'];
                root._struxDropdown = dd;
                sync();

                return dd;
            };

            window.Alpine.data('struxDropdown', () => {
                let dropdown = null;

                return {
                    init() {
                        dropdown = createDropdown(this.$el);
                    },
                    destroy() {
                        if (dropdown) {
                            dropdown.hide(false);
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
