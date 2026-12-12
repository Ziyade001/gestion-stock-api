@extends('layouts.app')

@section('title', 'Gestion des articles')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Gestion des articles</h1>
            <p class="mt-1 text-sm text-slate-500">
                Consulter et gérer les articles enregistrés.
            </p>
        </div>

        <a href="{{ route('manager.articles.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            Ajouter un article
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET"
              action="{{ route('manager.articles.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Rechercher par référence, nom ou description..."
                class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
            >

            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                    Rechercher
                </button>

                <a href="{{ route('manager.articles.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Liste des articles
                <span class="ml-1 text-sm font-normal text-slate-500">
                    ({{ $articles->total() }})
                </span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Référence
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Nom
                        </th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            Prix
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            Stocks
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-slate-500">
                            Mouvements
                        </th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($articles as $article)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-800">
                                {{ $article->sku }}
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-700">
                                <div class="font-medium">{{ $article->name }}</div>

                                @if ($article->description)
                                    <div class="mt-1 max-w-xs truncate text-xs text-slate-500">
                                        {{ $article->description }}
                                    </div>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                                {{ number_format($article->price, 0, ',', ' ') }} FCFA
                            </td>

                            <td class="px-5 py-4 text-center text-sm text-slate-700">
                                {{ $article->stocks_count }}
                            </td>

                            <td class="px-5 py-4 text-center text-sm text-slate-700">
                                {{ $article->stock_movements_count }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('manager.articles.edit', $article) }}"
                                       class="font-medium text-blue-600 hover:text-blue-800">
                                        Modifier
                                    </a>

                                    @if (
                                        $article->stocks_count === 0
                                        && $article->stock_movements_count === 0
                                        && $article->stock_thresholds_count === 0
                                    )
                                        <form method="POST"
                                              action="{{ route('manager.articles.destroy', $article) }}"
                                              onsubmit="return confirm('Confirmer la suppression de cet article ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-medium text-red-600 hover:text-red-800">
                                                Supprimer
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400"
                                              title="Des données de stock sont associées à cet article.">
                                            Suppression impossible
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-5 py-10 text-center text-sm text-slate-500">
                                Aucun article trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection