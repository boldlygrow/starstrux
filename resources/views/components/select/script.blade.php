{{--
    <x-strux::select.script> — Registers `struxSelect`, the Alpine component
    behind <x-strux::select> (and select-search, select-expect, select-scroll
    and member-list.role-select). Loaded by <x-strux::layouts.app> on every
    page, since a select can arrive in a Livewire update, and once by the
    select itself for other layouts. Registering twice is harmless: the guard
    keeps it to one.

    What it does
        The form value is a real <select> (hidden from sight and from the
        accessibility tree). The person works a combobox: a button showing
        the chosen option, and a listbox in the top layer (a manual
        popover), so a dialog or a scrolling card never clips it.

        - A pick sets the native select's value and dispatches `input` and
          `change` on it, and leaving the widget dispatches `blur`, so
          `wire:model` with any modifier works with no app JavaScript.
        - When Livewire or a script sets the native select (`value`,
          `selectedIndex`, an option's `selected`, new options from a
          morph, a form reset), the button and the listbox follow: the
          setters on that element are wrapped to tell the component.
        - Positions itself under the button, or above it when there's more
          room there, inside the window, and follows scrolling and resizing
          while open. Alpine's x-anchor isn't used: its Floating UI treats an
          @container ancestor (form-grid, field.group) as the containing
          block of a fixed element and doesn't know the top layer, so the
          list landed offset.

    Keyboard (WAI-ARIA select-only combobox; editable with a search field)
        Closed:  Enter, Space, Down, Up open on the chosen option; Home and
                 End open on the first or last; a character opens on the
                 first option that starts with it (or, with search, starts
                 the search).
        Open:    Down, Up, Home, End, Page Down, Page Up move the active
                 option, skipping disabled ones; typing jumps to a match
                 (with search, filters); Enter and Space (Enter with search)
                 choose and close; Alt+Up chooses and closes; Escape closes
                 (with search, clears the search first); Tab chooses the
                 active option and moves on.
--}}
<script @cspNonce>
    (() => {
        // Where a floating element goes beside its anchor, in the window's coordinates (for a popover in the top
        // layer): on `placement`'s side, or the opposite one when only that one has room, lined up with the anchor's
        // start, centre or end, and kept `margin` inside the window. The tooltip has the same function.
        const struxPlaceFloating = (anchor, floating, placement, gap = 8, margin = 8, align = 'center') => {
            const a = anchor.getBoundingClientRect();
            const w = floating.offsetWidth;
            const h = floating.offsetHeight;
            const vw = document.documentElement.clientWidth;
            const vh = document.documentElement.clientHeight;
            const room = { top: a.top - margin, bottom: vh - a.bottom - margin, left: a.left - margin, right: vw - a.right - margin };
            const need = { top: h + gap, bottom: h + gap, left: w + gap, right: w + gap };
            const opposite = { top: 'bottom', bottom: 'top', left: 'right', right: 'left' };

            let side = ['top', 'bottom', 'left', 'right'].includes(placement) ? placement : (room.bottom >= need.bottom ? 'bottom' : 'top');
            if (room[side] < need[side] && room[opposite[side]] >= need[opposite[side]]) {
                side = opposite[side];
            }

            const along = align === 'start' ? a.left : align === 'end' ? a.right - w : a.left + (a.width - w) / 2;
            let x = side === 'left' ? a.left - gap - w : side === 'right' ? a.right + gap : along;
            let y = side === 'top' ? a.top - gap - h : side === 'bottom' ? a.bottom + gap : a.top + (a.height - h) / 2;
            x = Math.min(Math.max(x, margin), Math.max(margin, vw - margin - w));
            y = Math.min(Math.max(y, margin), Math.max(margin, vh - margin - h));

            return { x: Math.round(x), y: Math.round(y), side };
        };

        const register = () => {
            if (window.__struxSelect) {
                return;
            }
            window.__struxSelect = true;

            const nativeValue = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
            const nativeIndex = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'selectedIndex');
            const nativeSelected = Object.getOwnPropertyDescriptor(HTMLOptionElement.prototype, 'selected');

            // Tell `notify` whenever the native select's value can have changed without an event: Alpine's x-model
            // (wire:model) sets each option's `selected`, scripts set `value` or `selectedIndex`, and a morph adds,
            // removes or re-marks options.
            const watch = (select, notify) => {
                const wrap = (el, name, descriptor) => Object.defineProperty(el, name, {
                    configurable: true,
                    get() {
                        return descriptor.get.call(this);
                    },
                    set(value) {
                        descriptor.set.call(this, value);
                        notify();
                    },
                });
                const wrapOptions = () => select.querySelectorAll('option').forEach((option) => {
                    if (! option.__struxSelect) {
                        option.__struxSelect = true;
                        wrap(option, 'selected', nativeSelected);
                    }
                });
                wrap(select, 'value', nativeValue);
                wrap(select, 'selectedIndex', nativeIndex);
                wrapOptions();
                const observer = new MutationObserver(() => {
                    wrapOptions();
                    notify();
                });
                observer.observe(select, { childList: true, subtree: true, attributes: true, attributeFilter: ['selected', 'value', 'disabled'] });

                return () => observer.disconnect();
            };

            const printable = (event) => event.key.length === 1 && ! event.ctrlKey && ! event.metaKey && ! event.altKey;

            window.Alpine.data('struxSelect', () => {
                // Per select, outside Alpine's reactivity
                let release = null;
                let queued = false;
                let typed = '';
                let typedAt = 0;
                let form = null;
                let reposition = null;
                let resync = null;
                // The x-data element. `this.$el` in a method is the element whose directive called it.
                let root = null;

                return {
                    selectOpen: false,
                    selectValue: '',
                    selectPlaceholderChosen: true,
                    selectActive: null,
                    selectQuery: '',
                    selectMatches: 0,
                    selectListName: null,
                    selectFallbackName: null,

                    init() {
                        root = this.$el;
                        const native = this.$refs.native;
                        release = watch(native, () => this.selectQueueRead());
                        form = native.form;
                        resync = () => setTimeout(() => this.selectRead());
                        if (form) {
                            form.addEventListener('reset', resync);
                        }
                        reposition = (event) => {
                            if (! event || event.target !== this.$refs.popup) {
                                this.selectPlace();
                            }
                        };
                        this.selectName();
                        this.selectRead();
                    },
                    destroy() {
                        if (release) {
                            release();
                        }
                        if (form) {
                            form.removeEventListener('reset', resync);
                        }
                        this.selectUnlisten();
                    },

                    // The button's name when nothing labels it (no label prop, aria-label or label element), and the
                    // listbox's, from whatever labels the button
                    selectName() {
                        const trigger = this.$refs.trigger;
                        const labelled = trigger.hasAttribute('aria-labelledby') || trigger.hasAttribute('aria-label') || (trigger.labels && trigger.labels.length > 0);
                        this.selectFallbackName = labelled ? null : (root.dataset.placeholder || null);
                        const label = trigger.labels && trigger.labels.length > 0 ? trigger.labels[0].textContent.trim() : '';
                        this.selectListName = trigger.getAttribute('aria-label') || label || root.dataset.placeholder || null;
                    },

                    // State from the native select

                    selectQueueRead() {
                        if (queued) {
                            return;
                        }
                        queued = true;
                        queueMicrotask(() => {
                            queued = false;
                            this.selectRead();
                        });
                    },
                    selectRead() {
                        const native = this.$refs.native;
                        if (! native) {
                            return;
                        }
                        const chosen = native.selectedIndex >= 0 ? native.options[native.selectedIndex] : null;
                        this.selectPlaceholderChosen = ! chosen || chosen.hasAttribute('data-placeholder');
                        this.selectValue = nativeValue.get.call(native);
                        this.selectRender();
                    },
                    // The button shows the chosen option's graphic and title, or the placeholder. Its display is
                    // wire:ignore, so a morph leaves what this writes.
                    selectRender() {
                        const display = this.$refs.display;
                        if (! display) {
                            return;
                        }
                        const option = this.selectOptionFor(this.selectValue);
                        const title = document.createElement('span');
                        title.className = display.dataset.titleClass || 'truncate';
                        const parts = [];
                        if (option) {
                            const graphic = option.querySelector('[data-graphic]');
                            if (graphic && graphic.childElementCount > 0) {
                                parts.push(graphic.cloneNode(true));
                            }
                            title.textContent = option.dataset.label || '';
                        } else {
                            title.textContent = root.dataset.placeholder || '';
                            title.dataset.placeholder = '';
                        }
                        parts.push(title);
                        display.replaceChildren(...parts);
                    },

                    // The options

                    selectOptions() {
                        return Array.from(this.$refs.listbox.querySelectorAll('[role="option"]'));
                    },
                    selectOptionFor(value) {
                        if (this.selectPlaceholderChosen) {
                            return null;
                        }

                        return this.selectOptions().find((option) => option.dataset.value === value) || null;
                    },
                    selectMatchesQuery(option) {
                        const query = this.selectQuery.trim().toLowerCase();
                        if (query === '') {
                            return true;
                        }

                        return ((option.dataset.label || '') + ' ' + (option.dataset.description || '')).toLowerCase().includes(query);
                    },
                    selectUsable(option) {
                        return option.getAttribute('aria-disabled') !== 'true' && this.selectMatchesQuery(option);
                    },
                    selectNavigable() {
                        return this.selectOptions().filter((option) => this.selectUsable(option));
                    },

                    // Bindings, one per option or group

                    selectSelectedFor(el) {
                        return ! this.selectPlaceholderChosen && el.dataset.value === this.selectValue ? 'true' : 'false';
                    },
                    selectActiveFor(el) {
                        return this.selectActive !== null && el.id === this.selectActive;
                    },
                    selectHiddenFor(el) {
                        return ! this.selectMatchesQuery(el);
                    },
                    selectGroupHiddenFor(el) {
                        return ! Array.from(el.querySelectorAll('[role="option"]')).some((option) => this.selectMatchesQuery(option));
                    },
                    get selectExpanded() {
                        return this.selectOpen ? 'true' : 'false';
                    },
                    get selectTriggerActive() {
                        return this.selectOpen && ! this.$refs.search ? this.selectActive : null;
                    },
                    get selectNoResults() {
                        return this.selectQuery.trim() !== '' && this.selectMatches === 0;
                    },
                    get selectStatus() {
                        return this.selectNoResults ? (root.dataset.noResults || '') : '';
                    },

                    // Opening and closing

                    selectDisabled() {
                        return this.$refs.trigger.disabled;
                    },
                    selectToggle() {
                        if (this.selectOpen) {
                            this.selectClose(true);
                        } else {
                            this.selectShow('chosen');
                        }
                    },
                    selectShow(at) {
                        if (this.selectDisabled()) {
                            return;
                        }
                        const popup = this.$refs.popup;
                        if (! this.selectOpen) {
                            this.selectOpen = true;
                            if (! popup.matches(':popover-open')) {
                                popup.showPopover();
                            }
                            this.selectPlace();
                            window.addEventListener('scroll', reposition, { capture: true, passive: true });
                            window.addEventListener('resize', reposition);
                        }
                        const list = this.selectNavigable();
                        const chosen = this.selectOptionFor(this.selectValue);
                        const target = at === 'first' ? list[0]
                            : at === 'last' ? list[list.length - 1]
                            : (chosen && this.selectUsable(chosen) ? chosen : list[0]);
                        this.selectActivate(target || null, 'center');
                        if (this.$refs.search) {
                            this.$refs.search.focus();
                        }
                    },
                    selectClose(focusTrigger) {
                        if (! this.selectOpen) {
                            return;
                        }
                        // Focus first: hiding the popover while focus is in it would drop focus on the body
                        if (focusTrigger) {
                            this.$refs.trigger.focus();
                        }
                        this.selectOpen = false;
                        this.selectActive = null;
                        typed = '';
                        this.selectUnlisten();
                        const popup = this.$refs.popup;
                        if (popup && popup.matches(':popover-open')) {
                            popup.hidePopover();
                        }
                        if (this.$refs.search) {
                            this.$refs.search.value = '';
                            this.selectQuery = '';
                            this.selectMatches = 0;
                        }
                    },
                    selectUnlisten() {
                        window.removeEventListener('scroll', reposition, { capture: true });
                        window.removeEventListener('resize', reposition);
                    },
                    // A click outside the widget closes it, leaving focus where the click put it
                    selectDismiss() {
                        this.selectClose(false);
                    },
                    // Focus leaving the widget: close, and tell wire:model.blur
                    selectLeave(event) {
                        if (event.relatedTarget && root.contains(event.relatedTarget)) {
                            return;
                        }
                        this.selectClose(false);
                        this.$refs.native.dispatchEvent(new FocusEvent('blur'));
                    },
                    // A press on the list's padding or a row keeps focus where it is (the button or the search)
                    selectKeepFocus(event) {
                        if (event.target !== this.$refs.search) {
                            event.preventDefault();
                        }
                    },
                    // The browser's own validation focuses the hidden select: send focus to the button
                    selectFocusTrigger() {
                        this.$refs.trigger.focus();
                    },

                    // Under the button, or above it when there's more room there, its height capped to that room;
                    // the width of the button unless the widget asks for its own (data-width="auto").
                    selectPlace() {
                        const popup = this.$refs.popup;
                        const trigger = this.$refs.trigger;
                        if (! this.selectOpen || ! popup || ! trigger) {
                            return;
                        }
                        const rect = trigger.getBoundingClientRect();
                        popup.style.maxHeight = '';
                        if (root.dataset.width !== 'auto') {
                            popup.style.width = rect.width + 'px';
                        }
                        const height = popup.offsetHeight;
                        const below = document.documentElement.clientHeight - rect.bottom - 16;
                        const above = rect.top - 16;
                        const placement = root.dataset.placement;
                        const side = placement === 'top' || placement === 'bottom' ? placement
                            : (height <= below || below >= above ? 'bottom' : 'top');
                        const room = Math.max(side === 'bottom' ? below : above, 96);
                        if (height > room) {
                            popup.style.maxHeight = room + 'px';
                        }
                        const rtl = getComputedStyle(trigger).direction === 'rtl';
                        const at = struxPlaceFloating(trigger, popup, side, 8, 8, (root.dataset.align === 'end') !== rtl ? 'end' : 'start');
                        popup.style.top = at.y + 'px';
                        popup.style.left = at.x + 'px';
                        popup.dataset.side = at.side;
                    },

                    // The active option (aria-activedescendant)

                    selectActivate(option, block) {
                        this.selectActive = option ? option.id : null;
                        if (option) {
                            this.selectReveal(option, block);
                        }
                    },
                    // Scroll the list, not the page, so the option is in view below the sticky search field
                    selectReveal(option, block) {
                        const popup = this.$refs.popup;
                        const search = this.$refs.search;
                        const header = search ? search.parentElement.offsetHeight : 0;
                        const top = option.offsetTop;
                        const bottom = top + option.offsetHeight;
                        if (block === 'center') {
                            popup.scrollTop = Math.max(0, top - header - (popup.clientHeight - header - option.offsetHeight) / 2);
                        } else if (top - header < popup.scrollTop) {
                            popup.scrollTop = top - header - 4;
                        } else if (bottom > popup.scrollTop + popup.clientHeight) {
                            popup.scrollTop = bottom - popup.clientHeight + 4;
                        }
                    },
                    selectMove(step) {
                        const list = this.selectNavigable();
                        if (list.length === 0) {
                            return;
                        }
                        const at = list.findIndex((option) => option.id === this.selectActive);
                        const next = at < 0 ? (step > 0 ? 0 : list.length - 1)
                            : Math.min(Math.max(at + step, 0), list.length - 1);
                        this.selectActivate(list[next]);
                    },
                    selectActiveOption() {
                        const option = this.selectActive ? document.getElementById(this.selectActive) : null;

                        return option && this.selectUsable(option) ? option : null;
                    },
                    selectHover(event) {
                        if (this.selectUsable(event.currentTarget) && this.selectActive !== event.currentTarget.id) {
                            this.selectActive = event.currentTarget.id;
                        }
                    },
                    // Select-only typeahead: the next option starting with what was typed in the last half second;
                    // one letter pressed again cycles through the options that start with it
                    selectTypeahead(char) {
                        const now = Date.now();
                        typed = now - typedAt > 500 ? char : typed + char;
                        typedAt = now;
                        const term = typed.toLowerCase();
                        const repeated = term.split('').every((c) => c === term[0]);
                        const search = repeated ? term[0] : term;
                        const list = this.selectNavigable();
                        const at = list.findIndex((option) => option.id === this.selectActive);
                        const from = repeated ? at + 1 : Math.max(at, 0);
                        const ordered = list.slice(from).concat(list.slice(0, from));
                        const match = ordered.find((option) => (option.dataset.label || '').toLowerCase().startsWith(search));
                        if (match) {
                            this.selectActivate(match);
                        }
                    },

                    // Choosing

                    selectChoose(event) {
                        this.selectPick(event.currentTarget, true);
                    },
                    selectPick(option, focusTrigger) {
                        if (option && option.getAttribute('aria-disabled') !== 'true') {
                            this.selectCommit(option.dataset.value);
                        }
                        this.selectClose(focusTrigger);
                    },
                    // The native select takes the value and tells its listeners, as a person's pick would
                    selectCommit(value) {
                        const native = this.$refs.native;
                        const chosen = native.selectedIndex >= 0 ? native.options[native.selectedIndex] : null;
                        if (nativeValue.get.call(native) === value && chosen && ! chosen.hasAttribute('data-placeholder')) {
                            return;
                        }
                        const option = Array.from(native.options).find((o) => o.value === value && ! o.hasAttribute('data-placeholder'));
                        if (option) {
                            nativeSelected.set.call(option, true);
                        } else {
                            nativeValue.set.call(native, value);
                        }
                        this.selectRead();
                        native.dispatchEvent(new Event('input', { bubbles: true }));
                        native.dispatchEvent(new Event('change', { bubbles: true }));
                    },

                    // Search

                    selectFilter(event) {
                        this.selectQuery = event.target.value;
                        const list = this.selectNavigable();
                        this.selectMatches = list.length;
                        this.selectActivate(list[0] || null);
                    },

                    // Keys

                    selectTriggerKey(event) {
                        if (this.selectDisabled()) {
                            return;
                        }
                        const key = event.key;
                        if (this.selectOpen) {
                            this.selectListKey(event, false);
                            return;
                        }
                        if (['Enter', ' ', 'ArrowDown', 'ArrowUp'].includes(key)) {
                            event.preventDefault();
                            this.selectShow('chosen');
                        } else if (key === 'Home' || key === 'End') {
                            event.preventDefault();
                            this.selectShow(key === 'Home' ? 'first' : 'last');
                        } else if (printable(event)) {
                            event.preventDefault();
                            this.selectShow('chosen');
                            if (this.$refs.search) {
                                this.$refs.search.value = key;
                                this.selectFilter({ target: this.$refs.search });
                            } else {
                                this.selectTypeahead(key);
                            }
                        }
                    },
                    selectSearchKey(event) {
                        this.selectListKey(event, true);
                    },
                    selectListKey(event, editable) {
                        const key = event.key;
                        if (key === 'ArrowDown' || key === 'ArrowUp') {
                            event.preventDefault();
                            if (key === 'ArrowUp' && event.altKey) {
                                this.selectPick(this.selectActiveOption(), true);
                            } else {
                                this.selectMove(key === 'ArrowDown' ? 1 : -1);
                            }
                        } else if (key === 'PageDown' || key === 'PageUp') {
                            event.preventDefault();
                            this.selectMove(key === 'PageDown' ? 10 : -10);
                        } else if ((key === 'Home' || key === 'End') && ! editable) {
                            event.preventDefault();
                            const list = this.selectNavigable();
                            this.selectActivate(key === 'Home' ? list[0] : list[list.length - 1]);
                        } else if (key === 'Enter' || (key === ' ' && ! editable && ! (Date.now() - typedAt < 500 && typed !== ''))) {
                            event.preventDefault();
                            this.selectPick(this.selectActiveOption(), true);
                        } else if (key === 'Escape') {
                            // Handled here, so a dialog around the select stays open
                            event.preventDefault();
                            event.stopPropagation();
                            if (editable && this.selectQuery !== '') {
                                event.target.value = '';
                                this.selectFilter({ target: event.target });
                            } else {
                                this.selectClose(true);
                            }
                        } else if (key === 'Tab') {
                            const option = this.selectActiveOption();
                            if (option) {
                                this.selectCommit(option.dataset.value);
                            }
                            if (! editable) {
                                this.selectClose(false);
                            }
                        } else if (! editable && printable(event)) {
                            event.preventDefault();
                            this.selectTypeahead(key);
                        }
                    },
                };
            });

            // After a Livewire update, read every select again, behind wire:model's own update of the value
            const hook = () => window.Livewire.hook('commit', ({ succeed }) => succeed(() => setTimeout(() => {
                window.dispatchEvent(new CustomEvent('strux-select-sync'));
            })));
            if (window.Livewire) {
                hook();
            } else {
                document.addEventListener('livewire:init', hook);
            }
        };

        if (window.Alpine) {
            register();
        } else {
            document.addEventListener('alpine:init', register);
        }
    })();
</script>
