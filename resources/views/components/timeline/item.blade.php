{{--
    <x-strux::timeline.item> — Single timeline entry. Renders a timestamp on the
    left, a connector node + line in the middle, and `title` plus slot content
    on the right.

    Props
        time     string                                       required
        title    string                                       required
        icon     string|null  phosphor icon name; replaces the dot/node when set    null

    Notes
        The connector line is drawn by an :after pseudo-element on the middle
        column. The item root carries a named group (`group/tli`) and the
        middle column uses `group-last/tli:after:hidden`, so the line below
        the final item is hidden and the timeline terminates cleanly. (A
        plain `last:` on the column can never match — it is not the last
        child within the item.)

    Examples
        <x-strux::timeline.item time="12:05PM" title='Created "Rotate the API Token" task'>
            Find more detailed instructions here.
        </x-strux::timeline.item>

        <x-strux::timeline.item time="Today" title="Policies updated" icon="phosphor-shield-check">
            Two new policies were applied.
        </x-strux::timeline.item>

        <x-strux::timeline.item time="Yesterday" title="Build failed">
            <a href="/runs/42" class="text-primary hover:underline">View run</a>
        </x-strux::timeline.item>
--}}
@props([
    'time',
    'title',
    'icon' => null,
])

<div {{ $attributes->class(['group/tli flex gap-x-3']) }}>
    {{-- Left: timestamp --}}
    <div class="min-w-14 text-end">
        <span class="text-xs text-muted-foreground-1">{{ $time }}</span>
    </div>

    {{-- Middle: node + connector line --}}
    <div class="relative group-last/tli:after:hidden after:absolute after:top-7 after:bottom-0 after:start-3.5 after:-translate-x-[0.5px] after:border-s after:border-line-2">
        <div class="relative z-10 size-7 flex justify-center items-center">
            @if ($icon)
                <x-icon :name="$icon" class="size-4 shrink-0 text-muted-foreground-1" />
            @else
                <div class="size-2 rounded-full bg-surface-3"></div>
            @endif
        </div>
    </div>

    {{-- Right: title + body --}}
    <div class="grow pt-0.5 pb-8">
        <h3 class="flex gap-x-1.5 font-medium text-foreground">
            {{ $title }}
        </h3>
        @if ($slot->isNotEmpty())
            <p class="mt-1 text-sm text-muted-foreground-2">
                {{ $slot }}
            </p>
        @endif
    </div>
</div>
