{{--
    <x-strux::flash.alt> — Older: the flash messages from before the 2026-11 design. Use <x-strux::toast.container>.

    The session's messages as <x-strux::alert.alt>s at the top of a page: the `meta` object's `message` (its `alert`
    of 'green', 'yellow', 'red' or 'blue' picks success, warning, danger or info), the `status` string as a success,
    and the validation errors as one danger list titled "Please fix the following:", unless the error bag has a
    `_silent` key. It takes no props.

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::toast.container>. Toasts report the result of an action (Toast::success() before a
        redirect); a persistent notice is an <x-strux::card-alert>, and validation errors sit under their fields
        (<x-strux::field.error>).
--}}
@php
    $meta = request()->session()->get('meta');
    $variant = match ($meta?->alert ?? null) {
        'green' => 'success',
        'yellow' => 'warning',
        'red' => 'danger',
        'blue' => 'info',
        default => null,
    };
@endphp

@if ($variant)
    <x-strux::alert.alt :variant="$variant" class="mb-4">{{ $meta->message }}</x-strux::alert.alt>
@endif

@if (session()->has('status'))
    <x-strux::alert.alt variant="success" class="mb-4">{{ session('status') }}</x-strux::alert.alt>
@endif

@if ($errors->any() && ! $errors->has('_silent'))
    <x-strux::alert.alt variant="danger" title="Please fix the following:" class="mb-4">
        <ul class="list-disc ps-4 mt-1 space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-strux::alert.alt>
@endif
