{{--
    <x-strux::layouts.footer> — The guest pages' footer: a copyright line and
    the app's links, from config/starstrux.php (footer.owner and
    footer.links). A link the app hasn't set is left out, and so is the
    footer when nothing is set.

    Slots
        default   extra content at the right end, such as a development
                  sign-in button

    Example
        <x-strux::layouts.footer />
--}}
@php
    $owner = config('starstrux.footer.owner');
    $links = array_filter([
        'Website' => \BoldlyGrow\Starstrux\Identity::link('website'),
        'Terms of Service' => \BoldlyGrow\Starstrux\Identity::link('terms'),
        'Privacy Policy' => \BoldlyGrow\Starstrux\Identity::link('privacy'),
    ]);
    $docs = \BoldlyGrow\Starstrux\Identity::link('docs');
    $help = \BoldlyGrow\Starstrux\Identity::link('help');
@endphp

@if ($owner || $links || $docs || $help || $slot->isNotEmpty())
    <footer class="h-23 border-footer-line mt-auto hidden w-full border-t bg-slate-950/10 sm:h-16 md:block">
        <div class="flex">
            <div class="mx-auto flex w-full flex-col gap-y-0.5 px-6 py-4">
                @if ($owner)
                    <x-strux::breadcrumb>
                        <x-strux::breadcrumb.item muted>© {{ now()->year }} {{ $owner }}</x-strux::breadcrumb.item>
                    </x-strux::breadcrumb>
                @endif
                @if ($links)
                    <x-strux::breadcrumb>
                        @foreach ($links as $label => $href)
                            <x-strux::breadcrumb.item :href="$href" external>{{ $label }}</x-strux::breadcrumb.item>
                        @endforeach
                    </x-strux::breadcrumb>
                @endif
            </div>
            <div class="min-w-sm hidden items-center justify-end gap-x-3 px-4 py-3 lg:flex">
                {{ $slot }}
                @if ($docs)
                    <x-strux::button :href="$docs" prefixIcon="phosphor-book-open-text" text="Read the Docs" as="a" size="sm" variant="secondary" external />
                @endif
                @if ($help)
                    <x-strux::button :href="$help" prefixIcon="phosphor-question" text="Need Help?" as="a" size="sm" variant="danger" external />
                @endif
            </div>
        </div>
    </footer>
@endif
