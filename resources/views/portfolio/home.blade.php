@extends('layouts.public')

@php
    $locale = $currentLocale ?? app()->getLocale();
    $ownerNameAr = $profile?->full_name_ar ?: 'حامد سمير';
    $ownerNameEn = $profile?->full_name_en ?: 'Hamed Sameer';
    $primaryName = $locale === 'ar' ? $ownerNameAr : $ownerNameEn;
    $secondaryName = $locale === 'ar' ? $ownerNameEn : $ownerNameAr;
    $waUrl = $profile?->whatsappUrl();
@endphp

@section('content')
    {{-- ===================== HERO SECTION ===================== --}}
    <section class="portfolio-section hero-section">
        <div class="public-container">
            <div class="public-hero-grid">
                <div>
                    @if($profile?->localized('availability'))
                        <span class="section-kicker">
                            <span class="mode-dot is-admin" style="margin:0;"></span>
                            {{ $profile->localized('availability') }}
                        </span>
                    @endif

                    <h1 class="public-hero-name">{{ $primaryName }}</h1>
                    <div class="public-hero-alt">{{ $secondaryName }}</div>

                    @if($profile?->localized('title'))
                        <div class="public-hero-title">{{ $profile->localized('title') }}</div>
                    @endif

                    @if($profile?->localized('short_bio'))
                        <p class="public-hero-bio">{{ $profile->localized('short_bio') }}</p>
                    @endif

                    <div class="flex-gap">
                        <a href="{{ route('portfolio.projects') }}" class="btn btn-primary btn-lg">
                            <x-icon name="folder" />
                            <span>{{ __('ui.hero_explore_projects') }}</span>
                        </a>
                        <a href="{{ route('portfolio.about') }}" class="btn btn-secondary btn-lg">
                            <x-icon name="user" />
                            <span>{{ __('ui.public_nav_about') }}</span>
                        </a>
                        <a href="{{ route('portfolio.contact') }}" class="btn btn-secondary btn-lg">
                            <x-icon name="mail" />
                            <span>{{ __('ui.hero_contact_me') }}</span>
                        </a>
                        @if($waUrl)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-lg">
                                <x-icon name="whatsapp" />
                                <span>{{ __('ui.whatsapp_cta') }}</span>
                            </a>
                        @endif
                    </div>

                    @if($socialLinks->count() > 0)
                        <div class="public-social-pills">
                            @foreach($socialLinks as $link)
                                @php
                                    $iconName = match ($link->platform) {
                                        'whatsapp' => 'whatsapp',
                                        'facebook' => 'facebook',
                                        'instagram' => 'instagram',
                                        'github' => 'github',
                                        'linkedin' => 'linkedin',
                                        'email' => 'mail',
                                        default => 'link',
                                    };
                                    $href = ($link->platform === 'whatsapp' && $waUrl) ? $waUrl : $link->url;
                                @endphp
                                <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" class="public-social-pill">
                                    <x-icon :name="$iconName" />
                                    <span>{{ $link->localizedLabel() }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="public-hero-photo">
                    <div class="portrait-4x6">
                        @if($profile?->avatar_path)
                            <img src="{{ asset($profile->avatar_path) }}" alt="{{ $primaryName }}" loading="eager">
                        @else
                            <div class="portrait-placeholder">
                                <x-icon name="user" />
                                <span>{{ $primaryName }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== QUICK PORTFOLIO OVERVIEW CARDS ===================== --}}
    <section class="portfolio-section reveal">
        <div class="public-container">
            <div class="grid-stats" style="margin-bottom:0;">
                <a href="{{ route('portfolio.projects') }}" class="card card-hover stat-card">
                    <div class="stat-icon"><x-icon name="folder" /></div>
                    <div>
                        <div class="stat-value">{{ $counts['projects'] }}</div>
                        <div class="stat-label">{{ __('ui.public_nav_projects') }}</div>
                    </div>
                </a>
                <a href="{{ route('portfolio.skills') }}" class="card card-hover stat-card">
                    <div class="stat-icon"><x-icon name="code" /></div>
                    <div>
                        <div class="stat-value">{{ $counts['skills'] }}</div>
                        <div class="stat-label">{{ __('ui.public_nav_skills') }}</div>
                    </div>
                </a>
                <a href="{{ route('portfolio.experience') }}" class="card card-hover stat-card">
                    <div class="stat-icon"><x-icon name="briefcase" /></div>
                    <div>
                        <div class="stat-value">{{ $profile?->years_experience ?? 0 }} {{ __('ui.years_suffix') }}</div>
                        <div class="stat-label">{{ __('ui.public_nav_experience') }}</div>
                    </div>
                </a>
                <a href="{{ route('portfolio.certificates') }}" class="card card-hover stat-card">
                    <div class="stat-icon"><x-icon name="award" /></div>
                    <div>
                        <div class="stat-value">{{ $counts['certificates'] }}</div>
                        <div class="stat-label">{{ __('ui.public_nav_certificates') }}</div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- ===================== FEATURED PROJECTS PREVIEW ===================== --}}
    @if($featuredProjects->count() > 0 && ($profile ? $profile->isSectionVisible('projects') : true))
        <section class="portfolio-section reveal">
            <div class="public-container">
                <div class="page-header">
                    <div>
                        <span class="section-kicker"><x-icon name="folder" />{{ __('ui.public_nav_projects') }}</span>
                        <h2 class="section-title">{{ __('ui.latest_projects') }}</h2>
                    </div>
                    <a href="{{ route('portfolio.projects') }}" class="btn btn-secondary">
                        <span>{{ __('ui.view_all') }}</span>
                        <x-icon name="arrow-left" />
                    </a>
                </div>

                <div class="grid-3">
                    @foreach($featuredProjects as $project)
                        <article class="card card-hover project-card">
                            <a href="{{ route('portfolio.project', $project->slug) }}" class="project-thumb" style="display:block;">
                                @if($project->image_path)
                                    <img src="{{ asset($project->image_path) }}" alt="{{ $project->localized('title') }}" loading="lazy">
                                @else
                                    <div class="project-thumb-placeholder">
                                        <x-icon name="code" />
                                        <span style="font-size:0.84rem;font-weight:700;">{{ Str::limit($project->localized('title'), 26) }}</span>
                                    </div>
                                @endif
                            </a>
                            <div class="project-body">
                                @if($project->category)
                                    <div class="text-sage mb-1" style="font-size:0.74rem;font-weight:800;">{{ $project->category }}</div>
                                @endif
                                <h3 class="project-title"><a href="{{ route('portfolio.project', $project->slug) }}">{{ $project->localized('title') }}</a></h3>
                                <p class="project-desc">{{ Str::limit($project->localized('short_desc') ?: $project->localized('description'), 110) }}</p>
                            </div>
                            <div class="project-footer">
                                <a href="{{ route('portfolio.project', $project->slug) }}" class="btn btn-secondary btn-sm">
                                    <x-icon name="eye" /><span>{{ __('ui.details') }}</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== SKILLS & PATH PREVIEW ===================== --}}
    <section class="portfolio-section reveal" style="border-bottom:0;">
        <div class="public-container">
            <div class="grid-2">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><x-icon name="code" />{{ __('ui.skills_overview') }}</h2>
                        <a href="{{ route('portfolio.skills') }}" class="card-link">{{ __('ui.view_all') }}</a>
                    </div>
                    @if($topSkills->count() > 0)
                        @foreach($topSkills as $skill)
                            <div class="skill-item">
                                <div class="skill-meta">
                                    <span class="skill-name">{{ $skill->localizedName() }}</span>
                                    <span class="skill-pct">{{ $skill->proficiency }}%</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width: {{ $skill->proficiency }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">{{ __('ui.no_data') }}</p>
                    @endif
                </div>

                <div class="card" style="display:flex;flex-direction:column;justify-content:space-between;gap:16px;">
                    <div>
                        <h2 class="card-title mb-2"><x-icon name="layers" />{{ __('ui.home_explore_more') }}</h2>
                        <p class="text-secondary">{{ __('ui.home_explore_more_desc') }}</p>
                    </div>
                    <div class="shortcuts-grid">
                        <a href="{{ route('portfolio.about') }}" class="shortcut-card"><x-icon name="user" /><span>{{ __('ui.public_nav_about') }}</span></a>
                        <a href="{{ route('portfolio.education') }}" class="shortcut-card"><x-icon name="graduation" /><span>{{ __('ui.public_nav_education') }}</span></a>
                        <a href="{{ route('portfolio.experience') }}" class="shortcut-card"><x-icon name="briefcase" /><span>{{ __('ui.public_nav_experience') }}</span></a>
                        <a href="{{ route('portfolio.certificates') }}" class="shortcut-card"><x-icon name="award" /><span>{{ __('ui.public_nav_certificates') }}</span></a>
                    </div>
                    <a href="{{ route('portfolio.contact') }}" class="btn btn-primary" style="width:100%;">
                        <x-icon name="send" /><span>{{ __('ui.hero_contact_me') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
