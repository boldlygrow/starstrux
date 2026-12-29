{{-- For DesignLintTest: filled buttons the design lint's filled-button check passes, and the ones it flags (marked
     "flagged" below, on the line before the button). --}}
<x-strux::card-alert severity="warning" title="Delete This Entry?" data-strux-confirm>
    <p>2h 30m on Northwind Traders comes off the day's total.</p>
    <div class="flex gap-2">
        <x-strux::button variant="danger" size="sm" text="Delete Entry" wire:click="delete" />
        <x-strux::button variant="secondary" size="sm" text="Cancel" wire:click="close" />
    </div>
</x-strux::card-alert>

<div data-strux-confirm>
    <div class="flex flex-col gap-3">
        <div><p>Send INV-0042 to Northwind Traders?</p></div>
        <x-strux::button size="sm" text="Send" wire:click="send" />
    </div>
    <x-strux::button variant="secondary" size="sm" text="Cancel" wire:click="cancel" />
</div>

<x-strux::card-alert severity="info" title="3 Access Requests Waiting">
    {{-- flagged: an alert that isn't a confirmation --}}
    <x-strux::button size="sm" text="Review Requests" />
</x-strux::card-alert>

{{-- A record's Approve, the submit of its own small form: filled success passes, in a form or as type="submit" --}}
<form wire:submit="approve">
    <x-strux::button variant="success" text="Approve Invoice" />
</form>
<x-strux::button type="submit" variant="success" form="approve-month-end" text="Approve Month End" />
{{-- flagged: an Approve that submits nothing --}}
<x-strux::button variant="success" text="Approve" wire:click="approve" />

<x-strux::card-alert severity="info" title="Nothing to Confirm" data-strux-confirm />
{{-- flagged: a page's main action, after a marked tag that holds nothing --}}
<x-strux::button text="New Workspace" />
