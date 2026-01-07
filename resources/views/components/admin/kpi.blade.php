@props([
    'icon' => 'circle',
    'value' => 0,
    'label' => ''
])

<div class="col-md-3">
    <div class="kpi-card">
        <i class="bi bi-{{ $icon }}"></i>
        <h4>{{ $value }}</h4>
        <span>{{ $label }}</span>
    </div>
</div>
