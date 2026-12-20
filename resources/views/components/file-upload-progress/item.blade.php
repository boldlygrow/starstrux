{{--
    <x-strux::file-upload-progress.item> — Single row of a file/sync progress list.
    Renders a leading icon (or avatar), a name + optional secondary line, a
    progress bar, and a trailing status indicator that varies by `status`.

    Props
        name         string                                          required
        percent      int (0–100) — clamped to [0, 100]               0
        status       'pending' | 'uploading' | 'done' | 'error'      'uploading'
        description  string — optional secondary line under name     null
        size         string — alias for description (older name) null
        icon         icon name for leading badge (Phosphor)          'phosphor-file'
        avatar       string — image src; if set, replaces icon       null

    Status visuals
        pending    — muted progress track, no fill, "Pending" label.
        uploading  — primary progress fill, percent label, spinner-ish dot.
        done       — full green progress fill + check-circle icon.
        error      — full destructive progress fill + warning icon.

    Notes
        For `done` status, percent is forced to 100. For `error`, the bar fills
        to whatever percent the caller passes (or 100) so the row reads as
        "halted at X%".

        Color tokens: `done` uses the green raw palette (the project has no
        semantic success token yet — see badge component for the same gap).
        Everything else is semantic.

        ARIA: progressbar role + aria-valuenow/min/max.

    Examples
        <x-strux::file-upload-progress.item name="users" :percent="100" status="done" description="1,247 records" />

        <x-strux::file-upload-progress.item
            name="orders"
            :percent="42"
            status="uploading"
            description="Syncing 2.1k of 5k records"
        />

        <x-strux::file-upload-progress.item name="webhooks" status="error" description="Auth failed" />

        <x-strux::file-upload-progress.item
            name="GitHub repositories"
            icon="phosphor-github-logo"
            :percent="65"
            status="uploading"
        />
--}}
@props([
    'name',
    'percent' => 0,
    'status' => 'uploading',
    'description' => null,
    'size' => null,
    'icon' => 'phosphor-file',
    'avatar' => null,
])

@php
    $allowedStatuses = ['pending', 'uploading', 'done', 'error'];
    $status = in_array($status, $allowedStatuses, true) ? $status : 'uploading';

    // Description falls back to `size` (the older name for file sizes;
    // we generalize to "description" for sync record counts, etc.).
    $secondary = $description ?? $size;

    // Clamp percent and force terminal states to 100.
    $percent = max(0, min(100, (int) $percent));
    if ($status === 'done') {
        $percent = 100;
    }

    // Per-status visual recipe.
    $barFillClass = match ($status) {
        'done' => 'bg-green-500',
        'error' => 'bg-destructive',
        'pending' => 'bg-muted-foreground-2',
        default => 'bg-primary',
    };

    $statusIconName = match ($status) {
        'done' => 'phosphor-check-circle-fill',
        'error' => 'phosphor-warning-circle-fill',
        'pending' => 'phosphor-clock',
        default => null,
    };

    $statusIconColor = match ($status) {
        'done' => 'text-green-500',
        'error' => 'text-destructive',
        'pending' => 'text-muted-foreground',
        default => 'text-primary',
    };

    $statusLabel = match ($status) {
        'done' => 'Done',
        'error' => 'Failed',
        'pending' => 'Pending',
        default => $percent . '%',
    };
@endphp

<div {{ $attributes->class(['w-full']) }}>
    {{-- Header: icon/avatar + name/description on the left, status on the right --}}
    <div class="mb-2 flex justify-between items-center gap-x-3">
        <div class="flex items-center gap-x-3 min-w-0">
            @if (filled($avatar))
                <img
                    src="{{ $avatar }}"
                    alt=""
                    class="size-8 shrink-0 rounded-lg object-cover"
                />
            @else
                <span class="size-8 shrink-0 flex justify-center items-center bg-layer border border-layer-line rounded-lg text-muted-foreground">
                    <x-icon :name="$icon" class="size-4" />
                </span>
            @endif

            <div class="min-w-0">
                <p class="text-sm font-medium text-foreground truncate">{{ $name }}</p>
                @if (filled($secondary))
                    <p class="text-xs text-muted-foreground truncate">{{ $secondary }}</p>
                @endif
            </div>
        </div>

        <div class="inline-flex items-center gap-x-2 shrink-0">
            @if ($statusIconName)
                <x-icon :name="$statusIconName" class="size-4 shrink-0 {{ $statusIconColor }}" />
            @endif
            <span class="text-sm font-medium {{ $statusIconColor }}">{{ $statusLabel }}</span>
        </div>
    </div>

    {{-- Progress bar --}}
    <div class="flex items-center gap-x-3 whitespace-nowrap">
        <div
            class="flex w-full h-2 bg-muted rounded-full overflow-hidden"
            role="progressbar"
            aria-valuenow="{{ $percent }}"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-label="{{ $name }} progress"
        >
            <div
                class="flex flex-col justify-center rounded-full overflow-hidden transition-all duration-200 {{ $barFillClass }}"
                style="width: {{ $percent }}%"
            ></div>
        </div>
        <div class="w-10 text-end">
            <span class="text-xs text-muted-foreground">{{ $percent }}%</span>
        </div>
    </div>
</div>
