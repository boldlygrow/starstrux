{{--
    <x-strux::kanban.chip> — A small outlined chip for a card's footer row: a
    priority, an assignee ("Dana Ruiz +2"), a date, or a red "Overdue".

    Props
        icon  icon name|null — leading glyph                            null
        tone  'neutral' | 'primary' | 'info' | 'success' | 'warning'
              | 'danger' — the text colour                              'neutral'

    Slots
        default  the chip's content: text, or a .priority or .date

    Notes
        28px tall with a base hairline edge and 6px corners, the chip size
        used across the product. A tone colours the text and icon only; say
        the state in the words too ("Overdue", not just red). Attributes
        merge onto the chip.

    Examples
        <x-strux::kanban.chip icon="phosphor-user">Dana Ruiz +2</x-strux::kanban.chip>
        <x-strux::kanban.chip tone="danger" icon="phosphor-warning-circle">Overdue</x-strux::kanban.chip>
        <x-strux::kanban.chip><x-strux::kanban.date at="2026-10-20" due /></x-strux::kanban.chip>
--}}
@props([
    'icon' => null,
    'tone' => 'neutral',
])

@php
    $ink = match ($tone) {
        'primary' => 'text-primary-700 dark:text-primary-300',
        'info' => 'text-sky-700 dark:text-sky-300',
        'success' => 'text-emerald-700 dark:text-emerald-300',
        'warning' => 'text-amber-700 dark:text-amber-300',
        'danger' => 'text-red-700 dark:text-red-300',
        default => 'text-default',
    };
@endphp

<span {{ $attributes->class(['inline-flex h-7 max-w-full items-center gap-1.5 rounded-lg border border-base px-2 text-xs font-medium', $ink]) }}>
    @if (filled($icon))
        <x-icon :name="$icon" class="size-3.5 shrink-0" aria-hidden="true" />
    @endif
    {{ $slot }}
</span>
