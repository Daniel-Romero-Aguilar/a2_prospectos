@props(['url' => null, 'fallback' => null])

@php
    $isWebUrl = static fn (?string $value): bool => $value !== null && filter_var($value, FILTER_VALIDATE_URL) !== false
        && in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['https', 'http'], true);
    $href = $isWebUrl($url) ? $url : ($isWebUrl($fallback) ? $fallback : null);
@endphp

@if ($href)
    <a href="{{ $href }}" target="_blank" rel="noopener noreferrer"
        class="text-inherit [font-family:inherit] [font-size:inherit] [font-weight:inherit] [line-height:inherit] underline decoration-dotted decoration-slate-400 underline-offset-4 hover:decoration-current">{{ $slot }}</a>
@else
    {{ $slot }}
@endif
