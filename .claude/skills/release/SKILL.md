---
name: release
description: Take a finished change all the way to the people who use it. Release Starstrux, move every product built on it to the new release, merge, and confirm that each deploy worked. Use it when someone says "release Starstrux", "cut 0.8.4", "update the apps", "upgrade Starstrux", "get this fix into the apps", "ship it everywhere", "deploy this", or "is it deployed", and when the pr skill finds a product behind Starstrux's newest release. It can start at any step, such as upgrading one product, or checking a deploy. It doesn't write release notes (changelog), messages (commit-message) or pull requests (pr); it says when each one runs.
argument-hint: "[version, product, or what to ship]"
---

# Release

A fix reaches people in four steps: it merges to Starstrux's `main`, a Starstrux release carries it, each product moves to that release, and the product's merge to `main` deploys it. Nothing skips a step: products follow Starstrux's tags, never a branch, and nobody deploys a branch by hand.

The repository's `CONTRIBUTING.md` holds its own facts: its checks, its version scheme, how it deploys and where to. This skill holds the order and the traps. In Starstrux the paths below are the repository's; a product reads this skill from `vendor/boldlygrow/starstrux/.claude/skills/release/`.

## What needs the user's word

- **Merging.** A person merges, or names the pull requests or the outcome they want merged ("fix it, merge, and update the apps" covers the fix, its release, and the upgrades, and nothing else that happens to be open).
- **Someone else's open work.** Another session or person may be releasing too. Look first (step 1), and leave their branches alone unless the user asks.
- **Rewriting `main`, and production.** Never force-push `main`. A product's own versioned release is a separate decision from its test server's deploy.

## 1. See where things stand

```bash
git fetch origin --tags
gh release list --repo boldlygrow/starstrux --exclude-pre-releases --limit 1   # the newest release
git log --first-parent --oneline <that tag>..origin/main                      # merged, not released
gh pr list --repo boldlygrow/starstrux                                        # in flight
```

For each product, read its lock on `main` (not in a checkout, which may be old) and look for an upgrade pull request that's already open:

```bash
git show origin/main:<path>/composer.lock | grep -A1 '"name": "boldlygrow/starstrux"'
gh pr list --repo <owner>/<product> --search "starstrux in:title"
```

**A bug seen in a product may already be fixed.** Compare the product's version with the newest release, and reproduce the bug on both, before writing a fix. When the newest release fixes it, the work is the upgrade.

## 2. Release Starstrux

Only from a `main` whose checks pass.

1. Write the section with the changelog skill, bump the version chip in `docs/docs.json`, and open it as its own pull request, `docs(changelog): release <version>`.
2. When its checks pass and it's merged, tag the merge commit and publish:

   ```bash
   git fetch origin
   git tag -a <version> -m <version> origin/main && git push origin <version>
   gh release create <version> --verify-tag --title <version> --notes-file <the section>
   ```

   Check first that `origin/main` is still that merge commit (`git log -1 origin/main`): anything merged after it isn't in the notes.

Batch fixes that are ready together into one release: each release costs an upgrade in every product. A fix found while upgrading a product goes back to Starstrux and into a new release, never into the product as a workaround.

## 3. Upgrade each product

One pull request per product, `chore(deps): update starstrux to <version>`. If an upgrade pull request is open, move it to the newest release instead of opening another, and keep what its checklist already proves.

