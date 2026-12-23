{{--
    <x-strux::empty-actions.card> — One tile in <x-strux::empty-actions>: an
    icon tile, a title and one line on what the action sets up. The whole
    tile is a link.

    Props
        title        string — what the action is                          required
        description  string|null — one line on what it sets up            null
        icon         icon name|null — shown in an accent tile              null
        href         string — where it goes                               '#'

    Slots
        visual       your own mark (a logo <img>) in place of the icon    optional

    Notes
        Reads `layout` from the parent (@aware): 16rem wide in a 'scroll'
        row, the width of its cell in a 'grid'. The link's name is its
        title and description; the icon and the visual are decorative. On
        hover the edge strengthens and the title takes the accent colour;
        focus draws the 2px accent outline. Attributes merge onto the link,
        so wire:navigate and target work.

    Examples
        <x-strux::empty-actions.card href="/apps/new" icon="phosphor-app-window"
            title="Add an App" description="Register the image each release is built from." />

        <x-strux::empty-actions.card href="/integrations/github" title="Connect GitHub"
            description="Build a release when a tag is pushed.">
            <x-slot:visual>
                <img src="/img/github-mark.svg" alt="" class="size-9.5" />
            </x-slot:visual>
        </x-strux::empty-actions.card>
--}}
@aware([
    'layout' => 'scroll',
])

@props([
    'layout' => null,
    'title',
    'description' => null,
    'icon' => null,
    'href' => '#',
])

<a href="{{ $href }}" {{ $attributes->class([
    'group/action flex items-start gap-3 rounded-xl border border-base bg-base p-4 text-default shadow-2xs transition-colors hover:border-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control',
    'w-64 shrink-0 snap-start' => $layout !== 'grid',
]) }}>
    @isset($visual)
        <span class="flex shrink-0 items-center justify-center" aria-hidden="true">{{ $visual }}</span>
    @elseif (filled($icon))
        <span class="flex size-9.5 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary-700 dark:bg-primary/18 dark:text-primary-200" aria-hidden="true">
            <x-icon :name="$icon" class="size-5" />
        </span>
    @endisset

    <span class="flex min-w-0 flex-col gap-0.5 pt-0.5">
        <span class="text-sm font-semibold group-hover/action:text-primary group-focus-visible/action:text-primary">{{ $title }}</span>
        @if (filled($description))
            <span class="text-xs font-normal text-subtle">{{ $description }}</span>
        @endif
    </span>
</a>
