---
name: commit-message
description: Write commit messages, pull request titles and descriptions, and the Merge Checklist comment in the repository's format, a changelog part for the readers its CONTRIBUTING.md names and then a technical part for engineers. Use it in Starstrux and in every product built on it, whenever you commit, amend or reword a commit, open or update a pull request, add a fix found in review, or convert an older commit message to the format. Use it for a quick "commit this" too, and alongside the pr and pr-stack skills.
---

# Commit Message

The rules are in the repository's own `CONTRIBUTING.md`, under **Commit Messages and Pull Requests**. Read that section first and follow it. This skill adds the procedure, a template for the Merge Checklist comment, and a checker. Where the repository's rules and this skill differ, the rules win.

If `CONTRIBUTING.md` has no such section, ask the user once whether to adopt this format, and who its changelog readers are. Meanwhile, follow the format as Starstrux's own `CONTRIBUTING.md` gives it (in a product, `vendor/boldlygrow/starstrux/CONTRIBUTING.md`).

This skill is shared by Starstrux and the products built on it. Paths to its own files are relative to its folder: `.claude/skills/commit-message/` in Starstrux, and `vendor/boldlygrow/starstrux/.claude/skills/commit-message/` in a product.

A pull request's description becomes its merge commit message, so everything here applies to descriptions as much as to commits.

## 1. Gather

