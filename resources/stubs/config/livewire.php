<?php

return [
    /*
    | Use Livewire's CSP-safe bundle (dist/livewire.csp.js), which embeds
    | @alpinejs/csp instead of standard Alpine. Lets us run under strict CSP
    | without 'unsafe-eval'. This is the Starstrux default — CSP is required on
    | all apps. Trade-off: Alpine expressions in attributes are parsed (not
    | eval'd), so dynamic bracket access, arrow functions, IIFEs, template
    | literals, and spread syntax are rejected — components needing those must be
    | registered via Alpine.data('name', () => ({...})) on the `alpine:init`
    | event (see resources/js/app.js).
    */
    'csp_safe' => true,
];
