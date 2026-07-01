<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Burida extends Authenticatable
{

    protected $table = 'buridas';

    protected $fillable = [
        'role',
        'nom',
        'prenoms',
        'email',
        'mobile',
        'statut',
        'password',
        'ville_id',
        'created_by'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the ville that owns the burida.
     */
    public function ville()
    {
        return $this->hasOne(Ville::class, 'id');
    }
}
