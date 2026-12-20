{{--
    <x-strux::theme.style> — The publisher's colours, and the current organization's over them, as CSS variables
    over the compiled theme (\BoldlyGrow\Starstrux\Theme\Branding, set in config/starstrux.php). Prints nothing when
    neither sets a colour.

    The Starstrux layouts include it after the app's stylesheet. Another layout, such as a Filament panel's, includes
    it in its <head>:

        <x-strux::theme.style />

    Notes
        The values are generated, never copied from config: a hex is checked and rewritten as #rrggbb, and every
        other value is an oklch() built by \BoldlyGrow\Starstrux\Theme\Ramp. A bad entry is reported and skipped.
        The rule is unlayered, so it wins over Tailwind's theme layer wherever it sits in the <head>.
--}}
@php($css = \BoldlyGrow\Starstrux\Theme\Branding::css())
@if ($css !== null)
    <style @cspNonce>{!! $css !!}</style>
@endif
