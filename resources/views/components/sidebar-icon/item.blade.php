{{--
    <x-strux::sidebar-icon.item> — Icon-only nav link for <x-strux::sidebar-icon>.

    Renders its own <a> styled with the dedicated `.sidebar-icon` class
    (resources/css/components/sidebar-item.css) — a centered ~40px square,
    fully independent of the shared button. Muted at rest, sidebar-nav-hover
    surface on hover, primary (blue gradient) when current. A 64px rail has no
    room for a label, so the label — the slot, or an explicit `tooltip` — is
    surfaced as a right-placed hover tooltip and mirrored to `aria-label` for
    assistive tech.

    Props
        as        'a' | 'button'                                  'a'
                  Render an <a> (navigation) or a <button>. Use the button
                  form for actions that don't navigate — e.g. submitting a
                  wrapping <form> to sign out.
        href      string — required when as='a'                   null
                  Target URL — typically a named-route helper.
        type      'button' | 'submit' — only applies when         'button'
                  as='button'. Use 'submit' to submit a wrapping <form>.
        icon      icon name (e.g. 'phosphor-house')               required
                  The button runs in icon-only mode, so an icon is expected.
        active    bool                                            false
                  Marks the current page — applies the primary variant and
                  aria-current="page".
        tooltip   string                                          null
                  Overrides the slot as the tooltip / aria-label text. Use it
                  when the accessible name should differ from the slot, or to
                  provide a name for a slot-less call site.
        external  bool — opens link in a new tab +                false
                  rel="noopener noreferrer" (only meaningful when as='a').
        badge     int|string|null                                 null
                  A count or short label on the icon's top-right corner,
                  such as unread notices. Hidden when null, empty or 0; a
                  number above 99 shows as 99+. The pill itself is hidden
                  from assistive tech, so pass `badgeLabel` to say what the
                  count means.
        badgeLabel string|null                                    null
                  What the badge means, read after the label as the
                  accessible name: label "Notifications" with badgeLabel
                  "3 unread" is announced as "Notifications, 3 unread".
                  Defaults to the badge text.

    Examples
        <x-strux::sidebar-icon.item href="/" icon="phosphor-house" active>Dashboard</x-strux::sidebar-icon.item>
        <x-strux::sidebar-icon.item href="/inbox" icon="phosphor-tray" tooltip="Inbox" />
        <x-strux::sidebar-icon.item href="/inbox" icon="phosphor-tray" tooltip="Inbox" :badge="3" badge-label="3 unread" />
        <x-strux::sidebar-icon.item href="https://docs.example.com" icon="phosphor-book-open-text" external>Read the Docs</x-strux::sidebar-icon.item>
        <form method="POST" action="{{ route('auth.logout') }}">@csrf
            <x-strux::sidebar-icon.item as="button" type="submit" icon="phosphor-sign-out">Sign out</x-strux::sidebar-icon.item>
        </form>
--}}
@props(['as' => 'a', 'href' => null, 'type' => 'button', 'icon' => null, 'active' => false, 'tooltip' => null, 'external' => false, 'badge' => null, 'badgeLabel' => null])

@php
    $tag = $as === 'button' ? 'button' : 'a';
    // Accessible name / tooltip text: the explicit prop wins, else the slot.
    $label = filled($tooltip) ? $tooltip : trim((string) $slot);

    // The corner badge: nothing for null, '' or 0, and 99+ past two digits. Its pill is aria-hidden, so its meaning
    // joins the accessible name instead ("Notifications, 3 unread"); the tooltip keeps the plain label.
    $badgeText = null;
    if (filled($badge) && (string) $badge !== '0') {
        $badgeText = is_numeric($badge) && (int) $badge > 99 ? '99+' : (string) $badge;
    }
    $accessibleName = $badgeText !== null ? $label . ', ' . (filled($badgeLabel) ? $badgeLabel : $badgeText) : $label;
@endphp

{{-- Right-placed tooltip so the label reads out into the page beside an
     edge-anchored rail. --}}
<x-strux::tooltip :text="$label" placement="right">
    <{{ $tag }}
        @if ($tag === 'a')
            href="{{ $href }}"
            @if ($external) target="_blank" rel="noopener noreferrer" @endif
        @else
            type="{{ $type }}"
        @endif
        aria-label="{{ $accessibleName }}"
        @if ($active) aria-current="page" @endif
        {{ $attributes->class(['sidebar-icon', 'relative' => $badgeText !== null]) }}
    >
        <x-icon :name="$icon" class="size-5 shrink-0" />
        @if ($badgeText !== null)
            <span
                data-slot="badge"
                class="bg-destructive pointer-events-none absolute -end-1 -top-1 flex min-w-4 items-center justify-center rounded-full px-1 font-mono text-[10px] leading-4 font-semibold text-white"
                aria-hidden="true"
            >{{ $badgeText }}</span>
        @endif
    </{{ $tag }}>
</x-strux::tooltip>
