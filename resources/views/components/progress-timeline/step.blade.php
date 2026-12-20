{{--
    <x-strux::progress-timeline.step> — One step of a <x-strux::progress-timeline>.

    Props
        status       'complete' | 'current' | 'failed' | 'pending'    'pending'
        title        string — step name                               required
        label        string|null — right-aligned tag ("Step 1")       null
        description  string|null — one line under the title           null
        progress     int 0–100 | null — current only: live ring instead
                     of the caret (e.g. 40 for 2 of 5 apps)       null
        icon         icon name — current only: glyph in the ring      'phosphor-caret-right-bold'
        href         string|null — makes the step a link to that       null
                     page: the title is the link, and its target
                     covers the whole row. For a timeline that
                     doubles as navigation, such as a setup nav.
        tooltip      string|null — a tooltip on the title, such as     null
                     why a step without a link can't be opened yet
        tooltipPlacement 'top'|'bottom'|'left'|'right'|'auto'      'right'

    Slot
        Optional <x-strux::progress-timeline.substep> rows, listed under the
        step (usually only on the current one).

    Notes
        The connector below the step is green when the step is complete and
        the quiet line colour otherwise; the last step draws none.
        A linked step keeps its status look, and its title takes the
        hover and 2px accent focus of any text link.
--}}
@props([
    'status' => 'pending',
    'title',
    'label' => null,
    'description' => null,
    'progress' => null,
    'icon' => 'phosphor-caret-right-bold',
    'href' => null,
    'tooltip' => null,
    'tooltipPlacement' => 'right',
])

@php
    $pending = $status === 'pending';
@endphp

<li {{ $attributes->class(['group/pts relative grid grid-cols-[1.75rem_1fr] gap-x-3']) }} @if ($status === 'current') aria-current="step" @endif>
    {{-- Connector to the next step --}}
    <span aria-hidden="true" @class([
        'absolute start-3.5 top-8 bottom-1 -translate-x-1/2 group-last/pts:hidden',
        'w-0.5 rounded-full bg-emerald-500/70 dark:bg-emerald-400/60' => $status === 'complete',
        'w-0.5 rounded-full bg-foreground/20 dark:bg-line-2' => $status !== 'complete',
    ])></span>

    <x-strux::progress-timeline.node :status="$status" :progress="$progress" :icon="$icon" />

    <div class="pt-1 pb-5 group-last/pts:pb-0">
        <div class="flex items-baseline justify-between gap-4">
            <x-strux::tooltip :text="$tooltip" :placement="$tooltipPlacement">
                {{-- Without a link nothing in the title takes focus, so the title does: the tooltip opens on focus too --}}
                <p @if (filled($tooltip) && blank($href)) tabindex="0" @endif @class([
                    'text-base',
                    'rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control' => filled($tooltip) && blank($href),
                    'font-semibold' => $status === 'current',
                    'font-medium' => in_array($status, ['complete', 'failed'], true),
                    'font-medium text-subtle' => $pending,
                ])>
                    @if (filled($href))
                        {{-- The link's ::after covers the whole row, so the node and the line are part of the target --}}
                        <a href="{{ $href }}" class="rounded-sm after:absolute after:inset-0 hover:text-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control">{{ $title }}</a>
                    @else
                        {{ $title }}
                    @endif
                </p>
            </x-strux::tooltip>
            @if (filled($label))
                <p @class(['shrink-0 text-xs font-medium', 'text-subtle' => $pending])>{{ $label }}</p>
            @endif
        </div>
        @if (filled($description))
            <p class="text-sm font-normal text-subtle">{{ $description }}</p>
        @endif
        @if ($slot->isNotEmpty())
            <ol class="mt-4 flex flex-col">
                {{ $slot }}
            </ol>
        @endif
    </div>
</li>
