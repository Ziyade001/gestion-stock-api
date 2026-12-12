<?php

namespace App\Http\Middleware;

use App\Models\Store;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreAccess
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        // Le gestionnaire peut accéder à tous les magasins.
        if ($user && $user->isManager()) {
            return $next($request);
        }

        // Seul un vendeur actif et associé à un magasin
        // peut accéder aux données de ce magasin.
        $seller = $user?->seller;

        if (!$seller || !$seller->is_active) {
            return response()->json([
                'message' => 'Aucun vendeur actif n\'est associé à ce compte.',
            ], 403);
        }

        $storeParameter = $request->route('store');

        $storeId = $storeParameter instanceof Store
            ? $storeParameter->id
            : $storeParameter;

        if (!$storeId || (string) $seller->store_id !== (string) $storeId) {
            return response()->json([
                'message' => 'Vous ne pouvez pas accéder à ce magasin.',
            ], 403);
        }

        return $next($request);
    }
}
