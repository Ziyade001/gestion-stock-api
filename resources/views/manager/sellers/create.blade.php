@extends('layouts.app')

@section('title', 'Ajouter un vendeur')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('manager.sellers.index') }}"
           class="text-sm font-medium text-blue-600 hover:text-blue-800">
            &larr; Retour aux vendeurs
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Ajouter un vendeur
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Renseignez les informations du vendeur et créez son compte utilisateur.
        </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-6 rounded-lg border border-blue-100 bg-blue-50 p-4">
            <p class="text-sm font-medium text-blue-800">
                Création du compte utilisateur
            </p>
            <p class="mt-1 text-sm text-blue-700">
                Un compte sera automatiquement créé pour ce vendeur.
                Le mot de passe fourni devra être changé lors de sa première connexion.
            </p>
        </div>

        <form method="POST"
              action="{{ route('manager.sellers.store') }}"
              class="space-y-5">
            @csrf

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
                            {{ old('store_id') == $store->id ? 'selected' : '' }}>
                            {{ $store->name }}
                        </option>
                    @endforeach
                </select>

                @error('store_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @if ($stores->isEmpty())
                    <p class="mt-1 text-sm text-amber-600">
                        Aucun magasin n'est enregistré. Créez d'abord un magasin.
                    </p>
                @endif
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
                        value="{{ old('first_name') }}"
                        required
                        maxlength="255"
                        placeholder="Prénom du vendeur"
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
                        value="{{ old('last_name') }}"
                        required
                        maxlength="255"
                        placeholder="Nom du vendeur"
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
                    value="{{ old('email') }}"
                    required
                    maxlength="255"
                    placeholder="vendeur@exemple.com"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-1 text-xs text-slate-500">
                    Cette adresse servira à la connexion du vendeur.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
                        Mot de passe temporaire <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="8 caractères minimum"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">
                        Confirmer le mot de passe <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Répéter le mot de passe"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                </div>

            </div>

            <div class="border-t border-slate-100 pt-5">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', '1') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >

                    <span class="text-sm font-medium text-slate-700">
                        Compte vendeur actif
                    </span>
                </label>

                <p class="mt-1 ml-7 text-xs text-slate-500">
                    Un vendeur inactif ne pourra pas accéder à son espace.
                </p>

                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('manager.sellers.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>

                <button type="submit"
                        {{ $stores->isEmpty() ? 'disabled' : '' }}
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Créer le vendeur
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
