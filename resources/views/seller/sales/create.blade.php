@extends('layouts.app')

@section('title', 'Nouvelle vente')
@section('page-title', 'Enregistrer une vente')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Nouvelle vente
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Enregistrez une sortie d'article de votre magasin.
            </p>
        </div>

        <a href="{{ route('seller.sales.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
            Historique des ventes
        </a>
    </div>

    {{-- Informations du magasin --}}
    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
        <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">
            Magasin concerné
        </p>
        <p class="mt-1 text-base font-semibold text-slate-800">
            {{ $seller->store->name }}
        </p>
        <p class="mt-1 text-sm text-slate-500">
            Vendeur : {{ $seller->first_name }} {{ $seller->last_name }}
        </p>
    </div>

    {{-- Erreurs de validation --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="mb-2 text-sm font-semibold text-red-700">
                Certaines informations sont incorrectes :
            </p>

            <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire --}}
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <form method="POST"
              action="{{ route('seller.sales.store') }}"
              class="space-y-6">

            @csrf

            {{-- Article --}}
            <div>
                <label for="article_id"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Article <span class="text-red-500">*</span>
                </label>

                @if($stocks->isNotEmpty())
                    <select name="article_id"
                            id="article_id"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="">Sélectionner un article</option>

                        @foreach($stocks as $stock)
                            <option value="{{ $stock->article_id }}"
                                {{ old('article_id') == $stock->article_id ? 'selected' : '' }}>
                                {{ $stock->article->name }}
                                — {{ $stock->quantity }} disponible(s)
                            </option>
                        @endforeach

                    </select>

                    <p class="mt-2 text-xs text-slate-500">
                        Seuls les articles ayant un stock disponible sont affichés.
                    </p>
                @else
                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-medium text-amber-800">
                            Aucun article disponible à la vente.
                        </p>
                        <p class="mt-1 text-xs text-amber-700">
                            Votre magasin ne possède actuellement aucun stock positif.
                        </p>
                    </div>
                @endif
            </div>

            {{-- Quantité --}}
            <div>
                <label for="quantity"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Quantité à vendre <span class="text-red-500">*</span>
                </label>

                <input type="number"
                       name="quantity"
                       id="quantity"
                       min="1"
                       step="1"
                       value="{{ old('quantity', 1) }}"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                <p class="mt-2 text-xs text-slate-500">
                    La quantité ne doit pas dépasser le stock disponible.
                </p>
            </div>

            {{-- Motif --}}
            <div>
                <label for="reason"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Motif de la vente
                    <span class="font-normal text-slate-400">(facultatif)</span>
                </label>

                <textarea name="reason"
                          id="reason"
                          rows="3"
                          placeholder="Précisez éventuellement le motif de cette vente..."
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('reason') }}</textarea>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('seller.dashboard') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    Annuler
                </a>

                <button type="submit"
                        {{ $stocks->isEmpty() ? 'disabled' : '' }}
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Enregistrer la vente
                </button>

            </div>

        </form>
    </div>

</div>

@endsection