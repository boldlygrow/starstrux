# Setting up a design session

The exam edits Blade views and rebuilds CSS, so it needs a worktree of the
product that nobody else is using (not the merge queue's, not an agent's),
with its own database and server. Everything here is local; nothing is
committed except the views and the product's briefs. Ledger entries go to
Starstrux (SKILL.md, "The ledger").

`<this skill's folder>` is `vendor/boldlygrow/starstrux/.claude/skills/optometrist`
in a product.

## What a product needs

- **Playwright and its Chromium, for the capture script.** A dev dependency
  of the product: `npm install --save-dev playwright`, then
  `npx playwright install chromium-headless-shell` (add `firefox` only for
  `--engine firefox`). The script looks for Playwright upward from its own
  folder, which reaches the product's `node_modules` from `vendor/`, and then
  in the folder the command runs in, so run it from the product's root.
- **Python 3 with Pillow, for the contact sheet.** The system's package
  (`python3-pil` on Debian and Ubuntu) or `pip install Pillow` in a
  virtualenv.
- **A one-click local sign-in.** The capture script opens the sign-in page
  and presses one button or link, found by its text (`--as`) or a selector
  (`--as-selector`), then waits to leave that page. A development sign-in
  that lists the seeded people, local only, does it. A product without one
  adds one before its first exam.
- **Seed data that fills the pages.** Records in every state the pages show
  (failing, empty, overdue, long names), so variants are judged on real
  content.
- **Laravel's `/up` health route** (on by default since Laravel 11), for the
  check in SKILL.md.

## The product's values

A product writes its values down once, where its agents read them (its
`CLAUDE.md`, beside where it points at these skills): the port, the sign-in
page, what to press, and who to sign in as for each role. Each session then
exports them for the capture script:

| Variable | Flag | Default | Holds |
| --- | --- | --- | --- |
| `CAPTURE_BASE` | `--base` | `http://127.0.0.1:8000` (`php artisan serve`'s) | the running app |
| `CAPTURE_LOGIN` | `--login` | `/login` | the sign-in page, a path or a URL |
| `CAPTURE_AS` | `--as` | none (signed out) | text on the button or link to press, such as a person's name |
| `CAPTURE_AS_SELECTOR` | `--as-selector` | none | a selector for it instead |
| `SHOTS` | — | — | the session's scratch folder; screenshots never go in the repo |

A sign-in flag on the command line replaces both sign-in variables, so
`--as "Priya Raman"` works with `CAPTURE_AS` set, and `--as=-` captures
signed out (as `--as ''` does). In a page list, a person of `-` does the
same for its page (SKILL.md, "Whole-app render"), so a sign-in page is
captured signed out with `CAPTURE_AS` exported.
`node <this skill's folder>/scripts/capture.mjs --help` lists every option.

**Example: SiloStack.** It serves on port 8800, and its development sign-in
at `/login` lists the seeded people. Avery Chen, the publisher's owner, sees
everything; Priya Raman (Support), Sam Whitfield (Billing) and Jordan Blake
(Viewer) see a page as their role does, and Dana Okafor (Northwind Health)
sees the customer's `/org/...` pages. So:

```bash
export CAPTURE_BASE=http://127.0.0.1:8800 CAPTURE_LOGIN=/login CAPTURE_AS="Avery Chen"
```

## Once per worktree

```bash
cp ../<an existing worktree>/.env .env        # or .env.example, then fill it in
# In .env: a database of its own, and local drivers so nothing touches shared services
#   APP_ENV=local
#   APP_URL=http://127.0.0.1:<port>
#   DB_DATABASE=<product>_design
#   SESSION_DRIVER=file  CACHE_STORE=file  QUEUE_CONNECTION=sync
#   DEBUGBAR_ENABLED=false                    # the debug bar covers the bottom of every screenshot
composer install
npm ci
npx playwright install chromium-headless-shell
# create the database <product>_design
php artisan migrate:fresh --seed
# any keys the product needs (SiloStack: php artisan passport:keys and php artisan identity:keys)
npm run build
```

## Each session

```bash
php artisan serve --host=127.0.0.1 --port=<port>   # in the background
export CAPTURE_BASE=http://127.0.0.1:<port> CAPTURE_AS="<who to sign in as>"
export SHOTS=<the session's scratch folder>
```

Use `npm run build` after each edit, not `npm run dev`: Vite's watcher
follows `vendor/` too and runs into the machine's file-watch limit, and then
quietly misses edits. A build takes about a second. If a `public/hot` file
exists from an old `npm run dev`, delete it, or pages will ask a dev server
that isn't running for their CSS.

Stop the server you started (by its task or process id) when the session
ends.
