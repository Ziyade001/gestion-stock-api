@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Seuils de stock</h1>
            <p class="mt-1 text-sm text-slate-500">
                Définissez les quantités minimales à maintenir pour chaque article dans chaque magasin.
            </p>
        </div>

        <a href="{{ route('manager.stock-thresholds.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            Ajouter un seuil
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('manager.stock-thresholds.index') }}"
              class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <div>
                <label for="search" class="mb-1 block text-sm font-medium text-slate-700">
                    Recherche
                </label>
                <input type="text" name="search" id="search"
                       value="{{ $search }}"
                       placeholder="Magasin, code, article ou référence..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="store_id" class="mb-1 block text-sm font-medium text-slate-700">
                    Magasin
                </label>
                <select name="store_id" id="store_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous les magasins</option>
                    @foreach ($stores as $store)
                        <option value="{{ $store->id }}"
                            {{ (string) $storeId === (string) $store->id ? 'selected' : '' }}>
                            {{ $store->name }} ({{ $store->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Rechercher
                </button>

                <a href="{{ route('manager.stock-thresholds.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Magasin
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Article
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Stock actuel
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Seuil
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            État
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($thresholds as $threshold)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-slate-800">
                                    {{ $threshold->store->name }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $threshold->store->code }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">
                                    {{ $threshold->article->name }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $threshold->article->sku }}
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-center text-sm text-slate-700">
                                {{ $threshold->current_quantity }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-center text-sm font-semibold text-slate-800">
                                {{ $threshold->threshold }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                @if ($threshold->current_quantity <= $threshold->threshold)
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Stock bas
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Stock normal
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <a href="{{ route('manager.stock-thresholds.edit', $threshold) }}"
                                   class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                                    Modifier
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                Aucun seuil de stock enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($thresholds->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $thresholds->links() }}
            </div>
        @endif
    </div>

</div>
@endsection