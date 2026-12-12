@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Ajouter un seuil de stock</h1>
        <p class="mt-1 text-sm text-slate-500">
            Définissez le seuil minimal d'un article dans un magasin.
        </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <form method="POST" action="{{ route('manager.stock-thresholds.store') }}"
              class="space-y-5">
            @csrf

            <div>
                <label for="store_id" class="mb-1 block text-sm font-medium text-slate-700">
                    Magasin
                </label>

                <select name="store_id" id="store_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Sélectionner un magasin</option>
                    @foreach ($stores as $store)
                        <option value="{{ $store->id }}"
                            {{ old('store_id') == $store->id ? 'selected' : '' }}>
                            {{ $store->name }} ({{ $store->code }})
                        </option>
                    @endforeach
                </select>

                @error('store_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="article_id" class="mb-1 block text-sm font-medium text-slate-700">
                    Article
                </label>

                <select name="article_id" id="article_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Sélectionner un article</option>
                    @foreach ($articles as $article)
                        <option value="{{ $article->id }}"
                            {{ old('article_id') == $article->id ? 'selected' : '' }}>
                            {{ $article->name }} ({{ $article->sku }})
                        </option>
                    @endforeach
                </select>

                @error('article_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="threshold" class="mb-1 block text-sm font-medium text-slate-700">
                    Seuil minimal
                </label>

                <input type="number" name="threshold" id="threshold"
                       min="0" step="1" required
                       value="{{ old('threshold') }}"
                       placeholder="Exemple : 10"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">

                @error('threshold')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('manager.stock-thresholds.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Enregistrer le seuil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection