@props(['prospect'])

@php
    $displayDate = static fn (?string $date, string $missing = 'Sin datos'): string => $date
        ? \Illuminate\Support\Carbon::parse($date)->setTimezone('America/Cancun')->locale('es')->translatedFormat('j M Y')
        : $missing;
    $displayRevenue = static fn (?string $amount): string => $amount === null ? 'Sin datos' : $amount . ' USD';
    $displayTransactions = static fn (int $count): string => trans_choice(':count transacción|:count transacciones', $count);
    $displayPending = static fn (int $count): string => trans_choice(':count con ingreso pendiente|:count con ingresos pendientes', $count);
    $name = $prospect['company_name'] ?? null;
    $email = $prospect['email'] ?? null;
    $contactName = $prospect['contact_name'] ?? null;
    $contactRole = $prospect['contact_role'] ?? null;
    $students = $prospect['total_students'] ?? null;
    $activeStudents = $prospect['active_students'] ?? null;
    $purchases = $prospect['total_purchases'] ?? null;
    $transactions = $prospect['total_transactions'] ?? null;
    $pendingTransactions = $prospect['pending_revenue_transactions'] ?? null;
    $productPurchases = $prospect['purchases_by_product'] ?? null;
    $revenueSummary = implode(' · ', array_filter([
        $displayRevenue($prospect['total_revenue_usd'] ?? null),
        $transactions === null ? null : $displayTransactions($transactions),
        $pendingTransactions === null ? null : $displayPending($pendingTransactions),
    ]));
    $metrics = [
        [$students === null ? 'Estudiantes identificados' : trans_choice(':count estudiante identificado|:count estudiantes identificados', $students), $students === null ? 'Sin datos' : '1 punto por estudiante', $prospect['points_students'] ?? null],
        [$activeStudents === null ? 'Estudiantes activos' : trans_choice(':count estudiante activo|:count estudiantes activos', $activeStudents), $activeStudents === null ? 'Sin datos' : '2 puntos por estudiante activo', $prospect['points_active_students'] ?? null],
        [$purchases === null ? 'Compras' : trans_choice(':count compra|:count compras', $purchases), $purchases === null ? 'Sin datos' : '3 puntos por compra válida', $prospect['points_purchases'] ?? null],
        'revenue' => ['Ingresos netos', $revenueSummary, $prospect['points_revenue'] ?? null],
        ['Último correo', $displayDate($prospect['last_email_at'] ?? null, 'Pendiente'), $prospect['points_last_email'] ?? null],
        ['Último progreso de un estudiante', $displayDate($prospect['last_progress_at'] ?? null, 'Pendiente'), $prospect['points_last_progress'] ?? null],
        ['Última inscripción', $displayDate($prospect['last_enrollment_at'] ?? null), $prospect['points_last_enrollment'] ?? null],
        ['Última compra', $displayDate($prospect['last_purchase_at'] ?? null), $prospect['points_last_purchase'] ?? null],
    ];
@endphp

