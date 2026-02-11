<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'isbn',
        'auteur_id',
        'prix'
    ];

    /**
     * Un livre appartient à un auteur (Belongs To)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function auteur()
    {
        return $this->belongsTo(Auteur::class);
    }
}


