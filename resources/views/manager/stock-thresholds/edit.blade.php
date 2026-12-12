@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Modifier le seuil de stock</h1>
        <p class="mt-1 text-sm text-slate-500">
            Modifiez le seuil minimal associé à cet article et à ce magasin.
        </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-xs font-medium uppercase text-slate-500">Magasin</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $stockThreshold->store->name }}
                </p>
                <p class="text-sm text-slate-500">
                    {{ $stockThreshold->store->code }}
                </p>
            </div>

            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-xs font-medium uppercase text-slate-500">Article</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $stockThreshold->article->name }}
                </p>
                <p class="text-sm text-slate-500">
                    {{ $stockThreshold->article->sku }}
                </p>
            </div>
        </div>

        <div class="mb-6 rounded-lg border border-slate-200 p-4">
            <p class="text-sm text-slate-500">Quantité actuellement en stock</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">
                {{ $stockThreshold->current_quantity ?? \App\Models\Stock::where('store_id', $stockThreshold->store_id)->where('article_id', $stockThreshold->article_id)->value('quantity') ?? 0 }}
            </p>
        </div>

        <form method="POST"
              action="{{ route('manager.stock-thresholds.update', $stockThreshold) }}"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="threshold" class="mb-1 block text-sm font-medium text-slate-700">
                    Seuil minimal
                </label>

                <input type="number" name="threshold" id="threshold"
                       min="0" step="1" required
                       value="{{ old('threshold', $stockThreshold->threshold) }}"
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
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection