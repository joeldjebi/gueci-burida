<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutorisationBurida extends Model
{
    protected $table = 'autorisation_buridas';

    protected $fillable = [
        'demande_id',
        'fichier',
        'commentaire',
        'created_by'
    ];

    /**
     * Get the demande that owns the autorisation.
     */
    public function demande()
    {
        return $this->belongsTo(Demande::class, 'demande_id');
    }

    /**
     * Get the user who created the autorisation.
     */
    public function createdBy()
    {
        return $this->belongsTo(Burida::class, 'created_by');
    }
}
