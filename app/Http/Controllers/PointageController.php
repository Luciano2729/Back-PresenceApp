<?php

namespace App\Http\Controllers;

use App\Models\Pointage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule; // Utilisé pour les validations avancées

class PointageController extends Controller
{
    /**
     * Affiche une liste des ressources (Pointages).
     * GET /api/pointages
     */
    public function index()
    {
        // Récupérer tous les pointages, triés par date et heure décroissantes
        $pointages = Pointage::orderBy('date', 'desc')->paginate(15);

        return response()->json($pointages, 200);
    }

    public function getFilteredPointages(Request $request)
    {
        // Initialiser la requête de base pour le modèle Pointage
        $query = Pointage::query();

        // ==========================================================
        // 1. Filtrage par Date (obligatoire dans votre cas de figure)
        // ==========================================================
        if ($request->filled('date')) {
            // Utilise whereDate pour comparer uniquement la partie date du champ DATETIME
            $query->whereDate('date', $request->date);
        } else {
            // OPTIONNEL : Si aucune date n'est fournie, vous pouvez filtrer sur la date d'aujourd'hui
            // $query->whereDate('date', now()->toDateString());
            // Si vous ne mettez rien ici, tous les enregistrements seront inclus (potentiellement trop de données)
        }

        // ==========================================================
        // 2. Filtrage par Attributs (Mention, Parcours, Niveau, Matière)
        // ==========================================================

        // Mention
        if ($request->filled('mention')) {
            $query->where('mention', $request->mention);
        }

        // Parcours
        if ($request->filled('parcours')) {
            $query->where('parcours', $request->parcours);
        }

        // Niveau
        if ($request->filled('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        // Matière
        if ($request->filled('matiere')) {
            $query->where('matiere', $request->matiere);
        }

        // ==========================================================
        // 3. Exécution et retour
        // ==========================================================

        // Optionnel : Trier par date (heure) du plus récent au plus ancien
        $pointages = $query->orderBy('date', 'desc')->get();

        // Retourner les résultats au format JSON (status 200 OK par défaut)
        return response()->json($pointages);
    }

    /**
     * Stocke une nouvelle ressource (Pointage) dans la base de données.
     * POST /api/pointages
     */
    // public function store(Request $request)
    // {
    //     // 1. Définition des règles de validation
    //     // NOTE : 'date' n'est plus requis dans les règles car il sera injecté par le serveur.
    //     $rules = [
    //         'matricule' => 'required|string|max:20',
    //         // 'date' est retiré des règles de validation
    //         'tab_id'    => 'nullable|integer',
    //         'matiere'   => 'required|string|max:100',
    //         'observation' => 'nullable|string',
    //         'mention' => 'required|string',
    //         'parcours' => 'required|string',
    //         'niveau' => 'required|string',
    //         'groupe' => 'nullable|string',
    //     ];

    //     // 2. Validation
    //     $validator = Validator::make($request->all(), $rules);

    //     if ($validator->fails()) {
    //         return response()->json($validator->errors(), 422); // Code 422: Unprocessable Entity
    //     }

    //     // 🔑 3. INJECTION DE LA DATE ET HEURE ACTUELLES DU SERVEUR
    //     // Nous utilisons Carbon pour obtenir l'horodatage actuel au format DATETIME (Y-m-d H:i:s)
    //     $data = $request->all();
    //     $data['date'] = Carbon::now()->format('Y-m-d H:i:s');
    //     // Si vous utilisez 'tab_id' comme clé étrangère, assurez-vous d'avoir la validation 'exists:tabs,id'

    //     // 4. Création de l'enregistrement avec les données enrichies
    //     $pointage = Pointage::create($data);

    //     return response()->json([
    //         'message' => 'Pointage enregistré avec succès.',
    //         'data' => $pointage
    //     ], 201); // Code 201: Created
    // }

    public function store(Request $request)
    {
        // 1. Définition des règles de validation
        $rules = [
            'matricule' => 'required|string|max:20',
            'tab_id'    => 'nullable|integer',
            'matiere'   => 'required|string|max:100',
            'observation' => 'nullable|string',
            'mention'   => 'required|string',
            'parcours'  => 'required|string',
            'niveau'    => 'required|string',
            'groupe'    => 'nullable|string',
        ];

        // 2. Validation de base
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // ==========================================================
        // 🔑 3. VÉRIFICATION DU DOUBLE POINTAGE
        // ==========================================================

        $today = Carbon::today()->toDateString(); // Obtient la date d'aujourd'hui (ex: '2025-12-06')
        $matricule = $request->input('matricule');
        $matiere = $request->input('matiere');

        // Cherche un enregistrement de pointage existant pour ce matricule, cette matière, aujourd'hui
        $existingPointage = Pointage::where('matricule', $matricule)
            ->where('matiere', $matiere)
            // Vérifie que la partie date du champ 'date' (qui est un DATETIME) correspond à aujourd'hui
            ->whereDate('date', $today)
            ->first();

        if ($existingPointage) {
            // Si un enregistrement est trouvé, renvoyer une erreur 409 Conflict ou 403 Forbidden
            return response()->json([
                'message' => "Cet étudiant a déjà enregistré sa présence pour la matière '{$matiere}' aujourd'hui.",
                'date_pointage' => $existingPointage->date, // Optionnel : retourne la date du premier pointage
            ], 409); // Code 409 : Conflict (conflit avec l'état actuel de la ressource)
        }

        // ==========================================================
        // 4. INJECTION DE LA DATE ET HEURE ACTUELLES DU SERVEUR
        // ==========================================================
        $data = $request->all();
        $data['date'] = Carbon::now()->format('Y-m-d H:i:s');

        // 5. Création de l'enregistrement
        $pointage = Pointage::create($data);

        return response()->json([
            'message' => 'Pointage enregistré avec succès.',
            'data' => $pointage
        ], 201);
    }

    /**
     * Affiche la ressource (Pointage) spécifiée.
     * GET /api/pointages/{pointage}
     */
    public function show(Pointage $pointage)
    {
        return response()->json($pointage, 200);
    }

    /**
     * Met à jour la ressource (Pointage) spécifiée dans la base de données.
     * PUT/PATCH /api/pointages/{pointage}
     */
    public function update(Request $request, Pointage $pointage)
    {
        // 1. Définition des règles de validation (utilisation de 'sometimes' car les champs sont optionnels lors de la mise à jour)
        $rules = [
            'matricule' => 'sometimes|required|string|max:20',
            'date'      => 'sometimes|required|date_format:Y-m-d H:i:s',
            'tab_id'    => 'nullable|integer|exists:tabs,id',
            'matiere'   => 'sometimes|required|string|max:100',
            'observation' => 'nullable|string',
        ];

        // 2. Validation
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 3. Mise à jour de l'enregistrement
        $pointage->update($request->all());

        return response()->json([
            'message' => 'Pointage mis à jour avec succès.',
            'data' => $pointage
        ], 200);
    }

    /**
     * Supprime la ressource (Pointage) spécifiée de la base de données.
     * DELETE /api/pointages/{pointage}
     */
    public function destroy(Pointage $pointage)
    {
        $pointage->delete();

        return response()->json(['message' => 'Pointage supprimé avec succès.'], 204); // Code 204: No Content
    }
}
