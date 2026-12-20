{{--
    <x-strux::describe-sidebar.notice> — One tinted callout in an .attention
    block: a bold title and one line of detail. With `href` the whole
    callout is a link to where the item is handled.

    Props
        title  string                                                  required
        tone   'danger' | 'warning' | 'info' | 'success' | 'primary'
               | 'neutral'                                             'warning'
        href   string|null                                             null

    Slot
        The detail line ("4 attempts · seat limit reached").
--}}
@props([
    'title',
    'tone' => 'warning',
    'href' => null,
])

@php
    // Title and detail meet 4.5:1 on their own tint in both modes.
    $tint = match ($tone) {
        'danger' => 'bg-red-500/10 text-red-700 dark:bg-red-400/14 dark:text-red-300',
        'info' => 'bg-sky-500/12 text-sky-800 dark:bg-sky-400/14 dark:text-sky-200',
        'success' => 'bg-emerald-500/12 text-emerald-700 dark:bg-emerald-400/12 dark:text-emerald-300',
        'primary' => 'bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200',
        'neutral' => 'bg-foreground/[0.06] text-foreground',
        default => 'bg-amber-500/15 text-amber-800 dark:bg-amber-400/14 dark:text-amber-200',
    };
    $tag = filled($href) ? 'a' : 'div';
@endphp

<li {{ $attributes }}>
    <{{ $tag }} @if (filled($href)) href="{{ $href }}" @endif
        @class([
            'block rounded-lg px-3.5 py-3',
            $tint,
            'transition hover:brightness-[0.97] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary dark:hover:brightness-110' => filled($href),
        ])>
        <p class="text-sm font-semibold">{{ $title }}</p>
        @if ($slot->isNotEmpty())
            <p class="text-xs font-normal">{{ $slot }}</p>
        @endif
    </{{ $tag }}>
</li>
