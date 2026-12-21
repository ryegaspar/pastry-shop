<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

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
