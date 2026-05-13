<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $primaryKey='matricule';
    public $incrementing=false;
    protected $keyType='string';
    // les colonnes que l'on peut remplir
    protected $fillable=
    [
        'matricule',
        'nom',
        'age',
    ];

    public function notes()
    {
        return $this->hasMany(Note::class, 'matricule_etudiant', 'matricule');
    }
}
