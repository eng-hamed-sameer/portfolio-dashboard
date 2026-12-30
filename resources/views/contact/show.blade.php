@extends('layouts.app')

@section('title', __('ui.message_details'))
@section('topbar_title', __('ui.message_details'))

@section('content')
    <div class="page-header">
        <div>
            <a href="{{ route('contact.index') }}" class="card-link mb-2">
                <x-icon name="arrow-left" />
                <span>{{ __('ui.back') }}</span>
            </a>
            <h1 class="page-title">{{ $message->subject }}</h1>
            <div class="flex-gap mt-1">
                <span class="badge {{ $message->is_archived ? 'badge-neutral' : 'badge-sage' }}">
                    {{ $message->is_archived ? __('ui.archived') : __('ui.read') }}
                </span>
                <span class="text-muted" style="font-size:0.84rem;">{{ $message->created_at?->format('Y-m-d H:i') }}</span>
            </div>
        </div>

        <div class="flex-gap">
            <a href="mailto:{{ $message->sender_email }}?subject={{ urlencode('Re: ' . $message->subject) }}" class="btn btn-primary">
                <x-icon name="mail" />
                <span>{{ __('ui.email') }}</span>
            </a>
            <form method="POST" action="{{ route('contact.messages.archive', $message) }}" class="inline-form">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-secondary">
                    <x-icon name="archive" />
                    <span>{{ $message->is_archived ? __('ui.unarchive') : __('ui.archive') }}</span>
                </button>
            </form>
            <form method="POST" action="{{ route('contact.messages.destroy', $message) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <x-icon name="trash" />
                    <span>{{ __('ui.delete') }}</span>
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="info-list mb-4">
            <div class="info-row">
                <x-icon name="user" />
                <div>
                    <div class="info-row-label">{{ __('ui.sender_name') }}</div>
                    <div class="info-row-val">{{ $message->sender_name }}</div>
                </div>
            </div>
            <div class="info-row">
                <x-icon name="mail" />
                <div>
                    <div class="info-row-label">{{ __('ui.sender_email') }}</div>
                    <div class="info-row-val">{{ $message->sender_email }}</div>
                </div>
            </div>
        </div>

        <h2 class="card-title mb-2">{{ __('ui.message') }}</h2>
        <div style="background:var(--bg-surface);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);padding:18px;">
            <p class="pre-line" style="margin:0;color:var(--text-primary);font-size:0.96rem;">{{ $message->message }}</p>
        </div>
    </div>
@endsection
