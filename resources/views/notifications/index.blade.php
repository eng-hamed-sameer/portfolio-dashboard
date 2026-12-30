@extends('layouts.app')

@section('title', __('ui.notifications_title'))
@section('topbar_title', __('ui.notifications_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.notifications_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.notifications_subtitle') }}</p>
        </div>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" />
                    <span>{{ __('ui.mark_all_read') }} ({{ $unreadCount }})</span>
                </button>
            </form>
        @endif
    </div>

    <div class="filter-bar">
        <div class="filter-tabs">
            <a href="{{ route('notifications.index', ['filter' => 'all']) }}" class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.all') }}</a>
            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="btn btn-sm {{ $filter === 'unread' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.unread') }} ({{ $unreadCount }})</a>
            <a href="{{ route('notifications.index', ['filter' => 'read']) }}" class="btn btn-sm {{ $filter === 'read' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.read') }}</a>
        </div>
    </div>

    <div class="card">
        @if($notifications->count() > 0)
            <div class="activity-list">
                @foreach($notifications as $notif)
                    <div class="activity-item" style="align-items:center;justify-content:space-between;flex-wrap:wrap;">
                        <div class="flex-gap" style="align-items:flex-start;flex:1;min-width:220px;">
                            <span class="activity-dot" style="{{ $notif->is_read ? 'opacity:0.3;' : '' }}"></span>
                            <div>
                                <div class="activity-text">
                                    {{ $notif->localized('title') }}
                                    @if(! $notif->is_read)
                                        <span class="badge badge-sage">{{ __('ui.unread') }}</span>
                                    @endif
                                </div>
                                @if($notif->localized('body'))
                                    <div class="text-secondary" style="font-size:0.84rem;">{{ $notif->localized('body') }}</div>
                                @endif
                                <div class="activity-time">{{ $notif->created_at?->diffForHumans() }}</div>
                            </div>
                        </div>

                        <div class="flex-gap">
                            @if($notif->link_url)
                                <a href="{{ route('notifications.open', $notif) }}" class="btn btn-secondary btn-sm">{{ __('ui.open_notification') }}</a>
                            @endif
                            <form method="POST" action="{{ route('notifications.toggle', $notif) }}" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-secondary btn-sm">{{ $notif->is_read ? __('ui.mark_unread') : __('ui.mark_read') }}</button>
                            </form>
                            <form method="POST" action="{{ route('notifications.destroy', $notif) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="{{ __('ui.delete') }}"><x-icon name="trash" /></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $notifications->links() }}
        @else
            <div class="empty-state">
                <x-icon name="bell" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>
@endsection
