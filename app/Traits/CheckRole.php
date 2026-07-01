<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait CheckRole
{
    /**
     * Vérifie si l'utilisateur a le rôle demandé.
     */
    public function hasRole($role)
    {
        $user = Auth::user();
        return $user && $user->role == $role;
    }
}
