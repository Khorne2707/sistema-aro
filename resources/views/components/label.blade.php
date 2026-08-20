@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-mono text-xs font-medium uppercase tracking-wider text-slate-500']) }}>
    {{ $value ?? $slot }}
</label>
