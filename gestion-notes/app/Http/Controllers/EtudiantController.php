<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // recupere tous les etudiants et l'envoie à la vue
        $etudiants=Etudiant::all();
        return view('etudiants.index', compact('etudiants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // affiche le formulaire pour creer un etudiant
        return view('etudiants.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //valider la sauvegarde d'un etudiant
        $request->validate([
            'matricule'=>'required|string|max:10',
            'nom'=>'required|string|max:10',
            'age'=>'required|integer',
        ]);

        //sauvegarder dans le bd
        Etudiant::create($request->all());

        return redirect()->route('etudiants.index')->with('success','Etudiant ajouté avec succes');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $matricule)
    {
        // voir un etudiant et ses notes en meme temps
        $etudiant=Etudiant::with('notes')->find($matricule);
        return view('etudiants.show', compact('etudiant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $matricule)
    {
        //recupere l'etudiant a modifier
        $etudiant=Etudiant::find($matricule);
        //envoyer ses données au formulaire
        return view('etudiants.edit', compact('etudiant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $matricule)
    {
        //valider les informations a sauvegader
        $request->validate([
            'matricule'=>'required|string|max:10',
            'nom'=>'required|string|max:10',
            'age'=>'required|integer',
        ]);
            //trouver et modifier l'etudiant

            $etudiant=Etudiant::find($matricule);
            $etudiant->update($request->all());

            //redirection
            return redirect()->route('etudiants.index')->with('success', 'Etudiant modifié avec succes');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $matricule)
    {
        //touver l'etudiant
        $etudiant=Etudiant::find($matricule);

        ///suppression
        $etudiant->delete();

        return redirect()->route('etudiants.index')->with('success','Etudiant supprimé avec succes');
    }
}
