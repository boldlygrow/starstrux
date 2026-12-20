{{--
    <x-strux::data-table.checkbox-cell> — The selection column of a
    <x-strux::data-table>: a select-all checkbox in the header row, a
    select-row checkbox in each body row.

    Props
        header      bool — render the header's <th scope="col"> instead of     false
                    a body <td>
        name        string — the input's name, e.g. "selected[]"               null
        value       scalar — the value submitted, usually the row's id         null
        checked     bool                                                       false
        disabled    bool                                                       false
        label       string — the checkbox's accessible name                    'Select row'
                                                                               ('Select all rows'
                                                                               with `header`)

    Notes
        The checkbox is a bare <x-strux::checkbox>: no visible label, named
        by `label` through aria-label. Name rows by what they hold ("Select
        Acme Corp") when you can; a column of identical "Select row" names
        is hard to tell apart.

        $attributes merge onto the <input>, so wire:model, x-model and data-*
        reach it.

    Examples
        // Header
        <x-strux::data-table.checkbox-cell header wire:model.live="selectAll" />

        // Body row
        <x-strux::data-table.checkbox-cell
            name="selected[]"
            :value="$tenant->id"
            :label="'Select ' . $tenant->name"
            wire:model.live="selected"
        />
--}}
@props([
    'header' => false,
    'name' => null,
    'value' => null,
    'checked' => false,
    'disabled' => false,
    'label' => null,
])

@php
    $inputAttributes = $attributes->class(['block'])->merge([
        'aria-label' => $label ?? ($header ? 'Select all rows' : 'Select row'),
    ]);
@endphp

@if ($header)
    <th scope="col" class="w-px px-4 align-middle">
        <x-strux::checkbox :name="$name" :value="$value" :checked="$checked" :disabled="$disabled" :attributes="$inputAttributes" />
    </th>
@else
    {{-- py-3.5 centres the 16px box on the 20px first line of the other cells --}}
    <td class="w-px px-4 py-3.5 align-top">
        <x-strux::checkbox :name="$name" :value="$value" :checked="$checked" :disabled="$disabled" :attributes="$inputAttributes" />
    </td>
@endif
