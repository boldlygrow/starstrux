{{--
    <x-strux::form-section> — One titled group of fields in a form: a heading,
    an optional line on what the group is for, the fields, and an optional
    footer for the form's buttons.

    Two looks. `card` gives each group its own card, for a short form or a
    page of separate forms. `divider` drops the card and titles the group with
    a numbered section rule, so a long form stacks its groups inside one card
    (the house pattern for long forms).

    Props
        title        string — the group's heading (an h2)                   null
        description  string — what the group is for, under the title         null
        icon         string — Phosphor name for the header tile, e.g.        null
                     "phosphor-buildings-duotone" (card variant)
        id           string — the section's own id (a wizard form's anchor   auto
                     tabs link to it: href="#{id}"), and a prefix: the
                     heading is "{id}-title" and
                     the fields area "{id}-body" (a select inside
                     can use "#{id}-body" as its viewport). Pass one on a
                     Livewire page, so the ids stay put between renders
        padded       bool — side padding on the fields area; turn it off     true
                     for edge-to-edge content (a table, a ruled list)
                     (card variant)
        variant      'card' | 'divider'                                       'card'
        number       string|int — step number in the section rule            null
                     (divider variant)
        labelWidth   '1/4' | '1/3' | '1/2' — the label column of every        null
                     <x-strux::settings-row> inside, so their controls line
                     up (each row defaults to 1/3)

    Slots
        default      the fields                                              required
        actions      buttons or links at the end of the heading              optional
        footer       a row under the fields, aligned to the end (Cancel,     optional
                     Save Changes); give a first element me-auto to keep it
                     at the start

    Notes
        The fields area stacks its children 20px apart in both variants. Put
        fields in a <x-strux::field.group> for the standard field spacing, and
        side-by-side fields in a <x-strux::form-grid>.

        The card variant is a <x-strux::card> with a ruled header and footer.
        Nothing in it clips, so a select's menu can hang below the card.

        A titled section renders as <section aria-labelledby="{id}-title">,
        a region screen-reader users can jump between.

    Examples
        <x-strux::form-section title="Workspace" description="Shown on invoices and in the CLI.">
            <x-strux::field.group>
                <x-strux::field>
                    <x-strux::field.label for="input-name">Workspace Name</x-strux::field.label>
                    <x-strux::input name="name" />
                </x-strux::field>
                <x-strux::form-grid :cols="2">
                    <x-strux::field>
                        <x-strux::field.label for="input-domain">Primary Domain</x-strux::field.label>
                        <x-strux::input name="domain" />
                    </x-strux::field>
                    <x-strux::field>
                        <x-strux::field.label for="input-region">Region</x-strux::field.label>
                        <x-strux::input name="region" />
                    </x-strux::field>
                </x-strux::form-grid>
            </x-strux::field.group>

            <x-slot:footer>
                <x-strux::button variant="secondary" text="Cancel" />
                <x-strux::button type="submit" text="Save Changes" />
            </x-slot:footer>
        </x-strux::form-section>

        // A header action and a footer note
        <x-strux::form-section title="Media" id="media">
            <x-slot:actions>
                <x-strux::button size="sm" variant="secondary" text="Upload From URL" prefixIcon="phosphor-cloud-arrow-up" />
            </x-slot:actions>

            <x-strux::form-media label="Product Images">
                <x-strux::form-media.item src="/img/product-front.jpg" alt="Front view" />
                <x-strux::form-media.item src="/img/product-side.jpg" alt="Side view" />
            </x-strux::form-media>

            <x-slot:footer>
                <p class="me-auto text-sm font-normal text-subtle">Add up to 10 images.</p>
            </x-slot:footer>
        </x-strux::form-section>

        // A long form: one card, numbered sections
        <x-strux::card>
            <x-strux::card.body>
                <x-strux::form-section variant="divider" number="1" title="Connection" description="How the app signs in.">
                    <x-strux::field>
                        <x-strux::field.label for="input-client_id">Client ID</x-strux::field.label>
                        <x-strux::input name="client_id" />
                    </x-strux::field>
                </x-strux::form-section>
                <x-strux::form-section variant="divider" number="2" title="Sync" label-width="1/4">
                    <x-strux::settings-row label="Interval" for="input-sync_interval" description="Minutes between syncs.">
                        <x-strux::input name="sync_interval" value="15" aria-describedby="input-sync_interval-description" />
                    </x-strux::settings-row>
                </x-strux::form-section>
            </x-strux::card.body>
        </x-strux::card>
--}}
@props([
    'title' => null,
    'description' => null,
    'icon' => null,
    'id' => null,
    'padded' => true,
    'variant' => 'card',
    'number' => null,
    'labelWidth' => null,
])

@php
    $prefix = filled($id) ? $id : 'form-section-'.uniqid();
    $titleId = $prefix.'-title';
    $bodyId = $prefix.'-body';

    $titled = filled($title);
    $described = filled($description);
    $withActions = isset($actions) && $actions->isNotEmpty();

    // Only a titled section is a region; an untitled one stays a plain group.
    $labelledBy = $titled ? ['aria-labelledby' => $titleId] : [];
    // A given id is the section's own too, so a wizard form's anchor tabs (`href="#hosting"`) land on it
    if (filled($id)) {
        $labelledBy['id'] = $id;
    }
@endphp

@if ($variant === 'divider')
    <section {{ $attributes->merge($labelledBy)->class(['group/form-section flex scroll-mt-4 flex-col not-first:pt-4']) }}>
        @if ($titled)
            <x-strux::divider-hr-labeled
                as="h2"
                variant="section"
                :id="$titleId"
                :number="$number"
                class="group-first/form-section:mt-0"
            >{{ $title }}</x-strux::divider-hr-labeled>
        @endif

        @if ($described || $withActions)
            <div class="mb-4 flex items-start gap-4">
                @if ($described)
                    <p class="min-w-0 flex-1 text-sm font-normal text-subtle">{{ $description }}</p>
                @endif

                @if ($withActions)
                    <div class="ms-auto flex shrink-0 items-center gap-2">{{ $actions }}</div>
                @endif
            </div>
        @endif

        <div id="{{ $bodyId }}" class="flex flex-col gap-5">
            {{ $slot }}
        </div>

        @isset($footer)
            <div data-button-size="auto" class="flex items-center justify-end gap-2 pt-6">
                {{ $footer }}
            </div>
        @endisset
    </section>
@else
    <x-strux::card as="section" {{ $attributes->merge($labelledBy)->class(['scroll-mt-4']) }}>
        @if ($titled || $described || $withActions)
            <x-strux::card.header :icon="$icon" divider>
                @if ($titled)
                    <x-strux::card.title as="h2" :id="$titleId">{{ $title }}</x-strux::card.title>
                @endif

                @if ($described)
                    <x-strux::card.description>{{ $description }}</x-strux::card.description>
                @endif

                @if ($withActions)
                    <x-strux::card.action class="flex items-center gap-2">{{ $actions }}</x-strux::card.action>
                @endif
            </x-strux::card.header>
        @endif

        <x-strux::card.body :id="$bodyId" :flush="! $padded" class="flex flex-col gap-5">
            {{ $slot }}
        </x-strux::card.body>

        @isset($footer)
            <x-strux::card.footer divider class="justify-end gap-2">
                {{ $footer }}
            </x-strux::card.footer>
        @endisset
    </x-strux::card>
@endif
