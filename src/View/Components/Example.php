<?php

namespace BoldlyGrow\Starstrux\View\Components;

use Illuminate\View\Component;

/**
 * Stub class-based component. Resolves as <x-strux::example> via
 * Blade::componentNamespace() registered in StarstruxServiceProvider.
 *
 * Replace or delete when real class-based components are added — promote
 * anonymous components here only when they need constructor injection
 * (services, current user, computed URLs) or shouldRender().
 */
class Example extends Component
{
    public function __construct(
        public string $label = '',
    ) {}

    public function render(): string
    {
        return <<<'BLADE'
            <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
                {{ $label }}
            </span>
        BLADE;
    }
}
