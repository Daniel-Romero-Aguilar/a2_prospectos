<section wire:init="loadDomains" class="flex flex-col gap-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="flex flex-col gap-2">
            <p class="text-a2blue text-xs poppins-semibold tracking-widest uppercase">A2 Analytics</p>
            <h1 class="montserrat-bold text-2xl sm:text-3xl">Empresas vinculadas</h1>
        </div>
        <div class="flex flex-wrap items-center gap-4 text-sm">
            @isset($domains['meta']['total'])
                <p class="text-gray">{{ number_format($domains['meta']['total']) }} dominios</p>
            @endisset
            <label class="flex items-center gap-2">
                Filas por página
                <select wire:model.live.number="perPage" wire:loading.attr="disabled"
                    class="rounded-10 border-slate-300 text-sm focus:ring-[var(--a2blue)] focus:border-[var(--a2blue)] disabled:opacity-50">
                    @foreach ($pageSizes as $size)
                        <option value="{{ $size }}">{{ $size }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </div>

    <div class="bg-white rounded-20 shadow-sm overflow-hidden">
        @if (!$ready)
            <p class="p-6 text-sm" role="status">Cargando empresas…</p>
        @elseif (!isset($domains['data'], $domains['meta']))
            <p role="alert" class="p-6 text-sm">No se pudieron cargar los dominios.
                <button type="button" wire:click="loadDomains" wire:loading.attr="disabled" class="underline poppins-semibold">Reintentar</button>
            </p>
        @else
            <table wire:loading.class="opacity-50" class="w-full text-left text-sm" aria-label="Estudiantes por dominio de correo">
                <thead class="a2blue-bg text-white">
                    <tr>
                        <th scope="col" class="px-4 sm:px-6 py-4 poppins-semibold">Dominio de correo</th>
                        <th scope="col" class="px-4 sm:px-6 py-4 poppins-semibold text-right">Estudiantes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($domains['data'] as $row)
                        <tr wire:key="domain-{{ $row['domain'] }}" class="hover:bg-slate-50">
                            <td class="px-4 sm:px-6 py-3 break-all">{{ $row['domain'] }}</td>
                            <td class="px-4 sm:px-6 py-3 text-right tabular-nums poppins-semibold">{{ number_format($row['students']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="p-6 text-center">No hay dominios en esta página.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <nav aria-label="Páginas de dominios" class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 sm:px-6 py-4 text-sm">
                <span wire:loading role="status">Cargando…</span>
                <span wire:loading.remove>Página {{ $page }} de {{ max(1, $domains['meta']['last_page']) }}</span>
                <div class="flex gap-4 poppins-semibold text-a2blue">
                    @if ($page > 1)
                        <button type="button" wire:click="changePage({{ $page - 1 }})" wire:loading.attr="disabled" class="hover:underline disabled:opacity-50">Anterior</button>
                    @endif
                    @if ($domains['meta']['has_more'])
                        <button type="button" wire:click="changePage({{ $page + 1 }})" wire:loading.attr="disabled" class="hover:underline disabled:opacity-50">Siguiente</button>
                    @endif
                </div>
            </nav>
        @endif
    </div>
</section>
