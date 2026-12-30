#!/usr/bin/env python3
"""Design-system lint for Blade views built on Starstrux.

Flags the patterns that make a page or component drift from the Starstrux
design system: raw palette colours, `dark:` on pages, inline styles and SVG,
translucent text, weights under 400 (font-light), hand-rolled eyebrows,
off-scale sizes and radii, legacy components, ui-blade leftovers (<x-prv::…>),
retired variants, foreign icon sets, sibling margins, literal @foreach
arrays, hard-coded paths, page gutters that belong to <x-strux::page-body>,
an `icon` on <x-strux::page-header> (which shows no icon tile since 0.2.0),
and Alpine expressions the strict CSP can't run.

Usage:
    python3 <this skill's folder>/scripts/design-lint.py PATH [PATH ...]
        [--library] [--quiet] [--max N] [--decorative PREFIX ...]

The folder is .claude/skills/design-review/ in Starstrux, and
vendor/boldlygrow/starstrux/.claude/skills/design-review/ in a product.
Run it from the repository root.

PATH can be a file or a directory (scans *.blade.php; skips node_modules,
.git and resources/views/vendor). Files under resources/views/components/
(a product's own components, or Starstrux's) are linted as LIBRARY code
(component internals: status palettes and `dark:` allowed), everything else
as PAGE code (layout utilities only). --library forces library rules for
every path.

--decorative PREFIX names a product's decorative colour ramps (charts,
illustrations, brand marks), declared in its theme as PREFIX-<name>-<step>,
e.g. --decorative grow for grow-emerald-500. They're flagged as text
anywhere and on pages at all. Repeat it, or pass a comma-separated list.

Blade comments ({{-- --}}) are stripped first, so docblock examples don't
count. The Alpine check reads one-line `x-…="…"` and `@event="…"`
attributes, after removing {{ }} and @js() (PHP, not Alpine); it skips the
`:attr` shorthand, which is PHP on a Blade component. Exit code 1 when any
error-level finding exists.
"""
import argparse
import os
import re
import sys

STATUS = r'(?:red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose)'
NEUTRAL = r'(?:slate|gray|zinc|neutral|stone|spacecadet|nebula|accent|ink)'
PROPS = r'(?:bg|text|border(?:-[trblxyse])?|ring|from|to|via|fill|stroke|outline|divide|decoration|placeholder|shadow|accent|caret)'
TEXT_PROPS = r'(?:text|placeholder|decoration)'
# A component tag whose class attribute is its own business: icons, slots, dynamic components.
COMPONENT = r'<x-(?!icon\b|slot\b|phosphor-|dynamic-component\b)'

