{{--
    <x-strux::overlay.script>: the dialog engine for every Starstrux overlay
    (<x-strux::modal>, <x-strux::sidebar>, <x-strux::sidebar-icon>,
    <x-strux::profile-pane>, <x-strux::describe-sidebar overlay>). Registers
    three Alpine components under the strict CSP, and one document listener
    for the triggers. Loaded by <x-strux::layouts.app> on every page, since a
    dialog can arrive in a Livewire update, and once by each component itself
    for other layouts. Running it twice is harmless: the guards keep one of
    each.

    struxDialog, on a native <dialog>
        Opening calls showModal(): the dialog goes to the top layer over a
        `::backdrop`, the rest of the page is inert (no pointer, no focus, no
        screen reader), and the page stops scrolling (overlay.css).
        Focus moves to the dialog's [autofocus] element, or its first control,
        or the dialog itself.
        Keyboard: Tab and Shift+Tab wrap inside the dialog (the browser alone
        would let Tab leave the page from the last control); Escape closes it
        (the browser's cancel). A click on the backdrop closes it, unless the
        press started inside the dialog (a text selection dragged out).
        Closing, however it happens (Escape, a close button, `<form
        method="dialog">`, an event), returns focus to the element that
        opened it, if that's still on the page and visible. With none to
        go back to (a dialog the server rendered open, or one whose opener
        has gone), focus moves on to the page's main content (`#main`, the
        page's <main>, or else the dialog's nearest landmark), never the
        body. Focus that has already moved elsewhere stays there.
        Non-modal: a dialog rendered with `open` (the describe-sidebar's
        `open` prop) or shown with show() leaves the page usable: no
        backdrop, no trap. Escape still closes it while focus is inside
        it, as the WAI-ARIA dialog pattern has it.
        `data-close-at="46.5rem"`: the dialog closes itself once the window is
        that wide. A drawer whose layout hides it there (the sidebar drawer
        at md) can't leave an invisible modal over the page, and a panel
        that docks into the layout there (the sidebar at lg, the profile
        pane at 2xl, shown by CSS while it isn't open) stops being modal.
        It fires `strux-dialog-opened` and `strux-dialog-closed` on the
        dialog (they bubble; detail.id is its id).

    Opening and closing a dialog
        data-strux-open="id"     on any element: a click opens dialog `id`
        data-strux-close         inside a dialog: a click closes it
        data-strux-close="id"    anywhere: a click closes dialog `id`
        window events            `strux-open-dialog` / `strux-close-dialog`
                                 with the id as detail.id (or as the detail);
                                 strux-close-dialog without an id closes the
                                 dialog on top. From Livewire:
                                 $this->dispatch('strux-close-dialog', id: 'x');
                                 from Alpine: $dispatch('strux-open-dialog', { id: 'x' })

    struxCollapsible: a heading button that shows and hides a region
        (<x-strux::sidebar.group collapsible>, <x-strux::profile-pane.section>).
        The root's `data-open` sets the first state; the button binds
        aria-expanded to it and the region is x-show + x-collapse.

    struxMinify: the push-mini sidebar's minify toggle. The element with it
        carries `data-minified` while minified; the sidebar's width and its
        rows' labels follow it.

    Livewire: a morph keeps each component's Alpine state. A dialog's own
    `open` attribute belongs to showModal(), so the dialog is
    wire:ignore.self (a server update would otherwise drop `open` and leave
    a half-closed modal); its children still update.
--}}
<script @cspNonce>
    (() => {
        // Tabbable elements, in order: what Tab reaches inside a dialog
        const FOCUSABLE = 'a[href], area[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), iframe, summary, [contenteditable]:not([contenteditable="false"]), [tabindex]';
        const visible = (el) => el.getClientRects().length > 0 && getComputedStyle(el).visibility !== 'hidden';
        const tabbables = (root) => Array.from(root.querySelectorAll(FOCUSABLE)).filter((el) => {
            if (el.tabIndex < 0 || el.closest('[inert]') || ! visible(el)) {
                return false;
            }
            // One stop per radio group: the checked radio, or the first when none is
            if (el.type === 'radio' && el.name) {
                const group = Array.from(root.querySelectorAll('input[type="radio"]')).filter((r) => r.name === el.name && r.form === el.form);
                const checked = group.find((r) => r.checked);
                return checked ? el === checked : el === group[0];
            }
            return true;
        });

        // Who opened each dialog, to give focus back to when it closes
        const openers = new WeakMap();

        const dialogById = (id) => {
            const el = id ? document.getElementById(String(id).replace(/^#/, '')) : null;
            return el instanceof HTMLDialogElement && el.hasAttribute('data-strux-dialog') ? el : null;
        };

        // Where focus goes when a dialog closes with no opener to go back to: the page's main content, or the
        // dialog's nearest landmark, made focusable from script (tabindex -1) if it isn't. Never the body.
        const mainContent = (dialog) => {
            const target = document.getElementById('main')
                || document.querySelector('main, [role="main"]')
                || dialog.parentElement?.closest('[role="region"], section[aria-label], section[aria-labelledby], aside, nav, form, article');
            if (! target || ! visible(target)) {
                return null;
            }
            if (! target.hasAttribute('tabindex') && target.tabIndex < 0) {
                target.setAttribute('tabindex', '-1');
            }
            return target;
        };

        // A dialog whose aria-labelledby points at nothing (a header that wrote its own heading without the
        // id) is named by its first heading instead
        const name = (dialog) => {
            const named = (dialog.getAttribute('aria-label') || '').trim() !== ''
                || (dialog.getAttribute('aria-labelledby') || '').split(/\s+/).some((id) => {
                    const target = id && document.getElementById(id);
                    return Boolean(target && target.textContent.trim());
                });
            const heading = named ? null : dialog.querySelector('h1, h2, h3, h4, h5, h6');
            if (heading && heading.textContent.trim()) {
                heading.id = heading.id || (dialog.id || 'strux-dialog') + '-label';
                dialog.setAttribute('aria-labelledby', heading.id);
            }
        };

        const openDialog = (dialog, opener) => {
            if (! dialog || dialog.open) {
                return;
            }
            // A panel docked into the layout (shown by CSS, not open) is already on screen
            if (dialog.dataset.closeAt && window.matchMedia('(min-width: ' + dialog.dataset.closeAt + ')').matches) {
                return;
            }
            const from = opener instanceof Element ? opener : document.activeElement;
            openers.set(dialog, from && from !== document.body ? from : null);
            name(dialog);
            dialog.showModal();
            const target = dialog.querySelector('[autofocus]') || tabbables(dialog)[0] || dialog;
            target.focus();
            dialog.dispatchEvent(new CustomEvent('strux-dialog-opened', { bubbles: true, detail: { id: dialog.id } }));
        };

        const closeDialog = (dialog) => {
            if (dialog && dialog.open) {
                dialog.close();
            }
        };


        // The dialog on top: the last open one in document order is close enough for a page's few
        const topDialog = () => {
            const open = Array.from(document.querySelectorAll('dialog[data-strux-dialog][open]'));
            return open[open.length - 1] || null;
        };

        const idFrom = (detail) => (detail && typeof detail === 'object' ? detail.id : detail);

        const registerComponents = () => {
            if (window.__struxDialog) {
                return;
            }
            window.__struxDialog = true;

            window.Alpine.data('struxDialog', () => {
                // Outside Alpine's reactivity: the press that started on the backdrop, and the breakpoint watcher
                let pressedBackdrop = false;
                let query = null;
                let onQuery = null;

                const outside = (dialog, event) => {
                    const box = dialog.getBoundingClientRect();
                    return event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;
                };
                // The backdrop, or the dialog's own box around its panel (a modal's full-window frame)
                const onBackdrop = (dialog, event) => event.target === dialog && (outside(dialog, event) || dialog.dataset.backdrop === 'self');

                return {
                    init() {
                        const at = this.$el.dataset.closeAt;
                        if (at) {
                            query = window.matchMedia('(min-width: ' + at + ')');
                            onQuery = () => {
                                if (query.matches) {
                                    closeDialog(this.$el);
                                }
                            };
                            query.addEventListener('change', onQuery);
                        }
                    },
                    destroy() {
                        if (query) {
                            query.removeEventListener('change', onQuery);
                        }
                        // Removed while open (a Livewire update dropped it): give focus back
                        const opener = openers.get(this.$el);
                        if (this.$el.open && opener && opener.isConnected) {
                            opener.focus();
                        }
                    },
                    show() {
                        openDialog(this.$el);
                    },
                    hide() {
                        closeDialog(this.$el);
                    },
                    // The dialog closed (Escape, a close button, method="dialog", the breakpoint)
                    closed() {
                        const dialog = this.$el;
                        const opener = openers.get(dialog);
                        openers.delete(dialog);
                        const active = document.activeElement;
                        const lost = ! active || active === document.body || dialog.contains(active);
                        // Not when the dialog stays on screen docked and focus is in it: leave it there
                        const docked = dialog.contains(active) && visible(dialog);
                        if (lost && ! docked) {
                            const target = opener && opener.isConnected && visible(opener) ? opener : mainContent(dialog);
                            target?.focus({ preventScroll: target !== opener });
                        }
                        dialog.dispatchEvent(new CustomEvent('strux-dialog-closed', { bubbles: true, detail: { id: dialog.id } }));
                    },
                    // Escape closes a non-modal dialog too (the browser cancels only a modal one), and only it: not a
                    // dialog behind it. Tab from the last control wraps to the first, Shift+Tab from the first to
                    // the last, in a modal one.
                    keydown(event) {
                        const dialog = this.$el;
                        if (event.key === 'Escape' && ! event.defaultPrevented && dialog.open && ! dialog.matches(':modal')) {
                            event.preventDefault();
                            event.stopPropagation();
                            closeDialog(dialog);
                            return;
                        }
                        if (event.key !== 'Tab' || event.defaultPrevented || ! dialog.matches(':modal')) {
                            return;
                        }
                        const items = tabbables(dialog);
                        const active = document.activeElement;
                        if (items.length === 0) {
                            event.preventDefault();
                            dialog.focus();
                            return;
                        }
                        const first = items[0];
                        const last = items[items.length - 1];
                        const target = event.shiftKey
                            ? (active === first || active === dialog || ! dialog.contains(active) ? last : null)
                            : (active === last || ! dialog.contains(active) ? first : null);
                        if (target) {
                            event.preventDefault();
                            target.focus();
                        }
                    },
                    press(event) {
                        pressedBackdrop = onBackdrop(this.$el, event);
                    },
                    // A click on the backdrop closes the dialog, if the press started there too
                    release(event) {
                        if (pressedBackdrop && onBackdrop(this.$el, event) && this.$el.matches(':modal')) {
                            closeDialog(this.$el);
                        }
                        pressedBackdrop = false;
                    },
                };
            });

            window.Alpine.data('struxCollapsible', () => ({
                open: true,
                init() {
                    this.open = this.$el.dataset.open !== 'false';
                },
                toggle() {
                    this.open = ! this.open;
                },
            }));

            window.Alpine.data('struxMinify', () => ({
                minified: false,
                toggle() {
                    this.minified = ! this.minified;
                },
                // data-minified only while minified, for the in-data-minified: variant
                get minifiedState() {
                    return this.minified ? 'true' : null;
                },
                get pressedState() {
                    return this.minified ? 'true' : 'false';
                },
            }));
        };

        if (! window.__struxDialogTriggers) {
            window.__struxDialogTriggers = true;

            // Triggers anywhere on the page, so a button the server renders needs no Alpine of its own
            document.addEventListener('click', (event) => {
                if (! (event.target instanceof Element) || event.defaultPrevented) {
                    return;
                }
                const opener = event.target.closest('[data-strux-open]');
                if (opener) {
                    const dialog = dialogById(opener.getAttribute('data-strux-open'));
                    if (dialog) {
                        event.preventDefault();
                        openDialog(dialog, opener);
                    }
                    return;
                }
                const closer = event.target.closest('[data-strux-close]');
                if (closer) {
                    // A bare attribute from a Blade component arrives as data-strux-close="data-strux-close"
                    const id = closer.getAttribute('data-strux-close');
                    const named = id && id !== 'data-strux-close' && id !== 'true';
                    const dialog = named ? dialogById(id) : closer.closest('dialog[data-strux-dialog]');
                    if (dialog) {
                        event.preventDefault();
                        closeDialog(dialog);
                    }
                    return;
                }
            });
        }

        if (! window.__struxDialogEvents) {
            window.__struxDialogEvents = true;
            // From Livewire ($this->dispatch('strux-open-dialog', id: 'x')) or Alpine ($dispatch)
            window.addEventListener('strux-open-dialog', (event) => openDialog(dialogById(idFrom(event.detail))));
            window.addEventListener('strux-close-dialog', (event) => {
                const id = idFrom(event.detail);
                closeDialog(id ? dialogById(id) : topDialog());
            });
        }

        if (window.Alpine) {
            registerComponents();
        } else {
            document.addEventListener('alpine:init', registerComponents);
        }
    })();
</script>
