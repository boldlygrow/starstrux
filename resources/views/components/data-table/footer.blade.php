{{--
    <x-strux::data-table.footer> — The row under a <x-strux::data-table>: the
    result count (or a control such as rows per page) at the start,
    pagination at the end.

    Props
        count       int — results in all, shown as "1,379 tenants"             null
        label       string — the noun after the count                          'results'

    Slots
        start       beside or instead of the count, e.g. a rows-per-page       optional
                    <x-strux::select>
        default     the end, usually <x-strux::pagination>                     required

    Notes
        Goes in the data table's `footer` slot, under a hairline. The count
        gets a thousands separator. The row wraps when it's narrow.

    Examples
        <x-strux::data-table.footer :count="$tenants->total()" label="tenants">
            <x-strux::pagination :paginator="$tenants" />
        </x-strux::data-table.footer>

        // Rows per page instead of a count
        <x-strux::data-table.footer>
            <x-slot:start>
                <x-strux::select name="per_page" :options="[10 => '10', 25 => '25', 50 => '50']" :value="$perPage" wire:model.live="perPage" class="w-20" />
            </x-slot:start>
            <x-strux::pagination :current-page="$page" :total-pages="$pages" url-pattern="?page={page}" />
        </x-strux::data-table.footer>
--}}
@props([
    'count' => null,
    'label' => 'results',
])

<div {{ $attributes->class(['flex flex-wrap items-center justify-between gap-3']) }}>
    <div class="flex items-center gap-3">
        @if (! is_null($count))
            <p class="text-sm font-normal text-subtle">
                <span class="font-medium tabular-nums text-default">{{ number_format((int) $count) }}</span>
                {{ $label }}
            </p>
        @endif

        @isset($start)
            {{ $start }}
        @endisset
    </div>

    <div class="ms-auto flex items-center">{{ $slot }}</div>
</div>
