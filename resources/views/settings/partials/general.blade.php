<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="globe" />1. {{ __('ui.settings_tab_general') }}</h2>
    </div>
    <form method="POST" action="{{ route('settings.general.update') }}" enctype="multipart/form-data" data-loading-submit>
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="site_name_ar">{{ __('ui.site_name_ar') }} *</label>
                <input id="site_name_ar" name="site_name_ar" class="form-control" required value="{{ old('site_name_ar', $profile->site_name_ar) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="site_name_en">{{ __('ui.site_name_en') }} *</label>
                <input id="site_name_en" name="site_name_en" class="form-control" required value="{{ old('site_name_en', $profile->site_name_en) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="site_description_ar">{{ __('ui.site_description_ar') }}</label>
                <textarea id="site_description_ar" name="site_description_ar" class="form-control" style="min-height:85px;">{{ old('site_description_ar', $profile->site_description_ar) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="site_description_en">{{ __('ui.site_description_en') }}</label>
                <textarea id="site_description_en" name="site_description_en" class="form-control" style="min-height:85px;">{{ old('site_description_en', $profile->site_description_en) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="logo">{{ __('ui.site_logo') }}</label>
                <input id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp" class="form-control" data-image-preview="logoPreview">
                <div id="logoPreview" class="mt-2" style="max-width:96px;border-radius:10px;overflow:hidden;border:1px solid var(--border);">
                    @if($profile->logo_path)
                        <img src="{{ asset($profile->logo_path) }}" alt="Logo">
                    @endif
                </div>
                @if($profile->logo_path)
                    <label class="form-check mt-1"><input type="checkbox" name="remove_logo" value="1"><span>{{ __('ui.remove_image') }}</span></label>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label" for="favicon">{{ __('ui.site_favicon') }}</label>
                <input id="favicon" type="file" name="favicon" accept=".ico,.png,.webp" class="form-control">
                <span class="form-hint">ICO, PNG, or WebP (max 512 KB).</span>
                @if($profile->favicon_path)
                    <label class="form-check mt-1"><input type="checkbox" name="remove_favicon" value="1"><span>{{ __('ui.remove_image') }}</span></label>
                @endif
            </div>
        </div>
        <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}"><x-icon name="check" /><span>{{ __('ui.save') }}</span></button>
    </form>
</div>