- Read the whole diff that the message covers: `git diff --cached` for a commit, and `git diff origin/main...HEAD` for a pull request (`main` here and below is the repository's default branch). Read the code, not just the file list.
- Collect what the diff can't show: the problem being solved, the decisions made along the way and their reasons, what was left alone on purpose, and which tests prove the change.
- The changelog readers are the ones `CONTRIBUTING.md` names (ex. the developers of the apps built on Starstrux, or the staff who run a product). If it doesn't name them, ask.

## 2. Write the changelog part

- List what a reader notices: a page, a button, a command, a route, a response, a default, an error message, a permission, or a step they take when they upgrade or deploy. Each one is a bullet.
- Decide from the diff, not from the commit type. A one-line `fix:` can change what readers see, and a large refactor can change nothing.
- Tag each bullet with its category, list them in the category order, and keep each one to one or two short sentences in the reader's words.
- When readers notice nothing, write `- None.` and the reason.

## 3. Write the technical part

- Open with a paragraph on what was wrong or missing and what the change does about it.
- Write one bullet per area, naming the identifiers a future engineer would search for, in backticks.
- Add `Decisions:`, `Left in place:`, and `Tests:` when they have something to say. Write a decision as the choice and its reason, never as who made it.
- Leave out the session, the stack position, pull request numbers, and test counts. They go in the Merge Checklist comment.

## 4. Check

Save the message to a file outside the repository, and run `scripts/check_message.py` from this skill's folder:

```bash
python3 <this skill's folder>/scripts/check_message.py <message file>
python3 <this skill's folder>/scripts/check_message.py --description --title "<title>" <description file>
```

Its defaults are the format's: a 72-character width, and the categories Breaking, Added, Changed, Deprecated, Removed, Fixed and Security, in that order. Pass what the repository's `CONTRIBUTING.md` sets differently:

- `--width <n>` when it wraps at another width.
- `--title-width <n>` when a title has a lower limit than the subject (ex. 65, where GitHub adds ` (#123)` to the merge commit's subject).
- `--categories "<A>,<B>,…"` when its changelog has other categories, in their order.
- `--attribution "<text>"` when the session's attribution line for pull request descriptions starts with something other than Claude Code's `🤖 Generated with`. Repeat it for more than one.

It checks the subject, the labels and their order, the bullet categories and their order, line length, `#` lines, Markdown, pull request and issue numbers, and stack positions. Fix everything it reports. It can't tell whether a bullet is true or whether readers would notice, so reread the message against the diff before you use it.

## 5. Commit

```bash
git commit --cleanup=whitespace -F <message file>
```

With `-F` and `--cleanup=whitespace`, Git keeps the message as written. End it with the attribution trailers that the session specifies.

To reword a commit, use `git commit --amend --cleanup=whitespace -F <message file>`, or a `git rebase` with an `exec` step that runs it. Never reword in an editor, because Git deletes every line that starts with `#` when a message passes through one.

## 6. Open or update the pull request

Use `gh` for GitHub. Open a pull request only when the user asks (the pr and pr-stack skills are that ask, and set what `CONTRIBUTING.md` wants, such as labels), and never merge one on your own: a person merges, or tells you to.

- **Title.** The subject line of the merge commit to be.
- **Description.** The body for the whole pull request: for one commit, exactly its body. End it with the attribution line that the session specifies for pull request descriptions. Run the checker with `--description` and `--title` before you open or update it, then `gh pr create --base <base> --title "<title>" --body-file <description file>`. For a stacked pull request, the base is the branch below it.
- **Merge Checklist comment.** Post it right after opening, so it's the first comment, with `gh pr comment <number> --body-file <checklist file>`. Use this template, and drop any line that has nothing to say:

  ```markdown
  ## Merge Checklist

  **Depends on.** The pull requests this one needs first, and why. Its place in a stack, if it's in one.

  **Testing.** What ran, and how the results compare with `main`, with any failures by name.

  **Changed since it was opened.** Added when review changes the pull request: what changed and in which commit.

  **Docs.** The pages that change with it, where the repository keeps its docs (ex. `docs/`), or "None", and the reason.

  ### Before Merge

  - [x] Something already confirmed, and what was found.
  - [ ] Something a person still has to confirm.

  ### After Merge

  - [ ] Something a person does once it's merged, such as retargeting the next pull request in the stack to `main`, or a deploy.
  ```

  Write each checklist item as something a person has to do or confirm. When a step depends on another pull request or a deploy, name it and say why. Add what the repository's `CONTRIBUTING.md` asks for after a merge (ex. a deploy, and whether migrations run with it). When the repository deletes head branches on merge, GitHub retargets the next pull request in a stack by itself, so leave that item out.

When review changes the pull request:

1. Commit the fix with its own message.
2. Read the current description from GitHub (`gh pr view <number> --json body --jq .body`), since someone may have edited it there, and a body file kept elsewhere can be out of date.
3. Update the description so that it describes the final result, check it, and save it with `gh pr edit <number> --body-file <description file>`.
4. Update the Merge Checklist comment. Find its ID with `gh api repos/{owner}/{repo}/issues/<number>/comments --jq '.[0].id'`, then save it with `gh api --method PATCH repos/{owner}/{repo}/issues/comments/<id> -F body=@<checklist file>`.

## Converting an older message or description

Older messages come in other styles (ex. a pull request description with a `## What's changing` heading, bold lead-ins, a testing paragraph and checklists, or a commit with a prose body). To convert one:

- Keep every fact that explains the code, and move it into the part where it belongs. Don't add reasons that the source doesn't give. If it doesn't say why, say what changed and leave the why out.
- Check each claim that the diff can confirm, such as a selector, a default, a limit, a count, or a file name, and correct any that the diff contradicts. Sources are sometimes wrong, and a converted message repeats a mistake as fact.
- Build the changelog part from what the source says readers notice, and from any breaking-change or customer-docs note it has. Read the diff when it's unclear whether readers notice, or when the source is thin.
- Build the technical part from the opening paragraph and the area bullets. Remove the bold, keep the identifiers in backticks, and rewrap at the repository's width.
- A "left in place on purpose" note becomes `Left in place:`. A choice credited to a person or a date becomes a `Decisions:` bullet with its reason.
- Move the testing numbers, the stack position, any "changed after it was opened" note, and the checklists into the Merge Checklist comment of an open pull request. For a pull request that already merged, leave them out of the new message, because they stay on the pull request in GitHub.
- Run the checker on the result.
