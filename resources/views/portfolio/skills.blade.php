@extends('layouts.public')

@section('meta_title', __('ui.skills_title') . ' — ' . ($profile?->localized('site_name') ?: 'Hamed Sameer'))
@section('meta_description', __('ui.section_skills_sub'))

@section('content')
<section class="portfolio-section" style="border-bottom:0;">
    <div class="public-container">
        <div class="section-heading">
            <span class="section-kicker"><x-icon name="code" />{{ __('ui.public_nav_skills') }}</span>
            <h1 class="section-title">{{ __('ui.skills_title') }}</h1>
            <p class="section-subtitle">{{ __('ui.section_skills_sub') }}</p>
        </div>

        @if($groupedSkills->count() > 0)
            <div class="grid-2">
                @foreach($skillCategories as $category)
                    @if($groupedSkills->has($category))
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title"><x-icon name="code" />{{ __('ui.cat_' . $category) }}</h2>
                                <span class="badge badge-sage">{{ $groupedSkills[$category]->count() }}</span>
                            </div>
                            @foreach($groupedSkills[$category] as $skill)
                                <div class="skill-item">
                                    <div class="skill-meta">
                                        <span class="skill-name">{{ $skill->localizedName() }}</span>
                                        <span class="skill-pct">{{ $skill->proficiency }}%</span>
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
            <div class="card empty-state">
                <x-icon name="code" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
