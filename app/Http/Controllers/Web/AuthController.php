<?php

namespace App\Http\Controllers\Web;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Connecter un gestionnaire ou un vendeur.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Les identifiants fournis sont incorrects.',
            ]);
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        // Vérifier le rôle du compte.
        if ($user->isSeller()) {
            $seller = $user->seller;

            if (!$seller || !$seller->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Ce compte vendeur est inactif ou non associé à un vendeur.',
                ])->onlyInput('email');
            }
        } elseif (!$user->isManager()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Ce compte ne possède pas un rôle autorisé.',
            ])->onlyInput('email');
        }

        // Rediriger vers le changement de mot de passe obligatoire.
        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        return $user->isManager()
            ? redirect()->route('manager.dashboard')
            : redirect()->route('seller.dashboard');
    }

    /**
     * Déconnecter l'utilisateur.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Afficher le formulaire de changement du mot de passe.
     */
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    /**
     * Modifier le mot de passe temporaire.
     */
    public function changePassword(Request $request)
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


        /** @var User $user */
        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        $user->update([
            'password' => $validated['password'],
            'must_change_password' => false,
        ]);

        $request->session()->regenerate();

        return $user->isManager()
            ? redirect()->route('manager.dashboard')
            : redirect()->route('seller.dashboard');
    }
}
