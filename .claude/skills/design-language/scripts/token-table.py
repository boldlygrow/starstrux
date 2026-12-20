"""Print the token table (Markdown) from Starstrux's theme CSS.
Usage: python3 <this skill's folder>/scripts/token-table.py [CSS_DIR]
Paste the output below the header of references/tokens.md.

The folder is .claude/skills/design-language/ in Starstrux, and
vendor/boldlygrow/starstrux/.claude/skills/design-language/ in a product.
CSS_DIR defaults to the resources/css of the Starstrux package this script
ships in, so it runs from anywhere; failing that, ./resources/css (the
Starstrux repo) or ./vendor/boldlygrow/starstrux/resources/css (a product).

Role tokens (bg-base, text-subtle, border-control...) come first: what new
work uses. Then every older name, shown as the role it aliases (from
theme-aliases.css) or its own per-mode value. Ramp steps (ink-600,
accent-450) are named, not valued: a product's theme sets their values."""
import os, re, sys

if any(a in ('-h', '--help') for a in sys.argv[1:]):
    print(__doc__)
    sys.exit(0)

def css_dir():
    if len(sys.argv) > 1:
        return sys.argv[1]
    here = os.path.dirname(os.path.abspath(__file__))
    for d in (os.path.join(here, '..', '..', '..', '..', 'resources', 'css'),
              'resources/css', 'vendor/boldlygrow/starstrux/resources/css'):
        if os.path.isfile(os.path.join(d, 'theme-tokens.css')):
            return os.path.normpath(d)
    sys.exit("Can't find Starstrux's theme CSS. Pass its folder: token-table.py "
             "vendor/boldlygrow/starstrux/resources/css")

css = css_dir()
tok = open(f'{css}/theme-tokens.css').read()
light = open(f'{css}/theme-light.css').read()
dark = open(f'{css}/theme-dark.css').read()
aliases = open(f'{css}/theme-aliases.css').read()
bridge = open(f'{css}/theme-shadcn-bridge.css').read()

def decls(block):
    block = re.sub(r'/\*.*?\*/', '', block, flags=re.S)
    return dict(re.findall(r'(--[\w-]+)\s*:\s*([^;]+);', block))

inline = re.search(r'@theme inline\s*{(.*)}', tok, re.S).group(1)
L, D, A = decls(light), decls(dark), decls(aliases)
B = re.findall(r'--color-([\w-]+):\s*var\(--([\w-]+)\);', bridge)

def fmt(v):
    v = ' '.join(v.split())
    m = re.fullmatch(r'var\(--color-([\w-]+)\)', v)
    if m: return re.sub(r'^primary-(\d+)$', r'accent-\1', m.group(1))
    m = re.fullmatch(r'var\(--([\w-]+)\)', v)
    if m: return 'same as `' + m.group(1) + '`'
    m = re.fullmatch(r'color-mix\(in oklab, var\(--(?:color-)?([\w-]+)\) (\d+)%, transparent\)', v)
    if m: return f'{m.group(1)} at {m.group(2)}%'
    m = re.fullmatch(r'color-mix\(in oklab, var\(--color-([\w-]+)\) 50%, var\(--color-([\w-]+)\)\)', v)
    if m: return f'halfway {m.group(1)}–{m.group(2)}'
    return v

ROLE = re.compile(r'^(bg|text|border|icon)-')

def raw(var, mode):
    """A property's declared value in one mode: the mode's own file first
    (dark inherits light, as .dark sits on the same <html>), then the shared
    alias block."""
    if mode == 'dark' and var in D: return D[var], 'mode'
    if var in L: return L[var], 'mode'
    if var in A: return A[var], 'alias'
    return None, None

def value(var, mode):
    """Display value in one mode; an alias shows the role it points at."""
    v, src = raw(var, mode)
    if v is None: return None
    if src == 'alias':
        t = re.fullmatch(r'var\(--([\w-]+)\)', ' '.join(v.split()))
        if t:
            role = t.group(1); inner = value('--' + role, mode)
            return f'→ `{role}` ({inner})' if ROLE.match(role) else (inner or fmt(v))
    return fmt(v)

out = []

# Role tokens: the namespaced bridges in @theme inline.
roles = re.findall(r'--(background|text|border|divide)-color-([\w-]+):\s*var\(--([\w-]+)\);', inline)
prefix = {'background': 'bg', 'text': 'text', 'border': 'border', 'divide': 'divide'}
out.append('#### Role tokens (use these)\n\n| Utility | Light | Dark |\n|---|---|---|')
for ns, name, var in roles:
    lv, dv = value('--' + var, 'light'), value('--' + var, 'dark')
    out.append(f'| `{prefix[ns]}-{name}` | {lv or "—"} | {dv or lv or "—"} |')
out.append('')

groups = [
 ('Page, text and lines', r'^(background|foreground|inverse|plain|border|line-|placeholder|highlight|eyebrow|muted)'),
 ('Accent and form controls', r'^(primary|control|input-line|switch|switch-track)'),
 ('Secondary (inverted) and destructive', r'^(secondary|destructive)'),
 ('Surfaces', r'^(layer|surface|card|popover|tooltip|overlay|table-line)'),
 ('Menus and selects', r'^(dropdown|select)'),
 ('Navigation chrome', r'^(navbar|sidebar|footer)'),
 ('Scrollbars and charts', r'^(scrollbar|chart)'),
]
bridges = re.findall(r'--color-([\w-]+):\s*var\(--([\w-]+)\);', inline)
rows = []
for name, var in bridges:
    if re.fullmatch(r'primary-\d+', name): continue
    lv, dv = value('--' + var, 'light'), value('--' + var, 'dark')
    if lv is None and dv is None: continue
    same = dv is None or dv == lv
    rows.append((name, lv or '—', 'Same' if same else dv))
used = set()
out.append('### Older names\n\nStill valid; most are aliases of a role token. Prefer the role name in new code.\n')
for title, rx in groups:
    sel = [r for r in rows if re.match(rx, r[0]) and r[0] not in used]
    if not sel: continue
    out.append(f'#### {title}\n\n| Utility suffix | Light | Dark |\n|---|---|---|')
    for r in sel:
        used.add(r[0]); out.append(f'| `{r[0]}` | {r[1]} | {r[2]} |')
    out.append('')
rest = [r for r in rows if r[0] not in used]
if rest:
    out.append('#### Other\n\n| Utility suffix | Light | Dark |\n|---|---|---|')
    out += [f'| `{r[0]}` | {r[1]} | {r[2]} |' for r in rest]; out.append('')
out.append('`primary-50` to `primary-950` map to the accent ramp (`accent-50` to `accent-950`) in both modes.\n')
out.append('**shadcn/ui names**, added by `theme-shadcn-bridge.css` so ported markup resolves:\n')
out.append('| Utility suffix | Resolves to |\n|---|---|')
out += [f'| `{a}` | `{b}` |' for a, b in B]
print('\n'.join(out))
