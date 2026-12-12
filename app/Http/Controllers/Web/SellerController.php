<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSellerRequest;
use App\Http\Requests\UpdateSellerRequest;
use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerController extends Controller
{
    /**
     * Afficher la liste des vendeurs.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $sellers = Seller::query()
            ->with(['store', 'user'])
            ->withCount('stockOperations')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('store', function ($storeQuery) use ($search) {
                            $storeQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('manager.sellers.index', compact('sellers', 'search'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        $stores = Store::orderBy('name')->get();

        return view('manager.sellers.create', compact('stores'));
    }

    /**
     * Enregistrer un vendeur et son compte utilisateur.
     */
    public function store(StoreSellerRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => trim($data['first_name'] . ' ' . $data['last_name']),
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'seller',
                'must_change_password' => true,
            ]);

            Seller::create([
                'store_id' => $data['store_id'],
                'user_id' => $user->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'is_active' => $data['is_active'] ?? true,
            ]);
        });

        return redirect()
            ->route('manager.sellers.index')
            ->with('success', 'Le vendeur et son compte utilisateur ont été créés avec succès.');
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Seller $seller)
    {
        $stores = Store::orderBy('name')->get();

        $seller->load('user', 'store');

        return view('manager.sellers.edit', compact('seller', 'stores'));
    }

    /**
     * Modifier un vendeur et synchroniser son compte utilisateur.
     */
    public function update(UpdateSellerRequest $request, Seller $seller)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $seller) {
            $seller->update($data);

            if ($seller->user) {
                $seller->user->update([
                    'name' => trim($seller->first_name . ' ' . $seller->last_name),
                    'email' => $seller->email,
                ]);
            }
        });

        return redirect()
            ->route('manager.sellers.index')
            ->with('success', 'Le vendeur a été modifié avec succès.');
    }

    /**
     * Activer ou désactiver un vendeur.
     */
    public function toggleStatus(Seller $seller)
    {
        $seller->update([
            'is_active' => !$seller->is_active,
        ]);

        $message = $seller->is_active
            ? 'Le vendeur a été activé avec succès.'
            : 'Le vendeur a été désactivé avec succès.';

        return redirect()
            ->route('manager.sellers.index')
            ->with('success', $message);
    }
}
