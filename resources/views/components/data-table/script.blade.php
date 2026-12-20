{{--
    <x-strux::data-table.script> — Registers the `struxTableSearch` Alpine
    component behind <x-strux::data-table.search>: it tracks whether the field
    has text and clears it.

    Notes
        <x-strux::data-table.search> includes this once per page. A search that
        first arrives in a Livewire update needs it already on the page (a
        script inside morphed content doesn't run): include
        <x-strux::data-table.script /> in the layout. Loading it twice is
        harmless; the guard registers the component once.

        The logic lives here, not in an inline x-data object, because
        Livewire's CSP-safe Alpine build only evaluates single expressions in
        attributes: no statements, no `new`.
--}}
<script @cspNonce>
    (() => {
        // Register on alpine:init, or straight away when Alpine is already
        // running (a wire:navigate visit never fires alpine:init again).
        const register = () => {
            if (window.__struxTableSearch) {
                return;
            }
            window.__struxTableSearch = true;

            window.Alpine.data('struxTableSearch', () => ({
                query: '',

                init() {
                    this.query = this.$refs.input.value;
                },

                get filled() {
                    return this.query.length > 0;
                },

                sync() {
                    this.query = this.$refs.input.value;
                },

                // Empty the field and tell Alpine and Livewire (wire:model
                // listens for input events) that it changed.
                clear() {
                    const input = this.$refs.input;
                    input.value = '';
                    this.query = '';
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.focus();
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
