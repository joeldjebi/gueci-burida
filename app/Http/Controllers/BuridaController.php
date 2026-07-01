<?php

namespace App\Http\Controllers;

use App\Models\Burida;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Traits\AuthTrait;

class BuridaController extends Controller
{
    use AuthTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Gestion des utilisateurs Burida';
        $data['menu'] = 'buridas';
        $data['user'] = Auth::user();
        $data['villes'] = Ville::orderBy('nom')->get();

        $query = Burida::query();

        // Filtres
        if ($request->filled('nom')) {
            $query->where('nom', 'like', '%' . $request->nom . '%');
        }
        if ($request->filled('prenoms')) {
            $query->where('prenoms', 'like', '%' . $request->prenoms . '%');
        }
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        if ($request->filled('mobile')) {
            $query->where('mobile', 'like', '%' . $request->mobile . '%');
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('ville_id')) {
            $query->where('ville_id', $request->ville_id);
        }

        $data['buridas'] = $query->latest()->paginate(10)->appends($request->all());
        $data['filters'] = $request->all();

        return view('buridas.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Créer un utilisateur Burida';
        $data['menu'] = 'buridas';
        $data['user'] = Auth::user();
        $data['villes'] = Ville::orderBy('nom')->get();

        return view('buridas.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->checkAuthAndRole();

        $validator = Validator::make($request->all(), [
            'nom' => ['required', 'string', 'max:100'],
            'prenoms' => ['required', 'string', 'max:200'],
            'email' => ['required', 'string', 'email', 'max:200', 'unique:buridas'],
            'mobile' => ['required', 'string', 'max:20', 'unique:buridas'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:8'],
            'role' => ['required', 'integer', 'in:1,2'],
            'statut' => ['required', 'integer', 'in:0,1'],
            'ville_id' => ['nullable', 'integer', 'exists:villes,id'],
        ], [
            'nom.required' => 'Le nom est requis',
            'nom.max' => 'Le nom ne peut pas dépasser 100 caractères',
            'prenoms.required' => 'Les prénoms sont requis',
            'prenoms.max' => 'Les prénoms ne peuvent pas dépasser 200 caractères',
            'email.required' => 'L\'email est requis',
            'email.email' => 'L\'email doit être valide',
            'email.unique' => 'Cet email est déjà utilisé',
            'mobile.required' => 'Le numéro de téléphone est requis',
            'mobile.unique' => 'Ce numéro de téléphone est déjà utilisé',
            'password.required' => 'Le mot de passe est requis',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'password.confirmed' => 'Les mots de passe ne correspondent pas',
            'role.required' => 'Le rôle est requis',
            'role.in' => 'Le rôle doit être 1 (Admin) ou 2 (Manager)',
            'statut.required' => 'Le statut est requis',
            'statut.in' => 'Le statut doit être 0 (Inactif) ou 1 (Actif)',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $burida = Burida::create([
                'nom' => $request->nom,
                'prenoms' => $request->prenoms,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'statut' => $request->statut,
                'ville_id' => $request->ville_id,
                'created_by' => Auth::id(),
            ]);

            return redirect()->route('buridas.index')
                ->with('success', 'Utilisateur Burida créé avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la création: ' . $e->getMessage()
            ])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Burida $burida)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Détails de l\'utilisateur Burida';
        $data['menu'] = 'buridas';
        $data['user'] = Auth::user();
        $data['burida'] = $burida;

        return view('buridas.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Burida $burida)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Modifier l\'utilisateur Burida';
        $data['menu'] = 'buridas';
        $data['user'] = Auth::user();
        $data['burida'] = $burida;
        $data['villes'] = Ville::orderBy('nom')->get();

        return view('buridas.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Burida $burida)
    {
        $this->checkAuthAndRole();

        $validator = Validator::make($request->all(), [
            'nom' => ['required', 'string', 'max:100'],
            'prenoms' => ['required', 'string', 'max:200'],
            'email' => ['required', 'string', 'email', 'max:200', 'unique:buridas,email,' . $burida->id],
            'mobile' => ['required', 'string', 'max:20', 'unique:buridas,mobile,' . $burida->id],
            'role' => ['required', 'integer', 'in:1,2'],
            'statut' => ['required', 'integer', 'in:0,1'],
            'ville_id' => ['nullable', 'integer', 'exists:villes,id'],
        ], [
            'nom.required' => 'Le nom est requis',
            'nom.max' => 'Le nom ne peut pas dépasser 100 caractères',
            'prenoms.required' => 'Les prénoms sont requis',
            'prenoms.max' => 'Les prénoms ne peuvent pas dépasser 200 caractères',
            'email.required' => 'L\'email est requis',
            'email.email' => 'L\'email doit être valide',
            'email.unique' => 'Cet email est déjà utilisé',
            'mobile.required' => 'Le numéro de téléphone est requis',
            'mobile.unique' => 'Ce numéro de téléphone est déjà utilisé',
            'role.required' => 'Le rôle est requis',
            'role.in' => 'Le rôle doit être 1 (Admin) ou 2 (Manager)',
            'statut.required' => 'Le statut est requis',
            'statut.in' => 'Le statut doit être 0 (Inactif) ou 1 (Actif)',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $burida->update([
                'nom' => $request->nom,
                'prenoms' => $request->prenoms,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'role' => $request->role,
                'statut' => $request->statut,
                'ville_id' => $request->ville_id,
            ]);

            return redirect()->route('buridas.index')
                ->with('success', 'Utilisateur Burida mis à jour avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la mise à jour: ' . $e->getMessage()
            ])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Burida $burida)
    {
        $this->checkAuthAndRole();

        try {
            // Empêcher la suppression de son propre compte
            if ($burida->id === Auth::id()) {
                return back()->withErrors([
                    'error' => 'Vous ne pouvez pas supprimer votre propre compte'
                ]);
            }

            $burida->delete();

            return redirect()->route('buridas.index')
                ->with('success', 'Utilisateur Burida supprimé avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la suppression: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Changer le mot de passe d'un utilisateur
     */
    public function changePassword(Request $request, Burida $burida)
    {
        $this->checkAuthAndRole();

        $validator = Validator::make($request->all(), [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:8'],
        ], [
            'password.required' => 'Le mot de passe est requis',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'password.confirmed' => 'Les mots de passe ne correspondent pas',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $burida->update([
                'password' => Hash::make($request->password)
            ]);

            return redirect()->route('buridas.index')
                ->with('success', 'Mot de passe mis à jour avec succès');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la mise à jour du mot de passe: ' . $e->getMessage()
            ])->withInput();
        }
    }
}
