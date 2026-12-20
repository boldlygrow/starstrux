{{--
    <x-strux::integration-card> — One third-party service the product connects
    to, as a card in a grid or a row in a list: its logo, name and what it
    does, a Connect toggle and an action.

    Props
        name           string — the service's name                             required
        description    string — one line on what connecting it does            null
        variant        'card' | 'row'                                          'card'
        as             string — root tag: 'div', or 'li' in a list             'div'
        logo           string — logo image URL (the `logo` slot takes inline   null
                       markup instead)
        logoTile       bool — frame the logo in a bordered tile                true
        connectName    string — input name for the built-in Connect toggle;    null
                       leave it out for no toggle
        connected      bool — whether the toggle starts connected              false
        actionLabel    string — the action's label ("View Integration");       null
                       leave it out for no action
        actionHref     string — makes the action a link                        null

    Slots
        default        more content under the description (a short list)
        logo           the logo as markup, in place of the `logo` URL
        toggle         replaces the Connect toggle (a <x-strux::switch>)
        action         replaces the action button

    Subcomponents
        <x-strux::integration-card.connect>   The Connect toggle on its own.
        <x-strux::integration-card.grid>      A grid of cards.

    Notes
        Card: logo beside the name and description, with the toggle and the
        action on a ruled line at the bottom. The bottom line sticks to the
        card's foot, so cards in one grid row line up.

        Row: the same parts on one line, toggle and action at the end; they
        wrap under the text on narrow screens. Made for a <ul> with
        divide-y divide-subtle inside a flush card
        (<x-strux::settings-block :padded="false">).

        The built-in action is a small secondary-outline <x-strux::button>.
        The logo is decorative (alt=""): the name beside it says what it is.

    Examples
        <x-strux::integration-card.grid>
            <x-strux::integration-card
                name="Slack"
                description="Post deploy and incident alerts to a Slack channel."
                logo="/img/logos/slack.svg"
                connect-name="integrations[slack]"
                connected
                action-label="View Integration"
                action-href="/integrations/slack"
            />
            <x-strux::integration-card
                name="GitHub"
                description="Start a deploy when a release tag is pushed."
                logo="/img/logos/github.svg"
                connect-name="integrations[github]"
            />
        </x-strux::integration-card.grid>

        // Payout methods as rows in a flush settings card
        <x-strux::settings-block title="Payout Methods" description="Where tenant payments are paid out." :padded="false">
            <ul class="divide-y divide-subtle">
                <x-strux::integration-card as="li" variant="row" name="Bank Transfer" :logo-tile="false">
                    <x-slot:logo>
                        <span class="flex size-10 items-center justify-center rounded-lg bg-muted">
                            <x-icon name="phosphor-bank" class="size-5" aria-hidden="true" />
                        </span>
                    </x-slot:logo>
                    <ul class="mt-1 list-disc ps-4 text-xs font-normal text-subtle">
                        <li>Arrives in 1 business day.</li>
                        <li>No fee.</li>
                    </ul>
                    <x-slot:action>
                        <x-strux::button size="sm" variant="secondary-outline" text="Add Bank Account" />
                    </x-slot:action>
                </x-strux::integration-card>
            </ul>
        </x-strux::settings-block>

        // A switch in place of the Connect toggle
        <x-strux::integration-card name="Sentry" description="Send application errors to Sentry." logo="/img/logos/sentry.svg">
            <x-slot:toggle>
                <x-strux::switch name="integrations[sentry]" checked aria-label="Send Errors to Sentry" />
            </x-slot:toggle>
        </x-strux::integration-card>
--}}
@props([
    'name',
    'description' => null,
    'variant' => 'card',
    'as' => 'div',
    'logo' => null,
    'logoTile' => true,
    'connectName' => null,
    'connected' => false,
    'actionLabel' => null,
    'actionHref' => null,
])

@php
    $isRow = $variant === 'row';

    // `logo` is the URL prop, or the named slot when the caller passes one
    $logoIsMarkup = $logo instanceof \Illuminate\View\ComponentSlot;
    $hasLogo = $logoIsMarkup ? $logo->isNotEmpty() : filled($logo);

    $hasToggle = isset($toggle) || filled($connectName);
    $hasAction = isset($action) || filled($actionLabel);
@endphp

<{{ $as }}
    data-slot="integration-card"
    data-variant="{{ $isRow ? 'row' : 'card' }}"
    {{ $attributes->class([
        // card: the detail-card surface, footer pinned to the bottom
        'flex h-full flex-col gap-4 rounded-xl border border-base bg-base p-4 text-default shadow-2xs' => ! $isRow,
        // row: one line in a divided list, the controls wrap below on narrow screens
        'flex flex-wrap items-center gap-x-6 gap-y-3 px-5 py-4 text-default sm:flex-nowrap' => $isRow,
    ]) }}
>
    <div class="flex min-w-0 grow items-start gap-3">
        @if ($hasLogo)
            <span @class([
                'flex shrink-0 items-center justify-center',
                'size-10 rounded-lg border border-base' => $logoTile,
            ])>
                @if ($logoIsMarkup)
                    {{ $logo }}
                @else
                    <img src="{{ $logo }}" alt="" @class(['shrink-0 object-contain', 'size-6' => $logoTile, 'size-10' => ! $logoTile])>
                @endif
            </span>
        @endif

        <div class="min-w-0 grow">
            <p class="text-sm font-semibold text-default">{{ $name }}</p>

            @if (filled($description))
                <p class="mt-0.5 text-sm font-normal text-subtle">{{ $description }}</p>
            @endif

            {{ $slot }}
        </div>
    </div>

    @if ($hasToggle || $hasAction)
        <div @class([
            'flex items-center gap-3',
            'mt-auto border-t border-subtle pt-3' => ! $isRow,
            'shrink-0' => $isRow,
        ])>
            @if (isset($toggle))
                {{ $toggle }}
            @elseif (filled($connectName))
                <x-strux::integration-card.connect :name="$connectName" :checked="$connected" :integration="$name" />
            @endif

            @if ($hasAction)
                <div class="ms-auto flex items-center">
                    @if (isset($action))
                        {{ $action }}
                    @else
                        <x-strux::button
                            variant="secondary-outline"
                            size="sm"
                            :text="$actionLabel"
                            :as="filled($actionHref) ? 'a' : 'button'"
                            :href="$actionHref"
                        />
                    @endif
                </div>
            @endif
        </div>
    @endif
</{{ $as }}>
