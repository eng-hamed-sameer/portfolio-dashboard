@extends('layouts.public')

@section('meta_title', __('ui.public_nav_contact') . ' — ' . ($profile?->localized('site_name') ?: 'Hamed Sameer'))
@section('meta_description', __('ui.section_contact_sub'))

@section('content')
@php $waUrl = $profile?->whatsappUrl(); @endphp

<section class="portfolio-section" style="border-bottom:0;">
    <div class="public-container">
        <div class="section-heading">
            <span class="section-kicker"><x-icon name="mail" />{{ __('ui.public_nav_contact') }}</span>
            <h1 class="section-title">{{ __('ui.public_nav_contact') }}</h1>
            <p class="section-subtitle">{{ __('ui.section_contact_sub') }}</p>
        </div>

        <div class="grid-dashboard-bottom">
            <div class="card">
                <h2 class="card-title mb-3"><x-icon name="phone" />{{ __('ui.contact_info_heading') }}</h2>
                <div class="info-list mb-4">
                    @if($waUrl && $profile?->phone)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="info-row whatsapp-row">
                            <x-icon name="whatsapp" />
                            <div style="flex:1;min-width:0;">
                                <div class="info-row-label">{{ __('ui.whatsapp_cta') }}</div>
                                <div class="info-row-val" dir="ltr" style="display:inline-block;">{{ $profile->phone }}</div>
                            </div>
                            <x-icon name="external" />
                        </a>
                    @endif

                    @if($profile?->email)
                        <a href="mailto:{{ $profile->email }}" class="info-row">
                            <x-icon name="mail" />
                            <div>
                                <div class="info-row-label">{{ __('ui.email') }}</div>
                                <div class="info-row-val">{{ $profile->email }}</div>
                            </div>
                        </a>
                    @endif

                    @if($profile?->localized('location'))
                        <div class="info-row">
                            <x-icon name="pin" />
                            <div>
                                <div class="info-row-label">{{ __('ui.location') }}</div>
                                <div class="info-row-val">{{ $profile->localized('location') }}</div>
                            </div>
                        </div>
                    @endif

                    @if($profile?->localized('availability'))
                        <div class="info-row">
                            <x-icon name="clock" />
                            <div>
                                <div class="info-row-label">{{ __('ui.availability') }}</div>
                                <div class="info-row-val">{{ $profile->localized('availability') }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                @if($socialLinks->count() > 0)
                    <h3 class="card-title mb-2" style="font-size:0.95rem;"><x-icon name="link" />{{ __('ui.social_links_heading') }}</h3>
                    <div class="social-grid">
                        @foreach($socialLinks as $link)
                            @php
                                $iconName = match ($link->platform) {
                                    'whatsapp' => 'whatsapp',
                                    'facebook' => 'facebook',
                                    'instagram' => 'instagram',
                                    'github' => 'github',
                                    'linkedin' => 'linkedin',
                                    'email' => 'mail',
                                    default => 'link',
                                };
                                $href = ($link->platform === 'whatsapp' && $waUrl) ? $waUrl : $link->url;
                            @endphp
                            <div class="social-card">
                                <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" style="flex:1;">
                                    <x-icon :name="$iconName" />
                                    <span style="min-width:0;overflow:hidden;text-overflow:ellipsis;">{{ $link->localizedLabel() }}</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card">
                <h2 class="card-title mb-3"><x-icon name="send" />{{ __('ui.send_message_heading') }}</h2>
                <form method="POST" action="{{ route('contact.send') }}" data-loading-submit>
                    @csrf
                    <input type="hidden" name="_source" value="portfolio">
                    <div class="hp-field" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input id="website_url" name="website_url" type="text" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="pub_sender_name">{{ __('ui.sender_name') }} *</label>
                        <input id="pub_sender_name" name="sender_name" class="form-control" value="{{ old('sender_name') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="pub_sender_email">{{ __('ui.sender_email') }} *</label>
                        <input id="pub_sender_email" type="email" name="sender_email" class="form-control" value="{{ old('sender_email') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="pub_subject">{{ __('ui.subject') }} *</label>
                        <input id="pub_subject" name="subject" class="form-control" value="{{ old('subject') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="pub_message">{{ __('ui.message') }} *</label>
                        <textarea id="pub_message" name="message" class="form-control" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;" data-loading-text="{{ __('ui.loading') }}">
                        <x-icon name="send" />
                        <span>{{ __('ui.send_message_btn') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
