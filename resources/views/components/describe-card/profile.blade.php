{{--
    <x-strux::describe-card.profile> — The record's own card at the top of a
    describe-card stack: a rounded avatar (or icon tile), title, subtitle,
    and a row of actions.

    Props
        title     string                                                required
        subtitle  string|null                                           null
        initials  string|null — person: avatar letters                  null
        avatar    string|null — person: avatar image URL                null
        icon      icon name|null — anything else: icon tile             null
        tone      'neutral' | 'primary' | 'info' | 'success'
                  | 'warning' | 'danger' — the icon tile's tint         'neutral'
        as        'h2' | 'h3' | 'p' — the title's element               'h2'

    Slot
        actions  buttons under the header: icon-only quick actions at the
                 normal size (40px), then e.g. an Edit button with
                 ms-auto. Every button in the row is held to 40px tall,
                 so icon-only and labelled buttons line up              optional
--}}
@props([
    'title',
    'subtitle' => null,
    'initials' => null,
    'avatar' => null,
    'icon' => null,
    'tone' => 'neutral',
    'as' => 'h2',
])

@php
    $tag = in_array($as, ['h2', 'h3', 'p'], true) ? $as : 'h2';
    $tint = match ($tone) {
        'primary' => 'bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200',
        'info' => 'bg-sky-500/12 text-sky-800 dark:bg-sky-400/14 dark:text-sky-200',
        'success' => 'bg-emerald-500/12 text-emerald-700 dark:bg-emerald-400/12 dark:text-emerald-300',
        'warning' => 'bg-amber-500/15 text-amber-800 dark:bg-amber-400/14 dark:text-amber-200',
        'danger' => 'bg-red-500/10 text-red-700 dark:bg-red-400/14 dark:text-red-300',
        default => 'bg-foreground/[0.06] text-foreground',
    };
@endphp

<section {{ $attributes->class(['rounded-xl border border-border bg-card p-4 shadow-2xs']) }}>
    <div class="flex items-center gap-3">
        @if (filled($initials) || filled($avatar))
            <x-strux::avatar size="lg" :src="$avatar" :initials="$initials" aria-hidden="true" />
        @elseif (filled($icon))
            <span class="flex size-11 shrink-0 items-center justify-center rounded-lg {{ $tint }}" aria-hidden="true">
                <x-icon :name="$icon" class="size-5" />
            </span>
        @endif
        <div class="min-w-0">
            <{{ $tag }} class="text-base font-semibold">{{ $title }}</{{ $tag }}>
            @if (filled($subtitle))
                <p class="text-sm font-normal">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    @isset($actions)
        <div class="mt-4 flex flex-wrap items-center gap-2 [&_.btn]:h-10">{{ $actions }}</div>
    @endisset
</section>
