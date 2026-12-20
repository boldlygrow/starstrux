// ─────────────────────────────────────────────────────────────────────────────
//  DO NOT `import Alpine from 'alpinejs'` AND DO NOT CALL `Alpine.start()`.
// ─────────────────────────────────────────────────────────────────────────────
//  Livewire 4 ships its own Alpine internally and starts it automatically.
//  With config/livewire.php `csp_safe = true` (the Starstrux default), that
//  bundle is the CSP-safe build (dist/livewire.csp.js, which embeds
//  @alpinejs/csp) so the app runs under strict CSP without 'unsafe-eval'.
//  Importing alpinejs as a second instance silently breaks the whole page:
//
//    1. The standalone Alpine boots first, claims every x-data / x-on /
//       x-model directive on the page, and runs its handlers.
//    2. Livewire's $wire / $wireMagic / wire:* bridge is only registered on
//       Livewire's bundled Alpine instance — never on the standalone one.
//    3. Any inline expression that touches $wire (e.g.
//       `x-on:change="$wire.set('userCount', …)"`) throws at runtime:
//         Uncaught ReferenceError: $wire is not defined
//       …and the corresponding Livewire roundtrip never fires. Sliders,
//       term pills, anything calling $wire from Alpine — all dead.
//
//  Symptoms when this regression sneaks back in: the page renders fine but
//  clicks/drags that should hit the server do nothing, and the JS console
//  shows the ReferenceError above.
//
//  To register Alpine plugins, use the `alpine:init` event — that fires on
//  Livewire's bundled Alpine *before* it starts:
//
//    document.addEventListener('alpine:init', () => {
//        window.Alpine.plugin(focus)
//    })
// ─────────────────────────────────────────────────────────────────────────────

// CSP: stamp the request's nonce on the <style> elements created at runtime
// (Livewire's navigate progress bar and view transitions make some); see
// ./csp-nonce.js. Keep it first, before anything else that might add styles.
import './csp-nonce';

// Starstrux's interactive components (menus, dialogs, tabs, tooltips, the
// select…) are Alpine components that the package registers itself, in nonced
// scripts the layout loads: nothing to import or start here. App-specific
// Alpine components that need real JavaScript (because Alpine's CSP build
// rejects logic in attributes) register on the `alpine:init` event:
//
//    document.addEventListener('alpine:init', () => {
//        window.Alpine.data('myComponent', () => ({ /* … */ }));
//    });