1. **Work in a worktree on the main disk,** such as `~/code/starstrux-<version>/<product>`, not in `/tmp`: `/tmp` is small and shared by every session, and a product's `vendor/` and `node_modules/` fill it.
2. **Read every section between the two versions** in Starstrux's `CHANGELOG.md`. Do each **How** under **Breaking**, and the ones under **Changed** that apply. Remove any workaround the release makes unnecessary.
3. **Move the constraint and the lock.** Before `1.0.0` a new minor version is breaking, so `^0.7` doesn't reach `0.8`: change it in `composer.json` first. Then:

   ```bash
   composer update boldlygrow/starstrux
   git diff composer.lock      # Starstrux alone moves
   ```

   - Starstrux is public, so Composer needs no GitHub login for it. If GitHub limits anonymous requests, give it a token for that run only: `COMPOSER_AUTH="{\"github-oauth\":{\"github.com\":\"$(gh auth token)\"}}" composer update boldlygrow/starstrux`.
   - If Composer refuses because this computer's PHP is newer than a locked package allows, add `--ignore-platform-req=php`. Don't update the other package to get past it.
   - A path package inside the product (`packages/…`) takes its version from the branch name, so the lock may change its `version` too. Put that line back.
   - "mismatched algorithms" means `vendor/boldlygrow/starstrux` was cloned from the old SHA-256 repository. Delete that folder and install again, in CI's clone too.
4. **Check what the product adds around Starstrux,** which Starstrux's own tests don't cover: its layout, its rails and any drawer of its own, and any prop it passes that a new default would otherwise handle.
5. **Run the product's checks** as its `CONTRIBUTING.md` gives them, on a test database of its own when another session may be using the shared one. When a test fails, run it with the version `main` has too: a failure that's there already goes in the Merge Checklist. A failure that isn't may be a test reading Starstrux's old markup, or a real fault, so read each one.
6. **Look at it** when the release changes how pages look: the whole-app render (optometrist) and the surface scan (design-review), before and after, at 1440px and at 390px, in both modes. Scroll a long page to its last button on a tablet and a phone. Emulators have no browser toolbar, so list a check on a real device in the Merge Checklist.
7. **Open it with the pr skill.** Its changelog part says what the product's own readers will notice, not what Starstrux changed.

Update anything in the product's `CLAUDE.md` or docs that restates a rule the release changed.

## 4. Merge

- Check that the pull request is still at the commit you tested, and that its checks pass. If a check can't run, the local run is the gate, and the Merge Checklist says so.
- If `main` has moved, merge it into the branch and run the checks again on the result.
- Merge with a merge commit that carries the pull request's title and description, never a squash or a rebase. Confirm that the repository does that by default, because a merge commit's message can't be corrected later:

  ```bash
  gh api repos/<owner>/<repo> --jq '{merge_commit_title,merge_commit_message,allow_squash_merge,allow_rebase_merge}'
  # PR_TITLE, PR_BODY, false, false. Otherwise pass --subject "<title> (#<n>)" --body-file <description>
  gh pr merge <n> --merge --match-head-commit <sha you tested>
  ```

- Do what the product's docs ask for after a lock file changes on `main`, such as publishing a new test record.

## 5. Deploy, and confirm it

Merging to a product's `main` is its deploy to the test server, when the product has a deploy workflow (`.github/workflows/deploy-*.yml` on `main`). There's no command to run. Production is the product's own versioned release, by its `CONTRIBUTING.md`.

```bash
gh run list --workflow <the deploy workflow> --branch main --limit 3
gh run watch <run id> --exit-status
```

- Match the run's commit to the merge commit. A newer commit replaces a deploy that's still waiting, so a cancelled run followed by a newer green one is fine.
- The deploy checks `/up` and goes back to the previous version when the app doesn't answer, so a red run means the test server still has the old version. Read it with `gh run view <id> --log-failed`.
- To deploy `main` again, run the workflow by hand: `gh workflow run <the deploy workflow> --ref main`. To go back, run an earlier commit's deploy again (`gh run rerun <id>`), then revert the change on `main`, or the next merge brings it back.
- Never copy a deploy key, or log in to the server, to get past a failed deploy. Fix the workflow or tell the user.
- **No deploy workflow on `main`** means merging deploys nothing. Say so, rather than report the change as live.

## 6. Clean up and report

- Remove the worktrees, databases and servers you made (`git worktree remove`, then `git worktree prune`). Leave everyone else's.
- Report a row per product: the version it was on, the version it's on, its pull request, and whether it's deployed, merged but not deployed, or waiting, and on what. Then what a person still has to check on a real device.
