<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="sun" />4. {{ __('ui.settings_tab_appearance') }}</h2>
    </div>
    <p class="page-subtitle mb-3">{{ __('ui.settings_appearance_desc') }}</p>

    <div class="theme-choice-grid mb-4">
        <button type="button" class="theme-choice-btn" data-set-theme="light">
            <div class="theme-swatch-row">
                <span class="theme-swatch" style="background:#F5F1E8;"></span>
                <span class="theme-swatch" style="background:#789681;"></span>
                <span class="theme-swatch" style="background:#263B35;"></span>
            </div>
            <x-icon name="sun" />
            <span>{{ __('ui.light_mode') }}</span>
            <span class="form-hint">{{ __('ui.theme_light_desc') }}</span>
        </button>

        <button type="button" class="theme-choice-btn" data-set-theme="dark">
            <div class="theme-swatch-row">
                <span class="theme-swatch" style="background:#171A1D;"></span>
                <span class="theme-swatch" style="background:#252B2D;"></span>
                <span class="theme-swatch" style="background:#91B49A;"></span>
            </div>
            <x-icon name="moon" />
            <span>{{ __('ui.dark_mode') }}</span>
            <span class="form-hint">{{ __('ui.theme_dark_desc') }}</span>
        </button>

        <button type="button" class="theme-choice-btn" data-set-theme="system">
            <x-icon name="monitor" />
            <span>{{ __('ui.system_mode') }}</span>
            <span class="form-hint">{{ __('ui.theme_system_desc') }}</span>
        </button>
    </div>

    <form method="POST" action="{{ route('settings.appearance.update') }}" data-loading-submit>
        @csrf
        @method('PUT')
        <div class="form-group" style="max-width:340px;">
            <label class="form-label" for="default_theme">{{ __('ui.default_theme') }} *</label>
            <select id="default_theme" name="default_theme" class="form-control" required>
                <option value="light" @selected(old('default_theme', $profile->default_theme) === 'light')>{{ __('ui.light_mode') }} — Sage &amp; Cream</option>
                <option value="dark" @selected(old('default_theme', $profile->default_theme) === 'dark')>{{ __('ui.dark_mode') }} — Charcoal &amp; Sage</option>
                <option value="system" @selected(old('default_theme', $profile->default_theme) === 'system')>{{ __('ui.system_mode') }}</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}"><x-icon name="check" /><span>{{ __('ui.save') }}</span></button>
    </form>
</div>
