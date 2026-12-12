@extends('layouts.app')

@section('title', 'Historique des ventes')
@section('page-title', 'Historique des ventes')

@section('content')

<div class="space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Historique des ventes
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Consultez les ventes que vous avez enregistrées.
            </p>
        </div>

        <a href="{{ route('seller.sales.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M12 5v14"/>
                <path d="M5 12h14"/>
            </svg>

            Nouvelle vente
        </a>
    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-4">
            <h3 class="font-semibold text-slate-800">
                Ventes enregistrées
            </h3>
            <p class="mt-1 text-xs text-slate-500">
                {{ $sales->total() }} vente(s) au total
            </p>
        </div>

        @if($sales->isNotEmpty())

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Article
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Magasin
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Quantité vendue
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Stock restant
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($sales as $sale)

                            @foreach($sale->movements as $movement)

                                <tr class="transition hover:bg-slate-50">

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <p class="text-sm font-medium text-slate-800">
                                            {{ $sale->created_at->format('d/m/Y') }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $sale->created_at->format('H:i') }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-slate-800">
                                            {{ $movement->article->name ?? 'Article indisponible' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-600">
                                            {{ $movement->store->name ?? 'Magasin indisponible' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                            -{{ $movement->quantity }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <span class="text-sm font-semibold text-slate-800">
                                            {{ $movement->stock_after }}
                                        </span>
                                    </td>

                                </tr>

                            @endforeach

                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($sales->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $sales->links() }}
                </div>
            @endif

        @else

            <div class="px-6 py-12 text-center">

                <svg class="mx-auto h-12 w-12 text-slate-300"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="M3 3v5h5"/>
                    <path d="M3.5 14a9 9 0 1 0 .5-6"/>
                    <path d="M12 7v5l3 2"/>
                </svg>

                <h3 class="mt-4 text-sm font-semibold text-slate-800">
                    Aucune vente enregistrée
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Vos ventes apparaîtront ici après leur enregistrement.
                </p>

                <a href="{{ route('seller.sales.create') }}"
                   class="mt-5 inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Enregistrer une vente
                </a>

            </div>

        @endif

    </div>

</div>

@endsection