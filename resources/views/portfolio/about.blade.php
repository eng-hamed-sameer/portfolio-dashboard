@extends('layouts.public')

@php
    $locale = $currentLocale ?? app()->getLocale();
    $primaryName = $profile ? $profile->localized('full_name') : ($locale === 'ar' ? 'حامد سمير' : 'Hamed Sameer');
@endphp

@section('meta_title', __('ui.about_title') . ' — ' . ($profile?->localized('site_name') ?: 'Hamed Sameer'))
@section('meta_description', $profile?->localized('short_bio'))

@section('content')
<section class="portfolio-section" style="border-bottom:0;">
    <div class="public-container">
        <div class="section-heading">
            <span class="section-kicker"><x-icon name="user" />{{ __('ui.public_nav_about') }}</span>
            <h1 class="section-title">{{ __('ui.about_title') }}</h1>
            <p class="section-subtitle">{{ __('ui.section_about_sub') }}</p>
        </div>

        <div class="grid-dashboard-main">
            <div class="card">
                @if($profile?->localized('short_bio'))
                    <h2 class="card-title mb-2"><x-icon name="user" />{{ __('ui.about_short_heading') }}</h2>
                    <p class="text-secondary mb-4">{{ $profile->localized('short_bio') }}</p>
                @endif

                @if($profile?->localized('about'))
                    <h2 class="card-title mb-2"><x-icon name="layers" />{{ __('ui.about_bio_heading') }}</h2>
                    <p class="text-secondary pre-line mb-4">{{ $profile->localized('about') }}</p>
                @endif

                @if($profile?->localized('goals'))
                    <h2 class="card-title mb-2"><x-icon name="target" />{{ __('ui.about_goals_heading') }}</h2>
                    <p class="text-secondary pre-line">{{ $profile->localized('goals') }}</p>
                @endif

                <div class="flex-gap mt-4">
                    <a href="{{ route('portfolio.projects') }}" class="btn btn-primary">
                        <x-icon name="folder" /><span>{{ __('ui.hero_explore_projects') }}</span>
                    </a>
                    <a href="{{ route('portfolio.contact') }}" class="btn btn-secondary">
                        <x-icon name="mail" /><span>{{ __('ui.hero_contact_me') }}</span>
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="portrait-4x6-wrap mb-4">
                    <div class="portrait-4x6">
                        @if($profile?->avatar_path)
                            <img src="{{ asset($profile->avatar_path) }}" alt="{{ $primaryName }}">
                        @else
                            <div class="portrait-placeholder">
                                <x-icon name="user" />
                                <span>{{ $primaryName }}</span>
                            </div>
                        @endif
                    </div>
                    <div style="text-align:center;margin-top:14px;">
                        <div style="font-size:1.18rem;font-weight:800;">{{ $primaryName }}</div>
                        @if($profile?->localized('title'))
                            <div class="text-sage" style="font-size:0.88rem;font-weight:700;margin-top:2px;">{{ $profile->localized('title') }}</div>
                        @endif
                    </div>
                </div>

                <h2 class="card-title mb-3"><x-icon name="shield" />{{ __('ui.about_info_heading') }}</h2>
                <div class="info-list">
                    @if($profile?->localized('location'))
                        <div class="info-row">
                            <x-icon name="pin" />
                            <div>
                                <div class="info-row-label">{{ __('ui.location') }}</div>
                                <div class="info-row-val">{{ $profile->localized('location') }}</div>
                            </div>
                        </div>
                    @endif
                    @if($profile?->localized('availability'))
                        <div class="info-row">
                            <x-icon name="clock" />
                            <div>
                                <div class="info-row-label">{{ __('ui.availability') }}</div>
                                <div class="info-row-val">{{ $profile->localized('availability') }}</div>
                            </div>
                        </div>
                    @endif
                    <div class="info-row">
                        <x-icon name="briefcase" />
                        <div>
                            <div class="info-row-label">{{ __('ui.years_experience') }}</div>
                            <div class="info-row-val">{{ $profile?->years_experience ?? 0 }} {{ __('ui.years_suffix') }}</div>
                        </div>
                    </div>
                    @if($profile?->email)
                        <div class="info-row">
                            <x-icon name="mail" />
                            <div>
                                <div class="info-row-label">{{ __('ui.email') }}</div>
                                <a href="mailto:{{ $profile->email }}" class="info-row-val">{{ $profile->email }}</a>
                            </div>
                        </div>
                    @endif
                    @if($profile?->phone)
                        <div class="info-row">
                            <x-icon name="phone" />
                            <div>
                                <div class="info-row-label">{{ __('ui.phone') }}</div>
                                <div class="info-row-val" dir="ltr" style="display:inline-block;">{{ $profile->phone }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
