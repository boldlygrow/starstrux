{{--
    <x-strux::form-save-bar> — A bar that floats at the bottom centre of the
    window while a form has unsaved changes: an action at the start (such as
    Delete), the form's actions at the end (Discard, Save Changes), and a
    button that closes it.

    Show it only while the form is dirty (a Livewire @if, Alpine x-show): it
    sits over the page, so it shouldn't stay up for good.

    Props
        id           string — the bar's id                                   null
        label        string — the bar's accessible name                      'Unsaved changes'
        dismissible  bool — show the close button at the end                 true
        closeLabel   string — the close button's accessible name             'Close'

    Slots
        start        actions at the start (a Delete link)                    optional
        default      actions at the end (Discard, Save Changes)              required

    Subcomponents
        <x-strux::form-save-bar.divider>   A short upright rule between actions.

    Notes
        On a narrow screen the end actions wrap under the start ones
        rather than overlap them.

        The close button hides the bar, which fades and drops out over 200ms
        (`struxDismiss`, <x-strux::dismiss.script>, CSP-safe), and moves
        focus to the next control on the page, or the previous one at the
        end. A Livewire morph keeps it hidden; render it again (a new
        wire:key) to bring it back.

        A region (role="region" with aria-label), so screen-reader users
        find it in the landmark list. Only the bar itself takes clicks; the
        page around it stays usable.

        The bar is a raised surface, the same as a menu, so Starstrux buttons
        and links keep their usual colours on it.

    Examples
        <x-strux::form-save-bar>
            <x-slot:start>
                <x-strux::button variant="danger-outline" size="sm" text="Delete" />
            </x-slot:start>

            <x-strux::button variant="ghost" size="sm" text="Discard" />
            <x-strux::form-save-bar.divider />
            <x-strux::button size="sm" type="submit" text="Save Changes" />
        </x-strux::form-save-bar>

        // Shown while a Livewire form has changes ($isDirty), no close button
        @if ($isDirty)
            <x-strux::form-save-bar :dismissible="false" label="Unsaved Product Changes">
                <x-strux::button variant="ghost" size="sm" text="Discard" wire:click="discard" />
                <x-strux::button size="sm" text="Save Changes" wire:click="save" />
            </x-strux::form-save-bar>
        @endif
--}}
@props([
    'id' => null,
    'label' => 'Unsaved changes',
    'dismissible' => true,
    'closeLabel' => 'Close',
])

@php
    $hasStart = isset($start) && $start->isNotEmpty();
@endphp

<div
    @if (filled($id)) id="{{ $id }}" @endif
    @if ($dismissible) x-data="struxDismiss" data-strux-dismiss x-bind:hidden="dismissHidden" @endif
    role="region"
    aria-label="{{ $label }}"
    {{ $attributes->class([
        'pointer-events-none fixed inset-x-0 bottom-0 z-50 mx-auto w-full max-w-md p-4 sm:p-6',
        // Closing fades it and drops it 20px before `hidden` takes it off the page
        'transition transition-discrete duration-200 [&[hidden]]:translate-y-5 [&[hidden]]:opacity-0',
    ]) }}
>
    <div class="pointer-events-auto flex flex-wrap items-center gap-3 rounded-xl border border-base bg-raised py-2 ps-4 pe-2 text-foreground shadow-md">
        @if ($hasStart)
            <div class="flex items-center gap-2">
                {{ $start }}
            </div>
        @endif

        <div class="ms-auto flex items-center gap-2">
            {{ $slot }}

            @if ($dismissible)
                <x-strux::button
                    variant="ghost"
                    size="sm"
                    icon="phosphor-x"
                    :aria-label="$closeLabel"
                    x-on:click="dismissHide"
                />
            @endif
        </div>
    </div>
</div>
@if ($dismissible)
    @once
        <x-strux::dismiss.script />
    @endonce
@endif
