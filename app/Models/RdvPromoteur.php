<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RdvPromoteur extends Model
{
    protected $table = 'rdv_promoteurs';

    protected $fillable = [
        'burida_id',
        'promoteur_id',
        'demande_id',
        'date_et_heure',
        'description',
        'fichier',
        'created_by',
        'provenance'
    ];

    /**
     * Get the burida that owns the rdv.
     */
    public function burida()
    {
        return $this->belongsTo(Burida::class, 'burida_id');
    }

    /**
     * Get the promoteur that owns the rdv.
     */
    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class, 'promoteur_id');
    }

    /**
     * Get the demande that owns the rdv.
     */
    public function demande()
    {
        return $this->belongsTo(Demande::class, 'demande_id');
    }

    /**
     * Get the user who created the rdv.
     */
    public function createdBy()
    {
        return $this->belongsTo(Burida::class, 'created_by');
    }
}
