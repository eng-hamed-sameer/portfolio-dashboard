<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="search" />8. {{ __('ui.settings_tab_seo') }}</h2>
    </div>
    <form method="POST" action="{{ route('settings.seo.update') }}" enctype="multipart/form-data" data-loading-submit>
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="seo_title_ar">{{ __('ui.seo_title_ar') }}</label>
                <input id="seo_title_ar" name="seo_title_ar" class="form-control" value="{{ old('seo_title_ar', $profile->seo_title_ar) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="seo_title_en">{{ __('ui.seo_title_en') }}</label>
                <input id="seo_title_en" name="seo_title_en" class="form-control" value="{{ old('seo_title_en', $profile->seo_title_en) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="seo_description_ar">{{ __('ui.seo_description_ar') }}</label>
                <textarea id="seo_description_ar" name="seo_description_ar" class="form-control" style="min-height:90px;">{{ old('seo_description_ar', $profile->seo_description_ar) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="seo_description_en">{{ __('ui.seo_description_en') }}</label>
                <textarea id="seo_description_en" name="seo_description_en" class="form-control" style="min-height:90px;">{{ old('seo_description_en', $profile->seo_description_en) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="og_image">{{ __('ui.og_image') }}</label>
                <input id="og_image" type="file" name="og_image" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                @if($profile->og_image_path)
                    <div class="mt-2" style="max-width:220px;border-radius:10px;overflow:hidden;border:1px solid var(--border);">
                        <img src="{{ asset($profile->og_image_path) }}" alt="OG Image">
                    </div>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label" for="seo_favicon">{{ __('ui.site_favicon') }}</label>
                <input id="seo_favicon" type="file" name="favicon" accept=".ico,.png,.webp" class="form-control">
            </div>
        </div>

        <div class="info-list mb-3">
            <div class="info-row">
                <x-icon name="globe" />
                <div>
                    <div class="info-row-label">{{ __('ui.sitemap_url') }}</div>
                    <a href="{{ route('seo.sitemap') }}" target="_blank" rel="noopener noreferrer" class="info-row-val text-sage">{{ url('/sitemap.xml') }}</a>
                </div>
            </div>
            <div class="info-row">
                <x-icon name="shield" />
                <div>
                    <div class="info-row-label">{{ __('ui.robots_url') }}</div>
                    <a href="{{ route('seo.robots') }}" target="_blank" rel="noopener noreferrer" class="info-row-val text-sage">{{ url('/robots.txt') }}</a>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}"><x-icon name="check" /><span>{{ __('ui.save') }}</span></button>
    </form>
</div>