<article {{ $attributes->class(['group/prospect rounded-xl border border-slate-200 bg-white shadow-sm']) }}
    x-data="{ sourcesVisible: false }" x-bind:data-sources-visible="sourcesVisible ? 'true' : null">
    <div class="flex flex-col gap-4 p-5 sm:gap-5 sm:p-7">
        <div class="grid grid-cols-[minmax(0,1fr)_auto] items-start gap-x-4 gap-y-2 sm:gap-x-6">
            <h2 class="montserrat-bold font-size-20px leading-snug break-anywhere">
                <x-prospect-source :url="$name ? ($prospect['name_url'] ?? null) : null">{{ $name ?: $prospect['domain'] }}</x-prospect-source>
            </h2>
            <div class="inline-flex min-h-8 items-center justify-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-emerald-900">
                <span class="poppins-semibold text-base leading-5 tabular-nums">{{ $prospect['score'] }}</span>
                <span class="text-xs leading-4">puntos</span>
            </div>

            <div class="col-span-2 flex flex-wrap items-baseline gap-x-5 gap-y-1.5 text-sm leading-6 text-slate-600">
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
            <dl class="grid grid-cols-[4.5rem_minmax(0,1fr)] gap-x-3 gap-y-2 text-sm leading-6 sm:gap-x-5">
                @if ($contactName || $contactRole)
                    <dt class="text-slate-600">Contacto</dt>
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
                    <dt class="text-slate-600">Web</dt>
                    <dd class="break-anywhere">
                        <x-prospect-source :url="$prospect['website_url'] ?? null" :fallback="$prospect['website']">{{ $prospect['website'] }}</x-prospect-source>
                    </dd>
                @endif
                @if ($prospect['phone'] ?? null)
                    <dt class="text-slate-600">Teléfono</dt>
                    <dd class="break-anywhere">
                        <x-prospect-source :url="$prospect['phone_url'] ?? null">{{ $prospect['phone'] }}</x-prospect-source>
                    </dd>
                @endif
            </dl>
        @endif
    </div>

    <div class="relative border-t border-slate-200">
        <details class="group/score">
            <summary class="group/summary flex min-h-14 cursor-pointer list-none items-center rounded-b-xl px-5 py-3 poppins-semibold text-sm text-a2blue hover:bg-slate-50 focus:outline-none group-open/score:rounded-b-none group-has-[[data-prospect-source]]/prospect:pr-28 sm:px-7 sm:group-has-[[data-prospect-source]]/prospect:pr-32 [&::-webkit-details-marker]:hidden">
                <span class="inline-flex items-center gap-2 rounded-sm group-focus-visible/summary:outline group-focus-visible/summary:outline-2 group-focus-visible/summary:outline-offset-4 group-focus-visible/summary:outline-teal-700">
                    Motivos de la puntuación
                    <svg class="size-4 shrink-0 transition-transform group-open/score:rotate-180 motion-reduce:transition-none"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </span>
            </summary>
            <div class="px-5 pb-5 sm:px-7">
                <dl class="divide-y divide-slate-200 border-y border-slate-200">
                    @foreach ($metrics as $metric => [$label, $value, $points])
                        <div class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-0.5 py-3 text-sm leading-5">
                            <dt class="poppins-semibold">{{ $label }}</dt>
                            <dd class="col-start-2 row-span-2 row-start-1 poppins-semibold text-emerald-800 tabular-nums whitespace-nowrap">
                                {{ $points === null ? 'Sin datos' : '+' . $points . ' pts' }}
                            </dd>
                            <dd class="col-start-1 text-slate-600">{{ $value }}</dd>
                            @if ($metric === 'revenue' && $productPurchases !== null)
                                <dd class="col-span-2">
                                    @if ($productPurchases === [])
                                        <p class="text-slate-600">Sin compras por producto</p>
                                    @else
                                        <details class="group/products">
                                            <summary class="inline-flex min-h-8 cursor-pointer list-none items-center gap-1.5 rounded-sm poppins-semibold text-a2blue hover:underline focus-visible:outline-teal-700 [&::-webkit-details-marker]:hidden">
                                                Compras por producto
                                                <svg class="size-4 shrink-0 transition-transform group-open/products:rotate-180 motion-reduce:transition-none"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m6 9 6 6 6-6" />
                                                </svg>
                                            </summary>
                                            <ul class="divide-y divide-slate-200 border-t border-slate-200 ps-3">
                                                @foreach ($productPurchases as $product)
                                                    <li class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-0.5 py-2">
                                                        <span class="poppins-semibold break-anywhere">{{ $product['product_name'] }}</span>
                                                        <span class="text-slate-700 tabular-nums">{{ $displayRevenue($product['revenue_usd']) }}</span>
                                                        <span class="w-full text-slate-600">
                                                            {{ trans_choice(':count compra|:count compras', $product['total_purchases']) }}
                                                            · {{ $displayTransactions($product['total_transactions']) }}
                                                            · {{ $displayPending($product['pending_revenue_transactions']) }}
                                                        </span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </details>
                                    @endif
                                </dd>
                            @endif
                        </div>
                    @endforeach
                </dl>
                <p class="flex flex-wrap items-center justify-end gap-2 pt-4 text-sm text-slate-700">
                    Conversación <span class="rounded-full bg-slate-100 px-2.5 py-1 poppins-semibold text-xs text-slate-700">Pendiente</span>
                </p>
            </div>
        </details>
        <button type="button" aria-pressed="false" aria-label="Fuentes: resaltar datos con fuente"
            x-bind:aria-pressed="sourcesVisible ? 'true' : 'false'" x-on:click="sourcesVisible = !sourcesVisible"
            class="absolute right-3 top-1.5 hidden min-h-11 items-center gap-1.5 rounded-lg px-2.5 text-sm text-slate-600 hover:bg-slate-100 focus-visible:outline-teal-700 aria-pressed:bg-teal-50 aria-pressed:text-teal-900 group-has-[[data-prospect-source]]/prospect:inline-flex sm:right-5">
            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10 13a4 4 0 0 0 6 .5l4-4a4 4 0 0 0-5.7-5.7l-2.2 2.2m1.9 5a4 4 0 0 0-6-.5l-4 4a4 4 0 0 0 5.7 5.7l2.2-2.2" />
            </svg>
            Fuentes
        </button>
    </div>
</article>
