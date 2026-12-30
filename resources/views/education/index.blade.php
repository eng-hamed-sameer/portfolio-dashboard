@extends('layouts.app')

@section('title', __('ui.education_title'))
@section('topbar_title', __('ui.education_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.education_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.education_subtitle') }}</p>
        </div>
    </div>

    @if($educations->count() > 0)
        <div class="timeline mb-4">
            @foreach($educations as $item)
                <div class="card timeline-item">
                    <div class="timeline-marker">
                        <x-icon name="graduation" />
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-head">
                            <div>
                                <h2 class="timeline-title">
                                    {{ $item->localized('degree') }}
                                    @if(! ($item->is_published ?? true))
                                        <span class="badge badge-danger">{{ __('ui.unpublished') }}</span>
                                    @endif
                                </h2>
                                <div class="timeline-sub">{{ $item->localized('institution') }} @if($item->localized('field')) · {{ $item->localized('field') }} @endif</div>
                            </div>
                            <div class="flex-gap">
                                <span class="badge badge-sage">{{ $item->start_year }} — {{ $item->is_current ? __('ui.present') : ($item->end_year ?? '—') }}</span>
                                @if($item->grade)
                                    <span class="badge badge-neutral">{{ $item->grade }}</span>
                                @endif
                                <form method="POST" action="{{ route('education.toggle-publish', $item) }}" class="inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary btn-sm btn-icon" title="{{ ($item->is_published ?? true) ? __('ui.unpublish') : __('ui.publish') }}">
                                        <x-icon :name="($item->is_published ?? true) ? 'eye' : 'eye-off'" />
                                    </button>
                                </form>
                                <a href="{{ route('education.edit', $item) }}" class="btn btn-secondary btn-sm btn-icon" title="{{ __('ui.edit') }}"><x-icon name="edit" /></a>
                                <form method="POST" action="{{ route('education.destroy', $item) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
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
            <x-icon name="graduation" />
            <p>{{ __('ui.no_data') }}</p>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><x-icon name="plus" />{{ __('ui.education_add') }}</h2>
        </div>
        <form method="POST" action="{{ route('education.store') }}" data-loading-submit>
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="degree_ar">{{ __('ui.degree_ar') }} *</label>
                    <input id="degree_ar" name="degree_ar" class="form-control" required value="{{ old('degree_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="degree_en">{{ __('ui.degree_en') }} *</label>
                    <input id="degree_en" name="degree_en" class="form-control" required value="{{ old('degree_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="institution_ar">{{ __('ui.institution_ar') }} *</label>
                    <input id="institution_ar" name="institution_ar" class="form-control" required value="{{ old('institution_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="institution_en">{{ __('ui.institution_en') }} *</label>
                    <input id="institution_en" name="institution_en" class="form-control" required value="{{ old('institution_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="field_ar">{{ __('ui.field_ar') }}</label>
                    <input id="field_ar" name="field_ar" class="form-control" value="{{ old('field_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="field_en">{{ __('ui.field_en') }}</label>
                    <input id="field_en" name="field_en" class="form-control" value="{{ old('field_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="start_year">{{ __('ui.start_year') }} *</label>
                    <input id="start_year" type="number" min="1980" max="2050" name="start_year" class="form-control" required value="{{ old('start_year', date('Y') - 4) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="end_year">{{ __('ui.end_year') }}</label>
                    <input id="end_year" type="number" min="1980" max="2050" name="end_year" class="form-control" value="{{ old('end_year', date('Y')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="grade">{{ __('ui.grade') }}</label>
                    <input id="grade" name="grade" class="form-control" value="{{ old('grade') }}">
                </div>
                <div class="form-group" style="justify-content:center;">
                    <div class="flex-gap" style="gap:16px;">
                        <label class="form-check">
                            <input type="checkbox" name="is_current" value="1" @checked(old('is_current'))>
                            <span>{{ __('ui.currently_studying') }}</span>
                        </label>
                        <label class="form-check">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" name="is_published" value="1" checked>
                            <span>{{ __('ui.is_published') }}</span>
                        </label>
                    </div>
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
            <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.education_add') }}</button>
        </form>
    </div>
@endsection
