@extends('layouts.public')

@section('meta_title', __('ui.certificates_title') . ' — ' . ($profile?->localized('site_name') ?: 'Hamed Sameer'))
@section('meta_description', __('ui.section_certificates_sub'))

@section('content')
<section class="portfolio-section" style="border-bottom:0;">
    <div class="public-container">
        <div class="section-heading">
            <span class="section-kicker"><x-icon name="award" />{{ __('ui.public_nav_certificates') }}</span>
            <h1 class="section-title">{{ __('ui.certificates_title') }}</h1>
            <p class="section-subtitle">{{ __('ui.section_certificates_sub') }}</p>
        </div>

        @if($certificates->count() > 0)
            <div class="grid-3">
                @foreach($certificates as $cert)
                    <article class="card card-hover" style="display:flex;flex-direction:column;">
                        <div class="cert-card-img"
                             @if($cert->image_path) data-lightbox-src="{{ asset($cert->image_path) }}" data-lightbox-caption="{{ $cert->localized('title') }}" style="cursor:pointer;" @endif>
                            @if($cert->image_path)
                                <img src="{{ asset($cert->image_path) }}" alt="{{ $cert->localized('title') }}" loading="lazy">
                            @else
                                <x-icon name="award" />
                            @endif
                        </div>
                        <h2 class="project-title">{{ $cert->localized('title') }}</h2>
                        <div class="text-sage" style="font-size:0.86rem;font-weight:700;">{{ $cert->localized('issuer') }}</div>
                        @if($cert->localized('description'))
                            <p class="text-secondary mt-2" style="font-size:0.86rem;">{{ $cert->localized('description') }}</p>
                        @endif
                        <div class="text-muted mt-2" style="font-size:0.8rem;flex:1;">
                            @if($cert->issued_at)
                                <span>{{ $profile ? $profile->formatDate($cert->issued_at) : $cert->issued_at->format('Y-m-d') }}</span>
                            @endif
                            @if($cert->credential_id)
                                <span> · ID: {{ $cert->credential_id }}</span>
                            @endif
                        </div>
                        @if($cert->credential_url)
                            <div class="mt-3">
                                <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                                    <x-icon name="external" /><span>{{ __('ui.verify_certificate') }}</span>
                                </a>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @else
            <div class="card empty-state">
                <x-icon name="award" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
