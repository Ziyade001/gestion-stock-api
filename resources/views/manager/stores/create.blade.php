@extends('layouts.app')

@section('title', 'Ajouter un magasin')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('manager.stores.index') }}"
           class="text-sm font-medium text-blue-600 hover:text-blue-800">
            &larr; Retour aux magasins
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Ajouter un magasin
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Renseignez les informations du nouveau magasin.
        </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <form method="POST" action="{{ route('manager.stores.store') }}"
              class="space-y-5">
            @csrf

            <div>
                <label for="code" class="mb-2 block text-sm font-medium text-slate-700">
                    Code du magasin <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code') }}"
                    required
                    maxlength="50"
                    placeholder="Ex. MAG-001"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >

                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                    Nom du magasin <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    maxlength="255"
                    placeholder="Ex. Magasin principal"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="mb-2 block text-sm font-medium text-slate-700">
                    Adresse
                </label>

                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    maxlength="255"
                    placeholder="Adresse ou localisation du magasin"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >{{ old('address') }}</textarea>

                @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('manager.stores.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
                >
                    Enregistrer le magasin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
