@extends('layouts.app')

@section('title', __('ui.backups_title'))
@section('topbar_title', __('ui.backups_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.backups_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.backups_subtitle') }}</p>
        </div>
        <form method="POST" action="{{ route('backups.store') }}" data-loading-submit>
            @csrf
            <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">
                <x-icon name="database" />
                <span>{{ __('ui.backup_create') }}</span>
            </button>
        </form>
    </div>

    <div class="alert alert-info">
        <x-icon name="shield" />
        <span><code>{{ $backupDir }}</code></span>
    </div>

    <div class="card">
        @if(count($items) > 0)
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>{{ __('ui.backup_filename') }}</th>
                        <th>{{ __('ui.backup_size') }}</th>
                        <th>{{ __('ui.created_at') }}</th>
                        <th>SHA-256</th>
                        <th>{{ __('ui.backup_integrity') }}</th>
                        <th>{{ __('ui.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td><code>{{ $item['filename'] }}</code></td>
                            <td>{{ number_format($item['size'] / 1024, 1) }} KB</td>
                            <td>{{ $item['created_at'] }}</td>
                            <td><code>{{ $item['sha256'] }}</code></td>
                            <td>
                                @if($item['verified'])
                                    <span class="badge badge-sage"><x-icon name="check" />{{ __('ui.verified') }}</span>
                                @else
                                    <span class="badge badge-danger"><x-icon name="alert" />{{ __('ui.unverified') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex-gap">
                                    <a href="{{ route('backups.download', $item['filename']) }}" class="btn btn-secondary btn-sm">
                                        <x-icon name="download" /><span>{{ __('ui.download') }}</span>
                                    </a>
                                    <form method="POST" action="{{ route('backups.restore', $item['filename']) }}" class="inline-form" data-confirm="{{ __('ui.confirm_restore') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm" @disabled(! $item['verified'])>
                                            <x-icon name="refresh" /><span>{{ __('ui.restore') }}</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('backups.destroy', $item['filename']) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-icon" title="{{ __('ui.delete') }}">
                                            <x-icon name="trash" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <x-icon name="database" />
                <p>{{ __('ui.no_data') }}</p>
            </div>
        @endif
    </div>
@endsection
