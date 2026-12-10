<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStoreRequest;
use App\Http\Requests\UpdateStoreRequest;
use App\Http\Resources\StoreResource;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StoreController extends Controller
{
    /**
     * Afficher la liste des magasins.
     */
    public function index(): AnonymousResourceCollection
    {
        $stores = Store::query()
            ->orderBy('name')
            ->get();

        return StoreResource::collection($stores);
    }

    /**
     * Créer un nouveau magasin.
     */
    public function store(StoreStoreRequest $request): JsonResponse
    {
        $store = Store::create($request->validated());

        return (new StoreResource($store))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Afficher un magasin précis.
     */
    public function show(string $store): StoreResource
    {
        $store = Store::findOrFail($store);

        return new StoreResource($store);
    }

    /**
     * Modifier un magasin.
     */
    public function update(
        UpdateStoreRequest $request,
        string $store
    ): StoreResource {
        $store = Store::findOrFail($store);

        $store->update($request->validated());

        return new StoreResource($store->refresh());
    }
}
