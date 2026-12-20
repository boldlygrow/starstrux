<?php

/*
 * Filament's own labels follow the UI copy standard (Title Case), through the overrides in resources/lang/vendor.
 */

it('Title Cases Filament labels and keeps the strings it does not override', function () {
    expect(__('filament-tables::table.filters.actions.apply.label'))->toBe('Apply Filters')
        ->and(__('filament-tables::table.filters.actions.remove_all.label'))->toBe('Remove All Filters')
        ->and(__('filament::components/pagination.fields.records_per_page.label'))->toBe('Per Page')
        // Not overridden, so it still comes from Filament
        ->and(__('filament-tables::table.empty.heading'))->toBe('No :model');
});

it('ships only short labels, headings and tooltips, each in Title Case', function () {
    $minor = ['a', 'an', 'and', 'as', 'at', 'but', 'by', 'for', 'in', 'of', 'on', 'or', 'the', 'to', 'with', 'from', 'per'];
    $strings = [];
    // Groups can sit in subfolders (filament's components/pagination.php), so walk each locale folder
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../resources/lang/vendor', FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        $file = (string) $file;
        $lines = require $file;
        array_walk_recursive($lines, function (string $value) use (&$strings): void {
            $strings[] = $value;
        });
    }

    expect($strings)->not->toBeEmpty();
    foreach ($strings as $string) {
        foreach (explode(' ', $string) as $i => $word) {
            if ($i === 0 || str_starts_with($word, ':') || in_array($word, $minor, true) || ! ctype_alpha(substr($word, 0, 1))) {
                continue;
            }
            expect(ctype_upper(substr($word, 0, 1)))->toBeTrue("\"{$word}\" in \"{$string}\" isn't capitalised");
        }
    }
});
