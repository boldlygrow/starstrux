<?php

/*
 * <x-strux::page-header> wraps its actions under the title when they don't fit beside it, instead of squeezing the
 * title and running off a phone's screen.
 */

it('lets the band wrap, with the title kept at 12rem and the actions wrapping among themselves', function () {
    $html = $this->render(<<<'BLADE'
        <x-strux::page-header title="Clients">
            <x-slot:actions>
                <x-strux::button variant="secondary" text="Import" />
                <x-strux::button variant="secondary" text="Export" />
            </x-slot:actions>
        </x-strux::page-header>
    BLADE);

    // In the shell's header slot (`shell:`) the band is exactly 60px and doesn't wrap; elsewhere it wraps as here
    expect($html)->toContain('class="@container/page-header min-h-15 flex flex-wrap items-center gap-x-4 gap-y-3 border-b px-4 py-2.5 shell:relative shell:h-15 shell:min-h-0 shell:flex-nowrap shell:py-0"')
        ->toContain('class="flex min-w-0 flex-1 basis-48 flex-col gap-0.5 shell:gap-0"')
        // The main action, other actions and the "…" are one button group, every button 38px
        ->toMatch('/role="group"\s+data-button-size="md"[^>]*\bmax-w-full\b[^>]*\bshrink-0\b/')
        ->not->toMatch('/class="flex shrink-0 flex-wrap/');
});
