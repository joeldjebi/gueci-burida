<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use App\Models\Promoteur;
use App\Models\Evenement;
use App\Models\Demande;
use App\Traits\AuthTrait;
class DashboardController extends Controller
{
    use AuthTrait;

    /**
     * Display a listing of the resource.
     */
    public function dashboard()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Tableau de bord';
        $data['menu'] = 'dashboard';

        $data['user'] = Auth::user();

        // Récupérer uniquement les demandes validées
        $data['statistiques'] = [
            'total' => Demande::where(['statut' => 'valide_aproci', 'statut_police' => 'valide_police'])->count(),
            'en_attente' => 0,
            'approuve' => Demande::where(['statut' => 'valide_aproci', 'statut_police' => 'valide_police'])->count(),
            'refuse' => 0
        ];

        // Récupérer les 10 dernières demandes validées
        $data['dernieres_demandes'] = Demande::with('evenement')
            ->where(['statut' => 'valide_aproci', 'statut_police' => 'valide_police'])
            ->latest()
            ->take(10)
            ->get();

        // Récupérer les 10 derniers événements
        $data['derniers_evenements'] = Evenement::latest()
            ->take(10)
            ->get();

        return view('dashboard', $data);
    }

    public function index()
    {
        $this->checkAuthAndRole();

        $data['menu'] = 'dashboard';
        $data['title'] = 'Tableau de bord';

        // Statistiques des demandes validées uniquement
        $data['statistiques'] = [
            'total' => Demande::where(['statut' => 'valide_aproci', 'statut_police' => 'valide_police'])->count(),
            'en_attente' => 0,
            'approuve' => Demande::where(['statut' => 'valide_aproci', 'statut_police' => 'valide_police'])->count(),
            'refuse' => 0
        ];

        // Dernières demandes validées
        $data['dernieres_demandes'] = Demande::with('evenement')
            ->where(['statut' => 'valide_aproci', 'statut_police' => 'valide_police'])
            ->latest()
            ->take(5)
            ->get();

        // Derniers événements
        $data['derniers_evenements'] = Evenement::latest()
            ->take(5)
            ->get();

        return view('dashboard', $data);
    }
}
