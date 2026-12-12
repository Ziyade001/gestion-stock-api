@extends('layouts.app')

@section('title', 'Tableau de bord gestionnaire')
@section('page-title', 'Vue d’ensemble')

@section('content')

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-900">
            Bienvenue, {{ auth()->user()->name }}
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Voici un aperçu de l’activité et de l’état des stocks.
        </p>
    </div>

    {{-- Statistiques générales --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

        @php
            $cards = [
    ['label' => 'Magasins', 'value' => $stats['stores'], 'icon' => 'store'],
    ['label' => 'Articles', 'value' => $stats['articles'], 'icon' => 'article'],
    ['label' => 'Vendeurs', 'value' => $stats['sellers'], 'icon' => 'users'],
    ['label' => 'Vendeurs actifs', 'value' => $stats['active_sellers'], 'icon' => 'user-check'],
    ['label' => 'Unités en stock', 'value' => number_format($stats['total_units'], 0, ',', ' '), 'icon' => 'boxes'],
    ['label' => 'Alertes de stock bas', 'value' => $stats['low_stock_count'], 'icon' => 'alert'],
];
        @endphp

        @foreach($cards as $card)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            {{ $card['label'] }}
                        </p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">
                            {{ $card['value'] }}
                        </p>
                    </div>

<div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">

    @switch($card['icon'])

        @case('store')
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10h18"/>
                <path d="M5 10V21H19V10"/>
                <path d="M3 10l2-7h14l2 7"/>
                <path d="M9 21v-6h6v6"/>
            </svg>
            @break

        @case('article')
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 7l8-4 8 4-8 4-8-4z"/>
                <path d="M4 7v10l8 4 8-4V7"/>
                <path d="M12 11v10"/>
            </svg>
            @break

        @case('users')
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="10" cy="7" r="4"/>
                <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            @break

        @case('user-check')
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="8" r="4"/>
                <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                <path d="m16 11 2 2 4-4"/>
            </svg>
            @break

        @case('boxes')
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 3 9 5-9 5-9-5 9-5z"/>
                <path d="M3 8v9l9 5 9-5V8"/>
                <path d="M12 13v9"/>
            </svg>
            @break

        @case('alert')
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.3 3.9 2.5 18a2 2 0 0 0 1.7 3h15.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/>
                <path d="M12 9v4"/>
                <path d="M12 17h.01"/>
            </svg>
            @break

    @endswitch

</div>

                </div>
            </div>
        @endforeach

    </div>

    {{-- Alertes et mouvements récents --}}
    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- Stocks faibles --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 class="font-semibold text-slate-900">
                        Stocks à surveiller
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Articles ayant atteint leur seuil d’alerte
                    </p>
                </div>
                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                    {{ $stats['low_stock_count'] }} alerte(s)
                </span>
            </div>

            @forelse($lowStocks as $stock)
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 last:border-0">
                    <div>
                        <p class="font-medium text-slate-800">
                            {{ $stock->article->name ?? 'Article indisponible' }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $stock->store->name ?? 'Magasin indisponible' }}
                        </p>
                    </div>
                    <span class="rounded-lg bg-red-50 px-3 py-1.5 text-sm font-semibold text-red-600">
                        {{ $stock->quantity }} unité(s)
                    </span>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-slate-500">
                        Aucun stock faible détecté.
                    </p>
                </div>
            @endforelse
        </section>

        {{-- Derniers mouvements --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h3 class="font-semibold text-slate-900">
                    Derniers mouvements
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Les huit mouvements les plus récents
                </p>
            </div>

            @forelse($recentMovements as $movement)
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 last:border-0">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-slate-800">
                            {{ $movement->article->name ?? 'Article indisponible' }}
                        </p>
                        <p class="mt-1 truncate text-xs text-slate-500">
                            {{ $movement->store->name ?? 'Magasin indisponible' }}
                            · {{ $movement->created_at?->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <span class="shrink-0 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                        {{ match ($movement->type) {
                            \App\Enums\StockMovementType::IN => 'Entrée',
                            \App\Enums\StockMovementType::OUT => 'Sortie',
                            } }}
                        · {{ $movement->quantity }}
                    </span>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-slate-500">
                        Aucun mouvement enregistré pour le moment.
                    </p>
                </div>
            @endforelse
        </section>

    </div>

@endsection
