// ─────────────────────────────────────────────────────────────────────────────
//  CSP nonce for the <style> elements created at runtime
// ─────────────────────────────────────────────────────────────────────────────
//  Livewire builds <style> elements in JavaScript (the wire:navigate progress
//  bar, view transitions) and has no nonce option, so those tags reach the
//  document bare and a strict `style-src` blocks them, reporting a violation
//  on every page that navigates.
//
//  So this stamps the request's nonce onto every <style> created after boot.
//  It reads the nonce the way Livewire's own JavaScript does, off a tag the
//  server already nonced (`@cspNonce`, Vite's tags), rather than publishing it
//  somewhere new. A document keeps the CSP it was served with for its whole
//  life, wire:navigate included, so the value found at boot stays valid.
//
//  Import it FIRST in app.js: ES module imports run in order, and the patch has
//  to be in place before anything that creates styles.
// ─────────────────────────────────────────────────────────────────────────────

const nonce = document.querySelector('style[nonce], script[nonce]')?.nonce;

if (nonce) {
    const createElement = document.createElement.bind(document);

    document.createElement = function (tagName, options) {
        const element = createElement(tagName, options);

        if (String(tagName).toLowerCase() === 'style') {
            // Both: the IDL property is what CSP checks, and the attribute keeps
            // the element readable to anything that inspects it later.
            element.nonce = nonce;
            element.setAttribute('nonce', nonce);
        }

        return element;
    };
}