# id, regex, page severity, library severity, message
RULES = [
    ('raw-neutral', rf'(?<![\w-])(?:[a-z-]+:)*{PROPS}-{NEUTRAL}-\d{{2,3}}(?:/\d+)?\b', 'error', 'warn',
     'Raw neutral/accent ramp. Use a role token (bg-base, text-default, text-subtle, border-base, border-control, text-primary…).'),
    ('raw-status', rf'(?<![\w-])(?:[a-z-]+:)*{PROPS}-{STATUS}-\d{{2,3}}(?:/\d+)?\b', 'error', None,
     'Raw status palette on a page. Use a component (badge, card-alert, button, the product\'s state badge) or a tone recipe inside a component.'),
    ('white-black', r'(?<![\w-])(?:[a-z-]+:)*(?:bg|text|border)-(?:white|black)\b(?!/)', 'error', 'warn',
     'Hard-coded white/black. Use bg-base / text-default / an inverse token (bg-inverse, text-inverse).'),
    ('dark-variant', r'(?<![\w-])dark:[a-z]', 'error', None,
     '`dark:` on a page. Tokens switch with the mode; fix the component instead.'),
    ('inline-style', r'\sstyle\s*=\s*["\']', 'error', 'warn',
     'Inline style attribute. Pages never; components only for a computed value with no utility (comment why).'),
    ('inline-svg', r'<svg[\s>]', 'error', 'warn',
     'Inline SVG. Use <x-icon name="phosphor-…"> or a component icon prop.'),
    ('translucent-text', r'(?<![\w-])(?:[a-z-]+:)*text-(?:foreground|white|black|current)/\d+', 'warn', 'warn',
     'Translucent text. Use text-subtle for secondary text.'),
    ('muted-text', r'(?<![\w-])text-muted-foreground(?:-[12])?\b', 'info', 'info',
     'text-muted-foreground is an alias of text-subtle. New code: text-subtle.'),
    ('arbitrary-size', r'(?<![\w-])text-\[\d+(?:\.\d+)?(?:px|rem)\]', 'warn', 'warn',
     'Arbitrary font size. Use the scale (text-xs 12 / sm 13 / base 14, then text-title 20 and text-h2 24).'),
    ('light-weight', r'(?<![\w-])(?:[a-z-]+:)*font-(?:thin|extralight|light)\b', 'warn', 'warn',
     'Weight under 400. Every weight is 400 or above (Libre Franklin loads from 400); text-subtle alone steps secondary text back.'),
    ('off-scale-radius', r'(?<![\w-])rounded-(?:2xl|3xl)\b', 'warn', 'warn',
     'Off-scale radius. Cards and modals are rounded-xl (8px); controls rounded-lg (6px); chips rounded-md. The scale caps 2xl/3xl at 8px anyway.'),
    ('gradient', r'(?<![\w-])bg-(?:linear|gradient|radial|conic)-', 'warn', 'warn',
     'Gradient surface. Only buttons are lit; surfaces are flat.'),
    ('hex-colour', r'#[0-9a-fA-F]{6}\b', 'warn', 'warn',
     'Hex colour in a view. Use a token.'),
    ('ui-blade', r'<x-prv::', 'error', 'error',
     'ui-blade component (x-prv::, the library Starstrux forked from). Use the Starstrux equivalent, <x-strux::…>.'),
    ('legacy-alt', r'<x-(?:strux::)?[a-z0-9-]+(?:\.[a-z0-9-]+)*\.alt\b', 'error', 'error',
     'Legacy .alt component (pre-token, raw colours). Use the current component.'),
    ('retired-variant', r'variant\s*=\s*["\'](?:brand|hero)["\']', 'warn', 'warn',
     'Retired button variant. brand → primary, hero → tertiary.'),
    ('foreign-icons', r'<x-(?:heroicon|lucide|fluentui|bi|fas|far)-', 'error', 'error',
     'Non-Phosphor icon set. Use phosphor-* icons.'),
    ('literal-foreach', r'@foreach\s*\(\s*\[', 'warn', None,
     '@foreach over a literal array. Write each component out; @foreach is for data.'),
    ('hardcoded-path', r'\shref\s*=\s*["\']/(?!/)', 'warn', None,
     'Hard-coded path. Use a named route: href="{{ route(\'…\') }}".'),
    ('sibling-margin', COMPONENT + r'[^>]*\sclass\s*=\s*["\'][^"\']*(?<![\w-])m[btyxse]?-\d', 'warn', None,
     'Margin on a component. Space siblings with the parent\'s gap-*.'),
]


def decorative_rules(prefixes):
    """Rules for a product's decorative ramps: never text, and only inside a component."""
    rules = []
    for prefix in prefixes:
        p = re.escape(prefix)
        rules.append((f'{prefix}-text', rf'(?<![\w-])(?:[a-z-]+:)*{TEXT_PROPS}-{p}-[a-z-]+-\d{{2,3}}\b', 'error', 'error',
                      f'{prefix}-* ramp as text. Decorative ramps sit below the contrast targets; text uses role tokens.'))
        rules.append((f'{prefix}-ramp', rf'(?<![\w-])(?:[a-z-]+:)*(?!{TEXT_PROPS}-){PROPS}-{p}-[a-z-]+-\d{{2,3}}(?:/\d+)?\b', 'error', None,
                      f'Decorative {prefix}-* ramp on a page. Charts, illustrations and brand marks only, inside a component.'))
    return rules


