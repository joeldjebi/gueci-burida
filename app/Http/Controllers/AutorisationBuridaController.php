<?php

namespace App\Http\Controllers;

use App\Models\AutorisationBurida;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Traits\AuthTrait;

class AutorisationBuridaController extends Controller
{
    use AuthTrait;

    /**
     * Store a newly created autorisation.
     */
    public function store(Request $request)
    {
        $this->checkAuthAndRole();

        $validator = Validator::make($request->all(), [
            'demande_id' => ['required', 'integer', 'exists:demandes,id'],
            'fichier' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'commentaire' => ['nullable', 'string', 'max:500'],
        ], [
            'demande_id.required' => 'La demande est requise',
            'demande_id.integer' => 'La demande doit être valide',
            'demande_id.exists' => 'La demande sélectionnée n\'existe pas',
            'fichier.required' => 'Le fichier est requis',
            'fichier.file' => 'Le fichier doit être valide',
            'fichier.mimes' => 'Le fichier doit être au format PDF',
            'fichier.max' => 'Le fichier ne peut pas dépasser 2MB',
            'commentaire.max' => 'Le commentaire ne peut pas dépasser 500 caractères',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Vérifier si une autorisation existe déjà pour cette demande
            $existingAutorisation = AutorisationBurida::where('demande_id', $request->demande_id)->first();
            if ($existingAutorisation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une autorisation existe déjà pour cette demande'
                ], 400);
            }

            // Gérer l'upload du fichier
            $fichierPath = null;
            if ($request->hasFile('fichier')) {
                $fichierPath = $request->file('fichier')->store('autorisations', 'public');
            }

            $autorisation = AutorisationBurida::create([
                'demande_id' => $request->demande_id,
                'fichier' => $fichierPath,
                'commentaire' => $request->commentaire,
                'created_by' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Autorisation créée avec succès',
                'autorisation' => $autorisation->load(['demande', 'createdBy'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la création: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Télécharger le fichier d'autorisation
     */
    public function downloadFile(AutorisationBurida $autorisationBurida)
    {
        $this->checkAuthAndRole();

        if (!$autorisationBurida->fichier || !Storage::disk('public')->exists($autorisationBurida->fichier)) {
            return back()->withErrors(['error' => 'Fichier non trouvé']);
        }

        return Storage::disk('public')->download($autorisationBurida->fichier);
    }

    /**
     * Vérifier si une autorisation existe pour une demande
     */
    public function checkAutorisation(Request $request)
    {
        $this->checkAuthAndRole();

        $autorisation = AutorisationBurida::where('demande_id', $request->demande_id)
            ->with(['createdBy'])
            ->first();

        return response()->json([
            'exists' => $autorisation ? true : false,
            'autorisation' => $autorisation
        ]);
    }
}
