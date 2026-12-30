<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="bell" />6. {{ __('ui.settings_tab_notifications') }}</h2>
        <span class="badge badge-sage">{{ __('ui.stat_messages') }}: {{ $unreadMessagesCount }}</span>
    </div>

    <div class="alert alert-info mb-3">
        <x-icon name="alert" />
        <span>{{ __('ui.smtp_note') }}</span>
    </div>

    <form method="POST" action="{{ route('settings.notifications.update') }}" data-loading-submit>
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group full">
                <label class="form-check">
                    <input type="checkbox" name="notify_on_message" value="1" @checked(old('notify_on_message', $profile->notify_on_message ?? true))>
                    <span>{{ __('ui.notify_on_message') }}</span>
                </label>
            </div>
            <div class="form-group full">
                <label class="form-label" for="notify_email">{{ __('ui.notify_email') }}</label>
                <input id="notify_email" type="email" name="notify_email" class="form-control" value="{{ old('notify_email', $profile->notify_email ?: $profile->email) }}">
            </div>
            <div class="form-group full" style="margin-top:8px;">
                <h3 class="card-title" style="font-size:0.96rem;"><x-icon name="mail" />{{ __('ui.smtp_settings') }}</h3>
            </div>
            <div class="form-group">
                <label class="form-label" for="smtp_host">{{ __('ui.smtp_host') }}</label>
                <input id="smtp_host" name="smtp_host" class="form-control" value="{{ old('smtp_host', $smtp['host']) }}" placeholder="smtp.gmail.com">
            </div>
            <div class="form-group">
                <label class="form-label" for="smtp_port">{{ __('ui.smtp_port') }}</label>
                <input id="smtp_port" type="number" name="smtp_port" class="form-control" value="{{ old('smtp_port', $smtp['port']) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="smtp_username">{{ __('ui.smtp_username') }}</label>
                <input id="smtp_username" name="smtp_username" class="form-control" value="{{ old('smtp_username', $smtp['username']) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="smtp_password">{{ __('ui.smtp_password') }}</label>
                <input id="smtp_password" type="password" name="smtp_password" class="form-control" autocomplete="new-password">
                @if($smtp['has_password'])
                    <span class="form-hint">{{ __('ui.smtp_password_saved') }}</span>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label" for="smtp_encryption">{{ __('ui.smtp_encryption') }}</label>
                <select id="smtp_encryption" name="smtp_encryption" class="form-control">
                    @foreach(['tls', 'ssl', 'none'] as $enc)
                        <option value="{{ $enc }}" @selected(old('smtp_encryption', $smtp['encryption']) === $enc)>{{ strtoupper($enc) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="mail_from_address">{{ __('ui.mail_from_address') }}</label>
                <input id="mail_from_address" type="email" name="mail_from_address" class="form-control" value="{{ old('mail_from_address', $smtp['from_address']) }}">
            </div>
            <div class="form-group full">
                <label class="form-label" for="mail_from_name">{{ __('ui.mail_from_name') }}</label>
                <input id="mail_from_name" name="mail_from_name" class="form-control" value="{{ old('mail_from_name', $smtp['from_name']) }}">
            </div>
        </div>
        <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}"><x-icon name="check" /><span>{{ __('ui.save') }}</span></button>
    </form>
</div>
