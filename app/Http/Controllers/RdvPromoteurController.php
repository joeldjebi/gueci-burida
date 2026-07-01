<?php

namespace App\Http\Controllers;

use App\Models\RdvPromoteur;
use App\Models\Burida;
use App\Models\Promoteur;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Traits\AuthTrait;

class RdvPromoteurController extends Controller
{
    use AuthTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Gestion des rendez-vous promoteurs';
        $data['menu'] = 'rdv_promoteurs';
        $data['user'] = Auth::user();

        $query = RdvPromoteur::with(['burida', 'promoteur', 'demande', 'createdBy']);

        // Filtres
        if ($request->filled('promoteur_id')) {
            $query->where('promoteur_id', $request->promoteur_id);
        }
        if ($request->filled('demande_id')) {
            $query->where('demande_id', $request->demande_id);
        }
        if ($request->filled('burida_id')) {
            $query->where('burida_id', $request->burida_id);
        }
        if ($request->filled('date_et_heure')) {
            $query->where('date_et_heure', 'like', '%' . $request->date_et_heure . '%');
        }
        if ($request->filled('provenance')) {
            $query->where('provenance', $request->provenance);
        }

        $data['rdv_promoteurs'] = $query->latest()->paginate(10)->appends($request->all());
        $data['filters'] = $request->all();

        // Données pour les filtres
        $data['buridas'] = Burida::orderBy('nom')->get();
        $data['promoteurs'] = Promoteur::orderBy('nom')->get();
        $data['demandes'] = Demande::orderBy('id')->get();

