{{--
    <x-strux::member-list.item> — One person in an <x-strux::member-list>:
    avatar, name (with a note such as "(you)"), email, and at the end either
    a control from the slot or their role as text.

    Props
        name        string — the person's name                                required
        email       string — shown under the name                             null
        avatar      string — avatar image URL                                 null
        initials    string — letters for the avatar when there's no image;    null
                    taken from the first two words of `name` when empty
        meta        string — a quiet note after the name, e.g. "(you)"        null
        role        string — the role as text, shown when the slot is empty  null

    Slots
        default     the control at the row's end, usually an
                    <x-strux::member-list.role-select> or a button; it wins
                    over `role`

    Notes
        The avatar is a circle (<x-strux::avatar shape="circle">), as for
        every person, and hidden from screen readers: the name beside it
        says who it is.

        Rows carry their own vertical padding, minus the top of the first
        row and the bottom of the last, so the list sits flush in its
        container; <x-strux::member-list> draws the hairlines between them.

    Examples
        <x-strux::member-list.item name="Dana Whitfield" email="dana@northwind.example" avatar="/img/people/dana.jpg" meta="(you)">
            <x-strux::member-list.role-select name="roles[dana]" value="Admin" />
        </x-strux::member-list.item>

        <x-strux::member-list.item name="Ravi Menon" email="ravi@northwind.example" role="Can view" />

        <x-strux::member-list.item name="Mei Tanaka" email="mei@northwind.example">
            <x-strux::button text="Remove" variant="ghost" size="sm" wire:click="remove('mei')" />
        </x-strux::member-list.item>
--}}
@props([
    'name',
    'email' => null,
    'avatar' => null,
    'initials' => null,
    'meta' => null,
    'role' => null,
])

@php
    $letters = $initials ?? \Illuminate\Support\Str::of($name)
        ->squish()
        ->explode(' ')
        ->take(2)
        ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
@endphp

<div {{ $attributes->class(['flex w-full items-center gap-x-3 py-2.5 first:pt-0 last:pb-0']) }}>
    <x-strux::avatar shape="circle" :src="$avatar" :initials="$letters" aria-hidden="true" />

    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-medium text-default">
            {{ $name }}
            @if (filled($meta))
                <span class="font-normal text-subtle">{{ $meta }}</span>
            @endif
        </p>
        @if (filled($email))
            <p class="truncate text-xs font-normal text-subtle">{{ $email }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="shrink-0">{{ $slot }}</div>
    @elseif (filled($role))
        <span class="shrink-0 text-sm font-normal text-subtle">{{ $role }}</span>
    @endif
</div>
