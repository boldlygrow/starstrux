<?php

/*
 * The spec's motion rule (docs/internal/design-spec.md, section 5.5): 120ms for micro motion, 200ms for anything larger,
 * never longer. Tailwind duration utilities are where a component sets it.
 */

it('keeps every component transition at 200ms or less', function () {
    $long = [];
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../resources/views/components', FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        preg_match_all('/\bduration-(\d+)\b|\bduration-\[(\d+)ms\]/', (string) file_get_contents($file->getPathname()), $m, PREG_SET_ORDER);
        foreach ($m as $match) {
            $ms = (int) ($match[1] !== '' ? $match[1] : $match[2]);
            if ($ms > 200) {
                $long[] = str_replace(dirname(__DIR__) . '/', '', $file->getPathname()) . ": {$match[0]}";
            }
        }
    }

    expect($long)->toBe([]);
});
