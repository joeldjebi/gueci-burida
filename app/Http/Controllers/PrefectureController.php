<?php

namespace App\Http\Controllers;

use App\Models\PrefectureDePolice;
use App\Models\Police;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\AuthTrait;

class PrefectureController extends Controller
{
    use AuthTrait;

    /**
     * Affiche la liste des préfectures
     */
    public function index()
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Préfectures de Police';
        $data['menu'] = 'prefectures';
        $data['user'] = Auth::user();

        $query = PrefectureDePolice::query();

        if (request('search')) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . request('search') . '%')
                  ->orWhere('email', 'like', '%' . request('search') . '%')
                  ->orWhere('mobile', 'like', '%' . request('search') . '%');
            });
        }

        if (request('status') !== null) {
            $query->where('status', (int)request('status'));
        }

        $data['prefectures'] = $query->latest()->paginate(10);

        return view('prefectures.index', $data);
    }

    /**
     * Affiche les détails d'une préfecture
     */
    public function show(PrefectureDePolice $prefecture)
    {
        $this->checkAuthAndRole();

        $data['title'] = 'Détails de la Préfecture';
        $data['menu'] = 'prefectures';
        $data['user'] = Auth::user();
        $data['prefecture'] = $prefecture->load('police');

        return view('prefectures.show', $data);
    }

}