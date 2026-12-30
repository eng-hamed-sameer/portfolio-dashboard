<!DOCTYPE html>
@php
    $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    $msg = $profile?->localized('maintenance_message') ?: __('ui.maintenance_default_msg');
@endphp
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="{{ ($profile?->default_theme === 'light') ? 'light' : 'dark' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.maintenance_title') }} — حامد سمير | Hamed Sameer</title>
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
        <div class="stat-icon" style="width:68px;height:68px;margin:0 auto 18px;">
            <x-icon name="wrench" />
        </div>
        <h1 class="page-title mb-2">{{ __('ui.maintenance_title') }}</h1>
        <p class="page-subtitle pre-line mb-4">{{ $msg }}</p>
        <div class="flex-gap" style="justify-content:center;">
            <a href="{{ route('locale.switch', $locale === 'ar' ? 'en' : 'ar') }}" class="btn btn-secondary">
                <x-icon name="globe" /><span>{{ __('ui.switch_lang') }}</span>
            </a>
            <a href="{{ route('login') }}" class="btn btn-primary">
                <x-icon name="lock" /><span>{{ __('ui.login') }}</span>
            </a>
        </div>
    </div>
</div>
</body>
</html>
