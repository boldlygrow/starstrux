<?php

// Temporary probe: what PHP's HTML parser makes of a select's <option> children, printed for CI's PHP version.
it('prints how the parser reads a select\'s options', function () {
    $document = \Dom\HTMLDocument::createFromString('<!DOCTYPE html><select><option value="">None</option><optgroup label="Europe"><option value="gb">United Kingdom</option></optgroup></select>', LIBXML_NOERROR, 'UTF-8');
    $out = ['php' => PHP_VERSION, 'lexbor' => defined('LIBXML_DOTTED_VERSION') ? LIBXML_DOTTED_VERSION : '?'];
    $select = $document->querySelector('select');
    $out['select'] = $select ? $select->outerHTML ?? $document->saveHtml($select) : null;
    foreach ($select?->children ?? [] as $i => $child) {
        $attrs = [];
        foreach ($child->attributes as $a) {
            $attrs[] = $a->name . '=' . var_export($a->value, true);
        }
        $out['child' . $i] = [
            'localName' => $child->localName,
            'attrs' => $attrs,
            'hasAttribute(value)' => $child->hasAttribute('value'),
            'getAttribute(value)' => var_export($child->getAttribute('value'), true),
            'getAttributeNode(value)' => $child->getAttributeNode('value') !== null,
            'textContent' => $child->textContent,
        ];
    }
    $html = $this->render('<x-strux::select name="country"><option value="">None</option><optgroup label="Europe"><option value="gb">United Kingdom</option></optgroup></x-strux::select>');
    preg_match_all('/<[a-z]+\b[^>]*data-value=[^>]*>/s', $html, $m);
    $out['rendered-items'] = array_map(fn ($t) => preg_replace('/\s+/', ' ', $t), $m[0]);
    fwrite(STDERR, "\nSELECT-PROBE " . json_encode($out) . "\n");
    expect(true)->toBeTrue();
});
