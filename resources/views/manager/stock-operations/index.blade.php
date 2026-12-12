
@extends('layouts.app')

@section('title', 'Opérations de stock')
@section('page-title', 'Opérations de stock')

@section('content')

<div class="space-y-6">

    {{-- En-tête --}}
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Opérations de stock
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Consulter l'ensemble des approvisionnements, ventes et transferts effectués.
        </p>
    </div>

    {{-- Recherche et filtres --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <form method="GET" action="{{ route('manager.operations.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label for="search" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Rechercher
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    placeholder="Article, magasin, vendeur, motif..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label for="type" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Type d'opération
                </label>

                <select
                    name="type"
                    id="type"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Tous les types</option>
                    <option value="supply" @selected($type === 'supply')>
                        Approvisionnement
                    </option>
                    <option value="sale" @selected($type === 'sale')>
                        Vente
                    </option>
                    <option value="transfer" @selected($type === 'transfer')>
                        Transfert
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="inline-flex flex-1 items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
                >
                    Rechercher
                </button>

                <a
                    href="{{ route('manager.operations.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
                >
                    Réinitialiser
                </a>
            </div>

        </form>
    </div>

    {{-- Tableau des opérations --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-semibold text-slate-800">
                    Historique des opérations
                </h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    {{ $operations->total() }} opération(s) enregistrée(s)
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-slate-200">

                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Date
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Opération
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Article
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Quantité
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Magasin(s)
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Vendeur
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Motif
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($operations as $operation)

                        @php
                            $movement = $operation->movements->first();
                        @endphp

                        <tr class="transition hover:bg-slate-50">

                            {{-- Date --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="text-sm font-medium text-slate-700">
                                    {{ $operation->created_at->format('d/m/Y') }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $operation->created_at->format('H:i') }}
                                </p>
                            </td>

                            {{-- Type --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                @if($operation->type->value === 'supply')
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">
                                        Approvisionnement
                                    </span>

                                @elseif($operation->type->value === 'sale')
                                    <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-medium text-blue-700">
                                        Vente
                                    </span>

                                @else
                                    <span class="inline-flex rounded-full bg-purple-100 px-2.5 py-1 text-xs font-medium text-purple-700">
                                        Transfert
                                    </span>
                                @endif

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ substr($operation->id, 0, 8) }}
                                </p>
                            </td>

                            {{-- Article --}}
                            <td class="px-5 py-4">
                                @if($movement?->article)
                                    <p class="text-sm font-medium text-slate-700">
                                        {{ $movement->article->name }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        {{ $movement->article->sku }}
                                    </p>
                                @else
                                    <span class="text-sm text-slate-400">—</span>
                                @endif
                            </td>

                            {{-- Quantité --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="text-sm font-semibold text-slate-700">
                                    {{ $movement?->quantity ?? '—' }}
                                </span>
                            </td>

                            {{-- Magasin(s) --}}
                            <td class="px-5 py-4">

                                @if($operation->type->value === 'transfer')

                                    @foreach($operation->movements as $transferMovement)
                                        <div class="mb-1 flex items-center gap-1.5 text-sm">
                                            @if($transferMovement->type->value === 'out')
                                                <span class="font-medium text-red-600">Départ :</span>
                                            @else
                                                <span class="font-medium text-green-600">Arrivée :</span>
                                            @endif

                                            <span class="text-slate-600">
                                                {{ $transferMovement->store?->name ?? '—' }}
                                            </span>
                                        </div>
                                    @endforeach

                                @else

                                    <span class="text-sm text-slate-600">
                                        {{ $movement?->store?->name ?? '—' }}
                                    </span>

                                @endif

                            </td>

                            {{-- Vendeur --}}
                            <td class="px-5 py-4">
                                @if($operation->seller)
                                    <p class="text-sm text-slate-700">
                                        {{ $operation->seller->first_name }}
                                        {{ $operation->seller->last_name }}
                                    </p>
                                @else
                                    <span class="text-sm text-slate-400">—</span>
                                @endif
                            </td>

                            {{-- Motif --}}
                            <td class="px-5 py-4">
                                <span class="text-sm text-slate-600">
                                    {{ $operation->reason ?: '—' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="text-sm font-medium text-slate-600">
                                    Aucune opération trouvée.
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Les opérations enregistrées apparaîtront ici.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($operations->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $operations->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
