@php
    // The `theme` cookie (written by useColorMode): light, dark, or anything else for system.
    $theme = request()->cookie('theme');
    $colorMode = in_array($theme, ['light', 'dark'], true) ? $theme : 'system';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['app-dark' => $colorMode === 'dark', 'sidebar-collapsed' => request()->cookie('sidebar_state') === 'collapsed'])>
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

        <title data-inertia>{{ config('app.name', 'Laravel') }}</title>

        {{-- The page component too, so its chunk loads alongside the entry instead of after it. --}}
        @vite(['resources/js/admin.ts', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
