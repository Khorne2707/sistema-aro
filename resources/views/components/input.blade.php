@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-slate-300 focus:border-accent focus:ring-accent rounded-md shadow-sm']) !!}>
