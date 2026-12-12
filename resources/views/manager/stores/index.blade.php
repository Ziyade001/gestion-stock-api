@extends('layouts.app')

@section('title', 'Gestion des magasins')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Gestion des magasins</h1>
            <p class="mt-1 text-sm text-slate-500">
                Consulter et gérer les magasins enregistrés.
            </p>
        </div>

        <a href="{{ route('manager.stores.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            Ajouter un magasin
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('manager.stores.index') }}"
              class="flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Rechercher par code, nom ou adresse..."
                class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
            >

            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                    Rechercher
                </button>

                <a href="{{ route('manager.stores.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Liste des magasins
                <span class="ml-1 text-sm font-normal text-slate-500">
                    ({{ $stores->total() }})
                </span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Code</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Nom</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Adresse</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">Vendeurs</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">Stocks</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($stores as $store)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-800">
                                {{ $store->code }}
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-700">
                                {{ $store->name }}
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-500">
                                {{ $store->address ?: 'Non renseignée' }}
                            </td>

                            <td class="px-5 py-4 text-center text-sm text-slate-700">
                                {{ $store->sellers_count }}
                            </td>

                            <td class="px-5 py-4 text-center text-sm text-slate-700">
                                {{ $store->stocks_count }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('manager.stores.edit', $store) }}"
                                       class="font-medium text-blue-600 hover:text-blue-800">
                                        Modifier
                                    </a>

                                    @if (
                                        $store->sellers_count === 0
                                        && $store->stocks_count === 0
                                        && !$store->stockThresholds()->exists()
                                        && !$store->stockMovements()->exists()
                                    )
                                        <form method="POST"
                                              action="{{ route('manager.stores.destroy', $store) }}"
                                              onsubmit="return confirm('Confirmer la suppression de ce magasin ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-medium text-red-600 hover:text-red-800">
                                                Supprimer
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400"
                                              title="Des données sont associées à ce magasin.">
                                            Suppression impossible
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                                Aucun magasin trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($stores->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $stores->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
