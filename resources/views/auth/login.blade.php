<!DOCTYPE html>
@php
    $locale = $currentLocale ?? app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    $defaultThemeMode = $siteProfile?->default_theme ?? 'dark';
    $effectiveTheme = $defaultThemeMode === 'light' ? 'light' : 'dark';
    $targetLocale = $locale === 'ar' ? 'en' : 'ar';
    $ownerTitle = $locale === 'ar' ? 'حامد سمير' : 'Hamed Sameer';
    $ownerOther = $locale === 'ar' ? 'Hamed Sameer' : 'حامد سمير';
    $roleLine = $locale === 'ar' ? 'مهندس برمجيات ومطوّر Laravel متكامل' : 'Software Engineer & Full-Stack Laravel Developer';
    $faviconUrl = $siteProfile?->favicon_path ? asset($siteProfile->favicon_path) : asset('favicon.ico');
@endphp
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="{{ $effectiveTheme }}" data-theme-mode="{{ $defaultThemeMode }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('ui.login_title') }} — حامد سمير | Hamed Sameer</title>
    <link rel="icon" href="{{ $faviconUrl }}">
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
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
<div class="auth-screen">
    <div class="card auth-split-card">
        {{-- لوحة الرسم التوضيحي المتكيّفة مع ألوان Sage & Charcoal --}}
        <div class="auth-visual" aria-hidden="true">
            <div class="auth-visual-badge">
                <span class="auth-badge-dot"></span>
                <span>{{ $roleLine }}</span>
            </div>

            <svg class="engineer-illustration" viewBox="0 0 460 360" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Software Engineer Illustration">
                <defs>
                    <radialGradient id="sageHalo" cx="50%" cy="46%" r="50%">
                        <stop offset="0%" stop-color="#91B49A" stop-opacity="0.28"/>
                        <stop offset="100%" stop-color="#789681" stop-opacity="0"/>
                    </radialGradient>
                    <linearGradient id="sageGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#91B49A"/>
                        <stop offset="100%" stop-color="#64826D"/>
                    </linearGradient>
                    <linearGradient id="screenGlow" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#202428"/>
                        <stop offset="100%" stop-color="#171A1D"/>
                    </linearGradient>
                </defs>

                <ellipse cx="230" cy="182" rx="190" ry="145" fill="url(#sageHalo)"/>

                <g class="eng-float-slow">
                    <rect x="28" y="48" width="96" height="44" rx="10" class="svg-chip"/>
                    <text x="76" y="76" text-anchor="middle" font-family="Inter, monospace" font-size="16" font-weight="800" fill="#91B49A">&lt;/&gt;</text>
                </g>

                <g class="eng-float-delayed">
                    <rect x="330" y="38" width="102" height="58" rx="10" class="svg-chip"/>
                    <circle cx="344" cy="52" r="3" fill="#C94A4A"/>
                    <circle cx="355" cy="52" r="3" fill="#C88F2A"/>
                    <circle cx="366" cy="52" r="3" fill="#91B49A"/>
                    <rect x="342" y="64" width="46" height="5" rx="2.5" fill="#91B49A" fill-opacity="0.85"/>
                    <rect x="342" y="75" width="72" height="5" rx="2.5" class="svg-code-muted"/>
                </g>

                <g class="eng-float-delayed">
                    <rect x="18" y="168" width="54" height="56" rx="12" class="svg-chip"/>
                    <ellipse cx="45" cy="184" rx="13" ry="4.5" stroke="#91B49A" stroke-width="2" fill="none"/>
                    <path d="M32 184v20c0 2.5 5.8 4.5 13 4.5s13-2 13-4.5v-20" stroke="#91B49A" stroke-width="2" fill="none"/>
                    <path d="M32 194c0 2.5 5.8 4.5 13 4.5s13-2 13-4.5" stroke="#91B49A" stroke-width="2" fill="none"/>
                </g>

                <g class="eng-float-slow">
                    <rect x="386" y="152" width="54" height="54" rx="12" class="svg-chip"/>
                    <circle cx="413" cy="179" r="9" stroke="#91B49A" stroke-width="2.2" fill="none"/>
                    <circle cx="413" cy="179" r="3" fill="#91B49A"/>
                    <path d="M413 163v4M413 191v4M397 179h4M425 179h4M402 168l3 3M421 187l3 3M424 168l-3 3M405 187l-3 3" stroke="#91B49A" stroke-width="2" stroke-linecap="round"/>
                </g>

                <rect x="96" y="96" width="268" height="162" rx="14" class="svg-monitor-frame"/>
                <rect x="108" y="108" width="244" height="136" rx="8" fill="url(#screenGlow)"/>

                <rect x="108" y="108" width="244" height="22" rx="8" fill="#252B2D"/>
                <circle cx="122" cy="119" r="3.2" fill="#C94A4A"/>
                <circle cx="133" cy="119" r="3.2" fill="#C88F2A"/>
                <circle cx="144" cy="119" r="3.2" fill="#91B49A"/>
                <rect x="166" y="116" width="90" height="6" rx="3" fill="#38413E"/>

                <rect x="108" y="130" width="44" height="114" fill="#1C2023"/>
                <rect x="116" y="142" width="28" height="5" rx="2.5" fill="#91B49A" fill-opacity="0.7"/>
                <rect x="116" y="154" width="22" height="5" rx="2.5" fill="#38413E"/>
                <rect x="116" y="166" width="26" height="5" rx="2.5" fill="#38413E"/>
                <rect x="116" y="178" width="18" height="5" rx="2.5" fill="#38413E"/>

                <rect x="164" y="142" width="54" height="6" rx="3" fill="#91B49A"/>
                <rect x="224" y="142" width="38" height="6" rx="3" fill="#52645A"/>
                <rect x="176" y="156" width="76" height="6" rx="3" fill="#789681"/>
                <rect x="258" y="156" width="46" height="6" rx="3" fill="#6A7B71"/>
                <rect x="176" y="170" width="40" height="6" rx="3" fill="#6A7B71"/>
                <rect x="222" y="170" width="88" height="6" rx="3" fill="#91B49A" fill-opacity="0.65"/>
                <rect x="188" y="184" width="94" height="6" rx="3" fill="#52645A"/>
                <rect x="188" y="198" width="60" height="6" rx="3" fill="#789681" fill-opacity="0.85"/>
                <rect x="164" y="212" width="42" height="6" rx="3" fill="#91B49A"/>

                <rect x="288" y="192" width="52" height="40" rx="6" fill="#202527" stroke="#91B49A" stroke-opacity="0.35"/>
                <rect x="296" y="215" width="6" height="11" rx="2" fill="#789681"/>
                <rect x="306" y="208" width="6" height="18" rx="2" fill="#91B49A" fill-opacity="0.8"/>
                <rect x="316" y="212" width="6" height="14" rx="2" fill="#789681"/>
                <rect x="326" y="202" width="6" height="24" rx="2" fill="#91B49A"/>

                <rect x="44" y="290" width="372" height="14" rx="7" class="svg-desk"/>
                <rect x="74" y="304" width="14" height="32" rx="4" class="svg-desk-leg"/>
                <rect x="372" y="304" width="14" height="32" rx="4" class="svg-desk-leg"/>

                <rect x="72" y="264" width="26" height="26" rx="5" class="svg-pot"/>
                <path d="M85 264c-1-16-14-20-16-30 10 2 18 10 16 30Z" fill="#789681"/>
                <path d="M85 264c2-18 16-22 18-32-11 2-19 11-18 32Z" fill="#91B49A"/>

                <rect x="356" y="264" width="26" height="26" rx="6" class="svg-mug"/>
                <path d="M382 271h5a4 4 0 0 1 0 8h-5" stroke="#91B49A" stroke-width="2.5" fill="none"/>

                <g>
                    <path d="M168 290c4-40 28-60 62-60s58 20 62 60H168Z" fill="url(#sageGrad)"/>
                    <path d="M214 230l16 26 16-26" stroke="#171A1D" stroke-opacity="0.28" stroke-width="3" fill="none" stroke-linejoin="round"/>
                    <rect x="220" y="210" width="20" height="26" rx="8" fill="#E3B391"/>
                    <circle cx="230" cy="186" r="28" fill="#ECC09E"/>
                    <path d="M202 184c0-20 13-32 28-32 16 0 28 12 28 32-5-8-14-12-28-12s-23 4-28 12Z" fill="#202428"/>
                    <path d="M198 186c0-21 14-35 32-35s32 14 32 35" stroke="#91B49A" stroke-width="3.5" fill="none"/>
                    <rect x="195" y="180" width="9" height="18" rx="4" fill="#171A1D" stroke="#91B49A" stroke-width="2"/>
                    <rect x="256" y="180" width="9" height="18" rx="4" fill="#171A1D" stroke="#91B49A" stroke-width="2"/>
                    <rect x="211" y="181" width="16" height="11" rx="3" stroke="#171A1D" stroke-width="2.2" fill="#91B49A" fill-opacity="0.2"/>
                    <rect x="233" y="181" width="16" height="11" rx="3" stroke="#171A1D" stroke-width="2.2" fill="#91B49A" fill-opacity="0.2"/>
                    <line x1="227" y1="186" x2="233" y2="186" stroke="#171A1D" stroke-width="2"/>
                    <path d="M223 200c3 3 11 3 14 0" stroke="#7A4F35" stroke-width="2" stroke-linecap="round" fill="none"/>
                </g>

                <rect x="172" y="254" width="116" height="36" rx="6" class="svg-laptop"/>
                <circle cx="230" cy="272" r="5" fill="#91B49A"/>
                <rect x="160" y="286" width="140" height="6" rx="3" class="svg-laptop-base"/>
            </svg>

            <div class="auth-visual-caption">
                <h2>{{ $ownerTitle }} <span style="opacity:0.7;">| {{ $ownerOther }}</span></h2>
                <p>{{ __('ui.admin_subtitle') }}</p>
            </div>
        </div>

        <div class="auth-form-panel">
            <div class="flex-gap" style="justify-content:space-between;margin-bottom:26px;">
                <a href="{{ route('portfolio.home') }}" class="brand-link">
                    <span class="brand-monogram">{{ $locale === 'ar' ? 'ح س' : 'HS' }}</span>
                    <span class="brand-text">
                        <span class="brand-name" style="display:block">{{ $ownerTitle }}</span>
                        <span class="brand-sub" style="display:block">{{ $ownerOther }}</span>
                    </span>
                </a>

                <div class="flex-gap">
                    <a href="{{ route('locale.switch', $targetLocale) }}" class="control-btn" style="height:36px;padding:0 11px;" aria-label="{{ __('ui.switch_lang_aria') }}">
                        <x-icon name="globe" /><span>{{ __('ui.switch_lang') }}</span>
                    </a>
                    <button type="button" class="control-btn" style="height:36px;padding:0 11px;"
                            data-theme-toggle
                            data-dark-label="{{ __('ui.dark_mode') }}"
                            data-light-label="{{ __('ui.light_mode') }}"
                            aria-label="{{ __('ui.toggle_theme') }}">
                        <span class="icon-sun" style="display:inline-flex;align-items:center;"><x-icon name="sun" /></span>
                        <span class="icon-moon" style="display:none;align-items:center;"><x-icon name="moon" /></span>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <h1 class="page-title" style="font-size:1.6rem;">{{ __('ui.login_title') }}</h1>
                <p class="page-subtitle mt-1">{{ __('ui.login_subtitle') }}</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success" role="status" data-autodismiss>
                    <x-icon name="check" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error" role="alert">
                    <x-icon name="alert" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" data-loading-submit>
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">{{ __('ui.email') }} *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="email" placeholder="name@example.com">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">{{ __('ui.password') }} *</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="••••••••">
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="remember">
                        <span>{{ __('ui.remember_me') }}</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;" data-loading-text="{{ __('ui.loading') }}">
                    <x-icon name="lock" />
                    <span>{{ __('ui.login') }}</span>
                </button>
            </form>

            <div class="mt-3" style="text-align:center;">
                <a href="{{ route('portfolio.home') }}" class="card-link" style="justify-content:center;">
                    <x-icon name="home" />
                    <span>{{ __('ui.back_to_home') }}</span>
                </a>
            </div>

            <div class="text-muted mt-4" style="font-size:0.8rem;text-align:center;">
                &copy; {{ date('Y') }} <strong>حامد سمير | Hamed Sameer</strong> — {{ __('ui.copyright') }}.
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>
