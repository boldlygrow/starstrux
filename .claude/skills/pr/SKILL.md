---
name: pr
description: Take one change from the working tree to a pull request that's ready for review, in one go, in Starstrux or any product built on it. It works out why the change was made (asking the user when it can't tell), checks the change against the repository's docs and rules and finishes what's missing, runs the checks its CONTRIBUTING.md names, writes the commit message and its changelog part in the repository's format, branches, commits, pushes, opens the pull request with its description, Merge Checklist comment, and any milestone and labels CONTRIBUTING.md asks for, and sees the checks through. In a product, it also makes sure the product is on Starstrux's newest release. Use it when the user types /pr, or asks to "open a PR for this", "PR this", "get this ready for review", or "commit, push and open a PR" for a change they made. Use it again on a branch whose pull request is already open, to push review fixes and update it. For work that covers more than one logic change, use pr-stack instead.
argument-hint: "[why you made the change, or anything else the PR should say]"
---

# PR

The user has made a change, often a small one in their own checkout, and wants it in front of them as a pull request that's ready to review, without doing the branch, commit, push, description and checklist by hand. Invoking this skill is their go-ahead to branch, commit, push and open the pull request. Merging stays with a person.

`$ARGUMENTS`, when given, is the user's own account of why they made the change or what the pull request should say. It outranks anything you infer.

The repository's `CONTRIBUTING.md` holds its rules: the commit and pull request format, the checks to run, labels and milestones, docs, and how pull requests merge. Where a step below says "if `CONTRIBUTING.md` says…" and it doesn't, do what the step names instead. `main` below means the repository's default branch.

## 1. Find the change

- Run `git status` in the repositories the conversation touched, then `git fetch`, and collect everything that's part of the change: staged and unstaged edits, untracked files that belong to it, and commits on the current branch that aren't on `origin/main`.
- Leave alone whatever isn't part of it. If you can't tell whether a file belongs, ask (see step 2).
- One logic change is what a reviewer can describe in one sentence, together with its tests, docs and config. If the work covers more than that, say how you'd split it, and use the pr-stack skill.
- If the current branch already has an open pull request (`gh pr view --json number,state`), this is an update: go to **Updating an open pull request**.

## 2. Work out why

The why is the part of the message that only someone who was there can write. Look for it in this order:

1. `$ARGUMENTS` and the conversation: a failing check, an issue, a bug the user described, a decision made earlier.
2. The diff and the code around it; `git log -S` and `git blame` on the lines it changes; linked issues; the repository's docs.
3. For a dependency change, also the security advisories (`composer audit`, `npm audit`), the dependency's release notes, and why the old constraint was what it was.

If you can't state the reason in a sentence you'd defend, ask the user before writing anything. Ask once, with AskUserQuestion, offering the two or three likeliest reasons you found as options. Put every other open question in the same call.

## 3. Check the change against the repository, and finish it

A change is ready for review when nothing in the repository contradicts it and nothing it needs is missing.

- Read `CLAUDE.md` and `CONTRIBUTING.md` for rules this kind of change sets off (ex. a new component needs its docblock and a render test; a new API route follows the path rules and needs a feature test that names its URI). In a product, the Starstrux skills its `CLAUDE.md` points to count as its rules too.
- Search for what the change touches (identifiers, config keys, variables, versions, routes, defaults, wording) in docs, comments, docblocks, `README.md`, tests and skills. Update anything that still describes the old behaviour, in the same change.
- When the change looks wrong by the repository's own rules, correct it, and say in the report what you changed from the user's edit and why. When it's a judgment call rather than a clear rule, put it in step 2's question instead.
- Keep the pull request to its one change. List anything else you find as a follow-up, and offer to file it as an issue.

## 4. Test it

- Run the checks `CONTRIBUTING.md` names for a change: its tests, the formatter, static analysis, and the frontend build, whichever it has (ex. `composer test`, `composer test:static`, `npm run build`). If it names none, run the `composer.json` and `package.json` scripts for those, and say which you ran.
- When a test fails, run it on `origin/main` before blaming the change. A failure that's already on `main` goes in the Merge Checklist by name, not in this pull request.
- Keep what ran and the results for the Merge Checklist's **Testing** line.

## 5. Docs

When the change alters what this repository's changelog readers see or do, and the repository keeps docs for them (`CONTRIBUTING.md` says where, often `docs/`), update the page in the same pull request. Otherwise the Merge Checklist says **Docs.** None, and why.

## 6. Write the message

Use the commit-message skill: write the changelog part, then the technical part, and run its checker until it passes. Leave `CHANGELOG.md` alone unless `CONTRIBUTING.md` says pull requests edit it: the changelog skill drafts it from the merge commits.

Then reread the message against the final diff, because it goes into Git for good.

## 7. Branch, commit, push

- Name the branch as `CONTRIBUTING.md` says, or else `<type>/<short-slug>` after the subject, such as `chore/filament-tables-5-12`. Branch from `origin/main` with `git switch -c <branch> origin/main`. If the checkout has commits that aren't on `origin/main` and aren't part of this change, ask.
- Stage only the change's files, by path.
- Commit with the user's own Git identity and signing setup: `git commit --cleanup=whitespace -F <message file>`. Don't override them with `-c` options.
- Push with `git push -u origin <branch>`.
- Leave the checkout on the new branch, and say so in the report.

