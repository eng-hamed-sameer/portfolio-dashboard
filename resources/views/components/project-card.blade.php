@props(['project'])

@php
    $statusBadge = match ($project->status) {
        'completed' => ['class' => 'badge-sage', 'label' => __('ui.status_completed')],
        'in_progress' => ['class' => 'badge-warning', 'label' => __('ui.status_in_progress')],
        default => ['class' => 'badge-info', 'label' => __('ui.status_planned')],
    };
@endphp

<article class="card card-hover project-card">
    <div class="project-thumb">
        @if($project->image_path)
            <img src="{{ asset($project->image_path) }}" alt="{{ $project->localized('title') }}" loading="lazy">
        @else
            <div class="project-thumb-placeholder">
                <x-icon name="code" />
                <span style="font-size:0.8rem;font-weight:700;">{{ Str::limit($project->localized('title'), 24) }}</span>
            </div>
        @endif
        <span class="badge {{ $statusBadge['class'] }} project-status-float">{{ $statusBadge['label'] }}</span>
        @if(! ($project->is_published ?? true))
            <span class="badge badge-danger project-visibility-float">{{ __('ui.unpublished') }}</span>
        @elseif($project->is_featured)
            <span class="badge badge-sage project-visibility-float"><x-icon name="star" />{{ __('ui.featured') }}</span>
        @endif
    </div>

    <div class="project-body">
        @if($project->category)
            <div class="text-sage mb-1" style="font-size:0.74rem;font-weight:800;">{{ $project->category }}</div>
        @endif
        <h3 class="project-title">
            <a href="{{ route('projects.show', $project) }}">{{ $project->localized('title') }}</a>
        </h3>
        <p class="project-desc">{{ Str::limit($project->localized('short_desc'), 110) }}</p>

        @if(count($project->techList()) > 0)
            <div class="tag-list">
                @foreach(array_slice($project->techList(), 0, 4) as $tech)
                    <span class="tech-tag">{{ $tech }}</span>
                @endforeach
            </div>
        @endif
    </div>

    <div class="project-footer">
        <div class="flex-gap">
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">
                <x-icon name="eye" />
                <span>{{ __('ui.details') }}</span>
            </a>
            @if(($project->images_count ?? 0) > 0)
                <span class="badge badge-neutral"><x-icon name="image" />{{ $project->images_count }}</span>
            @endif
        </div>

        <div class="flex-gap">
            <form method="POST" action="{{ route('projects.toggle-publish', $project) }}" class="inline-form">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-secondary btn-sm btn-icon" title="{{ ($project->is_published ?? true) ? __('ui.unpublish') : __('ui.publish') }}">
                    <x-icon :name="($project->is_published ?? true) ? 'eye' : 'eye-off'" />
                </button>
            </form>
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary btn-sm btn-icon" title="{{ __('ui.edit') }}">
                <x-icon name="edit" />
            </a>
            <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="{{ __('ui.delete') }}">
                    <x-icon name="trash" />
                </button>
            </form>
        </div>
    </div>
</article>
