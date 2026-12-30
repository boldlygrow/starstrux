{{-- Fixture for the design lint's form-buttons-at-end check. Each flagged button is on the line after its "flagged" comment. --}}

{{-- Passes: Cancel and Save in the page header, outside the form, joined to it by `form` --}}
<x-strux::page-header title="New Agreement" form="agreement-form" />
<form id="agreement-form" wire:submit="save">
    <x-strux::input name="title" label="Title" />
</form>

{{-- Passes: a dialog's form, its buttons in the modal footer --}}
<x-strux::modal id="rename">
    <form wire:submit="rename">
        <x-strux::modal.body>
            <x-strux::input name="name" label="Name" />
        </x-strux::modal.body>
        <x-strux::modal.footer>
            <x-strux::button variant="secondary-outline" text="Cancel" />
            <x-strux::button type="submit" text="Rename" />
        </x-strux::modal.footer>
    </form>
</x-strux::modal>

{{-- Passes: a GET filter form, its button beside its fields --}}
<form method="get" action="/time">
    <x-strux::input type="month" name="month" label="Month" />
    <x-strux::button type="submit" variant="secondary-outline" text="Show Month" />
</form>

{{-- Passes: a form with no field (an Approve), only hidden inputs --}}
<form wire:submit="approve">
    <input type="hidden" name="id" value="1">
    <x-strux::button type="submit" variant="success" text="Approve" />
</form>

{{-- Passes: a standalone sign-in page, one centred card marked data-strux-standalone --}}
<x-strux::card data-strux-standalone>
    <form method="post" action="/login">
        <x-strux::input type="email" name="email" label="Work Email" />
        <x-strux::button type="submit" block text="Email Me a Link" />
    </form>
</x-strux::card>

{{-- A page form with its Save at its end --}}
<form wire:submit="save">
    <x-strux::textarea name="notes" label="Notes" />
    {{-- flagged: --}}
    <x-strux::button type="submit" text="Save Agreement" />
</form>

{{-- A native form with a native field and button --}}
<form method="post" action="/clients">
    <input name="name">
    {{-- flagged: --}}
    <button type="submit">Add Client</button>
</form>

{{-- A dialog's form whose Save sits in the body, not the footer --}}
<x-strux::modal id="notes">
    <form wire:submit="saveNotes">
        <x-strux::modal.body>
            <x-strux::textarea name="notes" label="Notes" />
            {{-- flagged: --}}
            <x-strux::input-submit text="Save Notes" />
        </x-strux::modal.body>
    </form>
</x-strux::modal>
