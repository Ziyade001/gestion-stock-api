@extends('layouts.app')

@section('title', 'Transfert de stock')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('manager.stocks.index') }}"
           class="text-sm font-medium text-blue-600 hover:text-blue-800">
            &larr; Retour aux stocks
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Transfert de stock
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Transférez un article d'un magasin vers un autre.
        </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <form method="POST"
              action="{{ route('manager.stocks.transfer.store') }}"
              class="space-y-5">
            @csrf

            <div>
                <label for="source_store_id" class="mb-2 block text-sm font-medium text-slate-700">
                    Magasin source <span class="text-red-500">*</span>
                </label>

                <select
                    id="source_store_id"
                    name="source_store_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Sélectionner le magasin source</option>

                    @foreach ($stores as $store)
                        <option value="{{ $store->id }}"
                            {{ (string) old('source_store_id') === (string) $store->id ? 'selected' : '' }}>
                            {{ $store->name }} ({{ $store->code }})
                        </option>
                    @endforeach
                </select>

                @error('source_store_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="destination_store_id" class="mb-2 block text-sm font-medium text-slate-700">
                    Magasin destinataire <span class="text-red-500">*</span>
                </label>

                <select
                    id="destination_store_id"
                    name="destination_store_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Sélectionner le magasin destinataire</option>

                    @foreach ($stores as $store)
                        <option value="{{ $store->id }}"
                            {{ (string) old('destination_store_id') === (string) $store->id ? 'selected' : '' }}>
                            {{ $store->name }} ({{ $store->code }})
                        </option>
                    @endforeach
                </select>

                @error('destination_store_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="article_id" class="mb-2 block text-sm font-medium text-slate-700">
                    Article <span class="text-red-500">*</span>
                </label>

                <select
                    id="article_id"
                    name="article_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Sélectionner un article</option>

                    @foreach ($articles as $article)
                        <option value="{{ $article->id }}"
                            {{ (string) old('article_id') === (string) $article->id ? 'selected' : '' }}>
                            {{ $article->sku }} — {{ $article->name }}
                        </option>
                    @endforeach
                </select>

                @error('article_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="quantity" class="mb-2 block text-sm font-medium text-slate-700">
                    Quantité à transférer <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    value="{{ old('quantity') }}"
                    required
                    min="1"
                    placeholder="Ex. 20"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >

                @error('quantity')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reason" class="mb-2 block text-sm font-medium text-slate-700">
                    Motif du transfert
                </label>

                <textarea
                    id="reason"
                    name="reason"
                    rows="3"
                    maxlength="255"
                    placeholder="Ex. Réapprovisionnement du magasin destinataire"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >{{ old('reason') }}</textarea>

                @error('reason')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('manager.stocks.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
                >
                    Enregistrer le transfert
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
