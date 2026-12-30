@extends('layouts.app')

@section('title', __('ui.settings_title'))
@section('topbar_title', __('ui.settings_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.settings_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.settings_subtitle') }}</p>
        </div>
    </div>

    <div class="grid-3">
        @foreach($sectionsMeta as $key => $meta)
            @php
                $badgeText = match ($key) {
                    'locale' => strtoupper($profile->default_locale),
                    'appearance' => ucfirst($profile->default_theme),
                    'social' => $socialCount . ' ' . __('ui.enabled'),
                    'notifications' => $unreadMessagesCount . ' ' . __('ui.unread'),
                    'maintenance' => $profile->maintenance_mode ? __('ui.maintenance_title') : __('ui.enabled'),
                    default => null,
                };
            @endphp
            <a href="{{ route('settings.section', $key) }}" class="card card-hover" style="display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                <div>
                    <div class="card-header mb-2">
                        <div class="stat-icon" style="width:42px;height:42px;">
                            <x-icon :name="$meta['icon']" />
                        </div>
                        <span class="badge badge-neutral">{{ $meta['num'] }} / 9</span>
                    </div>
                    <h2 class="project-title" style="margin-bottom:4px;">{{ __('ui.settings_tab_' . $key) }}</h2>
                    <p class="text-secondary" style="font-size:0.86rem;margin:0;">{{ __('ui.settings_desc_' . $key) }}</p>
                </div>

                <div class="flex-gap" style="justify-content:space-between;border-top:1px solid var(--border-subtle);padding-top:12px;">
                    @if($badgeText)
                        <span class="badge badge-sage">{{ $badgeText }}</span>
                    @else
                        <span></span>
                    @endif
                    <span class="card-link">{{ __('ui.open_section') }} <x-icon name="arrow-left" /></span>
                </div>
            </a>
        @endforeach
    </div>
@endsection
