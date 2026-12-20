{{--
    <x-strux::field> — One form field: label, control, description. Layout-only
    port of shadcn/ui's Field; the control is any existing strux input.

    Props
        orientation  'vertical' | 'horizontal' | 'responsive'               'vertical'
                     vertical    label above the control (gap-2)
                     horizontal  label and control side by side — use for
                                 switches/checkboxes, or with <x-strux::field.content>
                     responsive  stacked on narrow containers, side by side once
                                 the parent <x-strux::field.group> is @md wide
                                 (a container query, not a viewport breakpoint)
        invalid      bool — tints label and description destructive          false
        disabled     bool — dims the label                                   false

    Subcomponents
        <x-strux::field.group>        Stack of fields (gap-6). Container for
                                    `responsive` fields.
        <x-strux::field.set>          <fieldset> grouping related fields.
        <x-strux::field.legend>       <legend> for a field.set.
        <x-strux::field.label>        <label>; pass `for` = the control's id.
        <x-strux::field.title>        Label text that isn't a <label> (e.g. a
                                    heading above a radio list).
        <x-strux::field.description>  Muted help text. Give it an `id` and point
                                    the control's aria-describedby at it.
        <x-strux::field.content>      Column holding label + description beside
                                    a control in horizontal fields.
        <x-strux::field.error>        Error text for controls that DON'T render
                                    their own (x-strux::input/select/textarea do).
        <x-strux::field.separator>    Hairline between fields, optional label.

    Using strux controls inside
        - Do NOT pass `label` to <x-strux::input>, <x-strux::select> or
          <x-strux::textarea> here — that turns on their floating label. Put the
          label in <x-strux::field.label> instead.
        - <x-strux::input name="x"> gets id "input-x" automatically; point
          field.label `for` at it. <x-strux::select> generates a random id, so
          pass an explicit `id` to it.
        - Validation errors still render from the control (it reads $errors).
          Set `invalid` on the field to tint the label to match.

    Examples
        <x-strux::field.group>
            <x-strux::field>
                <x-strux::field.label for="input-email">Work email</x-strux::field.label>
                <x-strux::input name="email" type="email" aria-describedby="email-help" />
                <x-strux::field.description id="email-help">Used for audit notifications.</x-strux::field.description>
            </x-strux::field>

            <x-strux::field orientation="horizontal">
                <x-strux::field.content>
                    <x-strux::field.label for="switch-mfa">Require MFA</x-strux::field.label>
                    <x-strux::field.description>Applies to every admin in this workspace.</x-strux::field.description>
                </x-strux::field.content>
                <x-strux::switch name="mfa" />
            </x-strux::field>

            <x-strux::field orientation="responsive" :invalid="$errors->has('region')">
                <x-strux::field.content>
                    <x-strux::field.label for="region">Data region</x-strux::field.label>
                    <x-strux::field.description>Where identity data is stored.</x-strux::field.description>
                </x-strux::field.content>
                <x-strux::select name="region" id="region" :options="$regions" />
            </x-strux::field>
        </x-strux::field.group>
--}}
@props([
    'orientation' => 'vertical',
    'invalid' => false,
    'disabled' => false,
])

@php
    $orientation = in_array($orientation, ['vertical', 'horizontal', 'responsive'], true) ? $orientation : 'vertical';
@endphp

<div
    role="group"
    data-slot="field"
    data-orientation="{{ $orientation }}"
    @if ($invalid) data-invalid="true" @endif
    @if ($disabled) data-disabled="true" @endif
    {{ $attributes->class([
        'group/field flex w-full gap-2 data-[invalid=true]:text-destructive',
        'flex-col [&>*]:w-full [&>.sr-only]:w-auto' => $orientation === 'vertical',
        'flex-row items-center [&>[data-slot=field-label]]:flex-auto has-[>[data-slot=field-content]]:items-start' => $orientation === 'horizontal',
        'flex-col [&>*]:w-full [&>.sr-only]:w-auto @md/field-group:flex-row @md/field-group:items-center @md/field-group:[&>*]:w-auto @md/field-group:[&>[data-slot=field-label]]:flex-auto @md/field-group:has-[>[data-slot=field-content]]:items-start' => $orientation === 'responsive',
    ]) }}
>
    {{ $slot }}
</div>
