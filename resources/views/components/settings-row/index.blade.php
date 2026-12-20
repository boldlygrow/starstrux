{{--
    <x-strux::settings-row> — One setting: what it is on the left, the control
    that changes it on the right. Below `sm` the control drops under the label.

    Rows carry their own vertical rhythm (16px above and below, none at the
    ends of a run), so a stack of rows inside a `divide-y divide-subtle`
    container reads as an evenly ruled list with no extra wrappers.

    Props
        label          string — what the setting is                          null
        description    string — one line on what it changes (or the slot)    null
        for            string — id of the control. The label renders as a    null
                       <label for="…">, so clicking it focuses the control,
                       and the description gets id "{for}-description" for
                       the control's aria-describedby
        layout         'between' | 'stacked'                                 'between'
                       between  label column, then the control beside it
                       stacked  the control under the label, full width
        labelWidth     '1/4' | '1/3' | '1/2' — the label column's share of    '1/3'
                       the row from `sm` up (between layout). Set it once on
                       the section (<x-strux::settings-block> or
                       <x-strux::form-section>, `label-width`) and every row
                       in it lines its control up; a row's own `label-width`
                       wins over the section's

    Slots
        default        the control (select, input, button, button group)
        description    rich description (a link, emphasis); wins over the prop

    Notes
        The row names one control. A row holding several controls (a time
        range, a pair of fields) gives each its own name: a visually hidden
        <label>, or an aria-label such as "Quiet Hours Start".

        A switch that carries its own label and description is clearer as
        <x-strux::switch label="…" description="…"> on its own; use the row
        for controls without a label of their own, or when the control has to
        sit at the end of the row.

    Examples
        // Ruled rows in a settings card, every control lined up at a quarter
        <x-strux::settings-block title="Notifications" label-width="1/4" :padded="false">
            <div class="p-5 divide-y divide-subtle">
                <x-strux::settings-row
                    label="Pause Notifications"
                    description="Stops every email and in-app notice until you resume them."
                >
                    <x-strux::button variant="secondary" prefixIcon="phosphor-bell-slash" text="Pause Notifications" />
                </x-strux::settings-row>

                <x-strux::settings-row label="Digest Frequency" for="digest-frequency" description="How often the summary email goes out.">
                    <x-strux::select name="digest_frequency" id="digest-frequency" aria-describedby="digest-frequency-description">
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                    </x-strux::select>
                </x-strux::settings-row>
            </div>
        </x-strux::settings-block>

        // Stacked: two times under one label, each with its own name
        <x-strux::settings-row layout="stacked" label="Quiet Hours" description="No notifications between these times, UTC.">
            <div class="flex items-center gap-x-2">
                <div class="w-24"><x-strux::input name="quiet_from" value="22:00" aria-label="Quiet Hours Start" /></div>
                <span class="text-sm font-normal text-subtle" aria-hidden="true">to</span>
                <div class="w-24"><x-strux::input name="quiet_to" value="07:00" aria-label="Quiet Hours End" /></div>
            </div>
        </x-strux::settings-row>
--}}
@aware(['labelWidth' => '1/3'])
@props([
    'label' => null,
    'description' => null,
    'for' => null,
    'layout' => 'between',
    'labelWidth' => '1/3',
])

@php
    $describes = $description instanceof \Illuminate\View\ComponentSlot
        ? $description->isNotEmpty()
        : filled($description);

    $nameTag = filled($for) ? 'label' : 'p';
    $descriptionId = filled($for) ? $for.'-description' : null;

    // Whole class names, so Tailwind's scanner finds every width.
    $labelColumn = [
        '1/4' => 'sm:w-1/4',
        '1/3' => 'sm:w-1/3',
        '1/2' => 'sm:w-1/2',
    ][$labelWidth] ?? 'sm:w-1/3';

    $stacked = $layout === 'stacked';
@endphp

<div {{ $attributes->class([
    'flex flex-col gap-3 py-4 first:pt-0 last:pb-0',
    'sm:flex-row sm:items-center' => ! $stacked,
]) }}>
    @if (! $stacked || filled($label) || $describes)
        <div class="{{ $stacked ? 'flex flex-col gap-1' : $labelColumn.' min-w-0 shrink-0' }}">
            @if (filled($label))
                <{{ $nameTag }} @if (filled($for)) for="{{ $for }}" @endif class="block text-sm font-medium text-foreground">{{ $label }}</{{ $nameTag }}>
            @endif

            @if ($describes)
                <p @if ($descriptionId) id="{{ $descriptionId }}" @endif @class(['text-xs font-normal text-subtle', 'mt-1' => ! $stacked])>{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="{{ $stacked ? 'min-w-0' : 'min-w-0 sm:flex-1' }}">
        {{ $slot }}
    </div>
</div>
