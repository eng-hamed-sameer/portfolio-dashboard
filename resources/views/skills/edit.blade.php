@extends('layouts.app')

@section('title', __('ui.skill_edit'))
@section('topbar_title', __('ui.skill_edit'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.skill_edit') }}</h1>
        </div>
        <a href="{{ route('skills.index') }}" class="btn btn-secondary">
            <x-icon name="arrow-left" />
            <span>{{ __('ui.back') }}</span>
        </a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('skills.update', $skill) }}" data-loading-submit>
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="name_ar" class="form-label">{{ __('ui.skill_name_ar') }} *</label>
                    <input id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar', $skill->name_ar) }}" required>
                </div>
                <div class="form-group">
                    <label for="name_en" class="form-label">{{ __('ui.skill_name_en') }} *</label>
                    <input id="name_en" name="name_en" class="form-control" value="{{ old('name_en', $skill->name_en) }}" required>
                </div>
                <div class="form-group">
                    <label for="category" class="form-label">{{ __('ui.skill_category') }} *</label>
                    <select id="category" name="category" class="form-control" required>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(old('category', $skill->category) === $category)>{{ __('ui.cat_' . $category) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="proficiency" class="form-label">{{ __('ui.skill_proficiency') }} *</label>
                    <input id="proficiency" type="number" min="1" max="100" name="proficiency" class="form-control" value="{{ old('proficiency', $skill->proficiency) }}" required>
                </div>
                <div class="form-group">
                    <label for="sort_order" class="form-label">{{ __('ui.sort_order') }}</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $skill->sort_order) }}">
                </div>
                <div class="form-group" style="justify-content:center;">
                    <label class="form-check">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $skill->is_published ?? true))>
                        <span>{{ __('ui.is_published') }}</span>
                    </label>
                </div>
            </div>
            <div class="flex-gap">
                <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.save') }}</button>
                <a href="{{ route('skills.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
