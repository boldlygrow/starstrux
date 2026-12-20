{{--
    <x-strux::describe-sidebar.header> — Who or what the record is: a round
    avatar (people) or a tinted icon tile (apps, groups, policies), the title
    and subtitle, a row of badges, and small actions on the right.

    Props
        title     string                                                required
        subtitle  string|null                                           null
        initials  string|null — person: avatar letters                  null
        avatar    string|null — person: avatar image URL                null
        icon      icon name|null — anything else: icon tile             null
        tone      'neutral' | 'primary' | 'info' | 'success'
                  | 'warning' | 'danger' — the icon tile's tint         'neutral'
        as        'h2' | 'h3' | 'p' — the title's element               'h2'

    Slots
        badges   <x-strux::badge>s under the subtitle (status, lifecycle)   optional
        actions  small icon buttons (open elsewhere, more)               optional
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

<div {{ $attributes->class(['flex items-start gap-3']) }}>
    @if (filled($initials) || filled($avatar))
        <x-strux::avatar shape="circle" size="lg" :src="$avatar" :initials="$initials" aria-hidden="true" />
    @elseif (filled($icon))
        <span class="flex size-11 shrink-0 items-center justify-center rounded-lg {{ $tint }}" aria-hidden="true">
            <x-icon :name="$icon" class="size-5" />
        </span>
    @endif

    <div class="min-w-0 grow">
        <{{ $tag }} class="text-base font-semibold">{{ $title }}</{{ $tag }}>
        @if (filled($subtitle))
            <p class="text-sm font-normal">{{ $subtitle }}</p>
        @endif
        @isset($badges)
            <div class="mt-2 flex flex-wrap items-center gap-1.5">{{ $badges }}</div>
        @endisset
    </div>

    @isset($actions)
        <div class="flex shrink-0 items-center gap-1">{{ $actions }}</div>
    @endisset
</div>
