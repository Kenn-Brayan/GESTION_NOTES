<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    // les colonnes modfifiables
    protected $fillable=
    [
        'nom',
    ];

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
