{{--
    <x-strux::setup-step> — One numbered step of a guided setup page (connect an
    identity provider, grant scopes): the number in a circle (a check once
    done) joined to the next step by a line, then the title, an optional
    description and the step's content. Stack them in order; mark the last.
    For a workflow's run status use <x-strux::progress-timeline> instead.

    Props
        n        int|string — the step number (also used for the heading id)  required
        title    string                                                         required
        state    'done' | 'current' | 'todo'                                    'todo'
        last     bool — no connector line after it                              false

    Slots
        description  one line under the title                                   optional
        default      the step's content (fields, instructions, code blocks)

    Notes
        Renders a <section> labelled by its <h2> ("step-{n}-h"), so a page can
        link or scroll to a step. The circle's number is aria-hidden; screen
        readers hear "Step 2" or "Step 2, done" instead.

    Example
        <x-strux::setup-step n="1" title="Choose How the App Connects" state="done">Okta's API, with a read-only token.</x-strux::setup-step>
        <x-strux::setup-step n="2" title="Your Okta Org" state="current">
            <x-slot:description>The address you sign in to Okta with.</x-slot:description>
            <x-strux::input name="okta_domain" label="Okta Domain" placeholder="e.g. redshirt.okta.com" />
        </x-strux::setup-step>
        <x-strux::setup-step n="3" title="Test the Connection" last>Redshirt reads one user and one group to check the token.</x-strux::setup-step>
--}}
@props([
    'n',
    'title',
    'state' => 'todo',
    'last' => false,
])
<section {{ $attributes->class('relative flex gap-4') }} aria-labelledby="step-{{ $n }}-h">
    <div class="flex flex-col items-center">
        <span @class([
            'flex size-8 shrink-0 items-center justify-center rounded-full border text-sm font-semibold',
            'border-emerald-600 bg-emerald-600 text-white dark:border-emerald-500 dark:bg-emerald-500 dark:text-emerald-950' => $state === 'done',
            'border-primary bg-primary/10 text-primary-700 dark:border-primary-400 dark:text-primary-200' => $state === 'current',
            'border-border bg-card text-foreground dark:border-line-2' => ! in_array($state, ['done', 'current'], true),
        ])>
            @if ($state === 'done')
                <x-icon name="phosphor-check-bold" class="size-4" aria-hidden="true" /><span class="sr-only">Step {{ $n }}, done</span>
            @else
                <span aria-hidden="true">{{ $n }}</span><span class="sr-only">Step {{ $n }}</span>
            @endif
        </span>
        @unless ($last)<span class="mt-2 w-px grow bg-border dark:bg-line-2" aria-hidden="true"></span>@endunless
    </div>
    <div @class(['min-w-0 flex-1', 'pb-10' => ! $last])>
        <h2 id="step-{{ $n }}-h" class="text-foreground text-title pt-1">{{ $title }}</h2>
        @isset($description)<p class="mt-1 max-w-2xl text-sm font-normal">{{ $description }}</p>@endisset
        <div class="mt-4 flex flex-col gap-4">{{ $slot }}</div>
    </div>
</section>
