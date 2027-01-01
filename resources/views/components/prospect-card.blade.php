@props(['prospect'])

@php
    $displayDate = static fn (?string $date, string $missing = 'Sin datos'): string => $date
        ? \Illuminate\Support\Carbon::parse($date)->setTimezone('America/Cancun')->locale('es')->translatedFormat('j M Y')
        : $missing;
    $name = $prospect['company_name'] ?? null;
    $email = $prospect['email'] ?? null;
    $contactName = $prospect['contact_name'] ?? null;
    $contactRole = $prospect['contact_role'] ?? null;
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

<article {{ $attributes->class(['rounded-xl border border-slate-200 bg-white shadow-sm']) }}>
    <div class="flex flex-col gap-3 p-4 sm:px-5">
        <div class="grid grid-cols-[minmax(0,1fr)_auto] items-start gap-x-3 gap-y-1.5 sm:gap-x-5">
            <h2 class="montserrat-bold font-size-20px leading-snug break-anywhere">
                <x-prospect-source :url="$name ? ($prospect['name_url'] ?? null) : null">{{ $name ?: $prospect['domain'] }}</x-prospect-source>
            </h2>
            <div class="inline-flex min-h-8 items-center justify-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-emerald-900">
                <span class="poppins-semibold text-base leading-5 tabular-nums">{{ $prospect['score'] }}</span>
                <span class="text-xs leading-4">puntos</span>
            </div>

            <div class="col-span-2 flex flex-wrap items-baseline gap-x-4 gap-y-1 text-sm leading-5 text-slate-600">
                <span class="break-anywhere">
                    <x-prospect-source :url="$email ? ($prospect['email_url'] ?? null) : null">{{ $email ?: $prospect['domain'] }}</x-prospect-source>
                </span>
                @if ($prospect['industry'] ?? null)
                    <span class="break-anywhere">
                        <x-prospect-source :url="$prospect['industry_url'] ?? null">{{ $prospect['industry'] }}</x-prospect-source>
                    </span>
                @endif
            </div>
        </div>

        @if ($prospect['description'] ?? null)
            <p class="text-sm leading-6 text-slate-700 break-anywhere">
                <x-prospect-source :url="$prospect['description_url'] ?? null">{{ $prospect['description'] }}</x-prospect-source>
            </p>
        @endif

        @if ($contactName || $contactRole || ($prospect['website'] ?? null) || ($prospect['phone'] ?? null))
            <dl class="grid grid-cols-[4.5rem_minmax(0,1fr)] gap-x-2 gap-y-1 rounded-lg bg-slate-50 px-3 py-2.5 text-sm leading-5 sm:gap-x-3">
                @if ($contactName || $contactRole)
                    <dt class="poppins-semibold text-slate-700">Contacto</dt>
                    <dd class="break-anywhere">
                        @if ($contactName)
                            <x-prospect-source :url="$prospect['contact_name_url'] ?? null">{{ $contactName }}</x-prospect-source>
                        @endif
                        @if ($contactName && $contactRole)
                            ·
                        @endif
                        @if ($contactRole)
                            <x-prospect-source :url="$prospect['contact_role_url'] ?? null">{{ $contactRole }}</x-prospect-source>
                        @endif
                    </dd>
                @endif
                @if ($prospect['website'] ?? null)
                    <dt class="poppins-semibold text-slate-700">Web</dt>
                    <dd class="break-anywhere">
                        <x-prospect-source :url="$prospect['website_url'] ?? null" :fallback="$prospect['website']">{{ $prospect['website'] }}</x-prospect-source>
                    </dd>
                @endif
                @if ($prospect['phone'] ?? null)
                    <dt class="poppins-semibold text-slate-700">Teléfono</dt>
                    <dd class="break-anywhere">
                        <x-prospect-source :url="$prospect['phone_url'] ?? null">{{ $prospect['phone'] }}</x-prospect-source>
                    </dd>
                @endif
            </dl>
        @endif
    </div>

    <details class="group border-t border-slate-200">
        <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 rounded-b-xl px-4 py-2.5 poppins-semibold text-sm text-a2blue hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-700 group-open:rounded-b-none sm:px-5 [&::-webkit-details-marker]:hidden">
            Motivos de la puntuación
            <svg class="size-4 shrink-0 transition-transform group-open:rotate-180 motion-reduce:transition-none"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </summary>
        <div class="px-4 pb-3 sm:px-5">
            <dl class="divide-y divide-slate-200 border-y border-slate-200">
                @foreach ($metrics as [$label, $value, $points])
                    <div class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-3 py-2.5 text-sm leading-5">
                        <dt class="poppins-semibold">{{ $label }}</dt>
                        <dd class="col-start-2 row-span-2 row-start-1 poppins-semibold text-emerald-800 tabular-nums whitespace-nowrap">
                            {{ $points === null ? 'Sin datos' : '+' . $points . ' pts' }}
                        </dd>
                        <dd class="col-start-1 text-slate-600">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            <p class="flex flex-wrap items-center justify-end gap-2 pt-3 text-sm text-slate-700">
                Conversación <span class="rounded-full bg-slate-100 px-2.5 py-1 poppins-semibold text-xs text-slate-700">Pendiente</span>
            </p>
        </div>
    </details>
</article>
