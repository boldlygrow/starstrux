# Contributing Guide

Starstrux is Boldly Grow's UI library. Its design is in [`docs/internal/design-spec.md`](docs/internal/design-spec.md), and the rules for components, pages and copy are in the skills under `.claude/skills/` (see `CLAUDE.md`). Read them before changing a component.

## Code Contributions

Work on a branch and open a pull request on GitHub. CI (`.github/workflows/tests.yml`) runs `composer test` on PHP 8.4 and 8.5, and `npm run test:browser`, on every pull request; fix anything it reports before asking for review. Check a visual change in both modes, with axe, before it merges (the design-review skill has the protocol).

## Browser Tests

`composer test` renders components and checks their markup. Behaviour (a menu that opens on Enter and closes on Escape, focus moving with the arrow keys, nothing the Content Security Policy refuses) needs a browser, so interactive components also have browser tests in `tests/Browser/`:

```bash
npm install
npx playwright install chromium   # once
npm run test:browser
```

`npm run test:browser` renders every fixture in `tests/Browser/fixtures/` through Testbench into a page with Starstrux's CSS, a strict Content Security Policy and Livewire's CSP build of Alpine (`tests/Browser/RenderFixturesTest.php`), builds the CSS with Tailwind, and runs the Playwright specs (`tests/Browser/*.spec.js`) against those pages. A spec opens its fixture with `openFixture()`, drives it with the keyboard and the pointer, and checks it with `expectAccessible()` in light and dark mode and `expectNoErrors()`, which fails on any error or policy refusal (`tests/Browser/support.js`). `STRUX_BROWSER_FIXTURE=<name> npm run browser:fixtures` renders one fixture.

Building an interactive component (a menu, a dialog, a picker): Starstrux uses no UI JavaScript library, so follow the recipe on the documentation's [Interactive components](docs/contributing/interactive-components.mdx) page. It follows the `blade-components` skill's "Interactive components: building on Alpine", which is the source of truth for agents, and covers the WAI-ARIA pattern to follow, how to register the Alpine component under the strict CSP, the top layer for anything that floats, what survives a Livewire morph, and the browser test to write.

## Documentation Screenshots

