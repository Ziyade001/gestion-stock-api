<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSellerRequest;
use App\Http\Requests\UpdateSellerRequest;
use App\Http\Resources\SellerResource;
use App\Models\Seller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SellerController extends Controller
{
    /**
     * Afficher la liste des vendeurs.
     */
    public function index(): AnonymousResourceCollection
    {
        $sellers = Seller::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return SellerResource::collection($sellers);
    }

    /**
     * Créer un nouveau vendeur.
     */
    public function store(StoreSellerRequest $request): JsonResponse
    {
        $seller = Seller::create($request->validated());

        return (new SellerResource($seller))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Afficher un vendeur précis.
     */
    public function show(string $seller): SellerResource
    {
        $seller = Seller::findOrFail($seller);

        return new SellerResource($seller);
    }

    /**
     * Modifier un vendeur.
     */
    public function update(
        UpdateSellerRequest $request,
        string $seller
    ): SellerResource {
        $seller = Seller::findOrFail($seller);

        $seller->update($request->validated());

        return new SellerResource($seller->refresh());
    }
}