CLASS_ATTR = re.compile(r'class\s*=\s*"([^"]*)"')
EYEBROW = re.compile(r'(?<![\w-])uppercase\b')
TRACKING = re.compile(r'(?<![\w-])tracking-')
# The page gutter belongs to <x-strux::page-body>; a page padding its own outer stack predates it.
GUTTER = re.compile(r'(?<![\w:-])p-6\b')
TAG_NAME = re.compile(r'<([a-zA-Z][\w:.-]*)')
# <x-strux::page-header …> (not .tab), and an icon attribute inside its opening tag.
PAGE_HEADER = re.compile(r'<x-strux::page-header(?![\w.-])')
HEADER_ICON = re.compile(r'\s:?icon\s*=\s*(?:"[^"]*"|\'[^\']*\')')
# Alpine attributes on one line: x-data="…", x-on:click="…", @click.outside="…".
ALPINE_ATTR = re.compile(r'\s(x-[\w:.-]+|@[a-z][\w.:-]*)\s*=\s*"([^"]*)"')
SERVER_SIDE = re.compile(r'\{\{.*?\}\}|\{!!.*?!!\}|@js\([^)]*\)')
CSP = [
    ('=>', 'an arrow function'),
    ('`', 'a template literal'),
]
BRACKET = re.compile(r'[\w$)\]]\[')


def strip_comments(text):
    # Replace Blade comments with the same number of newlines so line numbers hold.
    return re.sub(r'\{\{--.*?--\}\}', lambda m: '\n' * m.group(0).count('\n'), text, flags=re.S)


def is_library(path, force):
    return force or '/resources/views/components/' in os.path.abspath(path).replace('\\', '/')


def alpine_findings(n, line):
    found = []
    for m in ALPINE_ATTR.finditer(line):
        expr = SERVER_SIDE.sub('', m.group(2))
        problems = [name for token, name in CSP if token in expr]
        if BRACKET.search(expr):
            problems.append('bracket access')
        if problems:
            found.append((n, 'error', 'alpine-csp', f'{m.group(1)}="{m.group(2)}"'[:60],
                          f'Alpine under the strict CSP (Livewire\'s CSP-safe build) can\'t run {", ".join(problems)}. '
                          'Register an Alpine.data() component: in a product, in resources/js/app.js; '
                          'in Starstrux, in the component\'s .script partial.'))
    return found


def lint_file(path, force_library, rules):
    try:
        text = strip_comments(open(path, encoding='utf-8').read())
    except (OSError, UnicodeDecodeError):
        return []
    library = is_library(path, force_library)
    # Logos are drawn artwork: inline SVG and hex colours are expected there.
    artwork = any(x in os.path.abspath(path) for x in ('/logo', '/brand/', 'logomark'))
    findings = []
    lines = text.split('\n')
    for n, line in enumerate(lines, 1):
        for rid, rx, page_sev, lib_sev, msg in rules:
            sev = lib_sev if library else page_sev
            if sev is None or (artwork and rid in ('inline-svg', 'hex-colour', 'white-black')):
                continue
            for m in re.finditer(rx, line):
                findings.append((n, sev, rid, m.group(0).strip()[:60], msg))
        for cm in CLASS_ATTR.finditer(line):
            cls = cm.group(1)
            if EYEBROW.search(cls) and TRACKING.search(cls) and 'eyebrow' not in cls:
                findings.append((n, 'warn', 'hand-rolled-eyebrow', 'uppercase … tracking-…',
                                 'Hand-rolled uppercase label. Use the `eyebrow` utility + text-xs.'))
        findings += alpine_findings(n, line)
    if not library:
        findings += gutter_findings(text)
    findings += header_icon_findings(text)
    if not library:
        findings += filled_button_findings(text)
        findings += form_buttons_findings(text)
        findings += card_title_badge_findings(text)
        findings += card_description_findings(text)
    return findings


def gutter_findings(text):
    """p-6 on a plain element's class (a wrapper <div>, <form> or <section>),
    found by walking back to the tag that owns the attribute, so a tag split
    over several lines still counts and a component's own class doesn't."""
    found = []
    for m in CLASS_ATTR.finditer(text):
        if not GUTTER.search(m.group(1)):
            continue
        tag = TAG_NAME.match(text, text.rfind('<', 0, m.start()))
        if tag is None or tag.group(1).startswith('x-'):
            continue
        found.append((text.count('\n', 0, m.start()) + 1, 'warn', 'page-gutter', m.group(1).strip()[:60],
                      'Page padding. Put everything under the header in <x-strux::page-body>, which owns the gutter and gap.'))
    return found


def tag_end(text, start):
    """The index of the `>` that closes the tag opened at `start`, skipping
    any inside quoted attribute values (`:status="$record->state->getTone()"`)."""
    quote = None
    for i in range(start, len(text)):
        c = text[i]
        if quote:
            if c == quote:
                quote = None
        elif c in '"\'':
            quote = c
        elif c == '>':
            return i
    return len(text)


