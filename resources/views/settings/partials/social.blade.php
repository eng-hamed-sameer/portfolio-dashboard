<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="link" />5. {{ __('ui.settings_tab_social') }}</h2>
        <a href="{{ route('contact.index') }}" class="card-link">{{ __('ui.nav_contact') }}</a>
    </div>

    <div class="mb-4">
        @foreach($socialLinks as $link)
            <form method="POST" action="{{ route('contact.social.update', $link) }}" style="border:1px solid var(--border-subtle);border-radius:var(--radius-sm);padding:14px;margin-bottom:12px;background:var(--bg-surface);">
                @csrf
                @method('PUT')
                <input type="hidden" name="platform" value="{{ $link->platform }}">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">{{ ucfirst($link->platform) }} — {{ __('ui.social_label_ar') }}</label>
                        <input name="label_ar" class="form-control" value="{{ $link->label_ar }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('ui.social_label_en') }}</label>
                        <input name="label_en" class="form-control" value="{{ $link->label_en }}" required>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">{{ __('ui.social_url') }}</label>
                        <input name="url" class="form-control" value="{{ $link->url }}" placeholder="https://...">
                        @if(! $link->url)
                            <span class="form-hint">{{ __('ui.social_url_empty_hint') }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex-gap" style="justify-content:space-between;">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" @checked($link->is_active)>
                        <span>{{ __('ui.social_active') }}</span>
                    </label>
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('ui.save') }}</button>
                </div>
            </form>
        @endforeach
    </div>

    <h3 class="card-title mb-2" style="font-size:0.96rem;"><x-icon name="plus" />{{ __('ui.social_add') }}</h3>
    <form method="POST" action="{{ route('contact.social.store') }}" data-loading-submit>
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label" for="set_platform">{{ __('ui.social_platform') }} *</label>
                <select id="set_platform" name="platform" class="form-control" required>
                    @foreach(['whatsapp', 'facebook', 'instagram', 'github', 'linkedin', 'x', 'email', 'telegram', 'youtube', 'website'] as $p)
                        <option value="{{ $p }}">{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="set_url">{{ __('ui.social_url') }}</label>
                <input id="set_url" name="url" class="form-control" placeholder="https://...">
            </div>
            <div class="form-group">
                <label class="form-label" for="set_label_ar">{{ __('ui.social_label_ar') }} *</label>
                <input id="set_label_ar" name="label_ar" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="set_label_en">{{ __('ui.social_label_en') }} *</label>
                <input id="set_label_en" name="label_en" class="form-control" required>
            </div>
            <div class="form-group full">
                <label class="form-check"><input type="checkbox" name="is_active" value="1"><span>{{ __('ui.social_active') }}</span></label>
            </div>
        </div>
        <button type="submit" class="btn btn-secondary"><x-icon name="plus" /><span>{{ __('ui.social_add') }}</span></button>
    </form>
</div>
