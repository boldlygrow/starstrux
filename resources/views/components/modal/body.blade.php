{{--
    <x-strux::modal.body> — Main scrollable content area of a modal.

    Props
        padded    bool — applies p-4 when true (default)    true

    Examples
        <x-strux::modal.body>
            <p class="text-muted-foreground">This action cannot be undone.</p>
        </x-strux::modal.body>

        <x-strux::modal.body :padded="false">
            <table>...</table>
        </x-strux::modal.body>
--}}
@props([
    'padded' => true,
])

<div {{ $attributes->class([
    'text-muted-foreground overflow-y-auto',
    'p-4' => $padded,
]) }}>
    {{ $slot }}
</div>
