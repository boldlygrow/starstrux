<?php

/*
 * The design lint (.claude/skills/design-review/scripts/design-lint.py), run on fixtures in tests/fixtures/design-lint/.
 */

/** The line numbers of one rule's findings in a fixture */
function designLintLines(string $fixture, string $rule): array
{
    $lint = dirname(__DIR__) . '/.claude/skills/design-review/scripts/design-lint.py';
    exec('python3 ' . escapeshellarg($lint) . ' ' . escapeshellarg(__DIR__ . "/fixtures/design-lint/$fixture") . ' 2>&1', $output);
    preg_match_all('/^\s+(\d+)\s+\w+\s+' . preg_quote($rule, '/') . '\b/m', implode("\n", $output), $m);

    return array_map('intval', $m[1]);
}

it('passes a filled button that confirms an inline confirmation or submits a form, Approve included, and flags the rest', function () {
    $lines = file(__DIR__ . '/fixtures/design-lint/filled-buttons.blade.php');
    // Each flagged button is on the line after its "flagged" comment
    $expected = [];
    foreach ($lines as $i => $line) {
        if (str_contains($line, 'flagged:')) {
            $expected[] = $i + 2;
        }
    }

    expect($expected)->toHaveCount(3)
        ->and(designLintLines('filled-buttons.blade.php', 'filled-button'))->toBe($expected);
});

it('flags a form whose submit button sits at its end, and passes one whose buttons are in the page header or a modal footer', function () {
    $lines = file(__DIR__ . '/fixtures/design-lint/form-buttons.blade.php');
    $expected = [];
    foreach ($lines as $i => $line) {
        if (str_contains($line, 'flagged:')) {
            $expected[] = $i + 2;
        }
    }

    expect($expected)->toHaveCount(3)
        ->and(designLintLines('form-buttons.blade.php', 'form-buttons-at-end'))->toBe($expected);
});
