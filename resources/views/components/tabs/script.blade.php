{{--
    <x-strux::tabs.script> — Registers `struxTabs`, the Alpine component behind
    every tab set that switches panels in the page: <x-strux::tabs>,
    <x-strux::card-tabs>, <x-strux::page-tabs>, <x-strux::projects-card>,
    <x-strux::editor-layout.form> and <x-strux::kanban>'s narrow tabs. Loaded
    by <x-strux::layouts.app> on every page, since tabs can arrive in a
    Livewire update, and once by each of those components for other layouts.
    Registering twice is harmless: the guard keeps it to one.

    The markup it expects (the WAI-ARIA tabs pattern):
        root      x-data="struxTabs" data-strux-tabs
        tablist   role="tablist", aria-label, aria-orientation,
                  x-on:keydown="tabsMove"
        tab       role="tab", an id, aria-controls, aria-selected="true" on
                  the tab open on load; x-on:click="tabsSelect",
                  x-bind:aria-selected="tabsAriaSelected",
                  x-bind:tabindex="tabsTabStop"
        panel     role="tabpanel", the id its tab's aria-controls names,
                  aria-labelledby (its tab's id), `hidden` unless open on
                  load; x-bind:hidden="tabsPanelHidden",
                  x-bind:tabindex="tabsPanelStop"; or, where a breakpoint shows
                  every panel (the kanban's columns), the `hidden` class and
                  x-bind:class="tabsPanelClass"

    Every member is named tabs…, so a widget nested in a panel (a tooltip,
    a menu) can't answer for one of these in Alpine's merged scope.

    The selection is Alpine state bound to the attributes, so a Livewire
    morph keeps the tab someone chose rather than the server's default.
--}}
<script @cspNonce>
    (() => {
        const register = () => {
            if (window.__struxTabs) {
                return;
            }
            window.__struxTabs = true;

            const focusable = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), summary, [tabindex]:not([tabindex="-1"]), [contenteditable="true"]';

            window.Alpine.data('struxTabs', () => ({
                // The id of the selected tab
                tabsSelected: null,

                init() {
                    const tabs = this.tabsOwn(this.$el);
                    const open = tabs.find((tab) => tab.getAttribute('aria-selected') === 'true') || tabs[0];
                    this.tabsSelected = open ? open.id : null;
                },
                // This set's own tabs, not those of a tab set nested in one of its panels
                tabsOwn(root) {
                    return Array.from(root.querySelectorAll('[role="tab"]'))
                        .filter((tab) => tab.closest('[data-strux-tabs]') === root && ! tab.disabled);
                },
                tabsSelect(event) {
                    this.tabsSelected = event.currentTarget.id;
                },
                tabsAriaSelected() {
                    return this.tabsSelected === this.$el.id ? 'true' : 'false';
                },
                // Roving tabindex: only the selected tab is in the tab order
                tabsTabStop() {
                    return this.tabsSelected === this.$el.id ? '0' : '-1';
                },
                // The id of the panel the selected tab controls
                tabsShownPanel() {
                    const tab = this.tabsSelected ? document.getElementById(this.tabsSelected) : null;
                    return tab ? tab.getAttribute('aria-controls') : null;
                },
                tabsPanelHidden() {
                    return this.$el.id !== this.tabsShownPanel();
                },
                // For a panel that hides with the `hidden` class, so a breakpoint's display class can still show it
                tabsPanelClass() {
                    return { hidden: this.$el.id !== this.tabsShownPanel() };
                },
                // A panel with nothing focusable in it takes focus itself, so Tab reaches its content
                tabsPanelStop() {
                    return this.$el.querySelector(focusable) ? null : '0';
                },
                // Left and Right (Up and Down in a vertical list) move to the next tab and show it;
                // Home and End go to the ends
                tabsMove(event) {
                    const list = event.currentTarget;
                    const vertical = list.getAttribute('aria-orientation') === 'vertical';
                    const keys = vertical ? ['ArrowUp', 'ArrowDown'] : ['ArrowLeft', 'ArrowRight'];
                    if (! [...keys, 'Home', 'End'].includes(event.key) || event.altKey || event.ctrlKey || event.metaKey) {
                        return;
                    }
                    const tabs = this.tabsOwn(list.closest('[data-strux-tabs]'));
                    const at = tabs.indexOf(event.target.closest('[role="tab"]'));
                    if (at < 0) {
                        return;
                    }
                    event.preventDefault();
                    const rtl = ! vertical && getComputedStyle(list).direction === 'rtl';
                    const step = (event.key === keys[1]) !== rtl ? 1 : -1;
                    const next = event.key === 'Home' ? 0
                        : event.key === 'End' ? tabs.length - 1
                        : (at + step + tabs.length) % tabs.length;
                    tabs[next].focus();
                    this.tabsSelected = tabs[next].id;
                },
            }));
        };

        if (window.Alpine) {
            register();
        } else {
            document.addEventListener('alpine:init', register);
        }
    })();
</script>
