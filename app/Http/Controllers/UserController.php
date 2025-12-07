<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Afficher tous les utilisateurs
    public function index()
    {
        return response()->json(User::all());
    }

    // Connexion utilisateur
    public function login(Request $request)
    {
        // 1. Validation des identifiants
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Recherche de l'utilisateur par email
        $user = User::where('email', $credentials['email'])->first();

        // 3. Vérification de l'utilisateur et du mot de passe
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            // L'utilisateur n'existe pas OU le mot de passe est incorrect
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }

        // 4. Vérification du statut du compte
        $currentStatus = $user->statut;

        if ($currentStatus === 'Confirmé') {

            return response()->json([
                'message' => 'Connexion réussie',
                'user' => $user->only(['id', 'nom', 'prenom', 'email', 'role', 'matricule']),
                'status' => $currentStatus,
                'role' => $user->role, // Retourne le rôle de l'utilisateur
            ], 200);
        } else {

            $errorMessage = match ($currentStatus) {
                'En attente' => 'Votre compte est en attente de confirmation par l\'administrateur.',
                'Refusé' => 'Votre demande de compte a été refusée.',
                'Désactivé' => 'Votre compte a été désactivé. Veuillez contacter le support.',
                default => 'Statut de compte inconnu ou non autorisé.',
            };

            return response()->json([
                'message' => $errorMessage,
                'status' => $currentStatus,
            ], 403); // Code 403 (Interdit)
        }
    }

    // Créer un nouvel utilisateur
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:ENSEIGNANT,DELEGUE,ADMIN',
            'matricule' => 'required|string|unique:users',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        return response()->json($user, 201);
    }

    // Afficher un utilisateur par ID
    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    // Mettre à jour un utilisateur
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'nom' => 'sometimes|string',
            'prenom' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'role' => 'sometimes|in:ENSEIGNANT,DELEGUE,ADMIN',
            'matricule' => 'sometimes|string|unique:users,matricule,' . $id,
            'password' => 'sometimes|string|min:6',
        ]);
        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }
        $user->update($validated);
        return response()->json($user);
    }

    // Supprimer un utilisateur
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé']);
    }

    // Accepté un utilisateur
    public function acceptUser($id)
    {
        $user = User::findOrFail($id);
        $user->statut = 'Confirmé';
        $user->save();
        return response()->json(['message' => 'Utilisateur accepté']);
    }
}
