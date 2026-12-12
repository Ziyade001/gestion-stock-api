<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSellerRequest;
use App\Http\Requests\UpdateSellerRequest;
use App\Http\Resources\SellerResource;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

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
     * Créer un vendeur et son compte utilisateur.
     */
    public function store(StoreSellerRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $seller = DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => trim(
                    $validated['first_name'] . ' ' . $validated['last_name']
                ),
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'seller',
                'must_change_password' => true,
            ]);

            return Seller::create([
                'store_id' => $validated['store_id'],
                'user_id' => $user->id,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'is_active' => $validated['is_active'] ?? true,
            ]);
        });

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
     * Modifier un vendeur et synchroniser son compte utilisateur.
     */
    public function update(
        UpdateSellerRequest $request,
        string $seller
    ): SellerResource {
        $validated = $request->validated();

        $seller = DB::transaction(function () use ($seller, $validated) {

            $seller = Seller::findOrFail($seller);

            $seller->update($validated);

            if ($seller->user_id) {
                $user = User::find($seller->user_id);

                if ($user) {
                    $user->update([
                        'name' => trim(
                            $seller->first_name . ' ' . $seller->last_name
                        ),
                        'email' => $seller->email,
                    ]);
                }
            }

            return $seller->refresh();
        });

        return new SellerResource($seller);
    }
}
