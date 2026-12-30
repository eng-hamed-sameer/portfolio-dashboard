<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="user" />2. {{ __('ui.settings_tab_account') }}</h2>
        <a href="{{ route('about.index') }}" class="card-link">{{ __('ui.about_edit') }}</a>
    </div>
    <form method="POST" action="{{ route('settings.account.update') }}" enctype="multipart/form-data" data-loading-submit>
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="account_name">{{ __('ui.account_name') }} *</label>
                <input id="account_name" name="account_name" class="form-control" required value="{{ old('account_name', $user?->name) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="account_email">{{ __('ui.account_email') }} *</label>
                <input id="account_email" type="email" name="account_email" class="form-control" required value="{{ old('account_email', $user?->email) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="s_full_name_ar">{{ __('ui.full_name_ar') }} *</label>
                <input id="s_full_name_ar" name="full_name_ar" class="form-control" required value="{{ old('full_name_ar', $profile->full_name_ar) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="s_full_name_en">{{ __('ui.full_name_en') }} *</label>
                <input id="s_full_name_en" name="full_name_en" class="form-control" required value="{{ old('full_name_en', $profile->full_name_en) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="s_title_ar">{{ __('ui.title_ar') }}</label>
                <input id="s_title_ar" name="title_ar" class="form-control" value="{{ old('title_ar', $profile->title_ar) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="s_title_en">{{ __('ui.title_en') }}</label>
                <input id="s_title_en" name="title_en" class="form-control" value="{{ old('title_en', $profile->title_en) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="s_email">{{ __('ui.email') }}</label>
                <input id="s_email" type="email" name="email" class="form-control" value="{{ old('email', $profile->email) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="s_phone">{{ __('ui.phone') }}</label>
                <input id="s_phone" name="phone" class="form-control" value="{{ old('phone', $profile->phone) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="s_years">{{ __('ui.years_experience') }}</label>
                <input id="s_years" type="number" min="0" max="60" name="years_experience" class="form-control" value="{{ old('years_experience', $profile->years_experience) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="s_avatar">{{ __('ui.avatar') }} (4×6)</label>
                <input id="s_avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                <span class="form-hint">{{ __('ui.avatar_hint') }}</span>
            </div>
            <div class="form-group">
                <label class="form-label" for="s_short_bio_ar">{{ __('ui.short_bio_ar') }}</label>
                <textarea id="s_short_bio_ar" name="short_bio_ar" class="form-control" style="min-height:85px;">{{ old('short_bio_ar', $profile->short_bio_ar) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="s_short_bio_en">{{ __('ui.short_bio_en') }}</label>
                <textarea id="s_short_bio_en" name="short_bio_en" class="form-control" style="min-height:85px;">{{ old('short_bio_en', $profile->short_bio_en) }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}"><x-icon name="check" /><span>{{ __('ui.save') }}</span></button>
    </form>
</div>
