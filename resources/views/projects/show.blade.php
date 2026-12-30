@extends('layouts.app')

@section('title', $project->localized('title'))
@section('topbar_title', __('ui.project_details'))

@section('content')
    @php
        $statusBadge = match ($project->status) {
            'completed' => ['class' => 'badge-sage', 'label' => __('ui.status_completed')],
            'in_progress' => ['class' => 'badge-warning', 'label' => __('ui.status_in_progress')],
            default => ['class' => 'badge-info', 'label' => __('ui.status_planned')],
        };
    @endphp

    <div class="page-header">
        <div>
            <a href="{{ route('projects.index') }}" class="card-link mb-2">
                <x-icon name="arrow-left" />
                <span>{{ __('ui.back') }}</span>
            </a>
            <h1 class="page-title">{{ $project->localized('title') }}</h1>
            <div class="flex-gap mt-1">
                <span class="badge {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                <span class="badge {{ $project->is_published ? 'badge-sage' : 'badge-danger' }}">
                    {{ $project->is_published ? __('ui.published') : __('ui.unpublished') }}
                </span>
                @if($project->category)
                    <span class="badge badge-neutral">{{ $project->category }}</span>
                @endif
                @if($project->is_featured)
                    <span class="badge badge-sage"><x-icon name="star" />{{ __('ui.featured') }}</span>
                @endif
            </div>
        </div>

        <div class="flex-gap">
            <a href="{{ route('portfolio.project', $project->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                <x-icon name="globe" />
                <span>{{ __('ui.visit_portfolio') }}</span>
            </a>
            @if($project->project_url)
                <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                    <x-icon name="external" />
                    <span>{{ __('ui.live_preview') }}</span>
                </a>
            @endif
            @if($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                    <x-icon name="github" />
                    <span>{{ __('ui.source_code') }}</span>
                </a>
            @endif
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">
                <x-icon name="edit" />
                <span>{{ __('ui.edit') }}</span>
            </a>
        </div>
    </div>

    <div class="grid-dashboard-main">
        <div class="card" style="padding:0;overflow:hidden;">
            <div class="project-thumb" style="aspect-ratio:16/9;">
                @if($project->image_path)
                    <img src="{{ asset($project->image_path) }}" alt="{{ $project->localized('title') }}">
                @else
                    <div class="project-thumb-placeholder">
                        <x-icon name="code" />
                        <span style="font-weight:800;">{{ $project->localized('title') }}</span>
                    </div>
                @endif
            </div>
            <div style="padding:24px;">
                <h2 class="card-title mb-2">{{ __('ui.project_details') }}</h2>
                <p class="text-secondary pre-line">{{ $project->localized('description') ?: $project->localized('short_desc') }}</p>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title mb-3"><x-icon name="code" />{{ __('ui.technologies') }}</h2>
            @if(count($project->techList()) > 0)
                <div class="tag-list mb-4">
                    @foreach($project->techList() as $tech)
                        <span class="tech-tag" style="padding:6px 12px;font-size:0.84rem;">{{ $tech }}</span>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-4">—</p>
            @endif

            <div class="info-list">
                <div class="info-row">
                    <x-icon name="calendar" />
                    <div>
                        <div class="info-row-label">{{ __('ui.completed_at') }}</div>
                        <div class="info-row-val">{{ $project->completed_at?->format('Y-m-d') ?? '—' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <x-icon name="check" />
                    <div>
                        <div class="info-row-label">{{ __('ui.project_status') }}</div>
                        <div class="info-row-val">{{ $statusBadge['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($project->images->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="image" />{{ __('ui.project_gallery') }}</h2>
                <span class="badge badge-sage">{{ $project->images->count() }}</span>
            </div>
            <div class="gallery-grid">
                @foreach($project->images as $img)
                    <div class="gallery-item" data-lightbox-src="{{ asset($img->image_path) }}" data-lightbox-caption="{{ $img->localizedCaption() ?: $project->localized('title') }}">
                        <img src="{{ asset($img->image_path) }}" alt="{{ $img->localizedCaption() }}" loading="lazy">
                        @if($img->localizedCaption())
                            <div class="gallery-caption">{{ $img->localizedCaption() }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($relatedProjects->count() > 0)
        <div class="mt-4">
            <h2 class="card-title mb-3"><x-icon name="folder" />{{ __('ui.latest_projects') }}</h2>
            <div class="grid-3">
                @foreach($relatedProjects as $item)
                    <x-project-card :project="$item" />
                @endforeach
            </div>
        </div>
    @endif
@endsection
