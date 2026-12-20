{{--
    <x-strux::onboarding.shell> — The page around an onboarding flow: a
    centred column with an optional brand mark, the page's title and a
    subtitle above the content. It sits on the layout's own background.

    Props
        title      string — the page's heading, an h1                       null
        subtitle   string — a supporting line under the title               null
        width      string — max-width class for the column                  'max-w-4xl'

    Slots
        branding   a logo or brand mark above the title                     optional
        default    the page's content, usually <x-strux::onboarding>        required

    Notes
        No app chrome: the navbar and footer belong to the app's layout.
        The heading block is centred; the content below keeps its own
        alignment. Other attributes merge onto the outer element.

    Examples
        <x-strux::onboarding.shell
            title="Set Up Your Workspace"
            subtitle="Three steps, about 10 minutes. You can stop and come back at any point."
        >
            <x-strux::onboarding> ... </x-strux::onboarding>
        </x-strux::onboarding.shell>

        // A brand mark and a narrower column
        <x-strux::onboarding.shell title="Welcome to Redshirt" width="max-w-2xl">
            <x-slot:branding>
                <x-strux::logomark class="mx-auto h-8" />
            </x-slot:branding>

            <x-strux::onboarding> ... </x-strux::onboarding>
        </x-strux::onboarding.shell>
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'width' => 'max-w-4xl',
])

<div {{ $attributes->class(['px-4 py-8 sm:px-6 md:py-12']) }}>
    <div class="{{ $width }} mx-auto flex flex-col gap-8">
        @if (isset($branding) || filled($title) || filled($subtitle))
            <div class="flex flex-col items-center gap-3 text-center">
                @isset($branding)
                    {{ $branding }}
                @endisset

                @if (filled($title))
                    <h1 class="text-2xl font-semibold text-default">{{ $title }}</h1>
                @endif

                @if (filled($subtitle))
                    <p class="max-w-prose text-sm font-normal text-subtle">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        {{ $slot }}
    </div>
</div>
