@extends('layouts.app')

@section('title', 'Modifier un vendeur')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('manager.sellers.index') }}"
           class="text-sm font-medium text-blue-600 hover:text-blue-800">
            &larr; Retour aux vendeurs
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Modifier un vendeur
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Modifiez les informations de {{ $seller->first_name }} {{ $seller->last_name }}.
        </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-6 flex flex-col gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-slate-700">
                    Statut du vendeur
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    Le statut peut également être modifié depuis la liste des vendeurs.
                </p>
            </div>

            @if ($seller->is_active)
                <span class="inline-flex w-fit rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                    Actif
                </span>
            @else
                <span class="inline-flex w-fit rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                    Inactif
                </span>
            @endif
        </div>

        <form method="POST"
              action="{{ route('manager.sellers.update', $seller) }}"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="store_id" class="mb-2 block text-sm font-medium text-slate-700">
                    Magasin <span class="text-red-500">*</span>
                </label>

                <select
                    id="store_id"
                    name="store_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Sélectionner un magasin</option>

                    @foreach ($stores as $store)
                        <option value="{{ $store->id }}"
                            {{ old('store_id', $seller->store_id) == $store->id ? 'selected' : '' }}>
                            {{ $store->name }}
                        </option>
                    @endforeach
                </select>

                @error('store_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="first_name" class="mb-2 block text-sm font-medium text-slate-700">
                        Prénom <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        value="{{ old('first_name', $seller->first_name) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('first_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="last_name" class="mb-2 block text-sm font-medium text-slate-700">
                        Nom <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        value="{{ old('last_name', $seller->last_name) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('last_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                    Adresse e-mail <span class="text-red-500">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $seller->email) }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-1 text-xs text-slate-500">
                    L'adresse e-mail du compte utilisateur sera également mise à jour.
                </p>
            </div>

            <div class="rounded-lg border border-amber-100 bg-amber-50 p-4">
                <p class="text-sm font-medium text-amber-800">
                    Mot de passe
                </p>
                <p class="mt-1 text-sm text-amber-700">
                    Le mot de passe actuel ne sera pas modifié. Pour des raisons de sécurité,
                    sa modification doit passer par une procédure distincte.
                </p>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('manager.sellers.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Enregistrer les modifications
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
