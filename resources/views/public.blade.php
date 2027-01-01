@php
    // The `theme` cookie (written by useColorMode): light, dark, or anything else for system.
    $theme = request()->cookie('theme');
    $colorMode = in_array($theme, ['light', 'dark'], true) ? $theme : 'system';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['app-dark' => $colorMode === 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- System mode: follow the OS, decided before first paint so the page never flashes the wrong scheme. --}}
        @if ($colorMode === 'system')
            <script>
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.classList.add('app-dark');
                }
            </script>
        @endif

        {{--
            The public area is server-rendered. Preload here whatever the first paint needs (the
            body font, the display font), through Vite::asset() so the URL carries the file's
            content hash, and always with `crossorigin`: fonts are fetched in CORS mode even from
            the same origin, so a preload without it doesn't match and the file downloads twice.
        --}}

        @vite('resources/js/public.ts')
        @inertiaHead

        {{--
            After @inertiaHead: a server-rendered page emits its own <title> there, and the first
            one in the document is the one a browser and a crawler read. This is only the fallback
            for when SSR is off or has fallen back to client rendering.
        --}}
        <title inertia>{{ config('app.name', 'Laravel') }}</title>
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
