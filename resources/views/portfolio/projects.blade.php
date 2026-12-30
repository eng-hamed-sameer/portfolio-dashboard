@extends('layouts.public')

@section('meta_title', __('ui.projects_title') . ' — ' . ($profile?->localized('site_name') ?: 'Hamed Sameer'))
@section('meta_description', __('ui.section_projects_sub'))

@section('content')
<section class="portfolio-section" style="border-bottom:0;">
    <div class="public-container">
        <div class="section-heading">
            <span class="section-kicker"><x-icon name="folder" />{{ __('ui.public_nav_projects') }}</span>
            <h1 class="section-title">{{ __('ui.projects_title') }}</h1>
            <p class="section-subtitle">{{ __('ui.section_projects_sub') }}</p>
        </div>

        @if($projectCategories->count() > 0)
            <div class="filter-tabs mb-4" style="justify-content:center;">
                <a href="{{ route('portfolio.projects') }}" class="btn btn-sm {{ $selectedCategory === '' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.all_categories') }}</a>
                @foreach($projectCategories as $cat)
                    <a href="{{ route('portfolio.projects', ['category' => $cat]) }}" class="btn btn-sm {{ $selectedCategory === $cat ? 'btn-primary' : 'btn-secondary' }}">{{ $cat }}</a>
                @endforeach
            </div>
        @endif

        @if($projects->count() > 0)
            <div class="grid-3">
                @foreach($projects as $project)
                    @php
                        $statusBadge = match ($project->status) {
                            'completed' => ['class' => 'badge-sage', 'label' => __('ui.status_completed')],
                            'in_progress' => ['class' => 'badge-warning', 'label' => __('ui.status_in_progress')],
                            default => ['class' => 'badge-info', 'label' => __('ui.status_planned')],
                        };
                    @endphp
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
                            <span class="badge {{ $statusBadge['class'] }} project-status-float">{{ $statusBadge['label'] }}</span>
                            @if($project->is_featured)
                                <span class="badge badge-sage project-visibility-float"><x-icon name="star" />{{ __('ui.featured') }}</span>
                            @endif
                        </a>

                        <div class="project-body">
                            @if($project->category)
                                <div class="text-sage mb-1" style="font-size:0.75rem;font-weight:800;">{{ $project->category }}</div>
                            @endif
                            <h2 class="project-title">
                                <a href="{{ route('portfolio.project', $project->slug) }}">{{ $project->localized('title') }}</a>
                            </h2>
                            <p class="project-desc">{{ Str::limit($project->localized('short_desc') ?: $project->localized('description'), 120) }}</p>

                            @if(count($project->techList()) > 0)
                                <div class="tag-list">
                                    @foreach(array_slice($project->techList(), 0, 4) as $tech)
                                        <span class="tech-tag">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="project-footer">
                            <div class="flex-gap">
                                <a href="{{ route('portfolio.project', $project->slug) }}" class="btn btn-secondary btn-sm">
                                    <x-icon name="eye" />
                                    <span>{{ __('ui.details') }}</span>
                                </a>
                                @if($project->images->count() > 0)
                                    <span class="badge badge-neutral"><x-icon name="image" />{{ $project->images->count() }}</span>
                                @endif
                            </div>
                            <div class="flex-gap">
                                @if($project->github_url)
                                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm btn-icon" title="{{ __('ui.source_code') }}">
                                        <x-icon name="github" />
                                    </a>
                                @endif
                                @if($project->project_url)
                                    <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm btn-icon" title="{{ __('ui.live_preview') }}">
                                        <x-icon name="external" />
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="card empty-state">
                <x-icon name="folder" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
