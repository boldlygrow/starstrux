{{--
    <x-strux::form-repeater.script> — Registers the Alpine components of
    <x-strux::form-repeater>, under the strict CSP:

    struxRepeater      The repeater: x-data="struxRepeater"
                       data-repeater="<id>". Adds a copy of its
                       <template data-repeater-template> row when its add
                       button asks (the strux-repeater-add window event), and
                       removes a row when a row's delete button is pressed
                       (x-on:click="repeaterRemoveRow"). In a copy, `__index__` in an
                       id, for, name or aria-* attribute becomes a number no
                       other row uses. Focus goes to the new row's first
                       field, or after a removal to the next control. Tells
                       its add button the row count (strux-repeater-count).

    struxRepeaterAdd   The add button, which usually sits outside the
                       repeater: x-data="struxRepeaterAdd"
                       data-repeater-target="<id>", data-limit when there's
                       a limit; x-on:click="repeaterAddRequest",
                       x-on:strux-repeater-count.window="repeaterAddCount",
                       x-bind:disabled="repeaterAddFull".

    Every member is named repeater…, so a widget nested in a row can't
    answer for one of these in Alpine's merged scope.

    Loaded by <x-strux::layouts.app> on every page, and once by the repeater
    and its add button for other layouts; the guard keeps it to one.
--}}
<script @cspNonce>
    (() => {
        const register = () => {
            if (window.__struxRepeater) {
                return;
            }
            window.__struxRepeater = true;

            const focusable = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
            const placeholder = '__index__';

            const wrapper = (root) => root.querySelector('[data-repeater-rows]');
            const rows = (root) => Array.from(wrapper(root).children).filter((row) => row.matches('[data-repeater-row]'));
            const indexed = (el) => Array.from(el.attributes)
                .filter((attr) => ['id', 'for', 'name'].includes(attr.name) || attr.name.startsWith('aria-'))
                .filter((attr) => attr.value.includes(placeholder));

            window.Alpine.data('struxRepeater', () => ({
                init() {
                    this.repeaterAnnounce(this.$el);
                },
                // From the root, which is still on the page when the row that asked has gone
                repeaterAnnounce(root) {
                    root.dispatchEvent(new CustomEvent('strux-repeater-count', {
                        bubbles: true,
                        detail: { id: root.dataset.repeater, count: rows(root).length },
                    }));
                },
                // The first number whose ids and names no row on the page has taken yet
                repeaterFreeIndex(root, row) {
                    const values = Array.from(row.querySelectorAll('*')).concat([row]).flatMap((el) => indexed(el));
                    for (let n = rows(root).length; ; n++) {
                        const taken = values.some((attr) => {
                            const value = attr.value.split(placeholder).join(String(n));
                            return attr.name === 'id'
                                ? document.getElementById(value) !== null
                                : attr.name === 'name' && wrapper(root).querySelector('[name="' + CSS.escape(value) + '"]') !== null;
                        });
                        if (! taken) {
                            return n;
                        }
                    }
                },
                repeaterAdd(event) {
                    const root = this.$el;
                    if (! event.detail || event.detail.id !== root.dataset.repeater) {
                        return;
                    }
                    const limit = parseInt(event.detail.limit, 10);
                    if (limit > 0 && rows(root).length >= limit) {
                        return;
                    }
                    const template = root.querySelector('template[data-repeater-template]');
                    if (! template) {
                        return;
                    }
                    const row = template.content.firstElementChild.cloneNode(true);
                    const n = this.repeaterFreeIndex(root, row);
                    [row, ...row.querySelectorAll('*')].forEach((el) => {
                        indexed(el).forEach((attr) => el.setAttribute(attr.name, attr.value.split(placeholder).join(String(n))));
                    });
                    wrapper(root).appendChild(row);
                    this.repeaterAnnounce(root);
                    this.$nextTick(() => {
                        const first = row.querySelector(focusable);
                        if (first) {
                            first.focus();
                        }
                    });
                },
                repeaterRemoveRow(event) {
                    const root = this.$el.closest('[data-repeater]');
                    const row = event.currentTarget.closest('[data-repeater-row]');
                    if (! row) {
                        return;
                    }
                    const all = rows(root);
                    const at = all.indexOf(row);
                    const next = all[at + 1] || all[at - 1];
                    const target = next ? next.querySelector(focusable) : document.querySelector('[data-repeater-target="' + CSS.escape(root.dataset.repeater) + '"]');
                    row.remove();
                    this.repeaterAnnounce(root);
                    if (target && ! target.disabled) {
                        target.focus();
                    }
                },
            }));

            window.Alpine.data('struxRepeaterAdd', () => ({
                repeaterAddRows: null,

                init() {
                    const root = document.querySelector('[data-repeater="' + CSS.escape(this.$el.dataset.repeaterTarget || '') + '"]');
                    if (root && wrapper(root)) {
                        this.repeaterAddRows = rows(root).length;
                    }
                },
                repeaterAddRequest() {
                    this.$dispatch('strux-repeater-add', { id: this.$el.dataset.repeaterTarget, limit: this.$el.dataset.limit });
                },
                repeaterAddCount(event) {
                    if (event.detail && event.detail.id === this.$el.dataset.repeaterTarget) {
                        this.repeaterAddRows = event.detail.count;
                    }
                },
                repeaterAddFull() {
                    const limit = parseInt(this.$el.dataset.limit, 10);
                    return limit > 0 && this.repeaterAddRows !== null && this.repeaterAddRows >= limit;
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
