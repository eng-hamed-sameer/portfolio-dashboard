<!DOCTYPE html>
@php
    $locale = $currentLocale ?? app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    $defaultThemeMode = $siteProfile?->default_theme ?? 'dark';
    $effectiveTheme = $defaultThemeMode === 'light' ? 'light' : 'dark';
    $brandName = $siteProfile ? $siteProfile->localized('site_name') : ($locale === 'ar' ? 'حامد سمير' : 'Hamed Sameer');
    $initials = $locale === 'ar' ? 'ح س' : 'HS';

    $metaTitle = trim($__env->yieldContent('meta_title'))
        ?: ($siteProfile?->localized('seo_title') ?: ($brandName . ' | ' . ($locale === 'ar' ? 'Hamed Sameer' : 'حامد سمير')));
    $metaDesc = trim($__env->yieldContent('meta_description'))
        ?: ($siteProfile?->localized('seo_description') ?: ($siteProfile?->localized('site_description') ?: $siteProfile?->localized('short_bio')));
    $ogImage = trim($__env->yieldContent('og_image'))
        ?: ($siteProfile?->og_image_path ? asset($siteProfile->og_image_path) : ($siteProfile?->avatar_path ? asset($siteProfile->avatar_path) : ''));
    $faviconUrl = $siteProfile?->favicon_path ? asset($siteProfile->favicon_path) : asset('favicon.ico');

    $navItems = [
        ['key' => 'home', 'route' => 'portfolio.home', 'match' => 'portfolio.home', 'label' => __('ui.public_nav_home'), 'visible' => true],
        ['key' => 'about', 'route' => 'portfolio.about', 'match' => 'portfolio.about', 'label' => __('ui.public_nav_about'), 'visible' => $siteProfile ? $siteProfile->isSectionVisible('about') : true],
        ['key' => 'projects', 'route' => 'portfolio.projects', 'match' => 'portfolio.project*', 'label' => __('ui.public_nav_projects'), 'visible' => $siteProfile ? $siteProfile->isSectionVisible('projects') : true],
        ['key' => 'skills', 'route' => 'portfolio.skills', 'match' => 'portfolio.skills', 'label' => __('ui.public_nav_skills'), 'visible' => $siteProfile ? $siteProfile->isSectionVisible('skills') : true],
        ['key' => 'education', 'route' => 'portfolio.education', 'match' => 'portfolio.education', 'label' => __('ui.public_nav_education'), 'visible' => $siteProfile ? $siteProfile->isSectionVisible('education') : true],
        ['key' => 'experience', 'route' => 'portfolio.experience', 'match' => 'portfolio.experience', 'label' => __('ui.public_nav_experience'), 'visible' => $siteProfile ? $siteProfile->isSectionVisible('experience') : true],
        ['key' => 'certificates', 'route' => 'portfolio.certificates', 'match' => 'portfolio.certificates', 'label' => __('ui.public_nav_certificates'), 'visible' => $siteProfile ? $siteProfile->isSectionVisible('certificates') : true],
        ['key' => 'contact', 'route' => 'portfolio.contact', 'match' => 'portfolio.contact', 'label' => __('ui.public_nav_contact'), 'visible' => $siteProfile ? $siteProfile->isSectionVisible('contact') : true],
    ];
