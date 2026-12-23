{{--
    <x-strux::video-card> — Tutorial thumbnail with play overlay, title, and duration.

    Used in the onboarding help rail and Next Steps page (PG5). Renders as a
    clickable anchor wrapping a 16:9 thumbnail, a centered play affordance, an
    optional duration chip, and the title/description below.

    Props
        title         string                                                    required
        href          string                                                    required
        thumbnail     string — image URL; falls back to neutral placeholder     null
        duration      string — e.g. "2:30"                                      ''
        description   string — short secondary line under the title             ''
        target        string — anchor target attribute (e.g. '_blank')          ''

    Notes
        Hover grows the play icon and lightens the overlay. The thumbnail
        itself deliberately does not move — poster art often carries text or
        UI chrome, and scaling it crops the edges and softens the detail. The
        whole card is the click target — no separate play button to confuse
        keyboard users.

        For a video that opens in a modal rather than navigates, pass
        `href="#modal-id"` and `data-strux-open="modal-id"` (with
        `aria-haspopup="dialog"`) — the merge passes them to the anchor, and
        the click opens the dialog instead of following the link.

    Examples
        <x-strux::video-card
            title="Connect Google Workspace"
            href="{{ route('tutorials.google-workspace') }}"
            thumbnail="/tutorials/google.png"
            duration="2:30"
        />

        <x-strux::video-card
            title="Your First Policy"
            href="#video-first-policy"
            data-strux-open="video-first-policy"
            aria-haspopup="dialog"
            duration="4:12"
            description="Build a department rule and turn it on."
        />
--}}
@props([
    'title',
    'href',
    'thumbnail' => null,
    'duration' => '',
    'description' => '',
    'target' => '',
])

<a
    href="{{ $href }}"
    @if ($target) target="{{ $target }}" @endif
    {{ $attributes->class([
        'group bg-card border shadow-2xs hover:border-primary focus-visible:ring-primary flex flex-col overflow-hidden rounded-xl border transition-colors focus-visible:outline-hidden focus-visible:ring-2',
    ]) }}
>
    {{-- 16:9 thumbnail with play overlay --}}
    <div class="bg-surface-2 relative aspect-video w-full overflow-hidden">
        @if ($thumbnail)
            <img
                src="{{ $thumbnail }}"
                alt=""
                class="size-full object-cover"
            />
        @endif

        {{-- Play affordance --}}
        <div class="absolute inset-0 flex items-center justify-center bg-black/30 transition-colors group-hover:bg-black/40">
            <span class="inline-flex size-12 items-center justify-center rounded-full bg-white/90 text-black shadow-lg transition-transform group-hover:scale-125">
                <x-icon name="phosphor-play-fill" class="ms-0.5 size-5" />
            </span>
        </div>

        {{-- Duration badge --}}
        @if ($duration)
            <span class="font-mono absolute bottom-2 end-2 rounded bg-black/70 px-1.5 py-0.5 text-xs text-white">
                {{ $duration }}
            </span>
        @endif
    </div>

    {{-- Title + description --}}
    <div class="flex flex-col gap-1 p-3">
        <span class="text-foreground text-sm font-semibold">{{ $title }}</span>
        @if ($description)
            <span class="text-muted-foreground text-xs">{{ $description }}</span>
        @endif
    </div>
</a>
