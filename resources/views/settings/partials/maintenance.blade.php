<div class="card">
    <div class="card-header">
        <h2 class="card-title"><x-icon name="wrench" />9. {{ __('ui.settings_tab_maintenance') }}</h2>
        <span class="badge {{ $profile->maintenance_mode ? 'badge-warning' : 'badge-sage' }}">
            {{ $profile->maintenance_mode ? __('ui.maintenance_title') : __('ui.enabled') }}
        </span>
    </div>

    <form method="POST" action="{{ route('settings.maintenance.update') }}" data-loading-submit>
        @csrf
        @method('PUT')
        <div class="form-group">
            <label class="form-check">
                <input type="checkbox" name="maintenance_mode" value="1" @checked(old('maintenance_mode', $profile->maintenance_mode))>
                <span>{{ __('ui.maintenance_mode') }}</span>
            </label>
            <span class="form-hint">{{ __('ui.maintenance_hint') }}</span>
        </div>

        <div class="form-grid mb-4">
            <div class="form-group">
                <label class="form-label" for="maintenance_message_ar">{{ __('ui.maintenance_message_ar') }}</label>
                <textarea id="maintenance_message_ar" name="maintenance_message_ar" class="form-control" style="min-height:90px;">{{ old('maintenance_message_ar', $profile->maintenance_message_ar) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="maintenance_message_en">{{ __('ui.maintenance_message_en') }}</label>
                <textarea id="maintenance_message_en" name="maintenance_message_en" class="form-control" style="min-height:90px;">{{ old('maintenance_message_en', $profile->maintenance_message_en) }}</textarea>
            </div>
        </div>

        <h3 class="card-title mb-2" style="font-size:0.98rem;"><x-icon name="layers" />{{ __('ui.section_ordering_title') }}</h3>
        <p class="form-hint mb-3">{{ __('ui.section_ordering_hint') }}</p>

        <div class="table-wrap mb-4">
            <table class="data-table">
                <thead>
                <tr>
                    <th>{{ __('ui.activity_entity') }}</th>
                    <th>{{ __('ui.section_order') }}</th>
                    <th>{{ __('ui.section_visible') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($sections as $i => $sec)
                    <tr>
                        <td>
                            <input type="hidden" name="sections[{{ $i }}][key]" value="{{ $sec['key'] }}">
                            <strong>{{ __('ui.public_nav_' . $sec['key']) }}</strong>
                        </td>
                        <td style="width:120px;">
                            <input type="number" min="1" max="50" name="sections[{{ $i }}][order]" value="{{ $i + 1 }}" class="form-control" style="padding:6px 10px;">
                        </td>
                        <td style="width:140px;">
                            <label class="form-check">
                                <input type="checkbox" name="sections[{{ $i }}][visible]" value="1" @checked($sec['visible'])>
                                <span>{{ __('ui.section_visible') }}</span>
                            </label>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}"><x-icon name="check" /><span>{{ __('ui.save') }}</span></button>
    </form>
</div>
