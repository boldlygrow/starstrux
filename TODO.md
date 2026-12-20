## Follow-ups flagged by the port

These came up across multiple agents and should be addressed before heavy adoption:

- **No `success` / `warning` / `info` semantic tokens** in `theme-tokens.css`. Several components (badge, progress, stepper, file-upload-progress, card-alert) currently fall back to raw Tailwind palette utilities for those state colors. Adding `--success`, `--warning`, `--info` tokens with light + dark values would let those components stop using raw palette and remove the only `dark:` doublets in the new wrappers.
- **Floating label + `prefix` / `leadingSelect`** on `<x-strux::input>` degrade to a static label-above field, since Preline's floating-label pattern can't anchor across a flex-joined add-on. Documented in the docblock; mention if this is worth a custom solution.
- **`<x-strux::select>` floating label is a static "permanently floated" label**, not animated, because Preline's advanced-select hides the native `<select>` (so `peer:` selectors don't fire). Either accept the static look or build a small JS hook into HSSelect's `open` / `close` events to animate it.
- **`<x-strux::navs variant="bar-underline">` visually overlaps `<x-strux::tabs>`** — they have different roles (page-to-page links vs in-page panel switching). Worth a docblock cross-reference if anyone ports a page that uses both.
- **`<x-strux::sidebar.item>` self-emits its own `<li>`**, so it must live inside `<x-strux::sidebar.group>`. If we want ungrouped items at sidebar root, add a prop or a `<x-strux::sidebar.list>` wrapper.
- **`uniqid()` ids in components rendered inside Livewire** can shift across renders and break Preline JS bindings. Components that need a stable id (`<x-strux::card-tabs>`, `<x-strux::modal>`, etc.) require the caller to pass a stable `name` / `id` instead.
