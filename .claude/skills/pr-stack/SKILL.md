---
name: pr-stack
description: Land a big effort as a sequence of small, reviewable pull requests, each with a long description and before-merge and after-merge checklists, plus a stated merge order, in Starstrux or any product built on it, and across both when an effort spans them. Use this whenever a large change, a pile of uncommitted work, a long-lived branch, or a set of stashes is ready to land, and whenever the user says things like "split this up", "open the PRs", "ship this", "what's the merge order", or "bring this in". Use it when checking on a series that's already open, and even for a plain "commit this" when the diff covers more than one logic change.
---

# PR stack

Do a big piece of work in one go, then land it as many small pull requests that a person can review and merge one at a time, in a stated order. The big effort keeps the design coherent. The small pull requests keep each review short enough to be real, and make any one decision easy to revert.

Each repository's `CONTRIBUTING.md` holds its rules: the commit and pull request format, the checks to run, labels and milestones, and how pull requests merge. `main` below means a repository's default branch.

## 1. Build the whole thing first

Work across as many repositories as the effort needs, and don't stop to open pull requests along the way unless asked. Raise design decisions as they come up. When the user says "grill me", interview them with concrete questions, a few decisions at a time, each with a recommendation and the reason for it.

Build in worktrees under the session scratchpad, named for what they contain. The user's own checkout can have uncommitted work and stashes, so leave it alone unless they ask you to change it.

## 2. Propose the split

Before you create a branch, show a list with one entry per pull request: its repository, its conventional title, what it contains, and what it depends on. Wait for the user's go, since reshaping the split is cheap here and expensive afterwards.

Split by logic change, at the level of a single `feat` or `fix`. A reviewer should be able to say what the pull request does in one sentence.

- Keep a change with its tests, migration, docs, and seed data. A reviewer needs them together, and `main` should still work after each pull request.
- Give unrelated fixes found along the way their own pull requests, even small ones. They're the easiest to approve and shouldn't wait on the feature.
- Put a dependency update in its own pull request, before the code that needs it. When a product's change needs a Starstrux change, the Starstrux pull request goes first, and the product's upgrade waits for the Starstrux release that ships it (the pr skill's step 10).
- Prefer branching from `main`. Stack one pull request on another's branch when they'd otherwise conflict, as dependency updates do in `composer.lock`.

## 3. Build each branch and verify it

Build each branch from `origin/main`, or from the branch it stacks on, and bring over only that pull request's part of the work.

Run the checks `CONTRIBUTING.md` names on each branch (ex. the full test suite, static analysis, the frontend build and the formatter; if it names none, the `composer.json` and `package.json` scripts for those). A suite that already fails on `main` is no reason to skip this: compare against a baseline from `main`, and report new failures by name. Say what you ran and what the numbers were, including anything that stays unproven until it runs on real infrastructure.

### Testing in a worktree

- Copy `vendor`, `node_modules`, the built assets (ex. `public/build`) and `.env` from a working checkout, or install and build in the worktree (`composer install`, `npm ci`, `npm run build`). A symlinked `vendor` resolves autoload back to the original checkout, so it tests the wrong code.
- Run `composer install --no-interaction` when `composer.lock` differs from the copied `vendor`.
- A tool that loads packages from `node_modules` needs `node_modules` in the worktree (ex. Pint's Blade rule loads Prettier from it).

## 4. Commit and open, on go

Commit, push, and open only after the user says go.

Set the milestone and labels that `CONTRIBUTING.md` asks for, as the pr skill's step 8 describes; if it asks for none, set none. Commit messages and pull request descriptions end with the attribution lines the session specifies.

Write every commit message, pull request title, description, and Merge Checklist comment with the commit-message skill.

- The description becomes the merge commit message, so it has only the changelog part and the technical part for the whole pull request.
- Everything else a reviewer needs goes in the Merge Checklist comment, posted right after opening: what the pull request depends on and its place in the stack, testing against the baseline on `main`, the docs, and the before-merge and after-merge checklists.

How the stack merges depends on the repository's merge method, which `CONTRIBUTING.md` gives. If it doesn't, read the settings with `gh repo view --json mergeCommitAllowed,squashMergeAllowed,rebaseMergeAllowed,deleteBranchOnMerge`, and ask the user when more than one method is allowed.

- **Merge commits** (the commit-message format's own method): a stack merges in order without conflicts.
- **Squash or rebase merges:** the pull request above one that merged now holds commits that `main` has under new IDs, so it conflicts. Before it merges, rebase it onto `main` with `git rebase --onto origin/main <old base branch> <branch>` and force-push it with `--force-with-lease`. Put that step in its After Merge list.
- **Deleting head branches on merge:** GitHub retargets the next pull request to `main` when its base branch goes. Otherwise retarget it yourself (`gh pr edit <number> --base main`) once the one below merges, or put it in the After Merge list.
- **A merge queue:** a pull request joins the queue only when its base is `main`, so a stack goes through the queue one pull request at a time, in order.

## 5. Give the merge order

Once everything is open, give the merge order as a list: each pull request, why it goes there, and what has to happen right after it. Then list the pull requests that have no ordering constraint.

If the session has memory, save the remaining order there so that it survives compaction.

## 6. Follow through

Pull requests get merged on GitHub between messages, so check each one's state (`gh pr view <number> --json state,mergedAt,baseRefName`) before recommending the next step.

When review turns something up, add a new commit with its own message, then update the description, which becomes the merge commit message, and the Merge Checklist comment. Tell the user plainly what changed since they last looked. Leave release tags to a person.

Remove worktrees once their pull requests are open and nothing else needs them.

## Bringing a checkout or stash back in

After a series merges, a long-lived branch can still have pre-split versions of the same files, and stashes have the same problem. A blind merge can restore code that was deliberately removed, and a clean merge doesn't prove otherwise. Work out what's really left before changing anything.

1. Snapshot the working tree without touching it: use a temporary `GIT_INDEX_FILE` with `git read-tree HEAD` and `git add -A`, then `git write-tree` and `git commit-tree`, and keep the commit under a `refs/backup/` ref.
2. Compare each changed path with `origin/main`, and sort them into identical, different, and present on one side only.
3. Read every file that differs, then check that each line on the working side exists at `HEAD` or in `main`'s recent history. Lines found nowhere else are the real leftovers.
4. Simulate the merge with `git merge-tree --write-tree` to see the conflicts.
5. If the user asked for the merge, `git stash push -u` under a clear name, verify the stash against the snapshot, and merge `origin/main`. Check that the merge succeeded before running anything else, and confirm the final tree.
