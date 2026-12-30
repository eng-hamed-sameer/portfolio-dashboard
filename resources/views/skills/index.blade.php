@extends('layouts.app')

@section('title', __('ui.skills_title'))
@section('topbar_title', __('ui.skills_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.skills_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.skills_subtitle') }}</p>
        </div>
    </div>

    @if($groupedSkills->count() > 0)
        <div class="grid-2 mb-4">
            @foreach($categories as $category)
                @if($groupedSkills->has($category))
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title"><x-icon name="code" />{{ __('ui.cat_' . $category) }}</h2>
                            <span class="badge badge-sage">{{ $groupedSkills[$category]->count() }}</span>
                        </div>

                        @foreach($groupedSkills[$category] as $skill)
                            <div class="skill-item">
                                <div class="skill-meta">
                                    <span class="skill-name">
                                        {{ $skill->localizedName() }}
                                        @if(! ($skill->is_published ?? true))
                                            <span class="badge badge-danger" style="font-size:0.68rem;">{{ __('ui.unpublished') }}</span>
                                        @endif
                                    </span>
                                    <div class="flex-gap">
                                        <span class="skill-pct">{{ $skill->proficiency }}%</span>
                                        <form method="POST" action="{{ route('skills.toggle-publish', $skill) }}" class="inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary btn-sm btn-icon" style="width:26px;height:26px;" title="{{ ($skill->is_published ?? true) ? __('ui.unpublish') : __('ui.publish') }}">
                                                <x-icon :name="($skill->is_published ?? true) ? 'eye' : 'eye-off'" />
                                            </button>
                                        </form>
                                        <a href="{{ route('skills.edit', $skill) }}" class="btn btn-secondary btn-sm btn-icon" style="width:26px;height:26px;" title="{{ __('ui.edit') }}">
                                            <x-icon name="edit" />
                                        </a>
                                        <form method="POST" action="{{ route('skills.destroy', $skill) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-icon" style="width:26px;height:26px;" title="{{ __('ui.delete') }}">
                                                <x-icon name="trash" />
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width: {{ $skill->proficiency }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="card empty-state mb-4">
            <x-icon name="code" />
            <p>{{ __('ui.no_data') }}</p>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><x-icon name="plus" />{{ __('ui.skill_add') }}</h2>
        </div>

        <form method="POST" action="{{ route('skills.store') }}" data-loading-submit>
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="name_ar" class="form-label">{{ __('ui.skill_name_ar') }} *</label>
                    <input id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar') }}" required>
                </div>
                <div class="form-group">
                    <label for="name_en" class="form-label">{{ __('ui.skill_name_en') }} *</label>
                    <input id="name_en" name="name_en" class="form-control" value="{{ old('name_en') }}" required>
                </div>
                <div class="form-group">
                    <label for="category" class="form-label">{{ __('ui.skill_category') }} *</label>
                    <select id="category" name="category" class="form-control" required>
                        @foreach($categories as $category)
                            <option value="{{ $category }}">{{ __('ui.cat_' . $category) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="proficiency" class="form-label">{{ __('ui.skill_proficiency') }} *</label>
                    <input id="proficiency" type="number" min="1" max="100" name="proficiency" class="form-control" value="{{ old('proficiency', 80) }}" required>
                </div>
                <div class="form-group">
                    <label for="sort_order" class="form-label">{{ __('ui.sort_order') }}</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
                </div>
                <div class="form-group" style="justify-content:center;">
                    <label class="form-check">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" checked>
                        <span>{{ __('ui.is_published') }}</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">
                <x-icon name="plus" />
                <span>{{ __('ui.skill_add') }}</span>
            </button>
        </form>
    </div>
@endsection
