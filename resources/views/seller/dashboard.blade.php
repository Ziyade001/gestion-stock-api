@extends('layouts.app')

@section('title', 'Tableau de bord vendeur')
@section('page-title', 'Mon espace')

@section('content')

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-900">
            Bienvenue, {{ auth()->user()->name }}
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Consultez les stocks et suivez l’activité de votre magasin.
        </p>
    </div>

    {{-- Informations du vendeur --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Mon magasin
                </p>
                <h3 class="mt-1 text-xl font-bold text-slate-900">
                    {{ $seller->store->name ?? 'Magasin non renseigné' }}
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $seller->first_name }} {{ $seller->last_name }}
                </p>
            </div>

            <span class="w-fit rounded-full px-3 py-1.5 text-xs font-semibold
                {{ $seller->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                {{ $seller->is_active ? 'Compte actif' : 'Compte inactif' }}
            </span>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Articles référencés
            </p>
            <p class="mt-2 text-3xl font-bold text-slate-900">
                {{ $stats['articles'] }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Unités disponibles
            </p>
            <p class="mt-2 text-3xl font-bold text-slate-900">
                {{ number_format($stats['total_units'], 0, ',', ' ') }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Alertes de stock bas
            </p>
            <p class="mt-2 text-3xl font-bold {{ $stats['low_stock_count'] > 0 ? 'text-red-600' : 'text-green-600' }}">
                {{ $stats['low_stock_count'] }}
            </p>
        </div>

    </div>

    {{-- Stocks du magasin --}}
    <section class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h3 class="font-semibold text-slate-900">
                État des stocks
            </h3>
            <p class="mt-1 text-xs text-slate-500">
                Articles et quantités disponibles dans votre magasin
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Article</th>
                        <th class="px-5 py-3 font-semibold">Quantité disponible</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($stocks as $stock)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $stock->article->name ?? 'Article indisponible' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-lg px-3 py-1.5 text-xs font-semibold
                                    {{ $stock->quantity <= 0 ? 'bg-red-50 text-red-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $stock->quantity }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-5 py-10 text-center text-slate-500">
                                Aucun stock enregistré pour votre magasin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stocks->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $stocks->links() }}
            </div>
        @endif

    </section>

    {{-- Historique des opérations --}}
    <section class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h3 class="font-semibold text-slate-900">
                Mes dernières opérations
            </h3>
            <p class="mt-1 text-xs text-slate-500">
                Les huit opérations les plus récentes
            </p>
        </div>

        <div class="divide-y divide-slate-100">

            @forelse($recentOperations as $operation)
                <div class="flex flex-col justify-between gap-2 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="font-medium text-slate-800">
                            Opération {{ match ($operation->type) {
                                \App\Enums\StockOperationType::SUPPLY => 'Approvisionnement',
                                \App\Enums\StockOperationType::SALE => 'Vente',
                                \App\Enums\StockOperationType::TRANSFER => 'Transfert',
                            } }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $operation->created_at?->format('d/m/Y à H:i') }}
                        </p>
                    </div>

                    <span class="w-fit rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                        {{ $operation->movements->count() }} mouvement(s)
                    </span>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-sm text-slate-500">
                    Aucune opération enregistrée pour le moment.
                </div>
            @endforelse

        </div>
    </section>

@endsection
