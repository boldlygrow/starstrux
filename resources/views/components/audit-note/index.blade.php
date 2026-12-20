{{--
    <x-strux::audit-note> — Quiet "Auditor's Lens" callout.

    A low-contrast informational note distinct from <x-strux::card-alert>. Used to surface
    auditor-relevant context next to a control (e.g. "justification is what an
    access review reads later" near a justification field). Should fade into the
    page when not being read, not interrupt the user.

    Props
        icon     string — phosphor icon name; pass '' to omit              'phosphor-gavel'
        title    string — optional bold lead-in                            ''

    Visual recipe
        Left border accent in primary, muted surface fill, small italic-friendly
        text. No close button (informational, not dismissible). Use inline next
        to the control it annotates, not as a top-of-page banner.

    Examples
        <x-strux::audit-note>
            Justification is what an access review reads later.
        </x-strux::audit-note>

        <x-strux::audit-note icon="phosphor-eye" title="Auditor's Lens">
            Unmanaged users represent ungoverned access.
        </x-strux::audit-note>

        <x-strux::audit-note icon="">
            Access is granted, not taken.
        </x-strux::audit-note>
--}}
@props([
    'icon' => 'phosphor-gavel',
    'title' => '',
])

<div {{ $attributes->class(['bg-surface-1 border-primary text-muted-foreground flex items-start gap-3 rounded-md border-s-2 p-3 text-sm']) }}>
    @if (filled($icon))
        <x-icon :name="$icon" class="text-primary mt-0.5 size-4 shrink-0" />
    @endif

    <div class="flex flex-col gap-1">
        @if ($title)
            <span class="text-foreground font-semibold">{{ $title }}</span>
        @endif
        <div>{{ $slot }}</div>
    </div>
</div>
