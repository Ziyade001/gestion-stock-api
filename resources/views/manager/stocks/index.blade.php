@extends('layouts.app')

@section('title', 'Gestion des stocks')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Gestion des stocks</h1>
            <p class="mt-1 text-sm text-slate-500">
                Consulter les quantités disponibles dans les différents magasins.
            </p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('manager.stocks.supply.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                + Nouvel approvisionnement
            </a>

            <a href="{{ route('manager.stocks.transfer.create') }}"
               class="inline-flex items-center justify-center rounded-lg border border-blue-600 px-4 py-2.5 text-sm font-medium text-blue-600 hover:bg-blue-50">
                + Transférer du stock
            </a>
        </div>
    </div>


    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET"
              action="{{ route('manager.stocks.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <select
                name="store_id"
                class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none">

                <option value="">Tous les magasins</option>

                @foreach ($stores as $store)
                    <option value="{{ $store->id }}"
                        {{ (string) $storeId === (string) $store->id ? 'selected' : '' }}>
                        {{ $store->name }}
                    </option>
                @endforeach
            </select>

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Rechercher par référence ou nom d'article..."
                class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
            >

            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                    Rechercher
                </button>

                <a href="{{ route('manager.stocks.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                État des stocks
                <span class="ml-1 text-sm font-normal text-slate-500">
                    ({{ $stocks->total() }})
                </span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Magasin
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Référence
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Article
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            Quantité
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            Seuil d'alerte
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            État
                        </th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($stocks as $stock)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-800">
                                {{ $stock->store->name }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                                {{ $stock->article->sku }}
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-700">
                                {{ $stock->article->name }}
                            </td>

                            <td class="px-5 py-4 text-center text-sm font-semibold text-slate-800">
                                {{ $stock->quantity }}
                            </td>

                            <td class="px-5 py-4 text-center text-sm text-slate-700">
                                {{ $stock->threshold !== null ? $stock->threshold : '—' }}
                            </td>

                            <td class="px-5 py-4 text-center text-sm">
                                @if ($stock->threshold !== null && $stock->quantity <= $stock->threshold)
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                        Stock faible
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Normal
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
    <a href="{{ route('manager.stocks.history', [
        'store' => $stock->store_id,
        'article' => $stock->article_id
    ]) }}"
       class="font-medium text-blue-600 hover:text-blue-800">
        Historique
    </a>
</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-5 py-10 text-center text-sm text-slate-500">
                                Aucun stock trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($stocks->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $stocks->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
