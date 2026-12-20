{{--
    <x-strux::choice-list.script> — Registers the `struxChoiceGroup` Alpine
    component behind the Toggle All buttons of <x-strux::choice-list.group>.

    Notes
        A group with `toggle-all` includes this once per page. A group that
        first arrives in a Livewire update needs it already on the page (a
        script inside morphed content doesn't run): include
        <x-strux::choice-list.script /> in the layout. Loading it twice is
        harmless; the guard registers the component once.

        The logic lives here, not in an inline x-data object, because
        Livewire's CSP-safe Alpine build only evaluates single expressions in
        attributes: no methods, no statements. The buttons call
        toggleAll() or toggleAll(<column>).
--}}
<script @cspNonce>
    (() => {
        // Register on alpine:init, or straight away when Alpine is already
        // running (a wire:navigate visit never fires alpine:init again).
        const register = () => {
            if (window.__struxChoiceGroup) {
                return;
            }
            window.__struxChoiceGroup = true;

            window.Alpine.data('struxChoiceGroup', () => ({
                // Ticks every enabled choice in the group (in one column when
                // given one), or clears them all when they're all ticked
                // already. Each input that changes gets a bubbling change
                // event, so wire:model and x-model follow.
                toggleAll(column = null) {
                    const selector = column === null || column === undefined
                        ? 'input[data-strux-choice]'
                        : `input[data-strux-choice][data-strux-choice-col="${column}"]`;
                    const inputs = Array.from(this.$root.querySelectorAll(selector)).filter((input) => ! input.disabled);
                    const check = ! inputs.every((input) => input.checked);

                    inputs.forEach((input) => {
                        if (input.checked !== check) {
                            input.checked = check;
                            input.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });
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
