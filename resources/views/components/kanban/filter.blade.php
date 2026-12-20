{{--
    <x-strux::kanban.filter> — A filter button for the board's toolbar: an
    icon, the label, the chosen value and a caret ("Assignee", "Priority:
    High", "Group: Status").

    Props
        label  string                                                   required
        value  string|null — the current choice, after "label:"          null
        icon   icon name|null                                           null
        caret  bool — the trailing caret that says it opens a menu       true

    Notes
        A 32px <button type="button"> on the field surface, so it sits level
        with .search and .view-switch. To open an <x-strux::dropdown>, put it
        in the dropdown's `trigger` slot with data-dropdown-trigger,
        aria-haspopup="menu" and aria-expanded="false"; attributes merge
        onto the button. Its accessible name is its text: "Priority: High".

    Examples
        <x-strux::kanban.filter icon="phosphor-user" label="Assignee" />

        <x-strux::dropdown>
            <x-slot:trigger>
                <x-strux::kanban.filter icon="phosphor-flag" label="Priority" value="High"
                    data-dropdown-trigger aria-haspopup="menu" aria-expanded="false" />
            </x-slot:trigger>
            <x-strux::dropdown.item as="button" wire:click="$set('priority', 'urgent')">Urgent</x-strux::dropdown.item>
        </x-strux::dropdown>
--}}
@props([
    'label',
    'value' => null,
    'icon' => null,
    'caret' => true,
])

<button {{ $attributes->merge(['type' => 'button'])->class(['inline-flex h-8 shrink-0 items-center gap-1.5 rounded-lg border border-base bg-field px-2.5 text-sm whitespace-nowrap text-default shadow-2xs transition-colors hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control']) }}>
    @if (filled($icon))
        <x-icon :name="$icon" class="size-4 shrink-0 text-icon-subtle" aria-hidden="true" />
    @endif
    @if (filled($value))
        <span class="font-normal text-subtle">{{ $label }}:</span>
        <span class="font-medium">{{ $value }}</span>
    @else
        <span>{{ $label }}</span>
    @endif
    @if ($caret)
        <x-icon name="phosphor-caret-down" class="size-3.5 shrink-0 text-icon-subtle" aria-hidden="true" />
    @endif
</button>