BUTTON_TAG = re.compile(r'<x-strux::button(?=[\s/>])')
VARIANT_ATTR = re.compile(r'''\svariant\s*=\s*["']([a-z-]+)["']''')
BOUND_VARIANT = re.compile(r'\s:variant\s*=')
SUBMIT_TYPE = re.compile(r'''\stype\s*=\s*["']submit["']''')
FILLED = {'primary', 'tertiary', 'success', 'warning', 'danger'}
FORM_OPEN = re.compile(r'<form(?=[\s>])')
MODAL_OPEN = re.compile(r'<x-strux::modal(?=[\s>])')
OPEN_TAG = re.compile(r'<([a-zA-Z][\w:.-]*)(?=[\s/>])')
# The marker on an inline confirmation's container: the question asked in place, not in a dialog
CONFIRM_ATTR = re.compile(r'\sdata-strux-confirm(?=[\s=/>])')
# The marker on a standalone page's card: a signed-out or single-purpose page that is one centred card (sign-in,
# a second factor, a device approval), whose submit runs full width under its fields
STANDALONE_ATTR = re.compile(r'\sdata-strux-standalone(?=[\s=/>])')


def marked_spans(text, marker):
    """Where the content of each element carrying `marker` (an attribute
    regex) runs: from the start of its opening tag to its own closing tag,
    counting nested tags of the same name. A self-closing tag holds nothing."""
    spans = []
    for m in OPEN_TAG.finditer(text):
        end = tag_end(text, m.start())
        if not marker.search(text[m.start():end + 1]) or text[end - 1] == '/':
            continue
        same = re.compile(r'<(/?)' + re.escape(m.group(1)) + r'(?=[\s/>])')
        depth, close = 1, len(text)
        for t in same.finditer(text, end + 1):
            if t.group(1):
                depth -= 1
                if depth == 0:
                    close = t.start()
                    break
            elif text[tag_end(text, t.start()) - 1] != '/':
                depth += 1
        spans.append((m.start(), close))
    return spans


def confirmation_spans(text):
    """Where each inline confirmation's content runs: an element marked
    data-strux-confirm (a <x-strux::card-alert> or a plain <div>)."""
    return marked_spans(text, CONFIRM_ATTR)


def filled_button_findings(text):
    """A filled <x-strux::button> (no variant, or primary, tertiary, success,
    warning or danger) that doesn't submit a form. Filled buttons are for a
    form's submit button and the confirm of a dialog or of an inline
    confirmation; everything else, a page's main action included, is
    secondary-outline. A button with type="submit", one inside a <form>, an
    <x-strux::modal> or an element marked data-strux-confirm (an inline
    confirmation: the question asked in place, such as a card-alert with
    the confirm and Cancel), or one whose variant is bound (`:variant`)
    passes."""
    found = []
    confirmations = confirmation_spans(text)
    for m in BUTTON_TAG.finditer(text):
        tag = text[m.start():tag_end(text, m.start())]
        if BOUND_VARIANT.search(tag) or SUBMIT_TYPE.search(tag):
            continue
        v = VARIANT_ATTR.search(tag)
        if (v.group(1) if v else 'primary') not in FILLED:
            continue
        before = text[:m.start()]
        if len(FORM_OPEN.findall(before)) > before.count('</form>'):
            continue
        if len(MODAL_OPEN.findall(before)) > before.count('</x-strux::modal>'):
            continue
        if any(start < m.start() < end for start, end in confirmations):
            continue
        found.append((text.count('\n', 0, m.start()) + 1, 'warn', 'filled-button',
                      (v.group(0).strip() if v else 'no variant (primary)')[:60],
                      'A filled button that submits nothing. Filled buttons only submit a form (type="submit") or confirm '
                      'a dialog or an inline confirmation (data-strux-confirm on its container); a page\'s main action, '
                      'a call to action and everything else is secondary-outline.'))
    return found


FORM_SPAN = re.compile(r'<form(?=[\s>])(.*?)</form>', re.S)
GET_METHOD = re.compile(r'''\smethod\s*=\s*["']get["']''', re.I)
# A field someone fills in: a native control other than a hidden input, or a Starstrux field component
FIELD = re.compile(r'''<(?:select|textarea)(?=[\s/>])|<input(?![^>]*\stype\s*=\s*["']hidden["'])(?=[\s/>])'''
                   r'|<x-strux::(?:input|input-number|textarea|select|select-search|select-tags|checkbox|radio|switch'
                   r'|choice-list|file-input|range-slider|field)(?=[\s/>])')
