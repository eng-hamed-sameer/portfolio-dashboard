<div class="card mb-4">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="globe" />{{ __('ui.admin_language_heading') }}</h2>
    </div>
    <p class="page-subtitle mb-3">{{ __('ui.admin_language_desc') }}</p>
    <div class="theme-choice-grid">
        <a href="{{ route('locale.switch', ['locale' => 'ar', 'scope' => 'admin']) }}" class="theme-choice-btn {{ $adminLocale === 'ar' ? 'active' : '' }}">
            <x-icon name="globe" /><span>{{ __('ui.locale_ar') }}</span>
        </a>
        <a href="{{ route('locale.switch', ['locale' => 'en', 'scope' => 'admin']) }}" class="theme-choice-btn {{ $adminLocale === 'en' ? 'active' : '' }}">
            <x-icon name="globe" /><span>{{ __('ui.locale_en') }}</span>
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="clock" />3. {{ __('ui.settings_tab_locale') }}</h2>
    </div>

    <form method="POST" action="{{ route('settings.locale.update') }}" data-loading-submit>
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="default_locale">{{ __('ui.default_locale') }} *</label>
                <select id="default_locale" name="default_locale" class="form-control" required>
                    <option value="ar" @selected(old('default_locale', $profile->default_locale) === 'ar')>{{ __('ui.locale_ar') }}</option>
                    <option value="en" @selected(old('default_locale', $profile->default_locale) === 'en')>{{ __('ui.locale_en') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="timezone">{{ __('ui.timezone') }} *</label>
                <select id="timezone" name="timezone" class="form-control" required>
                    @foreach($timezones as $tz)
                        <option value="{{ $tz }}" @selected(old('timezone', $profile->timezone ?? 'Asia/Aden') === $tz)>{{ $tz }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="date_format">{{ __('ui.date_format') }} *</label>
                <select id="date_format" name="date_format" class="form-control" required>
                    @foreach(['Y-m-d', 'd/m/Y', 'd-m-Y', 'M d, Y'] as $fmt)
                        <option value="{{ $fmt }}" @selected(old('date_format', $profile->date_format ?? 'Y-m-d') === $fmt)>{{ $fmt }} ({{ now()->format($fmt) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="justify-content:center;">
                <label class="form-check">
                    <input type="checkbox" name="auto_detect_locale" value="1" @checked(old('auto_detect_locale', $profile->auto_detect_locale ?? true))>
                    <span>{{ __('ui.auto_detect_locale') }}</span>
                </label>
                <span class="form-hint">{{ __('ui.auto_detect_locale_hint') }}</span>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}"><x-icon name="check" /><span>{{ __('ui.save') }}</span></button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="user" />{{ __('ui.visitor_language_preview') }}</h2>
    </div>
    <p class="page-subtitle mb-3">{{ __('ui.visitor_language_preview_desc') }}</p>
    <div class="theme-choice-grid">
        <a href="{{ route('locale.switch', 'ar') }}" class="theme-choice-btn">
            <x-icon name="globe" /><span>{{ __('ui.locale_ar') }}</span>
        </a>
        <a href="{{ route('locale.switch', 'en') }}" class="theme-choice-btn">
            <x-icon name="globe" /><span>{{ __('ui.locale_en') }}</span>
        </a>
    </div>
</div>
