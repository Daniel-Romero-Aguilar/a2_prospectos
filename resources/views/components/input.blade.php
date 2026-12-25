@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-slate-300 min-h-[50px] focus:border-[var(--a2blue)] focus:ring-[var(--a2blue)] text-sm text-darkblue']) !!}>
