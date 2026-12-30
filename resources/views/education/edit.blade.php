@extends('layouts.app')

@section('title', __('ui.education_edit'))
@section('topbar_title', __('ui.education_edit'))

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{ __('ui.education_edit') }}</h1>
        <a href="{{ route('education.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" /><span>{{ __('ui.back') }}</span></a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('education.update', $education) }}" data-loading-submit>
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="degree_ar">{{ __('ui.degree_ar') }} *</label>
                    <input id="degree_ar" name="degree_ar" class="form-control" required value="{{ old('degree_ar', $education->degree_ar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="degree_en">{{ __('ui.degree_en') }} *</label>
                    <input id="degree_en" name="degree_en" class="form-control" required value="{{ old('degree_en', $education->degree_en) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="institution_ar">{{ __('ui.institution_ar') }} *</label>
                    <input id="institution_ar" name="institution_ar" class="form-control" required value="{{ old('institution_ar', $education->institution_ar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="institution_en">{{ __('ui.institution_en') }} *</label>
                    <input id="institution_en" name="institution_en" class="form-control" required value="{{ old('institution_en', $education->institution_en) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="field_ar">{{ __('ui.field_ar') }}</label>
                    <input id="field_ar" name="field_ar" class="form-control" value="{{ old('field_ar', $education->field_ar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="field_en">{{ __('ui.field_en') }}</label>
                    <input id="field_en" name="field_en" class="form-control" value="{{ old('field_en', $education->field_en) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="start_year">{{ __('ui.start_year') }} *</label>
                    <input id="start_year" type="number" min="1980" max="2050" name="start_year" class="form-control" required value="{{ old('start_year', $education->start_year) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="end_year">{{ __('ui.end_year') }}</label>
                    <input id="end_year" type="number" min="1980" max="2050" name="end_year" class="form-control" value="{{ old('end_year', $education->end_year) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="grade">{{ __('ui.grade') }}</label>
                    <input id="grade" name="grade" class="form-control" value="{{ old('grade', $education->grade) }}">
                </div>
                <div class="form-group" style="justify-content:center;">
                    <div class="flex-gap" style="gap:16px;">
                        <label class="form-check">
                            <input type="checkbox" name="is_current" value="1" @checked(old('is_current', $education->is_current))>
                            <span>{{ __('ui.currently_studying') }}</span>
                        </label>
                        <label class="form-check">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $education->is_published ?? true))>
                            <span>{{ __('ui.is_published') }}</span>
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_ar">{{ __('ui.description_ar') }}</label>
                    <textarea id="description_ar" name="description_ar" class="form-control" style="min-height:80px;">{{ old('description_ar', $education->description_ar) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_en">{{ __('ui.description_en') }}</label>
                    <textarea id="description_en" name="description_en" class="form-control" style="min-height:80px;">{{ old('description_en', $education->description_en) }}</textarea>
                </div>
            </div>
            <div class="flex-gap">
                <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.save') }}</button>
                <a href="{{ route('education.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
