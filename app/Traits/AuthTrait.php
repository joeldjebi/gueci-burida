<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

trait AuthTrait
{
    /**
     * Vérifier l'authentification et les rôles
     */
    protected function checkAuthAndRole()
    {
        // Vérifier si l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        // Vérifier si l'utilisateur a un statut actif
        $user = Auth::user();
        if ($user->statut != 1) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Votre compte est désactivé. Veuillez contacter l\'administrateur.');
        }

        return true;
    }

    /**
     * Vérifier si l'utilisateur a un rôle spécifique
     */
    protected function checkRole($requiredRole)
    {
        $this->checkAuthAndRole();

        $user = Auth::user();
        if ($user->role != $requiredRole) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        return true;
    }

    /**
     * Vérifier si l'utilisateur est administrateur
     */
    protected function checkAdmin()
    {
        return $this->checkRole(1); // 1 = Admin
    }

    /**
     * Vérifier si l'utilisateur est manager
     */
    protected function checkManager()
    {
        return $this->checkRole(2); // 2 = Manager
    }
}
