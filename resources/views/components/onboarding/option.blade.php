{{--
    <x-strux::onboarding.option> — A row to switch something on during
    setup, such as an integration to connect: a logo tile, the title over an
    optional description, and a checkbox at the end. The whole row is the
    checkbox's label, so a click anywhere on it toggles it.

    A native checkbox, so it works without JS and in a plain form: `name`
    and `value` are submitted when it's checked. `wire:*` attributes go to
    the checkbox; everything else lands on the row.

    Props
        title         string — the option's name; the checkbox's            required
                      accessible name
        description   string — a supporting line under the title            null
        name          string — the checkbox's form name; left out when      ''
                      empty
        value         string — the value submitted when checked; left out   null
                      when null (the browser then sends "on")
        checked       bool                                                  false
        disabled      bool                                                  false
        id            string — the checkbox's id                            from name,
                                                                            value, title

    Slots
        icon          a logo <svg> or <img> for the leading tile, sized     optional
                      to 20px

    Notes
        The checkbox is labelled by the title (`{id}-title`) and described
        by the description (`{id}-description`), and has a 2px accent focus
        outline. The default id is a slug of the name, value and title, so
        it stays the same across Livewire renders.

        Rows go in an <x-strux::onboarding.list>, which draws the hairlines.

    Examples
        <x-strux::onboarding.list class="mt-5">
            <x-strux::onboarding.option name="integrations[]" value="slack" title="Slack" checked>
                <x-slot:icon><img src="/img/logos/slack.svg" alt="" /></x-slot:icon>
            </x-strux::onboarding.option>

            <x-strux::onboarding.option name="integrations[]" value="pagerduty" title="PagerDuty"
                description="Pages the on-call engineer when a deploy fails">
                <x-slot:icon><img src="/img/logos/pagerduty.svg" alt="" /></x-slot:icon>
            </x-strux::onboarding.option>
        </x-strux::onboarding.list>

        // Bound to Livewire
        <x-strux::onboarding.option title="GitHub" name="github" wire:model.live="integrations.github">
            <x-slot:icon><x-icon name="phosphor-github-logo" aria-hidden="true" /></x-slot:icon>
        </x-strux::onboarding.option>
--}}
@props([
    'title',
    'description' => null,
    'name' => '',
    'value' => null,
    'checked' => false,
    'disabled' => false,
    'id' => null,
])

@php
    $wire = $attributes->whereStartsWith('wire:');
    $rest = $attributes->whereDoesntStartWith('wire:');

    if (blank($id)) {
        $key = implode(' ', array_filter([$name, $value, $title], 'filled'));
        $id = 'onboarding-option-' . (\Illuminate\Support\Str::slug($key) ?: substr(md5($key), 0, 8));
    }

    $descriptionId = filled($description) ? "{$id}-description" : null;
@endphp

<label
    for="{{ $id }}"
    {{ $rest->class([
        'flex items-center gap-3 py-3 first:pt-0 last:pb-0',
        'cursor-pointer' => ! $disabled,
        'cursor-not-allowed opacity-50' => $disabled,
    ]) }}
>
    @isset($icon)
        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-base text-icon [&>img]:size-5 [&>svg]:size-5">
            {{ $icon }}
        </span>
    @endisset

    <span class="min-w-0 grow">
        <span id="{{ $id }}-title" class="block text-sm font-medium text-default">{{ $title }}</span>

        @if ($descriptionId)
            <span id="{{ $descriptionId }}" class="block text-xs font-normal text-subtle">{{ $description }}</span>
        @endif
    </span>

    <input
        type="checkbox"
        id="{{ $id }}"
        @if (filled($name)) name="{{ $name }}" @endif
        @if (! is_null($value)) value="{{ $value }}" @endif
        @checked($checked)
        @disabled($disabled)
        aria-labelledby="{{ $id }}-title"
        @if ($descriptionId) aria-describedby="{{ $descriptionId }}" @endif
        {{ $wire->class(['size-4 shrink-0 rounded-sm border-control bg-transparent text-control-checked shadow-2xs checked:border-control-checked checked:bg-control-checked focus:ring-0 focus:ring-offset-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-control disabled:pointer-events-none']) }}
    />
</label>
