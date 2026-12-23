---
name: changelog
description: Draft or update CHANGELOG.md for the next release or pre-release (release candidate) of the repository it's run in, Starstrux or a product built on it, in the Keep a Changelog style, audience and version scheme that its CONTRIBUTING.md sets. Use when asked to write release notes, update the changelog, prepare a release or pre-release, or choose the next version.
argument-hint: "[version]"
---

# Changelog

Draft the next `CHANGELOG.md` entry from the changes since the last release. The rules are in the repository's own `CONTRIBUTING.md` under **Changelog**: who reads this changelog, its format and categories, the version scheme and tag format, what to include, and the release steps. Read that section first and follow it; where it and this skill differ, it wins. This skill only adds the procedure.

If `CONTRIBUTING.md` has no **Changelog** section, ask the user who the changelog is for and which version scheme to use. Until they answer, follow [Keep a Changelog 2.0.0](https://keepachangelog.com/en/2.0.0/) with a **Breaking** category first, and semantic versions tagged with the bare version (`1.2.0`, `1.2.0-rc.1`).

`CHANGELOG.md` is written by hand. Nothing regenerates or commits it automatically, and a release's section becomes its GitHub release notes.

If the user gave a version (`$ARGUMENTS`), use it. Otherwise, propose one in step 3.

## 1. Gather the changes

- Find the last **release** tag, in the tag format `CONTRIBUTING.md` gives. Pre-releases have a hyphen (`-rc.1`), and git's version sort puts `1.2.0-rc.1` above `1.2.0`, so filter them out rather than trust the order: `git tag --list --sort=-v:refname | grep -v -- - | head -1`. If the release tags themselves have hyphens, filter on the pre-release suffix instead. If there's no release tag, this is the first release, so compare with the first commit.
- List the pre-release tags since that release with `git tag --list '*-*' --merged HEAD --no-merged <release tag> --sort=-v:refname`. They tell you what testers have already seen, but they aren't release boundaries.
- Read the changelog part of each merge since the release tag with `git log --first-parent --format='%h %s%n%n%b' <release tag>..HEAD`. Each merge commit carries its pull request's description: a `Changelog:` part written for this changelog's readers, with one tagged bullet per change, and a `Technical:` part that usually explains why (see **Commit Messages and Pull Requests** in `CONTRIBUTING.md`, and the commit-message skill). Skip `- None.` bullets.
- A merge commit with no `Changelog:` part predates that format. For each one, read its pull request's commits with `git log <merge>^1..<merge>^2` and its diff with `git diff <merge>^1 <merge>`.
- Read the diff, not just the changelog parts: `git diff --stat <release tag>`, then the diff of every file that this changelog's readers would notice (ex. the components, CSS, stubs and config of a library; the application code, config, routes and migrations of an app). Check `git status` for uncommitted work that is part of the release.
- Read the existing `## [Unreleased]` section. Keep its entries, correct any that the diff contradicts, and add what's missing.

The changelog parts are the first source. Each one was written with its change and reviewed with its pull request. They can still be wrong or incomplete, and a later pull request can change what an earlier one did, so check each one against the diff.

## 2. Classify each change

Compare each change with the behaviour at the last release, not with the pre-releases in between. Start from each bullet's tag, and check it against these rules, since its author may have filed it under the wrong category.

- Leave out anything that was added and then changed or removed since the last release, even if a pre-release shipped it. Pre-releases are for testing, so only the final behaviour is part of the release.
- Put every change that requires readers to do something before or after they upgrade under **Breaking**, with a `**How:**` sub-bullet. A removal, or a renamed command, route, setting, config key, component, prop or token that readers rely on, is a breaking change. List it once, under **Breaking**.
- Treat a changed default value as a behaviour change. Put it under **Changed** with a `**How:**` sub-bullet for the readers it affects, or under **Breaking** if they must act. Then find every place that sets the default (the config file, `env()` and `??` fallbacks, and the tests) and every place that documents it (config docblocks, `README.md`, `docs/`, and messages). Report any that disagree instead of writing around them.
- Leave out what `CONTRIBUTING.md` says this changelog's readers don't need, such as CI, lint fixes, and test refactors.

## 3. Choose the version

Use the scheme that `CONTRIBUTING.md` gives, and its rules for what bumps what. Without rules of its own, these are the two common schemes:

- **Semantic versions**, `MAJOR.MINOR.PATCH`. Before `1.0.0`, any **Breaking** entry bumps the minor version (`0.2.0` → `0.3.0`) and anything else the patch version (`0.2.0` → `0.2.1`). From `1.0.0`, a **Breaking** entry bumps the major version, an **Added** or **Deprecated** entry the minor version, and anything else the patch version.
- **Calendar versions**, `YY.MM.PATCH` (ex. `27.01.0`). Use the year and month of the day the release will be tagged. `PATCH` is `0` for the first release that month, and otherwise one more than the highest that month. Breaking changes don't change the version; they go under **Breaking**.

A pre-release uses the version it will ship as, plus `-rc.N`, where `N` is one more than the highest existing pre-release for that version (ex. `0.3.0-rc.1`, then `0.3.0-rc.2`). With calendar versions, a cycle that moves into a new month starts again with the new month's version.

Say which version you propose and why.

## 4. Write the entry

- **For a pre-release, or between releases,** keep every entry under `## [Unreleased]`, unless `CONTRIBUTING.md` gives pre-releases headings of their own. Without its own heading, a pre-release's release notes are the whole Unreleased section.
- **For a release,** rename `## [Unreleased]` to `## [<version>] - YYYY-MM-DD` with today's date, and add an empty `## [Unreleased]` heading above it for the next cycle. In Starstrux, also bump the version chip in `docs/docs.json` (its label and its release link) in the same change; `tests/DocsSiteTest.php` fails until you do.
- Follow the **Format** rules in `CONTRIBUTING.md`, and use the entries that it names as examples.
- Expand the changelog bullets into entries. The bullets are short on purpose, and an entry needs its headline, details, `**Why:**`, and `**How:**`. The `Technical:` and `Decisions:` parts of the same merge commit usually say why. Merge bullets from several pull requests into one entry when they describe one change.
- Name what readers would search for: the commands, routes, settings, config keys, and environment variables of an app, or the components, props, tokens and files of a library.

## 5. Update the links

The link references at the bottom of `CHANGELOG.md` go newest first, in the form that the **Releasing** steps in `CONTRIBUTING.md` give. If they give none, use the repository's address (`gh repo view --json url --jq .url`) and its default branch:

- A release is `[<version>]: <repository>/compare/<previous release tag>...<tag>`, or `<repository>/releases/tag/<tag>` for the first one.
- Keep `[Unreleased]: <repository>/compare/<latest release tag>...main` first, or `<repository>/commits/main` before the first release.

For example, `[0.2.0]: https://github.com/boldlygrow/starstrux/compare/0.1.0...0.2.0`.

## 6. Check and report

- Read the section on its own, as its release notes will be read. If `CONTRIBUTING.md` names a script that extracts the release notes (ex. `sh .github/scripts/changelog-notes.sh <tag> && cat release_notes.md`), preview them with it.
- Don't commit, tag, or push unless the user asks. Tags follow the format in `CONTRIBUTING.md`. A release tag goes on the commit that has its `CHANGELOG.md` section; the **Releasing** steps say whether that commit reaches `main` through a pull request first, and how the GitHub release is created.
- Report the version and why, anything that you left out and why, and any inconsistencies that you found.
