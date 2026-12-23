<?php

/*
 * The documentation site (docs/, on Mintlify) shows the newest release as a chip in its top bar: a link in
 * docs/docs.json's navbar.links, labelled with the version and pointing at its release tag. These tests hold the chip
 * to the newest release in CHANGELOG.md, so a release's changelog pull request fails until the chip is bumped with it,
 * and check that the logo and favicon docs.json names, and every image a page shows, are there.
 */

/** @return array<string, mixed> docs/docs.json, decoded */
function docsSiteConfig(): array
{
    return json_decode((string) file_get_contents(dirname(__DIR__) . '/docs/docs.json'), true, flags: JSON_THROW_ON_ERROR);
}

it('shows the newest release in the top bar', function () {
    $changelog = (string) file_get_contents(dirname(__DIR__) . '/CHANGELOG.md');
    expect(preg_match('/^## \[(\d+\.\d+\.\d+)\]/m', $changelog, $match))->toBe(1, 'CHANGELOG.md has no release heading.');
    $newest = $match[1];

    $chips = array_values(array_filter(
        docsSiteConfig()['navbar']['links'] ?? [],
        fn (array $link): bool => str_contains($link['href'] ?? '', '/releases/tag/'),
    ));

    expect($chips)->toHaveCount(1, 'docs/docs.json should have one version chip: a navbar link to a release tag.');
    expect($chips[0]['label'] ?? null)->toBe($newest, "The version chip in docs/docs.json isn't the newest release in CHANGELOG.md, {$newest}. Bump its label and its link with the release.");
    expect($chips[0]['href'])->toBe("https://github.com/boldlygrow/starstrux/releases/tag/{$newest}");
});

it('has the logo and favicon files it names', function () {
    $config = docsSiteConfig();
    $paths = [...array_values((array) ($config['logo'] ?? [])), ...(array) ($config['favicon'] ?? [])];

    expect($paths)->not->toBeEmpty();
    foreach ($paths as $path) {
        expect(dirname(__DIR__) . '/docs' . $path)->toBeFile();
    }
});

it('has every image its pages show', function () {
    $docs = dirname(__DIR__) . '/docs';
    $missing = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($docs, FilesystemIterator::SKIP_DOTS)) as $file) {
        if (! str_ends_with($file->getFilename(), '.mdx')) {
            continue;
        }
        // Images the page shows, not ones in its code examples.
        $mdx = preg_replace('/^(`{3,}).*?^\1\s*$/ms', '', (string) file_get_contents($file->getPathname()));
        preg_match_all('#src="(/images/[^"]+)"#', $mdx, $m);
        foreach ($m[1] as $src) {
            if (! is_file($docs . $src)) {
                $missing[] = substr($file->getPathname(), strlen($docs) + 1) . ': ' . $src;
            }
        }
    }

    expect($missing)->toBe([], 'These images are shown but missing (npm run docs:screenshots draws the screenshots).');
});
