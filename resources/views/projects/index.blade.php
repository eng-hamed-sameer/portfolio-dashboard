@extends('layouts.app')

@section('title', __('ui.projects_title'))
@section('topbar_title', __('ui.projects_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.projects_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.projects_subtitle') }}</p>
        </div>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            <x-icon name="plus" />
            <span>{{ __('ui.project_add') }}</span>
        </a>
    </div>

    <div class="filter-bar">
        <div class="filter-tabs">
            <a href="{{ route('projects.index') }}" class="btn btn-sm {{ !$status && $published === null ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.all') }}</a>
            <a href="{{ route('projects.index', ['status' => 'completed', 'q' => $search]) }}" class="btn btn-sm {{ $status === 'completed' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.status_completed') }}</a>
            <a href="{{ route('projects.index', ['status' => 'in_progress', 'q' => $search]) }}" class="btn btn-sm {{ $status === 'in_progress' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.status_in_progress') }}</a>
            <a href="{{ route('projects.index', ['status' => 'planned', 'q' => $search]) }}" class="btn btn-sm {{ $status === 'planned' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.status_planned') }}</a>
            <a href="{{ route('projects.index', ['published' => '1', 'q' => $search]) }}" class="btn btn-sm {{ $published === '1' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.published') }}</a>
            <a href="{{ route('projects.index', ['published' => '0', 'q' => $search]) }}" class="btn btn-sm {{ $published === '0' ? 'btn-primary' : 'btn-secondary' }}">{{ __('ui.unpublished') }}</a>
        </div>

        <form method="GET" action="{{ route('projects.index') }}" class="search-form">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            @if($published !== null)
                <input type="hidden" name="published" value="{{ $published }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="{{ __('ui.search') }}" style="height:36px;">
            <button type="submit" class="btn btn-secondary btn-sm btn-icon" aria-label="{{ __('ui.filter') }}">
                <x-icon name="search" />
            </button>
        </form>
    </div>

    @if($projects->count() > 0)
        <div class="grid-3">
            @foreach($projects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    @else
        <div class="card empty-state">
            <x-icon name="folder" />
            <p>{{ ($search || $status || $published !== null) ? __('ui.no_projects_match') : __('ui.no_data') }}</p>
        </div>
    @endif
@endsection
