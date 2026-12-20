{{--
    <x-strux::breadcrumb.separator> — Standalone chevron separator.

    Only needed if you're hand-rolling breadcrumb <li>s instead of using
    <x-strux::breadcrumb.item> (which already renders its own leading chevron). For
    the standard path, prefer <x-strux::breadcrumb.item>.

    Notes
        Marked aria-hidden="true" — separators are decorative; the surrounding
        <ol> already conveys order to assistive tech.

    Examples
        // Hand-rolled crumbs (rare)
        <x-strux::breadcrumb>
            <li><a href="/">Home</a></li>
            <x-strux::breadcrumb.separator />
            <li>Custom crumb</li>
        </x-strux::breadcrumb>
--}}

<li {{ $attributes->class(['inline-flex items-center']) }} aria-hidden="true">
    <x-icon name="phosphor-caret-right" class="size-3.5 shrink-0 text-muted-foreground-2" />
</li>
