@extends('layouts.public')

@section('meta_title', __('ui.education_title') . ' — ' . ($profile?->localized('site_name') ?: 'Hamed Sameer'))
@section('meta_description', __('ui.section_education_sub'))

@section('content')
<section class="portfolio-section" style="border-bottom:0;">
    <div class="public-container">
        <div class="section-heading">
            <span class="section-kicker"><x-icon name="graduation" />{{ __('ui.public_nav_education') }}</span>
            <h1 class="section-title">{{ __('ui.education_title') }}</h1>
            <p class="section-subtitle">{{ __('ui.section_education_sub') }}</p>
        </div>

        @if($educations->count() > 0)
            <div class="timeline">
                @foreach($educations as $item)
                    <div class="card timeline-item">
                        <div class="timeline-marker"><x-icon name="graduation" /></div>
                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div>
                                    <h2 class="timeline-title">{{ $item->localized('degree') }}</h2>
                                    <div class="timeline-sub">
                                        {{ $item->localized('institution') }}
                                        @if($item->localized('field')) · {{ $item->localized('field') }} @endif
                                    </div>
                                </div>
                                <div class="flex-gap">
                                    <span class="badge badge-sage">{{ $item->start_year }} — {{ $item->is_current ? __('ui.present') : ($item->end_year ?? '—') }}</span>
                                    @if($item->grade)
                                        <span class="badge badge-neutral">{{ $item->grade }}</span>
                                    @endif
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
            <div class="card empty-state">
                <x-icon name="graduation" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
