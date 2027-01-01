@props(['prospect', 'expanded' => false])

@php
    $displayDate = static fn (?string $date, string $missing = 'Sin datos'): string => $date
        ? \Illuminate\Support\Carbon::parse($date)->setTimezone('America/Cancun')->locale('es')->translatedFormat('j M Y')
        : $missing;
    $webUrl = static fn (?string $url): ?string => $url && filter_var($url, FILTER_VALIDATE_URL)
        && in_array(parse_url($url, PHP_URL_SCHEME), ['https', 'http'], true) ? $url : null;

    $website = $webUrl($prospect['website'] ?? null);
    $contactSource = $webUrl($prospect['contact_name_url'] ?? null);
    $contact = implode(' · ', array_filter([$prospect['contact_name'] ?? null, $prospect['contact_role'] ?? null]));
    $students = $prospect['total_students'] ?? null;
    $activeStudents = $prospect['active_students'] ?? null;
    $purchases = $prospect['total_purchases'] ?? null;
    $metrics = [
        [$students === null ? 'Estudiantes identificados' : trans_choice(':count estudiante identificado|:count estudiantes identificados', $students), $students === null ? 'Sin datos' : '1 punto por estudiante', $prospect['points_students'] ?? null],
        [$activeStudents === null ? 'Estudiantes activos' : trans_choice(':count estudiante activo|:count estudiantes activos', $activeStudents), $activeStudents === null ? 'Sin datos' : '2 puntos por estudiante activo', $prospect['points_active_students'] ?? null],
        [$purchases === null ? 'Compras' : trans_choice(':count compra|:count compras', $purchases), $purchases === null ? 'Sin datos' : '3 puntos por compra válida', $prospect['points_purchases'] ?? null],
        ['Último correo', $displayDate($prospect['last_email_at'] ?? null, 'Pendiente'), $prospect['points_last_email'] ?? null],
        ['Último progreso de un estudiante', $displayDate($prospect['last_progress_at'] ?? null, 'Pendiente'), $prospect['points_last_progress'] ?? null],
        ['Última inscripción', $displayDate($prospect['last_enrollment_at'] ?? null), $prospect['points_last_enrollment'] ?? null],
        ['Última compra', $displayDate($prospect['last_purchase_at'] ?? null), $prospect['points_last_purchase'] ?? null],
    ];
@endphp

<article {{ $attributes->class(['flex flex-col gap-4 rounded-20 bg-white border border-slate-200 p-4 shadow-sm sm:p-6']) }}>
    <div class="flex items-start justify-between gap-3 sm:gap-6">
        <div class="flex min-w-0 flex-col gap-1">
            <h2 class="montserrat-bold text-lg leading-tight break-words sm:text-2xl">{{ ($prospect['company_name'] ?? null) ?: $prospect['domain'] }}</h2>
            <p class="text-sm break-all">{{ ($prospect['email'] ?? null) ?: $prospect['domain'] }}</p>
            @if ($prospect['industry'] ?? null)
                <p class="text-sm">{{ $prospect['industry'] }}</p>
            @endif
        </div>
        <div class="dark-green-bg flex min-w-20 shrink-0 flex-col items-center gap-1 rounded-10 px-3 py-2 text-white sm:px-5 sm:py-3">
            <span class="montserrat-bold text-xl leading-none tabular-nums sm:text-3xl">{{ $prospect['score'] }}</span>
            <span class="text-xs">puntos</span>
        </div>
    </div>

    @if ($prospect['description'] ?? null)
        <p class="text-sm leading-relaxed break-words">{{ $prospect['description'] }}</p>
    @endif

    @if ($contact !== '' || ($prospect['website'] ?? null) || ($prospect['phone'] ?? null))
        <div class="flex flex-col gap-1 text-sm break-words">
            @if ($contact !== '')
                <p><strong class="poppins-semibold">Contacto:</strong> {{ $contact }}
                    @if ($contactSource)
                        · <a href="{{ $contactSource }}" class="text-a2blue underline">Fuente</a>
                    @endif
                </p>
            @endif
            @if ($prospect['website'] ?? null)
                <p><strong class="poppins-semibold">Web:</strong>
                    @if ($website)
                        <a href="{{ $website }}" class="text-a2blue underline break-all">{{ $prospect['website'] }}</a>
                    @else
                        {{ $prospect['website'] }}
                    @endif
                </p>
            @endif
            @if ($prospect['phone'] ?? null)
                <p><strong class="poppins-semibold">Teléfono:</strong> {{ $prospect['phone'] }}</p>
            @endif
        </div>
    @endif

    <details class="group border-t border-slate-200" @if ($expanded) open @endif>
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-3 poppins-semibold [&::-webkit-details-marker]:hidden">
            Motivos de la puntuación
            <span class="darkblue-bg grid size-9 shrink-0 place-items-center rounded-10 text-white">
                <svg class="size-5 transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </span>
        </summary>
        <dl class="divide-y divide-slate-200">
            @foreach ($metrics as [$label, $value, $points])
                <div class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 py-3 text-sm">
                    <dt class="poppins-semibold">{{ $label }}</dt>
                    <dd class="col-start-2 row-span-2 row-start-1 poppins-semibold text-emerald-800 whitespace-nowrap">
                        {{ $points === null ? 'Sin datos' : '+' . $points . ' pts' }}
                    </dd>
                    <dd class="col-start-1 text-xs text-slate-600">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
        <p class="border-t border-slate-200 pt-4 text-sm sm:text-right">
            Conversación: <span class="rounded-full bg-slate-100 px-3 py-1 poppins-semibold">Pendiente</span>
        </p>
    </details>
</article>
