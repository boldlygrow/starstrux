{{--
    <x-strux::label.alt> — Older: the label from before the 2026-11 design. Use <x-strux::field.label>.

    A block <label> with a red asterisk for a required field.

    Props
        for       string — the id of the control it labels   null
        required  bool — a red asterisk after the text       false

    Slots
        default  the text

    Notes
        Kept for old pages only. The design lint reports any use of it as an error ("Legacy .alt component"). New
        code uses <x-strux::field.label>. It goes inside an <x-strux::field>.
--}}
@props(['for' => null, 'required' => false])

<label @if($for) for="{{ $for }}" @endif {{ $attributes->class('block text-sm font-medium mb-2 text-gray-800') }}>
    {{ $slot }}
    @if ($required)
        <span class="text-red-500 ml-0.5">*</span>
    @endif
</label>
