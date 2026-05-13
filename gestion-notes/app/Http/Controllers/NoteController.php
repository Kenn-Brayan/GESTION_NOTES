<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Etudiant;
use App\Models\Matiere;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // recupere toutes les notes et l'envoie à la vue
        $notes = Note::with('etudiant', 'matiere')->get();
        return view('notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // affiche le formulaire pour creer une note
        $etudiants = Etudiant::all();
        $matieres = Matiere::all();
        return view('notes.create', compact('etudiants', 'matieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // valider la sauvegarde d'une note
        $request->validate([
            'evaluation' => 'required|numeric|min:0|max:20',
            'matricule_etudiant' => 'required|exists:etudiants,matricule',
            'matiere_id' => 'required|exists:matieres,id',
        ]);

        // sauvegarder dans la bd sans mass assignment des clés étrangères
        $etudiant = Etudiant::find($request->matricule_etudiant);
        $matiere = Matiere::find($request->matiere_id);

        $note = new Note(['evaluation' => $request->evaluation]);
        $note->matiere()->associate($matiere);
        $note->etudiant()->associate($etudiant);
        $note->save();

        return redirect()->route('notes.index')->with('success', 'Note ajoutée avec succes');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // voir une note avec l'etudiant et la matiere
        $note = Note::with('etudiant', 'matiere')->find($id);
        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // recupere la note a modifier
        $note = Note::find($id);
        $etudiants = Etudiant::all();
        $matieres = Matiere::all();
        // envoyer ses données au formulaire
        return view('notes.edit', compact('note', 'etudiants', 'matieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // valider les informations a sauvegarder
        $request->validate([
            'evaluation' => 'required|numeric|min:0|max:20',
            'matricule_etudiant' => 'required|exists:etudiants,matricule',
            'matiere_id' => 'required|exists:matieres,id',
        ]);

        // trouver et modifier la note
        $note = Note::find($id);
        $note->evaluation = $request->evaluation;
        $note->matiere_id = $request->matiere_id;
        $note->matricule_etudiant = $request->matricule_etudiant;
        $note->save();

        // redirection
        return redirect()->route('notes.index')->with('success', 'Note modifiée avec succes');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // trouver la note
        $note = Note::find($id);

        // suppression
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note supprimée avec succes');
    }
}