## 8. Open the pull request

1. **Milestone and labels.** If `CONTRIBUTING.md` has rules for them, follow them, choosing from the open milestones (`gh api repos/{owner}/{repo}/milestones --jq '.[].title'`) and the existing labels (`gh label list`); for example, the milestone of the release the change ships in, one `type-` label, one or two area labels, and a `breaking-` label only where it fits. If it has none, set none, even where GitHub's default labels exist, and don't create any.
2. **Description.** For a one-commit pull request, the commit's body; otherwise a body for the whole pull request. End it with the session's attribution line for pull request descriptions. Run the checker with `--description --title`.
3. **Open it,** adding `--milestone` and `--label` only when step 1 chose them:

   ```bash
   gh pr create --base main --head <branch> --title "<subject>" --body-file <description file> \
     --milestone "<milestone>" --label "<label>" --label "<label>"
   ```

4. **Merge Checklist.** Write it from the commit-message skill's template, and post it straight away, so it's the first comment: `gh pr comment <number> --body-file <checklist file>`. Under **Before Merge**, tick what you've confirmed, and leave open only what a person has to do, such as checking a page in a browser.

## 9. See the checks through

The pull request isn't ready for review while its checks are red because of this change.

- Run `gh pr checks <number> --watch --fail-fast` with `run_in_background`, and carry on when it finishes. For a failed check, read its log with `gh run view <run id> --log-failed`.
- If the change caused a failure, fix it in a new commit with its own message, push, and wait again. If the fix changes what the pull request does, update the description too.
- If the same check fails on `main`, name it in the Merge Checklist's **Testing** line, update the comment, and tell the user.
- If no checks run on the pull request (the repository has no workflows for it, or they're turned off), step 4's local run is the gate: say so on the **Testing** line.

## 10. Keep the product on Starstrux's newest release

Skip this step in Starstrux itself, and in a repository that doesn't require `boldlygrow/starstrux`. A product follows Starstrux's tagged releases, never a branch. Each pull request checks that nothing newer is out:

```bash
gh release list --repo boldlygrow/starstrux --exclude-pre-releases --limit 1   # the newest release
composer show --locked boldlygrow/starstrux | grep '^versions'                     # the one main's lock is on
```

`composer outdated boldlygrow/starstrux` answers both at once, given the token below.

- If `main`'s lock is on the newest release, or an open pull request already moves to it (`gh pr list --search "starstrux in:title"`), there's nothing to do.
- If the product is behind, or on a branch such as `dev-main`, tell the user, and open a separate pull request for the upgrade rather than folding it into this one. Follow the product's `CONTRIBUTING.md` where it says how to upgrade Starstrux; otherwise:
  - Branch from `main` and run `composer update boldlygrow/starstrux`. While Starstrux's repository is private, give Composer a token for the run: `COMPOSER_AUTH="{\"github-oauth\":{\"github.com\":\"$(gh auth token)\"}}" composer update boldlygrow/starstrux`.
  - Before `1.0.0` a new minor version is breaking, so `composer update` alone stays on the old minor: raise the constraint first, with the same token (`composer require boldlygrow/starstrux:^0.6` to move from `^0.5`).
  - A product whose `vendor/boldlygrow/starstrux` was cloned from the old SHA-256 repository (`boldlygrow/starstrux-ui`) can't fetch from `boldlygrow/starstrux`: Git stops with "mismatched algorithms". Delete `vendor/boldlygrow/starstrux` and install again. A product's CI or merge tooling that keeps a clone needs the same fresh clone once.
  - Follow each `**How:**` in the **Breaking** entries of every release in between, in their release notes (`gh release view <tag> --repo boldlygrow/starstrux`) or in `vendor/boldlygrow/starstrux/CHANGELOG.md` after the update.
  - Remove any workaround in the product that the release makes unnecessary.
  - The product reads its skills from `vendor/boldlygrow/starstrux/.claude/skills/`, so the upgrade brings the release's skills with it. Update anything in the product's `CLAUDE.md` or docs that restates a rule the release changed.
  - Run the full checks.
- If the release changes how pages look, run the whole-app render (optometrist, "Whole-app render") and the surface scan (design-review, "The surface scan") before and after, over the product's page list, in both modes, and show the user before the upgrade merges.

## 11. Report

Keep it short, since the review happens on GitHub. Give:

- The pull request link, its title, its milestone and labels if it has any, and the branch the checkout is on now.
- What you changed beyond the user's edit, and why.
- The result of the checks, and what's still unticked on the Merge Checklist.
- Whether the product is on Starstrux's newest release, and the upgrade pull request if you opened one.
- Follow-ups, with an offer to file them as issues.

## Updating an open pull request

1. Do steps 2 to 4 for the new part.
2. Commit it with its own message. Its changelog part is often `- None.`, because the description covers the pull request as a whole.
3. Push. Then update the description and the Merge Checklist comment as the commit-message skill describes, reading the live description first. Add a **Changed since it was opened** line to the checklist.
4. Do steps 9 to 11.
