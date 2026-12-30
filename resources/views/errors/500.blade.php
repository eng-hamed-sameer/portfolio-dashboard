<!DOCTYPE html>
@php
    $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
@endphp
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — {{ __('ui.error_500_title') }}</title>
    <script>
        (function () {
            try {
                var mode = localStorage.getItem('hs_portfolio_theme') || 'dark';
                var effective = mode === 'system'
                    ? (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                    : (mode === 'light' ? 'light' : 'dark');
                document.documentElement.setAttribute('data-theme', effective);
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
<div class="status-page">
    <div class="card status-card">
        <div class="status-code">500</div>
        <h1 class="page-title mb-2">{{ __('ui.error_500_title') }}</h1>
        <p class="page-subtitle mb-4">{{ __('ui.error_500_desc') }}</p>
        <div class="flex-gap" style="justify-content:center;">
            <a href="{{ url('/') }}" class="btn btn-primary">{{ __('ui.back_to_home') }}</a>
        </div>
    </div>
</div>
</body>
</html>
