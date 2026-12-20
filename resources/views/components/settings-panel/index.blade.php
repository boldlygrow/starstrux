{{--
    <x-strux::settings-panel> — One large card holding a whole settings tab
    (Notifications, Integrations): the tab's title and a line on what it
    covers, then its sections stacked inside.

    Props
        title          string — the panel's heading                          null
        description    string — what the tab covers, under the heading       null
        as             the heading's tag ('h1', 'h2', …)                     'h2'

    Slots
        default        the sections, 32px apart; rule them off with
                       <x-strux::settings-panel.divider>
        actions        at the end of the header (a search field, a button);
                       on a phone it drops under the title

    Subcomponents
        <x-strux::settings-panel.divider>    A full-width rule between sections.

    Notes
        The panel is padded 20px, 32px from `md` up, wider than a standard
        card because it is the whole page's content.

        Use the panel for a tab that is one surface, and
        <x-strux::settings-block> for the two-column genre (label on the
        left, card on the right). Blocks can sit inside a panel.

    Examples
        // A notifications tab
        <x-strux::settings-panel title="Notifications" description="Choose what we email you about, and when." as="h1">
            <x-strux::choice-list>
                <x-strux::choice-list.group heading="Account">
                    <x-strux::choice-list.item name="notify_sign_in" control="switch" label="New Sign-In" description="A sign-in from a device we haven't seen before." checked />
                </x-strux::choice-list.group>
            </x-strux::choice-list>

            <x-strux::settings-panel.divider />

            <div class="divide-y divide-subtle">
                <x-strux::settings-row label="Daily Digest" for="input-digest_at" description="When the summary email goes out, UTC.">
                    <x-strux::input name="digest_at" value="08:00" aria-describedby="input-digest_at-description" />
                </x-strux::settings-row>
            </div>

            <x-strux::settings-block.actions align="start">
                <x-strux::button type="submit" text="Save Changes" />
                <x-strux::button variant="secondary" text="Cancel" />
            </x-strux::settings-block.actions>
        </x-strux::settings-panel>

        // An integrations tab with a search field in the header
        <x-strux::settings-panel title="Integrations" description="Connect your workspace to the tools your team already uses." as="h1">
            <x-slot:actions>
                <x-strux::input name="q" type="search" placeholder="e.g. Slack" aria-label="Search Integrations" />
            </x-slot:actions>

            <x-strux::integration-card.grid>
                <x-strux::integration-card name="Slack" description="Posts alerts to a channel you choose." />
            </x-strux::integration-card.grid>
        </x-strux::settings-panel>
--}}
@props([
    'title' => null,
    'description' => null,
    'as' => 'h2',
])

@php
    $withActions = isset($actions) && $actions->isNotEmpty();
    $withHeader = filled($title) || filled($description) || $withActions;
@endphp

<div {{ $attributes->class(['rounded-xl border border-base bg-base p-5 text-foreground shadow-2xs md:p-8 dark:inset-shadow-[0_1px_0_var(--card-highlight)]']) }}>
    @if ($withHeader)
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center xl:mb-8">
            <div class="flex min-w-0 flex-1 flex-col gap-1">
                @if (filled($title))
                    <{{ $as }} class="text-lg font-semibold text-foreground">{{ $title }}</{{ $as }}>
                @endif

                @if (filled($description))
                    <p class="text-sm font-normal text-subtle">{{ $description }}</p>
                @endif
            </div>

            @if ($withActions)
                <div class="flex shrink-0 items-center gap-2">{{ $actions }}</div>
            @endif
        </div>
    @endif

    <div class="space-y-8">
        {{ $slot }}
    </div>
</div>
