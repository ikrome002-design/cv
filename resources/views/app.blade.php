<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#05070f" media="(prefers-color-scheme: dark)">
        <meta name="theme-color" content="#f8fafc" media="(prefers-color-scheme: light)">
        <meta name="color-scheme" content="dark light">

        {{-- Pre-paint theme bootstrap. Runs before <body> paints to prevent FOUC. --}}
        <script>
            (function () {
                try {
                    var stored = window.localStorage.getItem('pn-theme');
                    var theme = (stored === 'dark' || stored === 'light')
                        ? stored
                        : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                    var root = document.documentElement;
                    root.classList.add(theme);
                    root.classList.remove(theme === 'dark' ? 'light' : 'dark');
                    root.style.colorScheme = theme;
                } catch (e) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>

        {{-- Static SEO/OG fallbacks; Inertia <Head> in the Vue page overrides these once hydrated. --}}
        @php($ogTitle = 'Paul Nderitu — Lead Software Architect')
        @php($ogDescription = 'Founder & Lead Software Architect designing enterprise-grade B2B SaaS platforms from Nairobi, Kenya.')
        @php($ogImage = url('/images/paul-photo.png'))
        <title>{{ $ogTitle }}</title>
        <meta name="description" content="{{ $ogDescription }}">
        <meta property="og:type" content="profile">
        <meta property="og:title" content="{{ $ogTitle }}">
        <meta property="og:description" content="{{ $ogDescription }}">
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:url" content="{{ url('/') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $ogTitle }}">
        <meta name="twitter:description" content="{{ $ogDescription }}">
        <meta name="twitter:image" content="{{ $ogImage }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link
            href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|jetbrains-mono:400,500,700&display=swap"
            rel="stylesheet">

        <link rel="icon" type="image/png" href="/images/paul-photo.png">

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        @inertiaHead
    </head>
    <body class="min-h-screen antialiased surface-page selection:bg-accent/30 selection:text-white">
        @inertia
    </body>
</html>
