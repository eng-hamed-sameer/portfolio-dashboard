@extends('layouts.public')

@section('meta_title', __('ui.experience_title') . ' — ' . ($profile?->localized('site_name') ?: 'Hamed Sameer'))
@section('meta_description', __('ui.section_experience_sub'))

@section('content')
<section class="portfolio-section" style="border-bottom:0;">
    <div class="public-container">
        <div class="section-heading">
            <span class="section-kicker"><x-icon name="briefcase" />{{ __('ui.public_nav_experience') }}</span>
            <h1 class="section-title">{{ __('ui.experience_title') }}</h1>
            <p class="section-subtitle">{{ __('ui.section_experience_sub') }}</p>
        </div>

        @if($experiences->count() > 0)
            <div class="timeline">
                @foreach($experiences as $item)
                    <div class="card timeline-item">
                        <div class="timeline-marker"><x-icon name="briefcase" /></div>
                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div>
                                    <h2 class="timeline-title">{{ $item->localized('role') }}</h2>
                                    <div class="timeline-sub">
                                        {{ $item->localized('company') }}
                                        @if($item->localized('location')) · {{ $item->localized('location') }} @endif
                                    </div>
                                </div>
                                <div class="flex-gap">
                                    <span class="badge badge-info">{{ __('ui.type_' . $item->type) }}</span>
                                    <span class="badge badge-sage">{{ $item->start_date?->format('Y-m') }} — {{ $item->is_current ? __('ui.present') : ($item->end_date?->format('Y-m') ?? '—') }}</span>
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
                <x-icon name="briefcase" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
