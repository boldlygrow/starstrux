@php
    view()->share('errors', (new \Illuminate\Support\ViewErrorBag)->put('default', new \Illuminate\Support\MessageBag(['plan' => ['Choose a plan.']])));
@endphp
<form id="form" class="grid w-96 gap-6">
    <x-strux::select
        name="client"
        label="Client"
        value="globex"
        helper-text="Who the work is for."
        :options="[
            'acme' => 'Acme',
            'globex' => ['label' => 'Globex', 'icon' => 'phosphor-globe'],
            'initech' => ['label' => 'Initech', 'disabled' => true],
            'umbrella' => ['label' => 'Umbrella', 'badge' => 'Preview'],
            'Later' => ['options' => ['hooli' => 'Hooli', 'stark' => 'Stark Industries']],
        ]"
    />

    <x-strux::select name="plan" aria-label="Plan" placeholder="Choose a plan" wire:model="plan" :options="['free' => 'Free', 'team' => 'Team']" />

    <x-strux::select-search
        name="country"
        label="Country"
        :options="[
            '' => 'None',
            'de' => 'Germany',
            'fr' => 'France',
            'gb' => 'United Kingdom',
        ]"
    />

    <div class="flex items-center justify-between">
        <span>Dana Whitfield</span>
        <x-strux::member-list.role-select name="roles[dana]" value="Admin" />
    </div>

    <button type="button" id="after">After</button>
</form>
<script @cspNonce>
    window.__events = [];
    document.getElementById('select-client-value').addEventListener('input', (e) => window.__events.push('input:' + e.target.value));
    document.getElementById('select-client-value').addEventListener('change', (e) => window.__events.push('change:' + e.target.value));
    document.getElementById('select-client-value').addEventListener('blur', () => window.__events.push('blur'));
</script>
