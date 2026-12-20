{{--
    <x-strux::success-panel> — The confirmation at the end of a flow: a
    success icon (or an illustration), the outcome as a headline, a short
    summary, optional key facts and the next actions, centred in a 512px
    column. For any finished task: a tenant provisioned, a release promoted,
    an invitation sent.

    Props
        title        string — the outcome, as the headline                  required
        description  string — a line under the headline; the default slot   null
                     replaces it for rich content
        icon         string — Phosphor icon in the success circle           'phosphor-check'
        as           string — the headline's tag: 'h1' when the panel is    'h1'
                     the page, lower when it sits inside one

    Slots
        default       rich text under the headline, instead of `description`   optional
        illustration  replaces the success circle                             optional
        summary       <x-strux::success-panel.row> facts, in a bordered list  optional
        actions       the next steps: <x-strux::button>s                      optional

    Subcomponents
        <x-strux::success-panel.row>  One fact: a label and its value.

    Notes
        The root has role="status", so a screen reader announces the outcome
        when the panel replaces a form after a Livewire or Alpine action.
        The circle's icon is decorative; the headline says what happened.
        Actions stack on narrow screens and sit in a row from `sm` up.

    Examples
        <x-strux::success-panel
            title="Tenant Provisioned"
            description="Acme Corp's workspace is ready. The first deploy finished in 6 minutes."
        >
            <x-slot:actions>
                <x-strux::button text="View Tenant" as="a" href="/tenants/acme-prod" />
                <x-strux::button text="Provision Another" variant="secondary" as="a" href="/tenants/new" />
            </x-slot:actions>
        </x-strux::success-panel>

        // Key facts and another icon, inside a page that has its own h1
        <x-strux::success-panel title="Release Promoted" icon="phosphor-rocket-launch" as="h2">
            38 tenants move to release 4.2.0 over the next hour.
            <x-slot:summary>
                <x-strux::success-panel.row label="Release" value="4.2.0" />
                <x-strux::success-panel.row label="Tenants" value="38" />
                <x-strux::success-panel.row label="Started">
                    <span class="font-mono">2026-12-08 14:20 UTC</span>
                </x-strux::success-panel.row>
            </x-slot:summary>
            <x-slot:actions>
                <x-strux::button text="View Rollout" as="a" href="/releases/4.2.0" />
            </x-slot:actions>
        </x-strux::success-panel>

        // An illustration instead of the circle
        <x-strux::success-panel title="Invitation Sent" description="Priya can sign in once she accepts it.">
            <x-slot:illustration>
                <img class="mx-auto w-40" src="/img/invitation-sent.svg" alt="" />
            </x-slot:illustration>
        </x-strux::success-panel>
--}}
@props([
    'title',
    'description' => null,
    'icon' => 'phosphor-check',
    'as' => 'h1',
])

<div role="status" {{ $attributes->class(['mx-auto flex max-w-lg flex-col items-center gap-6 text-center']) }}>
    @isset($illustration)
        <div class="w-full">{{ $illustration }}</div>
    @else
        <span class="flex size-12 items-center justify-center rounded-full bg-emerald-500/12 text-emerald-700 dark:bg-emerald-400/12 dark:text-emerald-300" aria-hidden="true">
            <x-icon :name="$icon" class="size-6" />
        </span>
    @endisset

    <div class="flex flex-col gap-1.5">
        <{{ $as }} class="text-xl font-semibold text-default">{{ $title }}</{{ $as }}>

        @if ($slot->isNotEmpty())
            <div class="text-sm font-normal text-subtle">{{ $slot }}</div>
        @elseif (filled($description))
            <p class="text-sm font-normal text-subtle">{{ $description }}</p>
        @endif
    </div>

    @isset($summary)
        <dl class="w-full divide-y divide-subtle rounded-lg border border-base text-start">{{ $summary }}</dl>
    @endisset

    @isset($actions)
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:justify-center">{{ $actions }}</div>
    @endisset
</div>