        return view('rdv_promoteurs.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Créer un rendez-vous promoteur';
        $data['menu'] = 'rdv_promoteurs';
        $data['user'] = Auth::user();

        // Données pour les selects
        $data['buridas'] = Burida::orderBy('nom')->get();
        $data['promoteurs'] = Promoteur::orderBy('nom')->get();
        $data['demandes'] = Demande::orderBy('id')->get();

        return view('rdv_promoteurs.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->checkAuthAndRole();

        $validator = Validator::make($request->all(), [
            'burida_id' => ['nullable', 'integer', 'exists:buridas,id'],
            'promoteur_id' => ['required', 'integer', 'exists:promoteurs,id'],
            'demande_id' => ['required', 'integer', 'exists:demandes,id'],
            'date_et_heure' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'fichier' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:2048'],
            'provenance' => ['nullable', 'string', 'max:20'],
        ], [
            'burida_id.integer' => 'Le burida doit être valide',
            'burida_id.exists' => 'Le burida sélectionné n\'existe pas',
            'promoteur_id.required' => 'Le promoteur est requis',
            'promoteur_id.integer' => 'Le promoteur doit être valide',
            'promoteur_id.exists' => 'Le promoteur sélectionné n\'existe pas',
            'demande_id.required' => 'La demande est requise',
            'demande_id.integer' => 'La demande doit être valide',
            'demande_id.exists' => 'La demande sélectionnée n\'existe pas',
            'date_et_heure.required' => 'La date et heure sont requises',
            'date_et_heure.max' => 'La date et heure ne peuvent pas dépasser 50 caractères',
            'description.required' => 'La description est requise',
            'fichier.required' => 'Le fichier est requis',
            'fichier.file' => 'Le fichier doit être valide',
            'fichier.mimes' => 'Le fichier doit être de type PDF, DOC, DOCX, JPG, JPEG ou PNG',
            'fichier.max' => 'Le fichier ne peut pas dépasser 2MB',
            'provenance.max' => 'La provenance ne peut pas dépasser 20 caractères',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Gérer l'upload du fichier
            $fichierPath = null;
            if ($request->hasFile('fichier')) {
                $fichierPath = $request->file('fichier')->store('rdv_promoteurs', 'public');
            }

            $rdvPromoteur = RdvPromoteur::create([
                'burida_id' => $request->burida_id,
                'promoteur_id' => $request->promoteur_id,
                'demande_id' => $request->demande_id,
                'date_et_heure' => $request->date_et_heure,
                'description' => $request->description,
                'fichier' => $fichierPath,
                'provenance' => $request->provenance,
                'created_by' => Auth::id(),
            ]);

            return redirect()->route('rdv-promoteurs.index')
                ->with('success', 'Rendez-vous promoteur créé avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la création: ' . $e->getMessage()
            ])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(RdvPromoteur $rdvPromoteur)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Détails du rendez-vous promoteur';
        $data['menu'] = 'rdv_promoteurs';
        $data['user'] = Auth::user();
        $data['rdv_promoteur'] = $rdvPromoteur->load(['burida', 'promoteur', 'demande', 'createdBy']);

        return view('rdv_promoteurs.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RdvPromoteur $rdvPromoteur)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Modifier le rendez-vous promoteur';
        $data['menu'] = 'rdv_promoteurs';
        $data['user'] = Auth::user();
        $data['rdv_promoteur'] = $rdvPromoteur;

        // Données pour les selects
        $data['buridas'] = Burida::orderBy('nom')->get();
        $data['promoteurs'] = Promoteur::orderBy('nom')->get();
        $data['demandes'] = Demande::orderBy('id')->get();

        return view('rdv_promoteurs.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RdvPromoteur $rdvPromoteur)
    {
        $this->checkAuthAndRole();

        $validator = Validator::make($request->all(), [
            'burida_id' => ['nullable', 'integer', 'exists:buridas,id'],
            'promoteur_id' => ['required', 'integer', 'exists:promoteurs,id'],
            'demande_id' => ['required', 'integer', 'exists:demandes,id'],
            'date_et_heure' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'fichier' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:2048'],
            'provenance' => ['nullable', 'string', 'max:20'],
        ], [
            'burida_id.integer' => 'Le burida doit être valide',
            'burida_id.exists' => 'Le burida sélectionné n\'existe pas',
            'promoteur_id.required' => 'Le promoteur est requis',
            'promoteur_id.integer' => 'Le promoteur doit être valide',
            'promoteur_id.exists' => 'Le promoteur sélectionné n\'existe pas',
            'demande_id.required' => 'La demande est requise',
            'demande_id.integer' => 'La demande doit être valide',
            'demande_id.exists' => 'La demande sélectionnée n\'existe pas',
            'date_et_heure.required' => 'La date et heure sont requises',
            'date_et_heure.max' => 'La date et heure ne peuvent pas dépasser 50 caractères',
            'description.required' => 'La description est requise',
            'fichier.file' => 'Le fichier doit être valide',
            'fichier.mimes' => 'Le fichier doit être de type PDF, DOC, DOCX, JPG, JPEG ou PNG',
            'fichier.max' => 'Le fichier ne peut pas dépasser 2MB',
            'provenance.max' => 'La provenance ne peut pas dépasser 20 caractères',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $updateData = [
                'burida_id' => $request->burida_id,
                'promoteur_id' => $request->promoteur_id,
                'demande_id' => $request->demande_id,
                'date_et_heure' => $request->date_et_heure,
                'description' => $request->description,
                'provenance' => $request->provenance,
            ];

            // Gérer l'upload du nouveau fichier si fourni
            if ($request->hasFile('fichier')) {
                // Supprimer l'ancien fichier
                if ($rdvPromoteur->fichier && Storage::disk('public')->exists($rdvPromoteur->fichier)) {
                    Storage::disk('public')->delete($rdvPromoteur->fichier);
                }

                $fichierPath = $request->file('fichier')->store('rdv_promoteurs', 'public');
                $updateData['fichier'] = $fichierPath;
            }

            $rdvPromoteur->update($updateData);

            return redirect()->route('rdv-promoteurs.index')
                ->with('success', 'Rendez-vous promoteur mis à jour avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la mise à jour: ' . $e->getMessage()
            ])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RdvPromoteur $rdvPromoteur)
    {
        $this->checkAuthAndRole();

        try {
            // Supprimer le fichier associé
            if ($rdvPromoteur->fichier && Storage::disk('public')->exists($rdvPromoteur->fichier)) {
                Storage::disk('public')->delete($rdvPromoteur->fichier);
            }

            $rdvPromoteur->delete();

            return redirect()->route('rdv-promoteurs.index')
                ->with('success', 'Rendez-vous promoteur supprimé avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la suppression: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Télécharger le fichier associé au rendez-vous
     */
    public function downloadFile(RdvPromoteur $rdvPromoteur)
    {
        $this->checkAuthAndRole();

        if (!$rdvPromoteur->fichier || !Storage::disk('public')->exists($rdvPromoteur->fichier)) {
            return back()->withErrors(['error' => 'Fichier non trouvé']);
        }

        return Storage::disk('public')->download($rdvPromoteur->fichier);
    }
}
