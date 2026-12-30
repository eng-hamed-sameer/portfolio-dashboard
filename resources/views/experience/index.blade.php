@extends('layouts.app')

@section('title', __('ui.experience_title'))
@section('topbar_title', __('ui.experience_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.experience_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.experience_subtitle') }}</p>
        </div>
    </div>

    @if($experiences->count() > 0)
        <div class="timeline mb-4">
            @foreach($experiences as $item)
                <div class="card timeline-item">
                    <div class="timeline-marker">
                        <x-icon name="briefcase" />
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-head">
                            <div>
                                <h2 class="timeline-title">
                                    {{ $item->localized('role') }}
                                    @if(! ($item->is_published ?? true))
                                        <span class="badge badge-danger">{{ __('ui.unpublished') }}</span>
                                    @endif
                                </h2>
                                <div class="timeline-sub">
                                    {{ $item->localized('company') }}
                                    @if($item->localized('location')) · {{ $item->localized('location') }} @endif
                                </div>
                            </div>
                            <div class="flex-gap">
                                <span class="badge badge-info">{{ __('ui.type_' . $item->type) }}</span>
                                <span class="badge badge-sage">
                                    {{ $item->start_date?->format('Y-m') }} — {{ $item->is_current ? __('ui.present') : ($item->end_date?->format('Y-m') ?? '—') }}
                                </span>
                                <form method="POST" action="{{ route('experience.toggle-publish', $item) }}" class="inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary btn-sm btn-icon" title="{{ ($item->is_published ?? true) ? __('ui.unpublish') : __('ui.publish') }}">
                                        <x-icon :name="($item->is_published ?? true) ? 'eye' : 'eye-off'" />
                                    </button>
                                </form>
                                <a href="{{ route('experience.edit', $item) }}" class="btn btn-secondary btn-sm btn-icon" title="{{ __('ui.edit') }}"><x-icon name="edit" /></a>
                                <form method="POST" action="{{ route('experience.destroy', $item) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" title="{{ __('ui.delete') }}"><x-icon name="trash" /></button>
                                </form>
                            </div>
                        </div>
                        @if($item->localized('description'))
                            <p class="timeline-desc">{{ $item->localized('description') }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card empty-state mb-4">
            <x-icon name="briefcase" />
            <p>{{ __('ui.no_data') }}</p>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><x-icon name="plus" />{{ __('ui.experience_add') }}</h2>
        </div>
        <form method="POST" action="{{ route('experience.store') }}" data-loading-submit>
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="role_ar">{{ __('ui.role_ar') }} *</label>
                    <input id="role_ar" name="role_ar" class="form-control" required value="{{ old('role_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="role_en">{{ __('ui.role_en') }} *</label>
                    <input id="role_en" name="role_en" class="form-control" required value="{{ old('role_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="company_ar">{{ __('ui.company_ar') }} *</label>
                    <input id="company_ar" name="company_ar" class="form-control" required value="{{ old('company_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="company_en">{{ __('ui.company_en') }} *</label>
                    <input id="company_en" name="company_en" class="form-control" required value="{{ old('company_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="type">{{ __('ui.exp_type') }} *</label>
                    <select id="type" name="type" class="form-control" required>
                        @foreach(['work', 'internship', 'freelance', 'training'] as $t)
                            <option value="{{ $t }}">{{ __('ui.type_' . $t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="justify-content:center;">
                    <div class="flex-gap" style="gap:16px;">
                        <label class="form-check">
                            <input type="checkbox" name="is_current" value="1" @checked(old('is_current'))>
                            <span>{{ __('ui.currently_working') }}</span>
                        </label>
                        <label class="form-check">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" name="is_published" value="1" checked>
                            <span>{{ __('ui.is_published') }}</span>
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="location_ar">{{ __('ui.location_ar') }}</label>
                    <input id="location_ar" name="location_ar" class="form-control" value="{{ old('location_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="location_en">{{ __('ui.location_en') }}</label>
                    <input id="location_en" name="location_en" class="form-control" value="{{ old('location_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="start_date">{{ __('ui.start_date') }} *</label>
                    <input id="start_date" type="date" name="start_date" class="form-control" required value="{{ old('start_date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="end_date">{{ __('ui.end_date') }}</label>
                    <input id="end_date" type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_ar">{{ __('ui.description_ar') }}</label>
                    <textarea id="description_ar" name="description_ar" class="form-control" style="min-height:80px;">{{ old('description_ar') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_en">{{ __('ui.description_en') }}</label>
                    <textarea id="description_en" name="description_en" class="form-control" style="min-height:80px;">{{ old('description_en') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.experience_add') }}</button>
        </form>
    </div>
@endsection
