@extends('layouts.app')

@section('title', __('ui.experience_edit'))
@section('topbar_title', __('ui.experience_edit'))

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{ __('ui.experience_edit') }}</h1>
        <a href="{{ route('experience.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" /><span>{{ __('ui.back') }}</span></a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('experience.update', $experience) }}" data-loading-submit>
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="role_ar">{{ __('ui.role_ar') }} *</label>
                    <input id="role_ar" name="role_ar" class="form-control" required value="{{ old('role_ar', $experience->role_ar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="role_en">{{ __('ui.role_en') }} *</label>
                    <input id="role_en" name="role_en" class="form-control" required value="{{ old('role_en', $experience->role_en) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="company_ar">{{ __('ui.company_ar') }} *</label>
                    <input id="company_ar" name="company_ar" class="form-control" required value="{{ old('company_ar', $experience->company_ar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="company_en">{{ __('ui.company_en') }} *</label>
                    <input id="company_en" name="company_en" class="form-control" required value="{{ old('company_en', $experience->company_en) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="type">{{ __('ui.exp_type') }} *</label>
                    <select id="type" name="type" class="form-control" required>
                        @foreach(['work', 'internship', 'freelance', 'training'] as $t)
                            <option value="{{ $t }}" @selected(old('type', $experience->type) === $t)>{{ __('ui.type_' . $t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="justify-content:center;">
                    <div class="flex-gap" style="gap:16px;">
                        <label class="form-check">
                            <input type="checkbox" name="is_current" value="1" @checked(old('is_current', $experience->is_current))>
                            <span>{{ __('ui.currently_working') }}</span>
                        </label>
                        <label class="form-check">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $experience->is_published ?? true))>
                            <span>{{ __('ui.is_published') }}</span>
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="location_ar">{{ __('ui.location_ar') }}</label>
                    <input id="location_ar" name="location_ar" class="form-control" value="{{ old('location_ar', $experience->location_ar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="location_en">{{ __('ui.location_en') }}</label>
                    <input id="location_en" name="location_en" class="form-control" value="{{ old('location_en', $experience->location_en) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="start_date">{{ __('ui.start_date') }} *</label>
                    <input id="start_date" type="date" name="start_date" class="form-control" required value="{{ old('start_date', $experience->start_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="end_date">{{ __('ui.end_date') }}</label>
                    <input id="end_date" type="date" name="end_date" class="form-control" value="{{ old('end_date', $experience->end_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_ar">{{ __('ui.description_ar') }}</label>
                    <textarea id="description_ar" name="description_ar" class="form-control" style="min-height:80px;">{{ old('description_ar', $experience->description_ar) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_en">{{ __('ui.description_en') }}</label>
                    <textarea id="description_en" name="description_en" class="form-control" style="min-height:80px;">{{ old('description_en', $experience->description_en) }}</textarea>
                </div>
            </div>
            <div class="flex-gap">
                <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.save') }}</button>
                <a href="{{ route('experience.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
