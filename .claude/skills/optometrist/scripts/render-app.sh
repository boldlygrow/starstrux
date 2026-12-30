#!/usr/bin/env bash
# The whole-app render: screenshot every page in a page list, in light and dark, through capture.mjs,
# then tile the shots into sheets of nine with grid-sheet.py.
#
#   bash <this skill's folder>/scripts/render-app.sh pages.txt "$SHOTS/before"
#
# <this skill's folder> is .claude/skills/optometrist in Starstrux and
# vendor/boldlygrow/starstrux/.claude/skills/optometrist in a product.
#
# pages.txt lists one page per line as name|path|person:
#
#   workspaces|/workspaces|
#   workspace-billing|/workspaces/bridge-operations/billing|
#   team-settings|/settings/team|Jordan Reyes
#   sign-in|/login|-
#
# "name" names the files, "path" is the page after CAPTURE_BASE, and "person" is who to sign in as for
# that page: empty for CAPTURE_AS, or "-" for nobody, so the page opens signed out (a sign-in page,
# a public page) whatever CAPTURE_AS holds, in a new browser with no cookies. Blank lines and lines
# starting with # are skipped. The list belongs to the product (it names its routes and seeded
# people), so keep it in the product's repository.
#
# capture.mjs reads CAPTURE_BASE, CAPTURE_LOGIN, CAPTURE_AS and CAPTURE_AS_SELECTOR. This script reads:
#   RENDER_MODES      the modes to capture, default "light dark"
#   RENDER_FULL       1 to capture whole pages, not the first screen
#   RENDER_PER_SHEET  shots per sheet, default 9
#   RENDER_WIDTH      the window's width in px, default capture.mjs's 1440 (390 for a phone)
#   RENDER_HEIGHT     the window's height in px, default capture.mjs's 900 (844 for a phone)
#
# It writes <out>/<mode>/<name>.png, <out>/<mode>/<name>.json (capture's line, or its error) and the
# sheets, <out>/<mode>.png or <out>/<mode>-1.png, -2.png…; prints what failed; and exits 1 if any page
# failed to capture. One browser at a time, so it takes a few seconds a page.
set -u

here=$(cd "$(dirname "$0")" && pwd)
pages=${1:-}
out=${2:-}
if [ -z "$pages" ] || [ -z "$out" ]; then
    echo "usage: render-app.sh <pages.txt> <out folder>" >&2
    exit 2
fi
if [ ! -f "$pages" ]; then
    echo "No page list at $pages" >&2
    exit 2
fi

modes=${RENDER_MODES:-light dark}
failed=0
captured=0
for mode in $modes; do
    case "$mode" in light|dark) ;; *) echo "RENDER_MODES takes light and dark, not $mode" >&2; exit 2 ;; esac
    mkdir -p "$out/$mode"
    tiles=()
    while IFS='|' read -r name path person || [ -n "${name:-}" ]; do
        name=$(printf '%s' "${name:-}" | tr -d '\r' | sed 's/^ *//; s/ *$//')
        path=$(printf '%s' "${path:-}" | tr -d '\r' | sed 's/^ *//; s/ *$//')
        person=$(printf '%s' "${person:-}" | tr -d '\r' | sed 's/^ *//; s/ *$//')
        case "$name" in ''|'#'*) continue ;; esac
        if [ -z "$path" ]; then
            echo "skipped $name: no path" >&2
            continue
        fi
        shot="$out/$mode/$name.png"
        rm -f "$shot"
        args=(--path "$path" --out "$shot")
        [ "$mode" = dark ] && args+=(--dark)
        [ "${RENDER_FULL:-}" = 1 ] && args+=(--full)
        [ -n "${RENDER_WIDTH:-}" ] && args+=(--width "$RENDER_WIDTH")
        [ -n "${RENDER_HEIGHT:-}" ] && args+=(--height "$RENDER_HEIGHT")
        # "--as=-" for a "-" person: capture.mjs signs nobody in (the = keeps the dash from reading as a flag)
        [ -n "$person" ] && args+=("--as=$person")
        node "$here/capture.mjs" "${args[@]}" > "$out/$mode/$name.json" 2>&1
        if [ -s "$shot" ]; then
            captured=$((captured + 1))
            tiles+=("$name=$shot")
        else
            failed=$((failed + 1))
            echo "FAILED $mode $name ($path): $(tail -n 1 "$out/$mode/$name.json")" >&2
        fi
    done < "$pages"
    if [ ${#tiles[@]} -gt 0 ]; then
        python3 "$here/grid-sheet.py" --out "$out/$mode.png" --title "Every page, $mode" \
            --per-sheet "${RENDER_PER_SHEET:-9}" "${tiles[@]}"
    fi
done

echo "captured $captured, failed $failed"
[ "$failed" -eq 0 ]
