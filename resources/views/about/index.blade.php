@extends('layouts.app')

@section('title', __('ui.about_title'))
@section('topbar_title', __('ui.about_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.about_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.about_subtitle') }}</p>
        </div>
        <a href="{{ route('portfolio.about') }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
            <x-icon name="external" />
            <span>{{ __('ui.visit_portfolio') }}</span>
        </a>
    </div>

    <div class="grid-dashboard-main mb-4">
        {{-- نموذج تحرير جميع الحقول الشخصية والنبذة والأهداف --}}
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="edit" />{{ __('ui.about_edit') }}</h2>
            </div>

            <form method="POST" action="{{ route('about.update') }}" enctype="multipart/form-data" data-loading-submit>
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="full_name_ar">{{ __('ui.full_name_ar') }} *</label>
                        <input id="full_name_ar" name="full_name_ar" class="form-control" value="{{ old('full_name_ar', $profile->full_name_ar) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="full_name_en">{{ __('ui.full_name_en') }} *</label>
                        <input id="full_name_en" name="full_name_en" class="form-control" value="{{ old('full_name_en', $profile->full_name_en) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="title_ar">{{ __('ui.title_ar') }}</label>
                        <input id="title_ar" name="title_ar" class="form-control" value="{{ old('title_ar', $profile->title_ar) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="title_en">{{ __('ui.title_en') }}</label>
                        <input id="title_en" name="title_en" class="form-control" value="{{ old('title_en', $profile->title_en) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">{{ __('ui.phone') }}</label>
                        <input id="phone" name="phone" class="form-control" value="{{ old('phone', $profile->phone) }}" placeholder="774284681">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">{{ __('ui.email') }}</label>
                        <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $profile->email) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="location_ar">{{ __('ui.location_ar') }}</label>
                        <input id="location_ar" name="location_ar" class="form-control" value="{{ old('location_ar', $profile->location_ar) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="location_en">{{ __('ui.location_en') }}</label>
                        <input id="location_en" name="location_en" class="form-control" value="{{ old('location_en', $profile->location_en) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="availability_ar">{{ __('ui.availability_ar') }}</label>
                        <input id="availability_ar" name="availability_ar" class="form-control" value="{{ old('availability_ar', $profile->availability_ar) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="availability_en">{{ __('ui.availability_en') }}</label>
                        <input id="availability_en" name="availability_en" class="form-control" value="{{ old('availability_en', $profile->availability_en) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="years_experience">{{ __('ui.years_experience') }}</label>
                        <input id="years_experience" type="number" min="0" max="60" name="years_experience" class="form-control" value="{{ old('years_experience', $profile->years_experience) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="avatar">{{ __('ui.avatar') }} (4×6)</label>
                        <input id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="form-control" data-image-preview="aboutPhotoPreview">
                        <span class="form-hint">{{ __('ui.avatar_hint') }}</span>
                    </div>
                    <div class="form-group full">
                        <label class="form-label" for="short_bio_ar">{{ __('ui.short_bio_ar') }}</label>
                        <textarea id="short_bio_ar" name="short_bio_ar" class="form-control" style="min-height:85px;">{{ old('short_bio_ar', $profile->short_bio_ar) }}</textarea>
                    </div>
                    <div class="form-group full">
                        <label class="form-label" for="short_bio_en">{{ __('ui.short_bio_en') }}</label>
                        <textarea id="short_bio_en" name="short_bio_en" class="form-control" style="min-height:85px;">{{ old('short_bio_en', $profile->short_bio_en) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="about_ar">{{ __('ui.about_ar') }}</label>
                        <textarea id="about_ar" name="about_ar" class="form-control" style="min-height:150px;">{{ old('about_ar', $profile->about_ar) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="about_en">{{ __('ui.about_en') }}</label>
                        <textarea id="about_en" name="about_en" class="form-control" style="min-height:150px;">{{ old('about_en', $profile->about_en) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="goals_ar">{{ __('ui.goals_ar') }}</label>
                        <textarea id="goals_ar" name="goals_ar" class="form-control" style="min-height:140px;">{{ old('goals_ar', $profile->goals_ar) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="goals_en">{{ __('ui.goals_en') }}</label>
                        <textarea id="goals_en" name="goals_en" class="form-control" style="min-height:140px;">{{ old('goals_en', $profile->goals_en) }}</textarea>
                    </div>
                </div>

                <div class="flex-gap mt-2">
                    <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">
                        <x-icon name="check" />
                        <span>{{ __('ui.save') }}</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- معاينة الصورة الشخصية 4×6 وملخص البيانات --}}
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="user" />{{ __('ui.about_info_heading') }}</h2>
                <span class="badge badge-sage">4×6</span>
            </div>

            <div class="portrait-4x6-wrap">
                <div class="portrait-4x6" id="aboutPhotoPreview">
                    @if($profile->avatar_path)
                        <img src="{{ asset($profile->avatar_path) }}" alt="{{ $profile->localized('full_name') }}">
                    @else
                        <div class="portrait-placeholder">
                            <x-icon name="user" />
                            <span>{{ $currentLocale === 'ar' ? 'صورة شخصية 4×6' : 'Photo 4×6' }}</span>
                        </div>
                    @endif
                </div>

                @if($profile->avatar_path)
                    <form method="POST" action="{{ route('about.avatar.destroy') }}" class="mt-2" data-confirm="{{ __('ui.confirm_delete') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <x-icon name="trash" />
                            <span>{{ __('ui.avatar_delete') }}</span>
                        </button>
                    </form>
                @endif

                <div style="text-align:center;margin-top:14px;">
                    <div style="font-size:1.18rem;font-weight:800;">{{ $profile->localized('full_name') }}</div>
                    <div class="text-sage" style="font-size:0.88rem;font-weight:700;margin-top:2px;">{{ $profile->localized('title') }}</div>
                </div>
            </div>

            <div class="info-list mt-3">
                <div class="info-row">
                    <x-icon name="pin" />
                    <div>
                        <div class="info-row-label">{{ __('ui.location') }}</div>
                        <div class="info-row-val">{{ $profile->localized('location') ?: '—' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <x-icon name="clock" />
                    <div>
                        <div class="info-row-label">{{ __('ui.availability') }}</div>
                        <div class="info-row-val">{{ $profile->localized('availability') ?: '—' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <x-icon name="briefcase" />
                    <div>
                        <div class="info-row-label">{{ __('ui.years_experience') }}</div>
                        <div class="info-row-val">{{ $profile->years_experience }} {{ __('ui.years_suffix') }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <x-icon name="phone" />
                    <div>
                        <div class="info-row-label">{{ __('ui.phone') }}</div>
                        <div class="info-row-val" dir="ltr" style="display:inline-block;">{{ $profile->phone ?: '—' }}</div>
                    </div>
                </div>
                <div class="info-row">
                    <x-icon name="mail" />
                    <div>
                        <div class="info-row-label">{{ __('ui.email') }}</div>
                        <div class="info-row-val">{{ $profile->email ?: '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="layers" />{{ __('ui.about_bio_heading') }}</h2>
            </div>
            <p class="text-secondary pre-line">{{ $profile->localized('about') ?: __('ui.no_data') }}</p>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><x-icon name="target" />{{ __('ui.about_goals_heading') }}</h2>
            </div>
            <p class="text-secondary pre-line">{{ $profile->localized('goals') ?: __('ui.no_data') }}</p>
        </div>
    </div>
@endsection
