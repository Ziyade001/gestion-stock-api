<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStoreRequest;
use App\Http\Requests\UpdateStoreRequest;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Liste des magasins.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $stores = Store::query()
            ->withCount(['sellers', 'stocks'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('manager.stores.index', compact('stores', 'search'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        return view('manager.stores.create');
    }

    /**
     * Enregistrement d'un magasin.
     */
    public function store(StoreStoreRequest $request)
    {
        Store::create($request->validated());

        return redirect()
            ->route('manager.stores.index')
            ->with('success', 'Le magasin a été créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Store $store)
    {
        return view('manager.stores.edit', compact('store'));
    }

    /**
     * Mise à jour d'un magasin.
     */
    public function update(UpdateStoreRequest $request, Store $store)
    {
        $store->update($request->validated());

        return redirect()
            ->route('manager.stores.index')
            ->with('success', 'Le magasin a été modifié avec succès.');
    }

    /**
     * Suppression sécurisée d'un magasin.
     */
    public function destroy(Store $store)
    {
        $hasDependencies =
            $store->sellers()->exists()
            || $store->stocks()->exists()
            || $store->stockThresholds()->exists()
            || $store->stockMovements()->exists();

        if ($hasDependencies) {
            return redirect()
                ->route('manager.stores.index')
                ->with(
                    'error',
                    'Ce magasin ne peut pas être supprimé car des données y sont associées.'
                );
        }

        $store->delete();

        return redirect()
            ->route('manager.stores.index')
            ->with('success', 'Le magasin a été supprimé avec succès.');
    }
}
