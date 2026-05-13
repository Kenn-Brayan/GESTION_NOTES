<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // recupere toutes les matieres et l'envoie à la vue
        $matieres = Matiere::all();
        return view('matieres.index', compact('matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // affiche le formulaire pour creer une matiere
        return view('matieres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // valider la sauvegarde d'une matiere
        $request->validate([
            'nom' => 'required|string|max:100',
        ]);

        // sauvegarder dans la bd
        Matiere::create($request->all());

        return redirect()->route('matieres.index')->with('success', 'Matiere ajoutée avec succes');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // voir une matiere et ses notes en meme temps
        $matiere = Matiere::with('notes')->find($id);
        return view('matieres.show', compact('matiere'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // recupere la matiere a modifier
        $matiere = Matiere::find($id);
        // envoyer ses données au formulaire
        return view('matieres.edit', compact('matiere'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // valider les informations a sauvegarder
        $request->validate([
            'nom' => 'required|string|max:100',
        ]);

        // trouver et modifier la matiere
        $matiere = Matiere::find($id);
        $matiere->update($request->all());

        // redirection
        return redirect()->route('matieres.index')->with('success', 'Matiere modifiée avec succes');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // trouver la matiere
        $matiere = Matiere::find($id);

        // suppression
        $matiere->delete();

        return redirect()->route('matieres.index')->with('success', 'Matiere supprimée avec succes');
    }
}
