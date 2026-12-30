@extends('layouts.app')

@section('title', __('ui.settings_tab_' . $section) . ' — ' . __('ui.settings_title'))
@section('topbar_title', __('ui.settings_tab_' . $section))

@section('content')
    <div class="page-header">
        <div>
            <a href="{{ route('settings.index') }}" class="card-link mb-2">
                <x-icon name="arrow-left" />
                <span>{{ __('ui.back_to_settings') }}</span>
            </a>
            <h1 class="page-title">{{ $sectionsMeta[$section]['num'] }}. {{ __('ui.settings_tab_' . $section) }}</h1>
            <p class="page-subtitle">{{ __('ui.settings_desc_' . $section) }}</p>
        </div>
    </div>

    <div class="settings-layout">
        {{-- قائمة التنقل بين صفحات الإعدادات التسع --}}
        <aside class="settings-tabs" aria-label="{{ __('ui.settings_title') }}">
            @foreach($sectionsMeta as $key => $meta)
                <a href="{{ route('settings.section', $key) }}"
                   class="settings-tab-btn {{ $section === $key ? 'active' : '' }}"
                   @if($section === $key) aria-current="page" @endif>
                    <x-icon :name="$meta['icon']" />
                    <span>{{ $meta['num'] }}. {{ __('ui.settings_tab_' . $key) }}</span>
                </a>
            @endforeach
        </aside>

        <div>
            @include('settings.partials.' . $section)
        </div>
    </div>
@endsection
