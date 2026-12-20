{{--
    <x-strux::video-embed> — responsive 16:9 iframe for a hosted video.

    Sibling of <x-strux::video-card>: that one is a thumbnail that navigates or
    opens a modal, this one embeds the player inline on the page.

    Props
        youtube   string — video id, youtu.be link, or watch?v= link       null
        src       string — raw embed URL (Vimeo, Loom, anything)           null
        title     string — iframe title, read by screen readers            'Video'
        bordered  bool — hairline border matching card surfaces           true
        aspect    string — Tailwind aspect utility for the frame          'aspect-video'

    Notes
        - Pass exactly one of `youtube` or `src`; `src` wins when both are set.
        - YouTube goes through youtube-nocookie.com so no tracking cookie is
          dropped until the viewer actually presses play.
        - The host app's CSP needs the player origin in `frame-src`
          (https://www.youtube-nocookie.com for YouTube), otherwise the
          browser blocks the iframe silently.
        - `loading="lazy"` keeps the player off the critical path; nothing is
          fetched from the video host until the frame nears the viewport.
        - `aspect` must match the SOURCE video's ratio, not the shape you want
          the frame to be. A player whose box is wider than its video paints
          black pillarbox bars down both sides, which read as stray padding.
          Override it when the upload is not 16:9 — pass the utility literally
          (aspect-[209/120]) so Tailwind's scanner picks the class up.

    Examples
        <x-strux::video-embed youtube="https://youtu.be/NRBbqUlSkMo" title="Product tour" />
        <x-strux::video-embed youtube="NRBbqUlSkMo" title="Product tour" />
        <x-strux::video-embed src="https://player.vimeo.com/video/12345" title="Webinar" :bordered="false" />
        <x-strux::video-embed youtube="NRBbqUlSkMo" title="Tour" aspect="aspect-[209/120]" />

    The corners stay rounded either way; pass class="rounded-none" for a flush edge.
--}}
@props([
    'youtube' => null,
    'src' => null,
    'title' => 'Video',
    'bordered' => true,
    'aspect' => 'aspect-video',
])

@php
    $embedSrc = $src;

    if (! $embedSrc && $youtube) {
        $youtubeId = preg_match('#(?:youtu\.be/|/embed/|/shorts/|/live/|[?&]v=)([\w-]{11})#', $youtube, $matches)
            ? $matches[1]
            : $youtube;

        $embedSrc = 'https://www.youtube-nocookie.com/embed/' . $youtubeId . '?rel=0';
    }
@endphp

<div {{ $attributes->class([
    'bg-surface-2 relative w-full overflow-hidden rounded-lg',
    $aspect,
    'border' => $bordered,
]) }}>
    <iframe
        src="{{ $embedSrc }}"
        title="{{ $title }}"
        class="absolute inset-0 size-full"
        loading="lazy"
        referrerpolicy="strict-origin-when-cross-origin"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        allowfullscreen
    ></iframe>
</div>
