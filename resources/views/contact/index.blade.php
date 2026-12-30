@extends('layouts.app')

@section('title', __('ui.contact_title'))
@section('topbar_title', __('ui.contact_title'))

@section('content')
    @php $waUrl = $profile->whatsappUrl(); @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.contact_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.contact_subtitle') }}</p>
        </div>
    </div>

    {{-- إدارة رسائل الزوار --}}
    <div class="card mb-4">
        <div class="card-header">
            <h2 class="card-title"><x-icon name="mail" />{{ __('ui.inbox_heading') }}</h2>
            <div class="flex-gap">
                <span class="badge badge-sage">{{ __('ui.unread') }}: {{ $counts['unread'] }}</span>
                <span class="badge badge-neutral">{{ __('ui.all') }}: {{ $counts['all'] }}</span>
            </div>
        </div>

        <div class="filter-bar">
            <div class="filter-tabs">
                <a href="{{ route('contact.index', ['filter' => 'all', 'q' => $search]) }}" class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.all') }} ({{ $counts['all'] }})</a>
                <a href="{{ route('contact.index', ['filter' => 'unread', 'q' => $search]) }}" class="btn btn-sm {{ $filter === 'unread' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.unread') }} ({{ $counts['unread'] }})</a>
                <a href="{{ route('contact.index', ['filter' => 'read', 'q' => $search]) }}" class="btn btn-sm {{ $filter === 'read' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.read') }} ({{ $counts['read'] }})</a>
                <a href="{{ route('contact.index', ['filter' => 'archived', 'q' => $search]) }}" class="btn btn-sm {{ $filter === 'archived' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.archived') }} ({{ $counts['archived'] }})</a>
            </div>

            <form method="GET" action="{{ route('contact.index') }}" class="search-form">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('ui.search') }}" style="height:36px;">
                <button type="submit" class="btn btn-secondary btn-sm btn-icon" aria-label="{{ __('ui.filter') }}">
                    <x-icon name="search" />
                </button>
            </form>
        </div>

        @if($messages->count() > 0)
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>{{ __('ui.sender_name') }}</th>
                        <th>{{ __('ui.subject') }}</th>
                        <th>{{ __('ui.message') }}</th>
                        <th>{{ __('ui.project_status') }}</th>
                        <th>{{ __('ui.activity_time') }}</th>
                        <th>{{ __('ui.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($messages as $msg)
                        <tr>
                            <td>
                                <strong>{{ $msg->sender_name }}</strong>
                                <div class="text-muted" style="font-size:0.78rem;">{{ $msg->sender_email }}</div>
                            </td>
                            <td>
                                <a href="{{ route('contact.messages.show', $msg) }}" class="text-sage" style="font-weight:700;">{{ $msg->subject }}</a>
                            </td>
                            <td class="text-secondary" style="max-width:260px;">{{ Str::limit($msg->message, 90) }}</td>
                            <td>
                                @if($msg->is_archived)
                                    <span class="badge badge-neutral">{{ __('ui.archived') }}</span>
                                @elseif($msg->is_read)
                                    <span class="badge badge-info">{{ __('ui.read') }}</span>
                                @else
                                    <span class="badge badge-sage">{{ __('ui.unread') }}</span>
                                @endif
                            </td>
                            <td class="text-muted" style="white-space:nowrap;font-size:0.8rem;">{{ $msg->created_at?->diffForHumans() }}</td>
                            <td>
                                <div class="flex-gap">
                                    <a href="{{ route('contact.messages.show', $msg) }}" class="btn btn-secondary btn-sm btn-icon" title="{{ __('ui.view') }}"><x-icon name="eye" /></a>
                                    @if(! $msg->is_read)
                                        <form method="POST" action="{{ route('contact.messages.read', $msg) }}" class="inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-secondary btn-sm btn-icon" title="{{ __('ui.mark_read') }}"><x-icon name="check" /></button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('contact.messages.archive', $msg) }}" class="inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-secondary btn-sm btn-icon" title="{{ $msg->is_archived ? __('ui.unarchive') : __('ui.archive') }}"><x-icon name="archive" /></button>
                                    </form>
                                    <form method="POST" action="{{ route('contact.messages.destroy', $msg) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-icon" title="{{ __('ui.delete') }}"><x-icon name="trash" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{ $messages->links() }}
        @else
            <div class="empty-state">
                <x-icon name="mail" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>

    {{-- معلومات التواصل المباشرة + نموذج اختبار الرسالة --}}
    <div class="grid-dashboard-bottom mb-4">
        <div class="card">
            <h2 class="card-title mb-3"><x-icon name="phone" />{{ __('ui.contact_info_heading') }}</h2>
            <div class="info-list mb-4">
                @if($waUrl && $profile->phone)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="info-row whatsapp-row">
                        <x-icon name="whatsapp" />
                        <div style="flex:1;min-width:0;">
                            <div class="info-row-label">{{ __('ui.whatsapp_cta') }}</div>
                            <div class="info-row-val" dir="ltr" style="display:inline-block;">{{ $profile->phone }}</div>
                        </div>
                        <x-icon name="external" />
                    </a>
                @endif
                <div class="info-row">
                    <x-icon name="mail" />
                    <div>
                        <div class="info-row-label">{{ __('ui.email') }}</div>
                        <div class="info-row-val">{{ $profile->email ?: '—' }}</div>
                    </div>
                </div>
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
            </div>

            <h3 class="card-title mb-2" style="font-size:0.96rem;"><x-icon name="edit" />{{ __('ui.contact_update_info') }}</h3>
            <form method="POST" action="{{ route('contact.info.update') }}" data-loading-submit>
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="contact_email">{{ __('ui.email') }}</label>
                        <input id="contact_email" type="email" name="email" class="form-control" value="{{ old('email', $profile->email) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="contact_phone">{{ __('ui.phone') }}</label>
                        <input id="contact_phone" name="phone" class="form-control" value="{{ old('phone', $profile->phone) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="contact_loc_ar">{{ __('ui.location_ar') }}</label>
                        <input id="contact_loc_ar" name="location_ar" class="form-control" value="{{ old('location_ar', $profile->location_ar) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="contact_loc_en">{{ __('ui.location_en') }}</label>
                        <input id="contact_loc_en" name="location_en" class="form-control" value="{{ old('location_en', $profile->location_en) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="contact_avail_ar">{{ __('ui.availability_ar') }}</label>
                        <input id="contact_avail_ar" name="availability_ar" class="form-control" value="{{ old('availability_ar', $profile->availability_ar) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="contact_avail_en">{{ __('ui.availability_en') }}</label>
                        <input id="contact_avail_en" name="availability_en" class="form-control" value="{{ old('availability_en', $profile->availability_en) }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.save') }}</button>
            </form>
        </div>

        <div class="card">
            <h2 class="card-title mb-3"><x-icon name="send" />{{ __('ui.send_message_heading') }}</h2>
            <form method="POST" action="{{ route('contact.send') }}" data-loading-submit>
                @csrf
                <div class="hp-field" aria-hidden="true">
                    <input name="website_url" type="text" tabindex="-1" autocomplete="off">
                </div>
                <div class="form-group">
                    <label class="form-label" for="sender_name">{{ __('ui.sender_name') }} *</label>
                    <input id="sender_name" name="sender_name" class="form-control" value="{{ old('sender_name') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="sender_email">{{ __('ui.sender_email') }} *</label>
                    <input id="sender_email" type="email" name="sender_email" class="form-control" value="{{ old('sender_email') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="subject">{{ __('ui.subject') }} *</label>
                    <input id="subject" name="subject" class="form-control" value="{{ old('subject') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="message">{{ __('ui.message') }} *</label>
                    <textarea id="message" name="message" class="form-control" required>{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">
                    <x-icon name="send" />
                    <span>{{ __('ui.send_message_btn') }}</span>
                </button>
            </form>
        </div>
    </div>

    {{-- إدارة روابط الحسابات الاجتماعية --}}
    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><x-icon name="link" />{{ __('ui.social_links_heading') }}</h2>
            <span class="badge badge-sage">{{ $socialLinks->count() }}</span>
        </div>

        @if($socialLinks->count() > 0)
            <div class="table-wrap mb-4">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>{{ __('ui.social_platform') }}</th>
                        <th>{{ __('ui.social_label_ar') }}</th>
                        <th>{{ __('ui.social_url') }}</th>
                        <th>{{ __('ui.project_status') }}</th>
                        <th>{{ __('ui.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($socialLinks as $link)
                        <tr>
                            <td><strong>{{ ucfirst($link->platform) }}</strong></td>
                            <td>{{ $link->localizedLabel() }}</td>
                            <td style="max-width:260px;word-break:break-all;">
                                @if($link->url)
                                    <span dir="ltr" class="text-secondary">{{ $link->url }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($link->is_active && $link->url)
                                    <span class="badge badge-sage">{{ __('ui.enabled') }}</span>
                                @else
                                    <span class="badge badge-neutral">{{ __('ui.disabled') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex-gap">
                                    <form method="POST" action="{{ route('contact.social.toggle', $link) }}" class="inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-secondary btn-sm">{{ $link->is_active ? __('ui.disable') : __('ui.enable') }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('contact.social.destroy', $link) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-icon" title="{{ __('ui.delete') }}"><x-icon name="trash" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <h3 class="card-title mb-2" style="font-size:0.98rem;"><x-icon name="plus" />{{ __('ui.social_add') }}</h3>
        <form method="POST" action="{{ route('contact.social.store') }}" data-loading-submit>
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="platform">{{ __('ui.social_platform') }} *</label>
                    <select id="platform" name="platform" class="form-control" required>
                        @foreach(['whatsapp', 'facebook', 'instagram', 'github', 'linkedin', 'x', 'email', 'telegram', 'youtube', 'website'] as $p)
                            <option value="{{ $p }}">{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="url">{{ __('ui.social_url') }}</label>
                    <input id="url" name="url" class="form-control" placeholder="https://... or mailto:...">
                    <span class="form-hint">{{ __('ui.social_url_empty_hint') }}</span>
                </div>
                <div class="form-group">
                    <label class="form-label" for="label_ar">{{ __('ui.social_label_ar') }} *</label>
                    <input id="label_ar" name="label_ar" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="label_en">{{ __('ui.social_label_en') }} *</label>
                    <input id="label_en" name="label_en" class="form-control" required>
                </div>
                <div class="form-group full">
                    <label class="form-check">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>{{ __('ui.social_active') }}</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.social_add') }}</button>
        </form>
    </div>
@endsection
