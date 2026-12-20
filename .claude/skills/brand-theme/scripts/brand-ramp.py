"""Accent ramp with the default accent's per-step WCAG luminance at a new hue.
Prints the --color-accent-* declarations for a theme's @theme block.
Usage: python3 <this skill's folder>/scripts/brand-ramp.py HUE [--chroma-scale 0.8]

The folder is .claude/skills/brand-theme/ in Starstrux, and
vendor/boldlygrow/starstrux/.claude/skills/brand-theme/ in a product. It reads
no files, so it runs from anywhere."""
import sys, math

if len(sys.argv) < 2 or sys.argv[1] in ('-h', '--help'):
    print(__doc__)
    sys.exit(0 if len(sys.argv) > 1 else 2)

# The default accent, step: (OKLCH L, C, H), from Starstrux's
# resources/css/themes/starstrux.css (ui-blade's Nebula)
DEFAULT = {50: (0.977, 0.015, 314.2), 100: (0.949, 0.034, 313.0), 200: (0.902, 0.067, 313.2),
          300: (0.830, 0.122, 313.9), 400: (0.727, 0.204, 313.8), 450: (0.687, 0.237, 313.4),
          500: (0.647, 0.270, 313.0), 550: (0.611, 0.278, 312.8), 600: (0.575, 0.286, 312.6),
          700: (0.507, 0.253, 312.9), 800: (0.445, 0.214, 314.2), 900: (0.391, 0.173, 315.3),
          950: (0.292, 0.143, 314.2)}

def linear_rgb(L, C, H):  # OKLCH -> linear sRGB
    a, b = C * math.cos(math.radians(H)), C * math.sin(math.radians(H))
    l, m, s = ((L + 0.3963377774 * a + 0.2158037573 * b) ** 3,
               (L - 0.1055613458 * a - 0.0638541728 * b) ** 3,
               (L - 0.0894841775 * a - 1.2914855480 * b) ** 3)
    return (4.0767416621 * l - 3.3077115913 * m + 0.2309699292 * s,
            -1.2684380046 * l + 2.6097574011 * m - 0.3413193965 * s,
            -0.0041960863 * l - 0.7034186147 * m + 1.7076147010 * s)

def in_gamut(rgb): return all(-1e-6 <= v <= 1 + 1e-6 for v in rgb)
def luminance(rgb): return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2]
def encode(v): v = min(1, max(0, v)); return 12.92 * v if v <= 0.0031308 else 1.055 * v ** (1 / 2.4) - 0.055

def fit_chroma(L, C, H):  # largest chroma <= C that fits sRGB
    while C > 0 and not in_gamut(linear_rgb(L, C, H)):
        C -= 0.001
    return max(C, 0)

def match(target, C0, H):  # lightness whose luminance equals the target
    lo, hi = 0.0, 1.0
    for _ in range(60):
        L = (lo + hi) / 2
        if luminance(linear_rgb(L, fit_chroma(L, C0, H), H)) < target: lo = L
        else: hi = L
    return L, fit_chroma(L, C0, H)

hue = float(sys.argv[1])
scale = float(sys.argv[sys.argv.index('--chroma-scale') + 1]) if '--chroma-scale' in sys.argv else 1.0
for step, (L0, C0, H0) in DEFAULT.items():
    target = luminance(linear_rgb(L0, fit_chroma(L0, C0, H0), H0))
    L, C = match(target, C0 * scale, hue)
    rgb = linear_rgb(L, C, hue)
    hexcode = '#' + ''.join(f'{round(encode(v) * 255):02X}' for v in rgb)
    print(f'  --color-accent-{step}: oklch({L:.3f} {C:.3f} {hue:g}); /* {hexcode}, '
          f'{1.05 / (luminance(rgb) + 0.05):.2f}:1 on white */')