SUBMIT_BUTTON = re.compile(r'''<(?:x-strux::button|button)(?=[\s/>])[^>]*?\stype\s*=\s*["']submit["']'''
                           r'|<x-strux::input-submit(?=[\s/>])', re.S)
MODAL_FOOTER = re.compile(r'<x-strux::modal\.footer\b(.*?)</x-strux::modal\.footer>', re.S)


def form_buttons_findings(text):
    """A form someone fills in (it has a field) whose submit button is inside
    it, at its end, rather than where a form's buttons go: top right in the
    page header (`<x-strux::page-header form="…">`, the buttons outside the
    form, joined to it by `form`), or in a dialog's
    `<x-strux::modal.footer>`, right-aligned. A GET form (a filter or a
    search: Show Month, Search), a form with no field (an Approve, an
    inline confirmation), and a form on a standalone page (inside, or on, an
    element marked data-strux-standalone: a sign-in page that is one
    centred card, its submit full width under its fields) pass."""
    found = []
    standalone = marked_spans(text, STANDALONE_ATTR)
    for m in FORM_SPAN.finditer(text):
        body = m.group(1)
        opening = text[m.start():tag_end(text, m.start()) + 1]
        if GET_METHOD.search(opening) or not FIELD.search(body):
            continue
        if STANDALONE_ATTR.search(opening) or any(start <= m.start() < end for start, end in standalone):
            continue
        footers = [(f.start(), f.end()) for f in MODAL_FOOTER.finditer(body)]
        for b in SUBMIT_BUTTON.finditer(body):
            if any(start <= b.start() < end for start, end in footers):
                continue
            found.append((text.count('\n', 0, m.start(1) + b.start()) + 1, 'warn', 'form-buttons-at-end',
                          b.group(0).split('\n')[0][:60],
                          'A form\'s submit button at the form\'s end. A form\'s buttons go top right in the page header '
                          '(<x-strux::page-header form="…">, Cancel and Save outside the form, joined by `form`) or, in a '
                          'dialog, in <x-strux::modal.footer>, right-aligned; a form inside a card opens in a modal from a button in '
                          'the card\'s header. A GET filter form, and a standalone page marked data-strux-standalone, pass.'))
    return found


CARD_TITLE = re.compile(r'<x-strux::card\.title\b[^>]*>(.*?)</x-strux::card\.title>', re.S)
CARD_DESCRIPTION = re.compile(r'<x-strux::card\.description\b[^>]*>(.*?)</x-strux::card\.description>', re.S)
BADGE_TAG = re.compile(r'<x-strux::badge\b|<x-[\w.-]*badge\b')
# Two sentences: a full stop, question or exclamation mark followed by more words (not "3.5", "e.g.", "v2.4.1")
SECOND_SENTENCE = re.compile(r'(?<!\b[eE]\.g)(?<!\bi\.e)[.!?]\s+\S')


def card_title_badge_findings(text):
    """A badge written inside <x-strux::card.title>: it shows at the title's size and is read as part of the heading.
    A card's state is card.menu's `status` + `statusLabel`, a small badge at the title row's right."""
    found = []
    for m in CARD_TITLE.finditer(text):
        b = BADGE_TAG.search(m.group(1))
        if b:
            found.append((text.count('\n', 0, m.start(1) + b.start()) + 1, 'warn', 'card-title-badge', b.group(0)[:60],
                          'A badge inside a card title. Give the card\'s menu `status` + `status-label` (a small badge at '
                          'the title row\'s right, before the actions); a fact that isn\'t a state goes in the description.'))
    return found


def split_directives(text):
    """Text split at Blade directives (@if (…), @else, @endif…), each directive's parenthesised argument skipped
    however it nests."""
    parts, start, i = [], 0, 0
    while True:
        m = re.compile(r'@[a-zA-Z]+').search(text, i)
        if m is None:
            parts.append(text[start:])
            return parts
        parts.append(text[start:m.start()])
        j = m.end()
        while j < len(text) and text[j] in ' \t':
            j += 1
        if j < len(text) and text[j] == '(':
            depth = 0
            while j < len(text):
                depth += {'(': 1, ')': -1}.get(text[j], 0)
                j += 1
                if depth == 0:
                    break
        start = i = j


