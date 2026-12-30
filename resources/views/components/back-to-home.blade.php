@props(['href' => route('portfolio.home')])

<div class="back-home-bar">
    <a href="{{ $href }}" class="btn btn-secondary back-home-btn">
        <x-icon name="arrow-left" class="dir-arrow" />
        <x-icon name="home" />
        <span>{{ __('ui.back_to_home') }}</span>
    </a>
</div>
