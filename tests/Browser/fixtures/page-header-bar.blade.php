{{-- Record page headers with tabs, for page-header-bar.spec.js: three tabs, an ID and the state; then four tabs, an ID,
     the state, another badge and the bookmark. --}}
<div class="flex flex-col gap-6">
    <x-strux::page-header id="bar-three" title="Platform Team" :crumbs="[]" status="success" status-label="Active">
        <x-slot:ids><x-strux::code-chip value="rsteam_01jfz8q2w7xk4m9d3t6c5vbn0a" prefix="id" /></x-slot:ids>
        <x-slot:tabs>
            <x-strux::page-header.tab href="#" active>Overview</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#" :badge="12">Members</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#">Activity</x-strux::page-header.tab>
        </x-slot:tabs>
    </x-strux::page-header>

    <x-strux::page-header id="bar-four" title="Platform Team" :crumbs="[]" status="success" status-label="Active">
        <x-slot:ids><x-strux::code-chip value="rsteam_01jfz8q2w7xk4m9d3t6c5vbn0a" prefix="id" /></x-slot:ids>
        <x-slot:badges><x-strux::badge rounded="md">Read Only</x-strux::badge></x-slot:badges>
        <x-slot:trailing><x-strux::page-header.bookmark /></x-slot:trailing>
        <x-slot:tabs>
            <x-strux::page-header.tab href="#" active>Overview</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#" :badge="12">Members</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#" :badge="6">Groups</x-strux::page-header.tab>
            <x-strux::page-header.tab href="#">Activity</x-strux::page-header.tab>
        </x-slot:tabs>
    </x-strux::page-header>
</div>