Each component's page in the documentation (`docs/components/`) shows it in light and dark mode, captured from the examples in its docblock. When a component's look changes, or its first example does, capture it again and commit the images with the change: `npm run docs:screenshots -- <page>` (one or more pages, by their file names in `docs/components/`; no names for all of them and the home page's picture, `docs/images/home/record-split.webp`, which takes about ten minutes). `bin/docs-screenshots.mjs` renders each page through Testbench (`tests/Browser/RenderScreenshotsTest.php`), captures it with Playwright, writes `docs/images/components/<page>-light.webp` and `-dark.webp`, and regenerates the reference. `tests/Browser/screenshots/config.php` says which examples a screenshot shows, how wide, in what pose (a menu open, a dialog shown), and which components draw nothing; `tests/DocsComponentsTest.php` fails while a component page has no screenshot and isn't listed there as drawing nothing.

## Local Development With a Consuming App

To work on the package alongside an app, check it out as a **sibling** of the app and symlink it into the app's `vendor/` directory, so edits reach the app's Vite build with no publish and no `composer update`:

```bash
# in the consuming app, after composer install
rm -rf vendor/boldlygrow/starstrux
ln -s ../../../starstrux vendor/boldlygrow/starstrux
```

The starter `vite.config.js` resolves the symlink's real path and allows it in `server.fs.allow`, so Vite serves the package's files.

**Re-create the symlink after any `composer install` or `composer update`.** Composer restores the real package directory and replaces the link. Keep the link manual, out of `post-install-cmd`, so CI never sees it.

### Handling `composer update` while the symlink is active

If the symlink is in place **and** the sibling checkout has uncommitted edits, `composer update` in the app asks:

```text
boldlygrow/starstrux has modified files:
M resources/css/...
Discard changes [y,n,v,d,s,?]?
```

Composer is following the symlink and offering to wipe your working tree. **Always answer `n`.** `y` or `d` deletes your uncommitted edits. Then remove the link (`rm vendor/boldlygrow/starstrux` removes the link only), run `composer update boldlygrow/starstrux`, and link it again. To avoid the prompt, commit your work in the sibling checkout before updating the app.

## Caching Problems

If a Blade component or class edit isn't showing up in the consuming app, the cause is almost always a stale cache. See the [Troubleshooting section in the README](README.md#troubleshooting--my-change-isnt-showing-up) for the full list of cache types and clear commands.

## Changelog

Release notes live in the root `CHANGELOG.md`, newest release first. The format follows [Keep a Changelog 2.0.0](https://keepachangelog.com/en/2.0.0/), with semantic versions and a **Breaking** category. Keep a Changelog keeps to six categories on purpose. We add **Breaking** because it's the first thing readers look for.

`CHANGELOG.md` is written by hand. In Claude Code, run `/changelog` (or `/changelog 0.2.0`) to draft the entries from the changelog parts of the merge commits since the last release (see [Commit Messages and Pull Requests](#commit-messages-and-pull-requests)). The skill in `.claude/skills/changelog/` follows the rules below. Nothing generates or commits the file automatically.

### Audience

This changelog is for the developers of the apps built on Starstrux. Describe what changed in the components, tokens, themes and entry files, and what an app has to change when it updates Starstrux, not how the package's code changed.

### Format

- Each release is an `h2` heading of the form `## [0.2.0] - 2027-01-31`, with a matching link reference at the bottom of the file. Pre-releases don't get headings. Their changes stay under `## [Unreleased]` until the release.
- Categories are `h3`, in this order: **Breaking**, **Added**, **Changed**, **Deprecated**, **Removed**, **Fixed**, **Security**. **Overview** goes first, and is for the first release or a release that needs a summary. Omit any category with nothing to report; do not write "none this release".
- **Breaking** lists every change that requires an app to do something when it updates, such as a renamed or removed component, prop, slot, or CSS token, a default that changes how existing markup renders, or a new requirement on the app, like a published entry file, a Tailwind source path, or a CSP rule. Each entry has a `**How:**` sub-bullet. List a breaking change once, under **Breaking**, even if it's also a removal.
- Deprecations, and removals that aren't breaking, go in their own categories. Do not bury them inside **Changed**, where nobody looking for them will find them.
- Every non-trivial entry carries a `**Why:**` sub-bullet explaining the reasoning, and a `**How:**` sub-bullet wherever an app has to change. This rationale is the point of the changelog. An entry that only restates the diff is not worth writing.
- Start each entry that has details with a short bold headline that says what changed (ex. `**Badges take a tone**`), and put the details, `**Why:**`, and `**How:**` in sub-bullets underneath. Keep each sub-bullet to one or two sentences so the headlines can be skimmed. A one-line entry with no details does not need the bold.
- Large releases may group entries under `h4` thematic subheads inside a category (ex. Forms, Filament Tables, Accessibility).

### Versions

- Versions are semantic versions, `MAJOR.MINOR.PATCH`, from `0.1.0`. Tags are the bare version, with no `v` prefix: `0.1.0`, and `0.2.0-rc.1` for a pre-release.
- Products pin a minor version (`~0.5.0`). Before `1.0.0`, a breaking change bumps the minor version and anything else the patch version. From `1.0.0`, a breaking change bumps the major version.

### What to Include

- Write for app developers, and describe each change relative to the last release. A change that a pre-release shipped and a later one changed or removed never reached a release, so describe only the final behavior.
- Read the diff, not just the changelog parts of the merge commits. A one-line change labeled `fix:` can change how every page renders.
- A changed default value is a behavior change, such as a prop's default or a token's value. List it under **Changed** with a `**How:**` sub-bullet for the apps it affects, or under **Breaking** if they must act. Check that the component, the tokens, the tests, and `docs/` all agree on the new default.
- Leave out changes that apps don't see, such as refactors, CI, tests, and skills, unless they change what apps can rely on (for example, a supported Laravel or Filament version, or a security fix).

### Releasing

1. Run `/changelog` and commit `CHANGELOG.md` as changes merge, so `## [Unreleased]` stays current.
2. **Release:** run `/changelog 0.2.0`. It renames `## [Unreleased]` to `## [0.2.0] - YYYY-MM-DD`, adds an empty `## [Unreleased]` above it, and adds `[0.2.0]: https://github.com/boldlygrow/starstrux/compare/0.1.0...0.2.0` to the link references. For the first release, use `https://github.com/boldlygrow/starstrux/releases/tag/0.1.0`. Merge `CHANGELOG.md` to `main` in its own pull request, with the version chip in `docs/docs.json` bumped in it (its label and its release link; `tests/DocsSiteTest.php` fails until it names the new version), then tag `0.2.0` on that merge commit and push the tag.
3. Publish the tag's section as its GitHub release notes: `gh release create 0.2.0 --verify-tag --title 0.2.0 --notes-file <the section>`. Mark a pre-release with `--prerelease`.
4. **Move the products to it.** A release reaches nobody until each product's lock is on it. Each one gets its own pull request, `chore(deps): update starstrux to 0.2.0`, that does the release's **Breaking** steps and runs the product's checks. A product whose `main` deploys itself is live on its test server once that merges.

In Claude Code, the `release` skill (`.claude/skills/release/`) takes a merged change through all four steps, and confirms each product's deploy.

## Commit Messages and Pull Requests

Git history is where this repository explains itself. Every commit message and every pull request description says what changed for the developers of the apps built on Starstrux, then what changed in the code and why, for engineers. Pull requests are merged with a merge commit and never squashed, and the merge commit carries the pull request's title and description, so the explanation stays in Git, where any tool can read it.

The `commit-message` skill in `.claude/skills/commit-message/` follows this section when Claude Code writes a message, and its `check_message.py` checks the format.

### The Shape of a Message

```text
feat(theme)!: move the accent into a default theme, themes/starstrux.css

Changelog:
- Breaking: The accent ramp is `accent-*`, declared by the theme the
  app imports after `index.css`. Import the package's
  `resources/css/themes/starstrux.css` after its `index.css` in
  `app.css`, or publish the starter files again with
  `--tag=strux-starter --force`.
- Added: `resources/css/themes/starstrux.css`, the default theme: the
  accent ramp and `--color-brand`, the logo colour.
- Removed: The `spacecadet` ramp, and `card-alert`'s
  `severity="spacecadet"`. Use `neutral` or `brand`.

Technical:
The accent and the brand colours were baked into the core tokens, in
`@theme inline`, which writes each value into the utilities. A product
couldn't change them without forking.

- `themes/starstrux.css` holds an `@theme` block with
  `--color-accent-50` to `-950` and `--color-brand`. Being `@theme`,
  not inline, it registers the names, so Tailwind generates their
  utilities, and the role tokens read the values through `var()`.
- `theme-tokens.css` no longer declares a brand colour, and the `ink`
  ramp moves to `@theme` so a theme's values reach its utilities.

Decisions:
- The theme declares its names in an `@theme` block rather than
  overriding core values from `:root`, so core holds no accent value to
  drift from the theme's.

Tests:
- `ThemeTest` checks that core declares no accent or brand values and
  holds the default theme to the spec's contrast targets in both modes.

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>
```

### Subject Line

- Use a Conventional Commits subject, `type(scope): summary`, in lowercase and at most 72 characters, that says what the change does.
- Add `!` before the colon when the change is breaking for this repository's changelog readers, as in `feat(workspace)!:`.
- A pull request's title becomes its merge commit's subject, so the same rules apply to the title.

### The Changelog Part

The message starts with a `Changelog:` line, and this part is written for the developers of the apps built on Starstrux: SiloStack first, then whatever comes next.

- Write one bullet for each change, and start it with its category: `Breaking`, `Added`, `Changed`, `Deprecated`, `Removed`, `Fixed`, or `Security`. List the bullets in that order. They're the categories of `CHANGELOG.md`, which is drafted from these bullets.
- Keep the sentences short and in the reader's words. Name what they'd search for, such as a page, button, or tab as it's labelled, a command, a route, or a setting.
- Say why when a reader would wonder. Every `Breaking` bullet says what the reader has to do.
- A changed default is a `Changed` bullet, or a `Breaking` one if readers have to act.
- When nothing changes for readers, write `- None.` and the reason, such as `- None. Test-only change.` Never leave this part out, so that a missing part is always a mistake.

### The Technical Part

After a blank line, a `Technical:` line starts the part written for an engineer who wasn't there.

- Open with a paragraph that says what was wrong or missing, and what the change does about it.
- Then write one bullet for each area that changed, such as a migration, the models, the API, the pages, the jobs, the seeders, or the config. Name the files, classes, methods, migrations, routes, permissions, config keys, environment variables, and messages, so that `git log --grep` and `git log -S` find them.
- Explain what the diff doesn't show: an edge case, an ordering constraint, or why the simpler approach doesn't work.
- Add these labelled parts afterward, in this order, only when they have something to say:
  - `Decisions:` lists each choice that was made and its reason, including the alternative that lost.
  - `Left in place:` lists what a reader would expect this change to touch but it doesn't, and why.
  - `Tests:` lists the tests that were added or changed, and what each one proves.

### Formatting

- Wrap the body at 72 characters, and indent a bullet's continuation lines by two spaces. A single word that's longer, such as a file path, can run over.
- Put code names in backticks, and use no other Markdown: no headings, bold, links, tables, images, checkboxes, or HTML.
- Never start a line with `#`. Git deletes those lines whenever a message is edited, for example by `git commit --amend` or `git rebase -i`.
- Describe the code and the reasons for it. Leave out who decided, which session or tool found something, the pull request's place in a stack, and how many tests passed. Those belong in the pull request's checklist comment.
- Refer to another change by its subject line, not by its pull request number. The merge commit already names its pull request.
- Trailers such as `Co-Authored-By:` go last, after a blank line.

### Pull Requests

- The description is the merge commit's body, in the same two parts, covering the whole pull request. For a pull request with one commit, it's that commit's body. Whatever the description says at merge time is written into Git, so when review changes the pull request, update the description before it merges.
- Everything a reviewer needs that doesn't belong in Git goes in the first comment, headed **Merge Checklist**: what the pull request depends on, what was tested and how the results compare with `main`, what changed since it was opened, and the before-merge and after-merge checklists.
- Fix what review finds in a new commit with its own message. Its changelog part is often `- None.`, because the description already says what the pull request does as a whole.
- A maintainer merges every pull request. The repository's settings under **Settings › General › Pull Requests**:
  - **Allow merge commits**, with the default message set to **Pull request title and description**.
  - **Allow squash merging** and **Allow rebase merging** off. A squashed pull request makes the next one in its stack conflict, and the merge commit already carries the explanation.

### Reading the History

- `git log --first-parent main` shows one explained entry for each pull request.
- `git log` shows every commit, and `git blame` leads to the commit that wrote a line.
- `git log --first-parent --grep='^- Breaking:' <tag>..main` lists the breaking changes since a release.
