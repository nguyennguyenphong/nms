<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-mantine-color-scheme="light">
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('assets/images/favicon/favicon.ico') }}">

    @if (config('services.cloudflare.turnstile.enabled') && filled(config('services.cloudflare.turnstile.site_key')))
        <link rel="dns-prefetch" href="https://challenges.cloudflare.com">
        <link rel="preconnect" href="https://challenges.cloudflare.com" crossorigin>
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" async></script>
    @endif

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])

    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