def card_description_findings(text):
    """A card description of more than one sentence. A card's description is one short line: what the card shows or
    its state. Blade expressions and tags are ignored."""
    found = []
    for m in CARD_DESCRIPTION.finditer(text):
        words = re.sub(r'\{\{.*?\}\}|\{!!.*?!!\}|<[^>]+>', ' ', m.group(1))
        # Each branch of an @if, @else… is its own description
        branches = [b.strip() for b in split_directives(words)]
        two = next((b for b in branches if SECOND_SENTENCE.search(b)), None)
        if two is not None:
            found.append((text.count('\n', 0, m.start()) + 1, 'warn', 'card-description', two[:60],
                          'A card description of two sentences. It is one short line, what the card shows or its '
                          'state; schedules, policies and explanations go in the body.'))
    return found


def header_icon_findings(text):
    """An `icon` on <x-strux::page-header>, found across the whole opening
    tag, however many lines it spans. Since Starstrux 0.2.0 the header shows
    no icon tile (nor its `avatar` slot): the breadcrumb says what the page is."""
    found = []
    for m in PAGE_HEADER.finditer(text):
        end = tag_end(text, m.start())
        for a in HEADER_ICON.finditer(text, m.end(), end):
            found.append((text.count('\n', 0, a.start()) + 1, 'warn', 'header-icon', a.group(0).strip()[:60],
                          'The page header shows no icon tile since Starstrux 0.2.0. Drop `icon`; the breadcrumb title '
                          'says what the page is, and a record\'s state is `status` + `statusLabel`.'))
    return found


def iter_files(paths):
    for p in paths:
        if os.path.isdir(p):
            for root, _, files in os.walk(p):
                # Skip dependencies and third-party view overrides (resources/views/vendor).
                if any(x in root.replace('\\', '/') for x in ('/node_modules', '/.git', '/views/vendor')):
                    continue
                for f in files:
                    if f.endswith('.blade.php'):
                        yield os.path.join(root, f)
        elif p.endswith('.blade.php'):
            yield p


def main(argv):
    parser = argparse.ArgumentParser(prog='design-lint.py', description=__doc__,
                                     formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument('paths', nargs='*', metavar='PATH', help='a .blade.php file or a directory')
    parser.add_argument('--library', action='store_true', help='lint every path as library (component) code')
    parser.add_argument('--quiet', action='store_true', help='hide info-level notes')
    parser.add_argument('--max', type=int, default=25, metavar='N', help='findings shown per file (default 25)')
    parser.add_argument('--decorative', action='append', default=[], metavar='PREFIX',
                        help="a product's decorative ramp prefix, e.g. grow (repeatable, or comma-separated)")
    opts = parser.parse_args(argv)
    if not opts.paths:
        print(__doc__)
        return 2
    prefixes = [p.strip() for arg in opts.decorative for p in arg.split(',') if p.strip()]
    rules = RULES + decorative_rules(prefixes)
    order = {'error': 0, 'warn': 1, 'info': 2}
    totals = {'error': 0, 'warn': 0, 'info': 0}
    by_rule = {}
    for path in sorted(set(iter_files(opts.paths))):
        found = lint_file(path, opts.library, rules)
        if opts.quiet:
            found = [f for f in found if f[1] != 'info']
        if not found:
            continue
        print(f'\n{path}  [{"library" if is_library(path, opts.library) else "page"}]')
        for n, sev, rid, snippet, msg in sorted(found, key=lambda f: (order[f[1]], f[0]))[:opts.max]:
            print(f'  {n:>4}  {sev:<5}  {rid:<20} {snippet:<40} {msg}')
        if len(found) > opts.max:
            print(f'        … {len(found) - opts.max} more')
        for f in found:
            totals[f[1]] += 1
            by_rule[f[2]] = by_rule.get(f[2], 0) + 1
    print(f'\nSummary: {totals["error"]} errors, {totals["warn"]} warnings, {totals["info"]} notes')
    if by_rule:
        print('By rule: ' + ', '.join(f'{k} {v}' for k, v in sorted(by_rule.items(), key=lambda kv: -kv[1])))
    return 1 if totals['error'] else 0


if __name__ == '__main__':
    sys.exit(main(sys.argv[1:]))
