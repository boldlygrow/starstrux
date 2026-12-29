{{--
    <x-strux::layouts.app.nav-script> — Shows and hides the app layout's nav
    panel (<dialog data-shell-nav>), for every `data-strux-nav-toggle` button.
    The layout loads it in <head>, so a panel the person has hidden never
    flashes up while the page loads. Pages don't use it directly.

    From `lg` the panel is docked, and hiding it sets `data-nav-collapsed` on
    <html> (components/shell.css), kept in localStorage under
    `strux-nav-collapsed`. Below `lg` it's a drawer, run by struxDialog
    (<x-strux::overlay.script>), with the rail in it too below `md`, and
    nothing is remembered. A window
    `strux-show-nav` event shows it either way (⌘K, app-sidebar.script).
--}}
<script @cspNonce>
    (() => {
        if (window.__struxShellNav) {
            return;
        }
        window.__struxShellNav = true;

        const KEY = 'strux-nav-collapsed';
        const root = document.documentElement;
        const docked = window.matchMedia('(min-width: 64rem)');
        const panel = () => document.querySelector('dialog[data-shell-nav]');

        // The choice, kept here too in case storage is off
        let collapsed = false;
        try {
            collapsed = window.localStorage.getItem(KEY) === '1';
        } catch (e) {
            // Storage off: the choice lasts for this page
        }

        const sync = () => {
            root.toggleAttribute('data-nav-collapsed', collapsed);
            const nav = panel();
            // A <dialog> is one to a screen reader even when it's docked and closed: only the open drawer should be
            if (nav && nav.open) {
                nav.removeAttribute('role');
            } else if (nav) {
                nav.setAttribute('role', 'group');
            }
            const showing = Boolean(nav) && (nav.open || (docked.matches && ! collapsed));
            document.querySelectorAll('[data-strux-nav-toggle]').forEach((button) => {
                button.setAttribute('aria-expanded', showing ? 'true' : 'false');
            });
        };
        const collapse = (value) => {
            collapsed = value;
            try {
                window.localStorage.setItem(KEY, value ? '1' : '0');
            } catch (e) {
                // Storage off
            }
            sync();
        };
        const drawer = (name) => {
            const nav = panel();
            if (nav) {
                if (name === 'strux-open-dialog') {
                    // Before focus moves in, so it's announced as the dialog it's about to be
                    nav.removeAttribute('role');
                }
                window.dispatchEvent(new CustomEvent(name, { detail: { id: nav.id } }));
            }
        };

        sync();
        document.addEventListener('DOMContentLoaded', sync);
        // wire:navigate swaps the page and <html>'s attributes
        document.addEventListener('livewire:navigated', sync);
        docked.addEventListener('change', sync);
        document.addEventListener('strux-dialog-opened', sync);
        document.addEventListener('strux-dialog-closed', sync);

        document.addEventListener('click', (event) => {
            if (! (event.target instanceof Element)) {
                return;
            }
            const toggle = event.target.closest('[data-strux-nav-toggle]');
            if (toggle) {
                const nav = panel();
                if (nav && nav.open) {
                    drawer('strux-close-dialog');
                } else if (docked.matches) {
                    collapse(! collapsed);
                } else {
                    // Safari doesn't focus a button on click, and the drawer hands focus back to what had it
                    toggle.focus();
                    drawer('strux-open-dialog');
                }
                return;
            }
            // Following a link, or opening a dialog, puts the drawer away: the link may stay on this page, and Safari
            // restores a page as it was left when the person goes back
            const nav = panel();
            if (nav && nav.open && nav.contains(event.target) && event.target.closest('a[href], [data-strux-open]')) {
                drawer('strux-close-dialog');
            }
        });

        window.addEventListener('strux-show-nav', () => {
            if (docked.matches) {
                collapse(false);
            } else {
                drawer('strux-open-dialog');
            }
        });
    })();
</script>
