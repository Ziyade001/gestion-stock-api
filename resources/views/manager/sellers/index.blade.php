@extends('layouts.app')

@section('title', 'Gestion des vendeurs')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Gestion des vendeurs</h1>
            <p class="mt-1 text-sm text-slate-500">
                Consulter et gérer les vendeurs et leurs comptes utilisateurs.
            </p>
        </div>

        <a href="{{ route('manager.sellers.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            Ajouter un vendeur
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET"
              action="{{ route('manager.sellers.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Rechercher par nom, e-mail ou magasin..."
                class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
            >

            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                    Rechercher
                </button>

                <a href="{{ route('manager.sellers.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Liste des vendeurs
                <span class="ml-1 text-sm font-normal text-slate-500">
                    ({{ $sellers->total() }})
                </span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Vendeur
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            E-mail
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Magasin
                        </th>

                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            Opérations
                        </th>

                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            Statut
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($sellers as $seller)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-800">
                                {{ $seller->first_name }} {{ $seller->last_name }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                                {{ $seller->email }}
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-700">
                                {{ $seller->store->name ?? 'Magasin indisponible' }}
                            </td>

                            <td class="px-5 py-4 text-center text-sm text-slate-700">
                                {{ $seller->stock_operations_count }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if ($seller->is_active)
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Actif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                        Inactif
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('manager.sellers.edit', $seller) }}"
                                       class="font-medium text-blue-600 hover:text-blue-800">
                                        Modifier
                                    </a>

                                    <form method="POST"
                                          action="{{ route('manager.sellers.toggle-status', $seller) }}"
                                          onsubmit="return confirm('Confirmer {{ $seller->is_active ? 'la désactivation' : 'l’activation' }} de ce vendeur ?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="font-medium {{ $seller->is_active ? 'text-red-600 hover:text-red-800' : 'text-green-600 hover:text-green-800' }}">
                                            {{ $seller->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-5 py-10 text-center text-sm text-slate-500">
                                Aucun vendeur trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($sellers->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $sellers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
