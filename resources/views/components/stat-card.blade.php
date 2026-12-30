@props(['icon', 'value', 'label'])

<div class="card card-hover stat-card">
    <div class="stat-icon">
        <x-icon :name="$icon" />
    </div>
    <div>
        <div class="stat-value">{{ $value }}</div>
        <div class="stat-label">{{ $label }}</div>
    </div>
</div>
