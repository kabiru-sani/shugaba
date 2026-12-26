<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="theme-color" content="#030163">
    <title>{{ $title ?? 'Command Center — Office of CP Usman Musa Shugaba' }}</title>

    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @livewireStyles
</head>
<body>
    {{ $slot }}

    {!! str_replace(
        'data-update-uri="/livewire/update"',
        'data-update-uri="'.url('/livewire/update').'"',
        \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(['url' => url('/livewire/livewire.js')])
    ) !!}
</body>
</html>
