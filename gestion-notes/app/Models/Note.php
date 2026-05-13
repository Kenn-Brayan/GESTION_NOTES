<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable=
    [
        'evaluation',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'matricule_etudiant', 'matricule');
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }
}
