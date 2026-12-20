{{--
    <x-strux::divider-hr-labeled> — horizontal rule with inline label and adjacent line(s).

    Two looks. The plain divider ("or sign in with") is a 14px label between
    lines. The section variant titles a block of a form or settings page:
    uppercase 12px at 600 in the text colour, a hairline running from it, an
    optional step number in a small box, or the whole label boxed and joined
    to the line (badge).

    Props
        variant     'plain' | 'section'                                  'plain'
                    (`number` or `badge` imply 'section')
        align       'left' | 'center' | 'right'                          'center'
                    (section variant defaults to 'left')
        number      string|int — step number shown before the label       null
        badge       bool — box the label (and number) and join it to       false
                    the line
        spacing     'sm' | 'md' | 'lg' — room above / below: 8/6, 16/12,   'md' for section,
                    28/16px                                                none for plain
        as          element, e.g. 'h2' when it titles a section            'div'
        uppercase   older eyebrow-style label (the eyebrow utility)        false

    Notes
        - Lines are ::before / ::after with flex:1, so they fill whatever space
          the label leaves. They use the base line (card-line), translucent
          ink / white, the same as card edges.
        - Give a section title an id and point the section's aria-labelledby
          at it; <x-strux::form-section variant="divider"> does this for you.

    Examples
        <x-strux::divider-hr-labeled>Or sign in with</x-strux::divider-hr-labeled>
        <x-strux::divider-hr-labeled variant="section" as="h2">Connection</x-strux::divider-hr-labeled>
        <x-strux::divider-hr-labeled as="h2" number="2">Sync</x-strux::divider-hr-labeled>
        <x-strux::divider-hr-labeled as="h2" number="3" badge align="center" spacing="lg">Review</x-strux::divider-hr-labeled>
--}}
@props([
    'variant' => 'plain',
    'align' => null,
    'number' => null,
    'badge' => false,
    'spacing' => null,
    'as' => 'div',
    'uppercase' => false,
])

@php
    $section = $variant === 'section' || filled($number) || $badge;
    $align = $align ?? ($section ? 'left' : 'center');
    $spacing = $spacing ?? ($section ? 'md' : null);
@endphp

<{{ $as }} {{ $attributes->class([
    'flex items-center',
    'py-3 text-sm text-foreground' => ! $section && $spacing === null,
    'text-sm text-foreground' => ! $section && $spacing !== null,
    'text-2xs font-semibold uppercase tracking-[0.08em] text-foreground' => $section,
    'gap-x-2.5' => $section && ! $badge,
    // Lines: plain keeps its 24px gap to the label; section uses the flex gap
    // (none in badge mode, so the box meets the line).
    'after:flex-1 after:border-t after:border-card-line' => $align !== 'right',
    'before:flex-1 before:border-t before:border-card-line' => $align !== 'left',
    'after:ms-6' => ! $section && $align !== 'right',
    'before:me-6' => ! $section && $align !== 'left',
    'mt-2 mb-1.5' => $spacing === 'sm',
    'mt-4 mb-3' => $spacing === 'md',
    'mt-7 mb-4' => $spacing === 'lg',
    'eyebrow text-xs my-4' => $uppercase && ! $section,
]) }}>
    @if ($section)
        <span @class([
            'inline-flex items-center',
            'gap-2.5' => ! $badge,
            'gap-2 rounded border border-card-line bg-card px-2.5 py-0.5' => $badge,
        ])>
            @if (filled($number))
                <span @class([
                    'tabular-nums tracking-normal',
                    'inline-grid size-5 place-content-center rounded border border-card-line' => ! $badge,
                    'border-e border-card-line pe-2' => $badge,
                ])>{{ $number }}</span>
            @endif
            <span>{{ $slot }}</span>
        </span>
    @else
        {{ $slot }}
    @endif
</{{ $as }}>
