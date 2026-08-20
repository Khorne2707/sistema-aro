@props(['label', 'value', 'max', 'color' => 'bg-indigo-500'])

<div class="flex items-center gap-3 py-1.5">
    <span class="w-28 shrink-0 text-xs text-gray-500">{{ $label }}</span>
    <div class="flex-1 h-2.5 rounded-full bg-gray-100 overflow-hidden">
        <div class="h-full rounded-full {{ $color }}" style="width: {{ $max > 0 ? min(100, round(($value / $max) * 100)) : 0 }}%"></div>
    </div>
    <span class="w-10 shrink-0 text-right text-sm font-semibold text-gray-900">{{ $value }}</span>
</div>
