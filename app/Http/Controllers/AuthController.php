<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Connecter un utilisateur et générer un token API.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        // Vérifier que le compte vendeur est bien associé
        // à un vendeur actif.
        if ($user->isSeller()) {
            $seller = $user->seller;

            if (!$seller || !$seller->is_active) {
                return response()->json([
                    'message' => 'Ce compte vendeur est inactif ou non associé à un vendeur.',
                ], 403);
            }
        } elseif (!$user->isManager()) {
            return response()->json([
                'message' => 'Ce compte ne possède pas un rôle autorisé.',
            ], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'must_change_password' => $user->must_change_password,
            ],
        ]);
    }

    /**
     * Récupérer les informations de l'utilisateur connecté.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('seller.store');

        return response()->json([
            'user' => $user,
        ]);
    }

    /**
     * Révoquer le token courant.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.',
        ]);
    }


/**
 * Modifier le mot de passe de l'utilisateur connecté.
 */
public function changePassword(Request $request): JsonResponse
{
    $validated = $request->validate([
        'current_password' => ['required', 'string'],
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
            'different:current_password',
        ],
    ]);

    $user = $request->user();

    if (!Hash::check($validated['current_password'], $user->password)) {
        throw ValidationException::withMessages([
            'current_password' => [
                'Le mot de passe actuel est incorrect.',
            ],
        ]);
    }

    $user->update([
        'password' => $validated['password'],
        'must_change_password' => false,
    ]);

    return response()->json([
        'message' => 'Mot de passe modifié avec succès.',
        'must_change_password' => false,
    ]);
}

}
