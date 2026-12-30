<!DOCTYPE html>
@php
    $locale = $currentLocale ?? app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    $defaultThemeMode = $siteProfile?->default_theme ?? 'dark';
    $effectiveTheme = $defaultThemeMode === 'light' ? 'light' : 'dark';
    $brandName = $siteProfile ? $siteProfile->localized('site_name') : ($locale === 'ar' ? 'حامد سمير' : 'Hamed Sameer');
    $initials = $locale === 'ar' ? 'ح س' : 'HS';
    $targetLocale = $locale === 'ar' ? 'en' : 'ar';
    $faviconUrl = $siteProfile?->favicon_path ? asset($siteProfile->favicon_path) : asset('favicon.ico');
@endphp
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="{{ $effectiveTheme }}" data-theme-mode="{{ $defaultThemeMode }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', __('ui.dashboard_title')) — {{ $brandName }}</title>
    <link rel="icon" href="{{ $faviconUrl }}">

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
<div class="app-shell">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- القائمة الجانبية للإدارة --}}
    <aside class="sidebar" id="sidebar" aria-label="{{ __('ui.menu') }}">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <span class="brand-monogram">
                    @if($siteProfile?->logo_path)
                        <img src="{{ asset($siteProfile->logo_path) }}" alt="{{ $brandName }}">
                    @else
                        {{ $initials }}
                    @endif
                </span>
                <span class="brand-text">
                    <span class="brand-name" style="display:block">{{ $brandName }}</span>
                    <span class="brand-sub" style="display:block">{{ __('ui.admin_subtitle') }}</span>
                </span>
            </a>
            <button type="button" class="sidebar-close" id="menuCloseBtn" aria-label="{{ __('ui.close_menu') }}">
                <x-icon name="x" />
            </button>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-group">
                <div class="nav-group-label">{{ __('ui.nav_group_main') }}</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <x-icon name="dashboard" />
                    <span>{{ __('ui.nav_dashboard') }}</span>
                </a>
                <a href="{{ route('portfolio.home') }}" target="_blank" rel="noopener noreferrer" class="nav-link">
                    <x-icon name="globe" />
                    <span>{{ __('ui.visit_portfolio') }}</span>
                </a>
                <a href="{{ route('about.index') }}" class="nav-link {{ request()->routeIs('about.*') ? 'active' : '' }}">
                    <x-icon name="user" />
                    <span>{{ __('ui.nav_about') }}</span>
                </a>
                <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                    <x-icon name="folder" />
                    <span>{{ __('ui.nav_projects') }}</span>
                </a>
                <a href="{{ route('skills.index') }}" class="nav-link {{ request()->routeIs('skills.*') ? 'active' : '' }}">
                    <x-icon name="code" />
                    <span>{{ __('ui.nav_skills') }}</span>
                </a>
            </div>

            <div class="nav-group">
                <div class="nav-group-label">{{ __('ui.nav_group_profile') }}</div>
                <a href="{{ route('education.index') }}" class="nav-link {{ request()->routeIs('education.*') ? 'active' : '' }}">
                    <x-icon name="graduation" />
                    <span>{{ __('ui.nav_education') }}</span>
                </a>
                <a href="{{ route('experience.index') }}" class="nav-link {{ request()->routeIs('experience.*') ? 'active' : '' }}">
                    <x-icon name="briefcase" />
                    <span>{{ __('ui.nav_experience') }}</span>
                </a>
                <a href="{{ route('certificates.index') }}" class="nav-link {{ request()->routeIs('certificates.*') ? 'active' : '' }}">
                    <x-icon name="award" />
                    <span>{{ __('ui.nav_certificates') }}</span>
                </a>
            </div>

            <div class="nav-group">
                <div class="nav-group-label">{{ __('ui.nav_group_system') }}</div>
                <a href="{{ route('contact.index') }}" class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}">
                    <x-icon name="mail" />
                    <span>{{ __('ui.nav_contact') }}</span>
                    @auth
                        @if(($unreadMessagesCount ?? 0) > 0)
                            <span class="nav-badge">{{ $unreadMessagesCount }}</span>
                        @endif
                    @endauth
                </a>
                <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                    <x-icon name="bell" />
                    <span>{{ __('ui.nav_notifications') }}</span>
                    @auth
                        @if(($unreadNotificationsCount ?? 0) > 0)
                            <span class="nav-badge">{{ $unreadNotificationsCount }}</span>
                        @endif
                    @endauth
                </a>
                <a href="{{ route('backups.index') }}" class="nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}">
                    <x-icon name="database" />
                    <span>{{ __('ui.nav_backups') }}</span>
                </a>
                <a href="{{ route('activity.index') }}" class="nav-link {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                    <x-icon name="activity" />
                    <span>{{ __('ui.nav_activity') }}</span>
                </a>
                <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <x-icon name="settings" />
                    <span>{{ __('ui.nav_settings') }}</span>
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            @auth
                <div class="mode-indicator">
                    <span><span class="mode-dot is-admin"></span>{{ __('ui.admin_mode') }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" style="padding:4px 9px;" title="{{ __('ui.logout') }}" aria-label="{{ __('ui.logout') }}">
                            <x-icon name="logout" />
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="mode-indicator" style="font-weight:700;">
                    <span><span class="mode-dot"></span>{{ __('ui.visitor_mode') }}</span>
                    <span class="text-sage">{{ __('ui.login') }}</span>
                </a>
            @endauth
        </div>
    </aside>

    {{-- المنطقة الرئيسية --}}
    <div class="main-area">
        <header class="topbar">
            <div class="topbar-start">
                <button type="button" class="menu-btn" id="menuOpenBtn" aria-label="{{ __('ui.open_menu') }}">
                    <x-icon name="menu" />
                </button>
                <div class="topbar-title">@yield('topbar_title', __('ui.dashboard_title'))</div>
            </div>

            <div class="topbar-actions">
                @auth
                    <a href="{{ route('notifications.index') }}" class="control-btn" title="{{ __('ui.nav_notifications') }}" aria-label="{{ __('ui.nav_notifications') }}">
                        <x-icon name="bell" />
                        @if(($unreadNotificationsCount ?? 0) > 0)
                            <span class="notif-dot">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </a>
                @endauth

                <a href="{{ route('locale.switch', ['locale' => $targetLocale, 'scope' => 'admin']) }}" class="control-btn" aria-label="{{ __('ui.switch_lang_aria') }}">
                    <x-icon name="globe" />
                    <span>{{ __('ui.switch_lang') }}</span>
                </a>

                <button type="button"
                        class="control-btn"
                        data-theme-toggle
                        data-dark-label="{{ __('ui.dark_mode') }}"
                        data-light-label="{{ __('ui.light_mode') }}"
                        aria-label="{{ __('ui.toggle_theme') }}">
                    <span class="icon-sun" style="display:inline-flex;align-items:center;"><x-icon name="sun" /></span>
                    <span class="icon-moon" style="display:none;align-items:center;"><x-icon name="moon" /></span>
                    <span class="label-text">{{ __('ui.light_mode') }}</span>
                </button>
            </div>
        </header>

        <main class="content-container">
            @if(session('success'))
                <div class="alert alert-success" role="status" data-autodismiss>
                    <x-icon name="check" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning" role="status">
                    <x-icon name="alert" />
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error" role="alert">
                    <x-icon name="alert" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="page-footer">
            <span>&copy; {{ date('Y') }} <strong>حامد سمير | Hamed Sameer</strong> — {{ __('ui.copyright') }}.</span>
            <a href="{{ route('portfolio.home') }}" class="badge badge-sage">{{ __('ui.visit_portfolio') }}</a>
        </footer>
    </div>
</div>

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
