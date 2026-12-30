<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="lock" />7. {{ __('ui.settings_tab_security') }}</h2>
    </div>
    <form method="POST" action="{{ route('settings.password.update') }}" data-loading-submit>
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group full">
                <label class="form-label" for="current_password">{{ __('ui.current_password') }} *</label>
                <input id="current_password" type="password" name="current_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="new_password">{{ __('ui.new_password') }} *</label>
                <input id="new_password" type="password" name="password" class="form-control" required minlength="8">
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">{{ __('ui.confirm_password') }} *</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required minlength="8">
            </div>
        </div>
        <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}"><x-icon name="lock" /><span>{{ __('ui.update_password') }}</span></button>
    </form>
</div>
