@extends('layouts.app')

@php
    $isEdit = $project->exists;
    $pageTitle = $isEdit ? __('ui.project_edit') : __('ui.project_add');
@endphp

@section('title', $pageTitle)
@section('topbar_title', $pageTitle)

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $pageTitle }}</h1>
            <p class="page-subtitle">{{ __('ui.required_fields_note') }}</p>
        </div>
        <div class="flex-gap">
            @if($isEdit)
                <a href="{{ route('portfolio.project', $project->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                    <x-icon name="globe" />
                    <span>{{ __('ui.live_preview') }}</span>
                </a>
            @endif
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" />
                <span>{{ __('ui.back') }}</span>
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <form method="POST"
              action="{{ $isEdit ? route('projects.update', $project) : route('projects.store') }}"
              enctype="multipart/form-data"
              data-loading-submit>
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="title_ar" class="form-label">{{ __('ui.project_title_ar') }} *</label>
                    <input id="title_ar" name="title_ar" class="form-control" value="{{ old('title_ar', $project->title_ar) }}" required>
                </div>
                <div class="form-group">
                    <label for="title_en" class="form-label">{{ __('ui.project_title_en') }} *</label>
                    <input id="title_en" name="title_en" class="form-control" value="{{ old('title_en', $project->title_en) }}" required>
                </div>
                <div class="form-group">
                    <label for="category" class="form-label">{{ __('ui.project_category') }}</label>
                    <input id="category" name="category" class="form-control" value="{{ old('category', $project->category) }}" placeholder="{{ __('ui.project_category_placeholder') }}">
                </div>
                <div class="form-group">
                    <label for="technologies" class="form-label">{{ __('ui.project_technologies') }}</label>
                    <input id="technologies" name="technologies" class="form-control" value="{{ old('technologies', $project->technologies) }}" placeholder="Laravel 12, PHP 8.4, SQLite, Blade, CSS3">
                </div>
                <div class="form-group">
                    <label for="short_desc_ar" class="form-label">{{ __('ui.project_short_ar') }}</label>
                    <textarea id="short_desc_ar" name="short_desc_ar" class="form-control" style="min-height:80px;">{{ old('short_desc_ar', $project->short_desc_ar) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="short_desc_en" class="form-label">{{ __('ui.project_short_en') }}</label>
                    <textarea id="short_desc_en" name="short_desc_en" class="form-control" style="min-height:80px;">{{ old('short_desc_en', $project->short_desc_en) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="description_ar" class="form-label">{{ __('ui.project_desc_ar') }}</label>
                    <textarea id="description_ar" name="description_ar" class="form-control" style="min-height:130px;">{{ old('description_ar', $project->description_ar) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="description_en" class="form-label">{{ __('ui.project_desc_en') }}</label>
                    <textarea id="description_en" name="description_en" class="form-control" style="min-height:130px;">{{ old('description_en', $project->description_en) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="project_url" class="form-label">{{ __('ui.project_url') }}</label>
                    <input id="project_url" type="url" name="project_url" class="form-control" value="{{ old('project_url', $project->project_url) }}" placeholder="https://...">
                </div>
                <div class="form-group">
                    <label for="github_url" class="form-label">{{ __('ui.github_url') }}</label>
                    <input id="github_url" type="url" name="github_url" class="form-control" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/...">
                </div>
                <div class="form-group">
                    <label for="status" class="form-label">{{ __('ui.project_status') }} *</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="completed" @selected(old('status', $project->status) === 'completed')>{{ __('ui.status_completed') }}</option>
                        <option value="in_progress" @selected(old('status', $project->status) === 'in_progress')>{{ __('ui.status_in_progress') }}</option>
                        <option value="planned" @selected(old('status', $project->status) === 'planned')>{{ __('ui.status_planned') }}</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="completed_at" class="form-label">{{ __('ui.completed_at') }}</label>
                    <input id="completed_at" type="date" name="completed_at" class="form-control" value="{{ old('completed_at', $project->completed_at?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label for="image" class="form-label">{{ __('ui.project_image') }}</label>
                    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control" data-image-preview="projectMainPreview">
                    <span class="form-hint">{{ __('ui.avatar_hint') }}</span>
                    <div id="projectMainPreview" class="mt-2" style="max-width:260px;border-radius:10px;overflow:hidden;border:1px solid var(--border);">
                        @if($project->image_path)
                            <img src="{{ asset($project->image_path) }}" alt="{{ $project->localized('title') }}">
                        @endif
                    </div>
                    @if($isEdit && $project->image_path)
                        <label class="form-check mt-1">
                            <input type="checkbox" name="remove_image" value="1">
                            <span>{{ __('ui.remove_image') }}</span>
                        </label>
                    @endif
                </div>
                <div class="form-group">
                    <label for="sort_order" class="form-label">{{ __('ui.sort_order') }}</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $project->sort_order ?? 0) }}">
                </div>
                <div class="form-group full">
                    <label for="gallery" class="form-label">{{ __('ui.project_gallery') }}</label>
                    <input id="gallery" type="file" name="gallery[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    <span class="form-hint">{{ __('ui.gallery_multi_hint') }}</span>
                </div>
                <div class="form-group full">
                    <div class="flex-gap" style="gap:20px;">
                        <label class="form-check">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
                            <span>{{ __('ui.is_featured') }}</span>
                        </label>
                        <label class="form-check">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published ?? true))>
                            <span>{{ __('ui.is_published') }}</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex-gap mt-2">
                <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">
                    <x-icon name="check" />
                    <span>{{ $isEdit ? __('ui.save') : __('ui.create') }}</span>
                </button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </div>

    {{-- إدارة معرض صور المشروع (في وضع التعديل) --}}
    @if($isEdit)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="image" />{{ __('ui.project_gallery') }}</h2>
                <span class="badge badge-sage">{{ $project->images->count() }}</span>
            </div>

            @if($project->images->count() > 0)
                <div class="gallery-grid mb-4">
                    @foreach($project->images as $img)
                        <div style="border:1px solid var(--border);border-radius:10px;overflow:hidden;background:var(--bg-surface);">
                            <div class="gallery-item" style="border:0;border-radius:0;" data-lightbox-src="{{ asset($img->image_path) }}" data-lightbox-caption="{{ $img->localizedCaption() ?: $project->localized('title') }}">
                                <img src="{{ asset($img->image_path) }}" alt="{{ $img->localizedCaption() }}">
                            </div>
                            <div style="padding:8px 10px;display:flex;align-items:center;justify-content:space-between;gap:6px;">
                                <span class="text-muted" style="font-size:0.75rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $img->localizedCaption() ?: '—' }}</span>
                                <form method="POST" action="{{ route('projects.images.destroy', [$project, $img]) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" style="width:26px;height:26px;" title="{{ __('ui.delete') }}">
                                        <x-icon name="trash" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-3">{{ __('ui.gallery_empty') }}</p>
            @endif

            <form method="POST" action="{{ route('projects.images.store', $project) }}" enctype="multipart/form-data" data-loading-submit>
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="gallery_image">{{ __('ui.gallery_add_image') }} *</label>
                        <input id="gallery_image" type="file" name="gallery_image" accept=".jpg,.jpeg,.png,.webp" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="caption_ar">{{ __('ui.gallery_caption_ar') }}</label>
                        <input id="caption_ar" name="caption_ar" class="form-control">
                    </div>
                    <div class="form-group full">
                        <label class="form-label" for="caption_en">{{ __('ui.gallery_caption_en') }}</label>
                        <input id="caption_en" name="caption_en" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-secondary" data-loading-text="{{ __('ui.loading') }}">
                    <x-icon name="plus" />
                    <span>{{ __('ui.gallery_add_image') }}</span>
                </button>
            </form>
        </div>
    @endif
@endsection
