@props(['label', 'value', 'max', 'color'])

<div class="bar-row">
    <span class="bar-label">{{ $label }}</span>
    <span class="bar-track" style="position: relative;">
        <span class="bar-fill" style="position: absolute; left: 0; top: 0; width: {{ $max > 0 ? min(100, round(($value / $max) * 100)) : 0 }}%; background: {{ $color }};"></span>
    </span>
    <span class="bar-value">{{ $value }}</span>
</div>
