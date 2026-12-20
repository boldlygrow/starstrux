{{--
    <x-strux::toast.container> — The page's toast stack, for the result of an action the
    user just took ("Settings Saved", "Sync Started"). <x-strux::layouts.app>
    renders it once on every page, so pages don't include it themselves.

    It looks the same as Filament's notifications (components/toast.css styles
    both). On a page where Filament runs, it hands each toast to Filament's
    notifications instead, so the page has a single stack.

    Sending a toast
        // For the page a redirect lands on (controllers, and Livewire actions
        // that redirect)
        \BoldlyGrow\Starstrux\Toast::success('Settings Saved');
        return redirect()->route('settings.show');

        // On the current page, from a Livewire component
        $this->dispatch(\BoldlyGrow\Starstrux\Toast::EVENT, ...\BoldlyGrow\Starstrux\Toast::payload('success', 'Sync Started', 'The first sync takes a few minutes.'));

        // From JavaScript
        window.dispatchEvent(new CustomEvent('strux-toast', { detail: { status: 'info', title: 'Copied' } }));

    Each toast has a `status` (success, info, warning or danger), a `title` (a
    short past-tense outcome) and an optional `body`. It closes after 6
    seconds, or after `duration` milliseconds; `persistent: true` keeps it
    until it's dismissed.

    Props
        forwardToFilament   bool — hand toasts to Filament's notifications     false
                            when its JavaScript is on the page. The layout
                            passes FilamentCsp::isRelaxed().

    Notes
        Don't use a toast for an error the user has to act on: it closes
        before it's read. Show the error where they can fix it (ui-copy).
        Registered with Alpine.data in <x-strux::toast.script>, so it runs
        under the CSP-safe Alpine build.
--}}
@props([
    'forwardToFilament' => false,
])

@php
    $flashed = array_values((array) session(\BoldlyGrow\Starstrux\Toast::SESSION_KEY, []));
@endphp

<div
    x-data="struxToasts"
    x-on:strux-toast.window="add($event.detail)"
    data-toasts="{{ json_encode($flashed) }}"
    @if ($forwardToFilament) data-forward="filament" @endif
    role="region"
    aria-label="Notifications"
    aria-live="polite"
    {{ $attributes->class(['strux-toasts']) }}
>
    <template x-for="toast in toasts" x-bind:key="toast.id">
        <div
            class="strux-toast"
            x-bind:data-status="toast.status"
            x-transition:enter="transition duration-200 ease-out"
            x-transition:enter-start="translate-x-2 opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition duration-150 ease-in"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <span class="strux-toast-icon" aria-hidden="true">
                <x-icon name="phosphor-check-circle" class="size-6" x-show="toast.isSuccess" />
                <x-icon name="phosphor-info" class="size-6" x-show="toast.isInfo" />
                <x-icon name="phosphor-warning" class="size-6" x-show="toast.isWarning" />
                <x-icon name="phosphor-warning-circle" class="size-6" x-show="toast.isDanger" />
            </span>
            <div class="strux-toast-main">
                <div class="strux-toast-text">
                    <p class="strux-toast-title" x-text="toast.title"></p>
                    <p class="strux-toast-body" x-show="toast.hasBody" x-text="toast.body"></p>
                </div>
            </div>
            <button type="button" class="strux-toast-close" x-on:click="dismiss(toast.id)" aria-label="Dismiss">
                <x-icon name="phosphor-x" class="size-5" />
            </button>
        </div>
    </template>
</div>

<x-strux::toast.script />
