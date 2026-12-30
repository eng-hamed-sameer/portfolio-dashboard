@extends('layouts.public')

@section('meta_title', $project->localized('title') . ' — ' . ($siteProfile?->localized('site_name') ?: 'Hamed Sameer'))
@section('meta_description', $project->localized('short_desc') ?: $project->localized('description'))
@if($project->image_path)
    @section('og_image', asset($project->image_path))
@endif

@section('content')
@php
    $statusBadge = match ($project->status) {
        'completed' => ['class' => 'badge-sage', 'label' => __('ui.status_completed')],
        'in_progress' => ['class' => 'badge-warning', 'label' => __('ui.status_in_progress')],
        default => ['class' => 'badge-info', 'label' => __('ui.status_planned')],
    };
@endphp

<section class="portfolio-section" style="border-bottom:0;">
    <div class="public-container">
        <div class="page-header">
            <div>
                <a href="{{ route('portfolio.projects') }}" class="card-link mb-2">
                    <x-icon name="arrow-left" />
                    <span>{{ __('ui.back') }}</span>
                </a>
                <h1 class="page-title" style="font-size:2rem;">{{ $project->localized('title') }}</h1>
                <div class="flex-gap mt-2">
                    @if($project->category)
                        <span class="badge badge-neutral">{{ $project->category }}</span>
                    @endif
                    <span class="badge {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                    @if($project->is_featured)
                        <span class="badge badge-sage"><x-icon name="star" />{{ __('ui.featured') }}</span>
                    @endif
                    @if($project->completed_at)
                        <span class="text-muted" style="font-size:0.86rem;display:inline-flex;align-items:center;gap:5px;">
                            <x-icon name="calendar" />
                            {{ $siteProfile ? $siteProfile->formatDate($project->completed_at) : $project->completed_at->format('Y-m-d') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex-gap">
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
                @auth
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">
                        <x-icon name="edit" />
                        <span>{{ __('ui.edit') }}</span>
                    </a>
                @endauth
            </div>
        </div>

        <div class="grid-dashboard-main">
            <div class="card" style="padding:0;overflow:hidden;">
                <div class="project-thumb" style="aspect-ratio:16/9;"
                     @if($project->image_path) data-lightbox-src="{{ asset($project->image_path) }}" data-lightbox-caption="{{ $project->localized('title') }}" style="aspect-ratio:16/9;cursor:pointer;" @endif>
                    @if($project->image_path)
                        <img src="{{ asset($project->image_path) }}" alt="{{ $project->localized('title') }}">
                    @else
                        <div class="project-thumb-placeholder">
                            <x-icon name="code" />
                            <span style="font-weight:800;">{{ $project->localized('title') }}</span>
                        </div>
                    @endif
                </div>

                <div style="padding:26px;">
                    @if($project->localized('short_desc'))
                        <p class="text-primary" style="font-size:1.05rem;font-weight:600;margin-top:0;">{{ $project->localized('short_desc') }}</p>
                    @endif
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
                    @if($project->category)
                        <div class="info-row">
                            <x-icon name="folder" />
                            <div>
                                <div class="info-row-label">{{ __('ui.project_category') }}</div>
                                <div class="info-row-val">{{ $project->category }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- معرض صور المشروع مع التكبير (Lightbox) --}}
        @if($project->images->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h2 class="card-title"><x-icon name="image" />{{ __('ui.project_gallery') }}</h2>
                    <span class="badge badge-sage">{{ $project->images->count() }}</span>
                </div>
                <div class="gallery-grid">
                    @foreach($project->images as $img)
                        <div class="gallery-item" data-lightbox-src="{{ asset($img->image_path) }}" data-lightbox-caption="{{ $img->localizedCaption() ?: $project->localized('title') }}">
                            <img src="{{ asset($img->image_path) }}" alt="{{ $img->localizedCaption() ?: $project->localized('title') }}" loading="lazy">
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
                <h2 class="card-title mb-3"><x-icon name="folder" />{{ __('ui.related_projects') }}</h2>
                <div class="grid-3">
                    @foreach($relatedProjects as $item)
                        <article class="card card-hover project-card">
                            <a href="{{ route('portfolio.project', $item->slug) }}" class="project-thumb" style="display:block;">
                                @if($item->image_path)
                                    <img src="{{ asset($item->image_path) }}" alt="{{ $item->localized('title') }}" loading="lazy">
                                @else
                                    <div class="project-thumb-placeholder">
                                        <x-icon name="code" />
                                    </div>
                                @endif
                            </a>
                            <div class="project-body">
                                <h3 class="project-title"><a href="{{ route('portfolio.project', $item->slug) }}">{{ $item->localized('title') }}</a></h3>
                                <p class="project-desc">{{ Str::limit($item->localized('short_desc'), 95) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
