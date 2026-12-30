@extends('layouts.app')

@section('title', __('ui.activity_title'))
@section('topbar_title', __('ui.activity_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.activity_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.activity_subtitle') }}</p>
        </div>
    </div>

    <div class="card mb-4">
        <form method="GET" action="{{ route('activity.index') }}" class="flex-gap" style="flex-wrap:wrap;">
            <select name="action" class="form-control" style="max-width:190px;">
                <option value="">{{ __('ui.activity_action') }}: {{ __('ui.all') }}</option>
                @foreach($actions as $act)
                    <option value="{{ $act }}" @selected($action === $act)>{{ $act }}</option>
                @endforeach
            </select>
            <select name="entity" class="form-control" style="max-width:190px;">
                <option value="">{{ __('ui.activity_entity') }}: {{ __('ui.all') }}</option>
                @foreach($entities as $ent)
                    <option value="{{ $ent }}" @selected($entity === $ent)>{{ $ent }}</option>
                @endforeach
            </select>
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('ui.search') }}" style="max-width:260px;">
            <button type="submit" class="btn btn-primary btn-sm">{{ __('ui.filter') }}</button>
            <a href="{{ route('activity.index') }}" class="btn btn-secondary btn-sm">{{ __('ui.all') }}</a>
        </form>
    </div>

    <div class="card">
        @if($logs->count() > 0)
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>{{ __('ui.activity_action') }}</th>
                        <th>{{ __('ui.activity_entity') }}</th>
                        <th>{{ __('ui.details') }}</th>
                        <th>{{ __('ui.activity_user') }}</th>
                        <th>{{ __('ui.activity_time') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td><span class="badge badge-sage">{{ $log->action }}</span></td>
                            <td><span class="badge badge-neutral">{{ $log->entity_type }}</span></td>
                            <td>{{ $log->localizedDescription() }}</td>
                            <td class="text-muted">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="text-muted" style="white-space:nowrap;font-size:0.8rem;">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{ $logs->links() }}
        @else
            <div class="empty-state">
                <x-icon name="activity" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>
@endsection
