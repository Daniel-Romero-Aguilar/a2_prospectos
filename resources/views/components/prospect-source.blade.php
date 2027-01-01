@props(['url' => null, 'fallback' => null])

@php
    $isWebUrl = static fn (?string $value): bool => $value !== null && filter_var($value, FILTER_VALIDATE_URL) !== false
        && in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['https', 'http'], true);
    $source = $isWebUrl($url) ? $url : null;
    $href = $source ?? ($isWebUrl($fallback) ? $fallback : null);
@endphp

@if ($href)
    <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" @if ($source) data-prospect-source @endif
        @class([
            'rounded-sm text-inherit [font-family:inherit] [font-size:inherit] [font-weight:inherit] [line-height:inherit] decoration-slate-400 underline-offset-4 hover:underline focus-visible:underline focus-visible:outline-teal-700',
            'group-data-[sources-visible=true]/prospect:underline' => $source,
            'underline' => !$source,
        ])>{{ $slot }}</a>
@else
    {{ $slot }}
@endif
