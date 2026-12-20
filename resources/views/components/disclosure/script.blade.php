{{--
    <x-strux::disclosure.script> — Registers the Alpine components behind
    Starstrux's show-and-hide widgets (the WAI-ARIA disclosure and accordion
    patterns), under the strict CSP:

    struxDisclosure   One button that shows and hides one region.
                      root     x-data="struxDisclosure" data-strux-disclosure,
                               data-open when it starts open
                      button   aria-controls, x-on:click="disclosureToggle",
                               x-bind:aria-expanded="disclosureAriaExpanded"
                      region   x-show="disclosureOpen" x-collapse.duration.200ms,
                               x-cloak when it starts closed
                      Variants: x-on:click="disclosureReveal" opens for good and moves
                      focus into the region (x-show="disclosureCollapsed" hides the
                      button once it has); and a button outside the region's
                      component (data-remote, aria-controls naming the
                      region) tells it to open and close with a
                      strux-disclosure window event, which the region's
                      component (data-region="<region id>") takes with
                      x-on:strux-disclosure.window="disclosureSync"
                      (x-bind:class="disclosureRegionClass" hides it with `hidden`, so
                      a breakpoint's display class can still show it).

    struxAccordion    A group of struxDisclosure items: data-single closes
                      the others when one opens; Up and Down move between
                      the item buttons, Home and End go to the ends.
                      root     x-data="struxAccordion" data-strux-accordion,
                               x-on:strux-disclosure-open="accordionCloseOthers",
                               x-on:keydown="accordionMove"
                      button   data-disclosure-trigger

    Every member is named disclosure… or accordion…, so a widget nested
    inside (a tooltip, a menu) can't answer for one of these in Alpine's
    merged scope.

    State is Alpine's and bound to the attributes, so a Livewire morph keeps
    what someone opened. Loaded by <x-strux::layouts.app> on every page, and
    once by each component that uses it for other layouts; the guard keeps
    it to one registration.
--}}
<script @cspNonce>
    (() => {
        const register = () => {
            if (window.__struxDisclosure) {
                return;
            }
            window.__struxDisclosure = true;

            const focusable = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), summary, [tabindex]:not([tabindex="-1"])';

            window.Alpine.data('struxDisclosure', () => ({
                disclosureOpen: false,

                init() {
                    this.disclosureOpen = this.$el.hasAttribute('data-open');
                },
                disclosureToggle() {
                    this.disclosureOpen = ! this.disclosureOpen;
                    if (this.$el.hasAttribute('data-remote')) {
                        this.$dispatch('strux-disclosure', { id: this.$el.getAttribute('aria-controls'), open: this.disclosureOpen });
                    }
                    if (this.disclosureOpen) {
                        this.$dispatch('strux-disclosure-open');
                    }
                },
                // Open for good, and move focus into the region: the button that did it hides
                disclosureReveal() {
                    const region = document.getElementById(this.$el.getAttribute('aria-controls'));
                    this.disclosureOpen = true;
                    this.$nextTick(() => {
                        if (! region) {
                            return;
                        }
                        const first = region.querySelector(focusable);
                        (first || region).focus({ preventScroll: true });
                    });
                },
                disclosureClose() {
                    this.disclosureOpen = false;
                },
                // The region's own component follows a button that lives elsewhere
                disclosureSync(event) {
                    if (event.detail && event.detail.id === this.$el.dataset.region) {
                        this.disclosureOpen = Boolean(event.detail.open);
                    }
                },
                disclosureAriaExpanded() {
                    return this.disclosureOpen ? 'true' : 'false';
                },
                disclosureCollapsed() {
                    return ! this.disclosureOpen;
                },
                disclosureRegionClass() {
                    return { hidden: ! this.disclosureOpen };
                },
            }));

            window.Alpine.data('struxAccordion', () => ({
                // This group's items and buttons, not those of a group nested inside one of them
                accordionOwn(root, selector) {
                    return Array.from(root.querySelectorAll(selector))
                        .filter((el) => el.closest('[data-strux-accordion]') === root);
                },
                accordionCloseOthers(event) {
                    const root = event.currentTarget;
                    const opened = event.target.closest('[data-strux-disclosure]');
                    if (! root.hasAttribute('data-single') || ! opened) {
                        return;
                    }
                    this.accordionOwn(root, '[data-strux-disclosure]').forEach((item) => {
                        if (item !== opened) {
                            window.Alpine.$data(item).disclosureClose();
                        }
                    });
                },
                accordionMove(event) {
                    if (! ['ArrowUp', 'ArrowDown', 'Home', 'End'].includes(event.key) || ! event.target.matches('[data-disclosure-trigger]')) {
                        return;
                    }
                    const buttons = this.accordionOwn(event.currentTarget, '[data-disclosure-trigger]').filter((button) => ! button.disabled);
                    const at = buttons.indexOf(event.target);
                    if (at < 0) {
                        return;
                    }
                    event.preventDefault();
                    const next = event.key === 'Home' ? 0
                        : event.key === 'End' ? buttons.length - 1
                        : (at + (event.key === 'ArrowDown' ? 1 : -1) + buttons.length) % buttons.length;
                    buttons[next].focus();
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
