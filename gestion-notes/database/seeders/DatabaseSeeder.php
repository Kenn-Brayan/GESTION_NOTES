<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Créer des matières
        $matieres = [
            ['nom' => 'Mathématiques'],
            ['nom' => 'Physique'],
            ['nom' => 'Informatique'],
        ];

        foreach ($matieres as $matiere) {
            \App\Models\Matiere::create($matiere);
        }

        // Créer des étudiants
        $etudiants = [
            ['matricule' => 'MAT001', 'nom' => 'Alice Dupont', 'age' => 20],
            ['matricule' => 'MAT002', 'nom' => 'Bob Martin', 'age' => 21],
            ['matricule' => 'MAT003', 'nom' => 'Claire Bernard', 'age' => 19],
            ['matricule' => 'MAT004', 'nom' => 'David Petit', 'age' => 22],
            ['matricule' => 'MAT005', 'nom' => 'Emma Moreau', 'age' => 20],
        ];

        foreach ($etudiants as $etudiant) {
            \App\Models\Etudiant::create($etudiant);
        }

        // Créer des notes
        $notes = [
            // Alice (MAT001)
            ['matricule_etudiant' => 'MAT001', 'matiere_id' => 1, 'evaluation' => 18.5],
            ['matricule_etudiant' => 'MAT001', 'matiere_id' => 2, 'evaluation' => 16.0],
            ['matricule_etudiant' => 'MAT001', 'matiere_id' => 3, 'evaluation' => 19.0],

            // Bob (MAT002)
            ['matricule_etudiant' => 'MAT002', 'matiere_id' => 1, 'evaluation' => 15.5],
            ['matricule_etudiant' => 'MAT002', 'matiere_id' => 2, 'evaluation' => 17.0],
            ['matricule_etudiant' => 'MAT002', 'matiere_id' => 3, 'evaluation' => 14.5],

            // Claire (MAT003)
            ['matricule_etudiant' => 'MAT003', 'matiere_id' => 1, 'evaluation' => 16.5],
            ['matricule_etudiant' => 'MAT003', 'matiere_id' => 2, 'evaluation' => 18.0],

            // David (MAT004)
            ['matricule_etudiant' => 'MAT004', 'matiere_id' => 1, 'evaluation' => 12.0],
            ['matricule_etudiant' => 'MAT004', 'matiere_id' => 3, 'evaluation' => 15.5],

            // Emma (MAT005)
            ['matricule_etudiant' => 'MAT005', 'matiere_id' => 2, 'evaluation' => 19.5],
            ['matricule_etudiant' => 'MAT005', 'matiere_id' => 3, 'evaluation' => 17.5],
        ];

        foreach ($notes as $note) {
            \App\Models\Note::create($note);
        }
    }
}
