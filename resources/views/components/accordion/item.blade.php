{{--
    <x-strux::accordion.item>: one collapsible row in <x-strux::accordion>.

    The title is the toggle button's label and the default slot is the
    collapsible body. The caret flips while the row is open.

    Props
        title     string, the toggle label (or a title slot for markup)   null
        active    bool, render open on page load                           false
        id        string, wires the toggle and region ARIA                 slug of the title

    Slots
        title     optional, replaces the title prop when it needs markup
        default   the collapsible body

    Notes
        The button (`aria-expanded`, `aria-controls`) opens and closes the
        region with Enter, Space or a click; the region's height animates
        over 200ms (x-collapse). A closed region carries x-cloak, so it
        stays hidden before Alpine starts. The id comes from the title (or
        the body when the title is markup), so it is the same on every
        Livewire render; pass `id` when two items share a title.

    Examples
        <x-strux::accordion.item title="How are directory users counted?">
            We count the users in your Google or Okta directory when your subscription begins.
        </x-strux::accordion.item>

        <x-strux::accordion.item active>
            <x-slot:title>What is <span class="text-brand">Sovereign</span> hosting?</x-slot:title>
            The app runs in your own AWS or GCP organization.
        </x-strux::accordion.item>
--}}
@props([
    'title' => null,
    'active' => false,
    'id' => null,
])

@php
    $resolvedId = filled($id)
        ? $id
        : 'accordion-item-' . (\Illuminate\Support\Str::slug(strip_tags((string) $title)) ?: substr(md5((string) $slot), 0, 8));
@endphp

<div
    id="{{ $resolvedId }}"
    x-data="struxDisclosure"
    data-strux-disclosure
    @if ($active) data-open @endif
    {{ $attributes->class(['border rounded-md bg-card/90 dark:bg-card/20 shadow-2xs transition']) }}
>
    <button
        type="button"
        id="{{ $resolvedId }}-toggle"
        class="group inline-flex w-full cursor-pointer items-center justify-between gap-x-3 rounded-md px-5 py-4 text-start text-base font-semibold text-foreground transition-colors hover:text-primary focus-visible:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control aria-expanded:text-primary"
        aria-expanded="{{ $active ? 'true' : 'false' }}"
        aria-controls="{{ $resolvedId }}-content"
        data-disclosure-trigger
        x-on:click="disclosureToggle"
        x-bind:aria-expanded="disclosureAriaExpanded"
    >
        <span>{{ $title }}</span>
        <x-icon name="phosphor-caret-down" class="group-aria-expanded:rotate-180 size-5 shrink-0 text-muted-foreground transition-transform duration-200" aria-hidden="true" />
    </button>
    <div
        id="{{ $resolvedId }}-content"
        class="w-full overflow-hidden"
        role="region"
        aria-labelledby="{{ $resolvedId }}-toggle"
        @unless ($active) x-cloak @endunless
        x-show="disclosureOpen"
        x-collapse.duration.200ms
    >
        <div class="px-5 pb-5 text-sm leading-relaxed text-muted-foreground">
            {{ $slot }}
        </div>
    </div>
</div>
@once
    <x-strux::disclosure.script />
@endonce
