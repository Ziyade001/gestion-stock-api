@extends('layouts.app')

@section('title', 'Historique des mouvements')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Historique des mouvements
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Historique des entrées et sorties de stock.
            </p>
        </div>

        <a href="{{ route('manager.stocks.index', ['store_id' => $store->id]) }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">
            Retour aux stocks
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div>
                <p class="text-xs font-semibold uppercase text-slate-500">
                    Magasin
                </p>
                <p class="mt-1 text-sm font-medium text-slate-800">
                    {{ $store->name }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $store->code }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase text-slate-500">
                    Article
                </p>
                <p class="mt-1 text-sm font-medium text-slate-800">
                    {{ $article->name }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    Référence : {{ $article->sku }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase text-slate-500">
                    Nombre de mouvements
                </p>
                <p class="mt-1 text-2xl font-bold text-slate-800">
                    {{ $movements->total() }}
                </p>
            </div>

        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Liste des mouvements
                <span class="ml-1 text-sm font-normal text-slate-500">
                    ({{ $movements->total() }})
                </span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">

                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Date
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Mouvement
                        </th>

                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            Quantité
                        </th>

                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            Stock après
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Opération
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Vendeur
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Motif
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($movements as $movement)
                        <tr class="hover:bg-slate-50">

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                                {{ $movement->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm">
                                @if ($movement->type->value === 'in')
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Entrée
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                        Sortie
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center text-sm font-semibold text-slate-800">
                                {{ $movement->quantity }}
                            </td>

                            <td class="px-5 py-4 text-center text-sm text-slate-700">
                                {{ $movement->stock_after }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                                @if ($movement->operation)
                                    @switch($movement->operation->type->value)
                                        @case('supply')
                                            Approvisionnement
                                            @break

                                        @case('sale')
                                            Vente
                                            @break

                                        @case('transfer')
                                            Transfert
                                            @break

                                        @default
                                            —
                                    @endswitch
                                @else
                                    —
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                                @if ($movement->operation?->seller)
                                    {{ $movement->operation->seller->first_name }}
                                    {{ $movement->operation->seller->last_name }}
                                @else
                                    —
                                @endif
                            </td>

                            <td class="max-w-xs px-5 py-4 text-sm text-slate-700">
                                {{ $movement->operation?->reason ?: '—' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-5 py-10 text-center text-sm text-slate-500">
                                Aucun mouvement enregistré pour cet article dans ce magasin.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if ($movements->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $movements->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
