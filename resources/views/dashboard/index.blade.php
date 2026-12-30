@extends('layouts.app')

@section('title', __('ui.dashboard_title'))
@section('topbar_title', __('ui.dashboard_title'))

@section('content')
    @php
        $ownerName = $profile ? $profile->localized('full_name') : ($currentLocale === 'ar' ? 'حامد سمير' : 'Hamed Sameer');
        $initials = $currentLocale === 'ar' ? 'ح س' : 'HS';
    @endphp

    {{-- بطاقة الترحيب الشخصية --}}
    <section class="card hero-card">
        <div class="hero-main">
            <div class="avatar-frame">
                <div class="avatar-inner">
                    @if($profile?->avatar_path)
                        <img src="{{ asset($profile->avatar_path) }}" alt="{{ $ownerName }}">
                    @else
                        <span>{{ $initials }}</span>
                    @endif
                </div>
            </div>
            <div>
                <div class="hero-greeting">{{ __('ui.welcome_back') }}</div>
                <h1 class="hero-name">{{ $ownerName }} <span class="text-muted" style="font-size:1.05rem;font-weight:700;">| {{ $currentLocale === 'ar' ? 'Hamed Sameer' : 'حامد سمير' }}</span></h1>
                @if($profile?->localized('title'))
                    <div class="hero-role">{{ $profile->localized('title') }}</div>
                @endif
                @if($profile?->localized('short_bio'))
                    <p class="hero-bio">{{ Str::limit($profile->localized('short_bio'), 180) }}</p>
                @endif
            </div>
        </div>

        <div class="hero-actions">
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <x-icon name="plus" />
                <span>{{ __('ui.project_add') }}</span>
            </a>
            <a href="{{ route('portfolio.home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                <x-icon name="globe" />
                <span>{{ __('ui.visit_portfolio') }}</span>
            </a>
        </div>
    </section>

    {{-- إحصائيات حقيقية من قاعدة البيانات --}}
    <section class="grid-stats">
        <x-stat-card icon="folder" :value="$stats['projects']" :label="__('ui.stat_projects') . ' (' . $stats['published_projects'] . ' ' . __('ui.published') . ')'" />
        <x-stat-card icon="code" :value="$stats['skills']" :label="__('ui.stat_skills')" />
        <x-stat-card icon="graduation" :value="$stats['education']" :label="__('ui.stat_education')" />
        <x-stat-card icon="briefcase" :value="$stats['experiences']" :label="__('ui.stat_experiences_count')" />
    </section>

    <section class="grid-stats" style="margin-top:-6px;">
        <x-stat-card icon="award" :value="$stats['certificates']" :label="__('ui.stat_certificates')" />
        <x-stat-card icon="mail" :value="$stats['unread_messages']" :label="__('ui.stat_messages')" />
        <x-stat-card icon="bell" :value="$stats['unread_notifications']" :label="__('ui.nav_notifications')" />
        <x-stat-card icon="clock" :value="$stats['years_experience'] . ' ' . __('ui.years_suffix')" :label="__('ui.stat_experience')" />
    </section>

    {{-- أحدث المشاريع + المهارات --}}
    <section class="grid-dashboard-main">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="folder" />{{ __('ui.latest_projects') }}</h2>
                <a href="{{ route('projects.index') }}" class="card-link">{{ __('ui.view_all') }}</a>
            </div>

            @if($latestProjects->count() > 0)
                <div class="grid-2">
                    @foreach($latestProjects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <x-icon name="folder" />
                    <p>{{ __('ui.no_data') }}</p>
                </div>
            @endif
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="code" />{{ __('ui.skills_overview') }}</h2>
                <a href="{{ route('skills.index') }}" class="card-link">{{ __('ui.view_all') }}</a>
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
                <div class="empty-state">
                    <x-icon name="code" />
                    <p>{{ __('ui.no_data') }}</p>
                </div>
            @endif

            @if($latestMessages->count() > 0)
                <div style="margin-top:24px;border-top:1px solid var(--border-subtle);padding-top:18px;">
                    <div class="card-header mb-2">
                        <h3 class="card-title" style="font-size:0.98rem;"><x-icon name="mail" />{{ __('ui.latest_messages') }}</h3>
                        <a href="{{ route('contact.index') }}" class="card-link">{{ __('ui.view_all') }}</a>
                    </div>
                    <div class="activity-list">
                        @foreach($latestMessages as $msg)
                            <a href="{{ route('contact.messages.show', $msg) }}" class="activity-item" style="align-items:center;">
                                <span class="activity-dot" style="{{ $msg->is_read ? 'opacity:0.35;' : '' }}"></span>
                                <div style="min-width:0;flex:1;">
                                    <div class="activity-text" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $msg->sender_name }} — {{ $msg->subject }}</div>
                                    <div class="activity-time">{{ $msg->created_at?->diffForHumans() }}</div>
                                </div>
                                @if(! $msg->is_read)
                                    <span class="badge badge-sage">{{ __('ui.unread') }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- سجل النشاط + اختصارات سريعة --}}
    <section class="grid-dashboard-bottom">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="activity" />{{ __('ui.recent_activity') }}</h2>
                <a href="{{ route('activity.index') }}" class="card-link">{{ __('ui.view_all') }}</a>
            </div>

            @if($activities->count() > 0)
                <div class="activity-list">
                    @foreach($activities as $activity)
                        <div class="activity-item">
                            <span class="activity-dot"></span>
                            <div>
                                <div class="activity-text">{{ $activity->localizedDescription() }}</div>
                                <div class="activity-time">{{ $activity->created_at?->diffForHumans() }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <x-icon name="activity" />
                    <p>{{ __('ui.no_data') }}</p>
                </div>
            @endif
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="star" />{{ __('ui.quick_shortcuts') }}</h2>
            </div>

            <div class="shortcuts-grid">
                <a href="{{ route('projects.create') }}" class="shortcut-card">
                    <x-icon name="plus" />
                    <span>{{ __('ui.shortcut_add_project') }}</span>
                </a>
                <a href="{{ route('about.index') }}" class="shortcut-card">
                    <x-icon name="user" />
                    <span>{{ __('ui.shortcut_edit_about') }}</span>
                </a>
                <a href="{{ route('skills.index') }}" class="shortcut-card">
                    <x-icon name="code" />
                    <span>{{ __('ui.shortcut_manage_skills') }}</span>
                </a>
                <a href="{{ route('contact.index') }}" class="shortcut-card">
                    <x-icon name="mail" />
                    <span>{{ __('ui.shortcut_contact') }}</span>
                </a>
                <a href="{{ route('backups.index') }}" class="shortcut-card">
                    <x-icon name="database" />
                    <span>{{ __('ui.shortcut_backups') }}</span>
                </a>
                <a href="{{ route('settings.index') }}" class="shortcut-card">
                    <x-icon name="settings" />
                    <span>{{ __('ui.shortcut_settings') }}</span>
                </a>
            </div>
        </div>
    </section>
@endsection