@endphp
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="{{ $effectiveTheme }}" data-theme-mode="{{ $defaultThemeMode }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $metaTitle }}</title>
    @if($metaDesc)
        <meta name="description" content="{{ Str::limit(strip_tags($metaDesc), 160) }}">
    @endif
    <meta property="og:title" content="{{ $metaTitle }}">
    @if($metaDesc)
        <meta property="og:description" content="{{ Str::limit(strip_tags($metaDesc), 160) }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="sitemap" type="application/xml" href="{{ route('seo.sitemap') }}">

    {{-- منع وميض المظهر الخاطئ قبل رسم الصفحة --}}
    <script>
        (function () {
            try {
                var mode = localStorage.getItem('hs_portfolio_theme') || document.documentElement.getAttribute('data-theme-mode') || 'dark';
                var effective = mode === 'system'
                    ? (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                    : (mode === 'light' ? 'light' : 'dark');
                document.documentElement.setAttribute('data-theme', effective);
                document.documentElement.setAttribute('data-theme-mode', mode);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
<div class="page-loading-bar" id="pageLoadingBar"></div>

<header class="public-header">
    <div class="public-container public-nav-inner">
        <a href="{{ route('portfolio.home') }}" class="brand-link">
            <span class="brand-monogram">
                @if($siteProfile?->logo_path)
                    <img src="{{ asset($siteProfile->logo_path) }}" alt="{{ $brandName }}">
                @else
                    {{ $initials }}
                @endif
            </span>
            <span class="brand-text">
                <span class="brand-name" style="display:block">{{ $brandName }}</span>
                <span class="brand-sub" style="display:block">{{ $locale === 'ar' ? 'Hamed Sameer' : 'حامد سمير' }}</span>
            </span>
        </a>

        <nav class="public-nav-links" aria-label="{{ __('ui.menu') }}">
            @foreach($navItems as $item)
                @if($item['visible'])
                    <a href="{{ route($item['route']) }}"
                       class="public-nav-link {{ request()->routeIs($item['match']) ? 'active' : '' }}"
                       @if(request()->routeIs($item['match'])) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="topbar-actions">
            <button type="button"
                    class="control-btn"
                    data-theme-toggle
                    data-dark-label="{{ __('ui.dark_mode') }}"
                    data-light-label="{{ __('ui.light_mode') }}"
                    aria-label="{{ __('ui.toggle_theme') }}">
                <span class="icon-sun" style="display:inline-flex;align-items:center;"><x-icon name="sun" /></span>
                <span class="icon-moon" style="display:none;align-items:center;"><x-icon name="moon" /></span>
            </button>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm" title="{{ __('ui.admin_dashboard') }}">
                    <x-icon name="dashboard" />
                    <span class="label-text">{{ __('ui.admin_dashboard') }}</span>
                </a>
            @endauth

            <button type="button" class="public-mobile-btn" id="publicMenuBtn" aria-expanded="false" aria-label="{{ __('ui.open_menu') }}">
                <x-icon name="menu" />
            </button>
        </div>
    </div>
</header>

<div class="public-mobile-drawer" id="publicMobileDrawer">
    @foreach($navItems as $item)
        @if($item['visible'])
            <a href="{{ route($item['route']) }}"
               class="public-nav-link {{ request()->routeIs($item['match']) ? 'active' : '' }}">
                {{ $item['label'] }}
            </a>
        @endif
    @endforeach
    @auth
        <a href="{{ route('dashboard') }}" class="public-nav-link text-sage">{{ __('ui.admin_dashboard') }}</a>
    @endauth
</div>

<main>
    @if(! request()->routeIs('portfolio.home'))
        <div class="public-container">
            <x-back-to-home />
        </div>
    @endif

    @if(session('success'))
        <div class="public-container mt-3">
            <div class="alert alert-success" role="status" data-autodismiss>
                <x-icon name="check" />
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('warning'))
        <div class="public-container mt-3">
            <div class="alert alert-warning" role="status">
                <x-icon name="alert" />
                <span>{{ session('warning') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="public-container mt-3">
            <div class="alert alert-error" role="alert">
                <x-icon name="alert" />
                <span>{{ $errors->first() }}</span>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="public-footer">
    <div class="public-container public-footer-inner">
        <span>&copy; {{ date('Y') }} <strong>حامد سمير | Hamed Sameer</strong> — {{ __('ui.copyright') }}.</span>
        <div class="flex-gap">
            <a href="{{ route('seo.sitemap') }}" class="text-muted">Sitemap</a>
            @auth
                <a href="{{ route('dashboard') }}" class="badge badge-sage">{{ __('ui.admin_dashboard') }}</a>
            @else
                <a href="{{ route('login') }}" class="text-muted" style="font-size:0.8rem;">{{ __('ui.login') }}</a>
            @endauth
        </div>
    </div>
</footer>

{{-- عارض الصور المكبّر (Lightbox) --}}
<div class="lightbox" id="imageLightbox" role="dialog" aria-modal="true" aria-label="{{ __('ui.project_gallery') }}">
    <button type="button" class="lightbox-close" id="lightboxClose" aria-label="{{ __('ui.close') }}">
        <x-icon name="x" />
    </button>
    <div class="lightbox-content">
        <img id="lightboxImg" src="" alt="">
        <div id="lightboxCaption" class="lightbox-caption"></div>
    </div>
</div>

<script src="{{ asset('js/dashboard.js') }}"></script>
@stack('scripts')
</body>
</html>
